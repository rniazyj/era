<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LowonganKerja;
use App\Models\PersyaratanBerkas;
use App\Models\ProgramMagang;
use App\Models\TimPerusahaan;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminLowonganController extends Controller
{
    // Sesuaikan dengan nilai status yang kamu pakai di database
    private const STATUS = ['draft', 'dibuka', 'ditutup'];

    public function index()
    {
        // Lowongan kerja: ambil jumlah seluruh lamaran
        // dan data lamaran yang sudah diterima.
        $kerja = LowonganKerja::withCount('lamaran')
            ->with([
                'lamaran' => function ($query) {
                    $query->where('status_lamaran', 'diterima');
                },
            ])
            ->get()
            ->map(fn ($l) => $this->mapKerja($l));

        // Program magang: ambil jumlah seluruh lamaran
        // dan jumlah anggota tim dari setiap lamaran yang diterima.
        $magang = ProgramMagang::withCount('lamaran')
            ->with([
                'lamaran' => function ($query) {
                    $query->where('status_lamaran', 'diterima')
                        ->withCount('anggotaTim');
                },
            ])
            ->get()
            ->map(fn ($p) => $this->mapMagang($p));

        $items = $kerja
            ->concat($magang)
            ->sortByDesc('created_at')
            ->values();

        $statusList = self::STATUS;

        return view('admin.lowongan.index', compact('items', 'statusList'));
    }

    // /admin/lowongan/create?jenis=kerja|magang  -> jenis langsung terpilih
    public function create(Request $request)
    {
        $awal = ucfirst(strtolower((string) $request->query('jenis')));

        return view('admin.lowongan.form', [
            'item'       => null,
            'statusList' => self::STATUS,
            'jenisAwal'  => in_array($awal, ['Kerja', 'Magang'], true) ? $awal : 'Magang',
            'daftarTim'  => TimPerusahaan::aktif()->get(['id_tim', 'nama', 'jabatan', 'divisi']),
        ]);
    }

    public function edit(string $jenis, int $id)
    {
        $jenis = ucfirst($jenis); // kerja -> Kerja, magang -> Magang
        abort_unless(in_array($jenis, ['Kerja', 'Magang'], true), 404);

        $item = $jenis === 'Kerja'
            ? $this->mapKerja(LowonganKerja::with('persyaratan')->findOrFail($id), true)
            : $this->mapMagang(ProgramMagang::with('persyaratan')->findOrFail($id), true);

        return view('admin.lowongan.form', [
            'item'       => $item,
            'statusList' => self::STATUS,
            'jenisAwal'  => $jenis,
            'daftarTim'  => TimPerusahaan::aktif()->get(['id_tim', 'nama', 'jabatan', 'divisi']),
        ]);
    }

    public function store(Request $request)
    {
        $jenis = $request->input('jenis');
        abort_unless(in_array($jenis, ['Kerja', 'Magang'], true), 422);

        return $this->save($request, $jenis, null);
    }

    public function update(Request $request, string $jenis, int $id)
    {
        $jenis = ucfirst($jenis);
        abort_unless(in_array($jenis, ['Kerja', 'Magang'], true), 404);

        return $this->save($request, $jenis, $id);
    }

    private function save(Request $request, string $jenis, ?int $id)
    {
        $common = [
            'judul'     => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'kuota'     => ['required', 'integer', 'min:1', 'max:99999'],
            'tgl_buka'  => ['required', 'date'],
            'tgl_tutup' => ['required', 'date', 'after_or_equal:tgl_buka'],
            'status'    => ['required', Rule::in(self::STATUS)],

            'persyaratan'                  => ['required', 'array', 'min:1'],
            'persyaratan.*.id_persyaratan' => ['nullable', 'integer'],
            'persyaratan.*.nama_berkas'    => ['required', 'string', 'max:255'],
            'persyaratan.*.format_file'    => ['required', 'string', Rule::in(['pdf', 'doc', 'docx'])],
            'persyaratan.*.wajib'          => ['required', Rule::in(['0', '1', 0, 1])],
        ];

        if ($jenis === 'Kerja') {
            $data = $request->validate(
                $common + [
                    'kualifikasi' => ['required', 'string'],
                    'gaji_min'    => ['required', 'integer', 'min:1'],
                    'gaji_max'    => ['required', 'integer', 'min:1', 'gte:gaji_min'],
                    'urgent'      => ['required', 'boolean'],
                ],
                $this->messages(),
                $this->attributes($jenis)
            );

            $model = DB::transaction(function () use ($data, $id) {
                $model = $id ? LowonganKerja::findOrFail($id) : new LowonganKerja();
                $model->fill(Arr::except($data, ['persyaratan']));

                if (! $id) {
                    $model->id_admin = auth()->id();
                }

                $model->save();

                return $model;
            });

            $gagal = $this->simpanPersyaratan($data['persyaratan'], 'Kerja', $model->id_lowongan);
        } else {
            $existing = $id ? ProgramMagang::findOrFail($id) : null;

            // Silabus & foto dokumentasi program opsional, tetapi jika diunggah tetap harus valid
            $silabusRule = ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'];

            $data = $request->validate(
                $common + [
                    'nama_mentor'         => ['required', 'string', 'max:100'],
                    'silabus'             => $silabusRule,
                    'hapus_silabus'       => ['nullable', 'boolean'],
                    'tgl_mulai'           => ['required', 'date'],
                    'tgl_selesai'         => ['required', 'date', 'after_or_equal:tgl_mulai'],
                    'foto_magang'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
                    'hapus_foto_magang'   => ['nullable', 'boolean'],
                    'luaran_project'      => ['nullable', 'string', 'max:3000'],
                    'peserta_magang_teks' => ['nullable', 'string', 'max:5000'],
                ],
                $this->messages(),
                $this->attributes($jenis)
            );

            // Simpan file silabus (kalau ada upload baru), hapus file lama
            $silabusPath = $existing?->silabus;

            if ($request->hasFile('silabus')) {
                $file = $request->file('silabus');

                if ($existing && $existing->silabus) {
                    Storage::disk('public')->delete($existing->silabus);
                }

                $nama = time() . '_' . Str::slug(
                    pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)
                ) . '.' . $file->extension();

                $silabusPath = $file->storeAs('silabus', $nama, 'public');
            } elseif ($request->boolean('hapus_silabus')) {
                if ($existing && $existing->silabus) {
                    Storage::disk('public')->delete($existing->silabus);
                }

                $silabusPath = null;
            }

            // Simpan foto dokumentasi program magang (kalau ada upload baru), hapus file lama
            $fotoMagangPath = $existing?->foto_magang;

            if ($request->hasFile('foto_magang')) {
                $fotoFile = $request->file('foto_magang');

                if ($existing && $existing->foto_magang) {
                    Storage::disk('public')->delete($existing->foto_magang);
                }

                $namaFoto = time() . '_' . Str::slug(
                    pathinfo($fotoFile->getClientOriginalName(), PATHINFO_FILENAME)
                ) . '.' . $fotoFile->extension();

                $fotoMagangPath = $fotoFile->storeAs('program-magang', $namaFoto, 'public');
            } elseif ($request->boolean('hapus_foto_magang')) {
                if ($existing && $existing->foto_magang) {
                    Storage::disk('public')->delete($existing->foto_magang);
                }

                $fotoMagangPath = null;
            }

            $luaranProject = filled($data['luaran_project'] ?? null)
                ? trim((string) $data['luaran_project'])
                : null;

            $pesertaMagang = method_exists(ProgramMagang::class, 'parsePesertaInput')
                ? ProgramMagang::parsePesertaInput($data['peserta_magang_teks'] ?? null)
                : [];

            $model = DB::transaction(function () use (
                $existing,
                $data,
                $silabusPath,
                $fotoMagangPath,
                $luaranProject,
                $pesertaMagang,
                $id
            ) {
                $model = $existing ?? new ProgramMagang();
                $model->fill([
                    'nama_program'   => $data['judul'],
                    'nama_mentor'    => trim($data['nama_mentor']),
                    'deskripsi'      => $data['deskripsi'],
                    'silabus'        => $silabusPath,
                    'foto_magang'    => $fotoMagangPath,
                    'luaran_project' => $luaranProject,
                    'peserta_magang' => $pesertaMagang,
                    'kuota'          => $data['kuota'],
                    'tgl_buka'       => $data['tgl_buka'],
                    'tgl_tutup'      => $data['tgl_tutup'],
                    'tgl_mulai'      => $data['tgl_mulai'],
                    'tgl_selesai'    => $data['tgl_selesai'],
                    'status'         => $data['status'],
                    // durasi dihitung otomatis dari tanggal mulai sampai selesai
                    'durasi_hari'    => (int) Carbon::parse($data['tgl_mulai'])->startOfDay()
                                        ->diffInDays(Carbon::parse($data['tgl_selesai'])->startOfDay()) + 1,
                ]);

                if (! $id) {
                    $model->id_admin = auth()->id();
                }

                $model->save();

                return $model;
            });

            $gagal = $this->simpanPersyaratan($data['persyaratan'], 'Magang', $model->id_program);
        }

        $redirect = redirect()->route('admin.lowongan.index')
            ->with('success', $id ? 'Data berhasil diperbarui.' : 'Data berhasil ditambahkan.');

        if (! empty($gagal)) {
            $redirect->with('warning', 'Persyaratan "' . implode('", "', $gagal)
                . '" tidak dihapus karena sudah dipakai oleh berkas pelamar. Data lainnya tersimpan.');
        }

        return $redirect;
    }

    /**
     * Sinkronkan persyaratan berkas: baris lama diperbarui (ID dipertahankan supaya berkas pelamar
     * tetap terhubung), baris baru dibuat, baris yang dihapus admin dibuang.
     * Mengembalikan daftar nama persyaratan yang gagal dihapus (karena sudah dipakai pelamar).
     */
    private function simpanPersyaratan(array $items, string $jenis, int $parentId): array
    {
        $kolom = $jenis === 'Kerja' ? 'id_lowongan' : 'id_program';

        $lama = PersyaratanBerkas::where($kolom, $parentId)->get()->keyBy('id_persyaratan');
        $dipertahankan = [];

        DB::transaction(function () use ($items, $jenis, $parentId, $lama, &$dipertahankan) {
            foreach ($items as $item) {
                $attrs = [
                    'nama_berkas' => trim($item['nama_berkas']),
                    'format_file' => strtolower($item['format_file']),
                    'wajib'       => (int) $item['wajib'],
                ];

                $idLama = isset($item['id_persyaratan']) ? (int) $item['id_persyaratan'] : 0;

                if ($idLama && $lama->has($idLama)) {
                    $lama[$idLama]->update($attrs);
                    $dipertahankan[] = $idLama;
                } else {
                    PersyaratanBerkas::create($attrs + [
                        'id_lowongan' => $jenis === 'Kerja' ? $parentId : null,
                        'id_program'  => $jenis === 'Magang' ? $parentId : null,
                    ]);
                }
            }
        });

        $gagal = [];
        foreach ($lama as $idLama => $row) {
            if (in_array((int) $idLama, $dipertahankan, true)) {
                continue;
            }
            try {
                $row->delete();
            } catch (QueryException $e) {
                $gagal[] = $row->nama_berkas;
            }
        }

        return $gagal;
    }

    private function mapKerja($l, bool $detail = false): array
    {
        $kuotaTerpakai = $l->relationLoaded('lamaran')
            ? $l->lamaran->count()
            : $l->lamaran()
                ->where('status_lamaran', 'diterima')
                ->count();

        $kuotaAwal = (int) ($l->kuota ?? 0);

        return [
            'id'             => $l->id_lowongan,
            'jenis'          => 'Kerja',
            'judul'          => $l->judul,
            'deskripsi'      => $l->deskripsi,
            'kualifikasi'    => $l->kualifikasi,
            'gaji_min'       => $l->gaji_min,
            'gaji_max'       => $l->gaji_max,
            'urgent'         => (int) ($l->urgent ?? 0),
            'silabus'        => '',
            'silabus_url'    => null,
            'silabus_nama'   => '',
            'kuota'          => $kuotaAwal,
            'kuota_terpakai' => $kuotaTerpakai,
            'sisa_kuota'     => max(0, $kuotaAwal - $kuotaTerpakai),
            'tgl_buka'       => $this->tanggal($l->tgl_buka),
            'tgl_tutup'      => $this->tanggal($l->tgl_tutup),
            'tgl_mulai'      => '',
            'tgl_selesai'    => '',
            'durasi_hari'    => null,
            'status'         => $l->status,
            'jumlah_pelamar' => (int) ($l->lamaran_count ?? 0),
            'created_at'     => $l->created_at?->timestamp ?? 0,
            'persyaratan'    => $detail
                ? $this->mapPersyaratan($l->persyaratan)
                : [],
        ];
    }

    private function mapMagang($p, bool $detail = false): array
    {
        $ada = $this->silabusAda($p->silabus);

        if ($p->relationLoaded('lamaran')) {
            $kuotaTerpakai = $p->lamaran->sum(function ($lamaran) {
                return $lamaran->anggota_tim_count > 0
                    ? $lamaran->anggota_tim_count
                    : 1;
            });
        } else {
            $kuotaTerpakai = $p->lamaran()
                ->where('status_lamaran', 'diterima')
                ->withCount('anggotaTim')
                ->get()
                ->sum(function ($lamaran) {
                    return $lamaran->anggota_tim_count > 0
                        ? $lamaran->anggota_tim_count
                        : 1;
                });
        }

        $kuotaAwal = (int) ($p->kuota ?? 0);

        return [
            'id'                  => $p->id_program,
            'jenis'               => 'Magang',
            'judul'               => $p->nama_program,
            'nama_mentor'         => $p->nama_mentor ?? '',
            'deskripsi'           => $p->deskripsi,
            'kualifikasi'         => '',
            'silabus'             => $p->silabus ?? '',
            'silabus_url'         => $ada
                ? Storage::disk('public')->url($p->silabus)
                : null,
            'silabus_nama'        => $ada ? basename($p->silabus) : '',
            'foto_magang'         => $p->foto_magang ?? '',
            'foto_magang_url'     => method_exists($p, 'fotoMagangUrl') ? $p->fotoMagangUrl() : null,
            'luaran_project'      => $p->luaran_project ?? '',
            'peserta_magang'      => is_array($p->peserta_magang ?? null) ? $p->peserta_magang : [],
            'peserta_magang_teks' => method_exists($p, 'formatPesertaUntukForm') ? $p->formatPesertaUntukForm() : '',
            'kuota'               => $kuotaAwal,
            'kuota_terpakai'      => $kuotaTerpakai,
            'sisa_kuota'          => max(0, $kuotaAwal - $kuotaTerpakai),
            'tgl_buka'            => $this->tanggal($p->tgl_buka),
            'tgl_tutup'           => $this->tanggal($p->tgl_tutup),
            'tgl_mulai'           => $this->tanggal($p->tgl_mulai),
            'tgl_selesai'         => $this->tanggal($p->tgl_selesai),
            'durasi_hari'         => $p->durasi_hari,
            'status'              => $p->status,
            'jumlah_pelamar'      => (int) ($p->lamaran_count ?? 0),
            'created_at'          => $p->created_at?->timestamp ?? 0,
            'persyaratan'         => $detail
                ? $this->mapPersyaratan($p->persyaratan)
                : [],
        ];
    }

    private function mapPersyaratan($daftar): array
    {
        return collect($daftar)
            ->sortBy('id_persyaratan')
            ->map(fn ($s) => [
                'id_persyaratan' => $s->id_persyaratan,
                'nama_berkas'    => $s->nama_berkas,
                'format_file'    => $s->format_file,
                'wajib'          => (int) $s->wajib,
            ])
            ->values()
            ->all();
    }

    // Cek apakah kolom silabus berisi path file yang benar-benar ada di storage
    private function silabusAda(?string $path): bool
    {
        return ! empty($path) && Storage::disk('public')->exists($path);
    }

    // Menyeragamkan format tanggal (Y-m-d) untuk input type="date"
    private function tanggal($value): string
    {
        return $value ? Carbon::parse($value)->format('Y-m-d') : '';
    }

    private function messages(): array
    {
        return [
            'required'                   => ':attribute wajib diisi.',
            'max.string'                 => ':attribute maksimal :max karakter.',
            'nama_mentor.required'       => 'Nama mentor wajib dipilih.',
            'nama_mentor.max'            => 'Nama mentor maksimal 100 karakter.',
            'date'                       => ':attribute tidak valid.',
            'in'                         => ':attribute tidak valid.',
            'kuota.integer'              => 'Kuota harus berupa angka bulat.',
            'kuota.min'                  => 'Kuota harus berupa angka positif (minimal 1).',
            'kuota.max'                  => 'Kuota maksimal :max.',
            'gaji_min.required'          => 'Gaji minimum wajib diisi.',
            'gaji_min.integer'           => 'Gaji minimum harus berupa angka bulat.',
            'gaji_min.min'               => 'Gaji minimum harus lebih dari 0.',
            'gaji_max.required'          => 'Gaji maksimum wajib diisi.',
            'gaji_max.integer'           => 'Gaji maksimum harus berupa angka bulat.',
            'gaji_max.min'               => 'Gaji maksimum harus lebih dari 0.',
            'gaji_max.gte'               => 'Gaji maksimum tidak boleh lebih kecil dari gaji minimum.',
            'urgent.required'            => 'Pengaturan urgent wajib dikirim.',
            'urgent.boolean'             => 'Pengaturan urgent tidak valid.',
            'tgl_tutup.after_or_equal'   => 'Tanggal tutup tidak boleh sebelum tanggal buka.',
            'tgl_selesai.after_or_equal' => 'Tanggal selesai magang tidak boleh sebelum tanggal mulai.',
            'silabus.file'               => 'Silabus harus berupa file.',
            'silabus.mimes'              => 'Silabus harus berupa file PDF, DOC, atau DOCX.',
            'silabus.max'                => 'Ukuran file silabus maksimal 5 MB.',
            'foto_magang.image'          => ':attribute harus berupa gambar.',
            'foto_magang.mimes'          => ':attribute harus berformat jpg, jpeg, png, atau webp.',
            'foto_magang.max'            => 'Ukuran :attribute maksimal 4 MB.',

            'persyaratan.required'               => 'Persyaratan berkas wajib diisi.',
            'persyaratan.array'                  => 'Format persyaratan berkas tidak valid.',
            'persyaratan.min'                    => 'Minimal harus ada satu persyaratan berkas.',
            'persyaratan.*.nama_berkas.required' => 'Nama berkas persyaratan wajib diisi.',
            'persyaratan.*.nama_berkas.max'      => 'Nama berkas maksimal 255 karakter.',
            'persyaratan.*.format_file.required' => 'Format file persyaratan wajib dipilih.',
            'persyaratan.*.format_file.in'       => 'Format file hanya boleh PDF, DOC, atau DOCX.',
            'persyaratan.*.wajib.required'       => 'Status persyaratan wajib dipilih.',
            'persyaratan.*.wajib.in'             => 'Status persyaratan tidak valid.',
        ];
    }

    private function attributes(string $jenis): array
    {
        return [
            'judul'               => $jenis === 'Magang' ? 'Nama program magang' : 'Judul lowongan',
            'nama_mentor'         => 'Nama mentor',
            'deskripsi'           => 'Deskripsi',
            'kualifikasi'         => 'Kualifikasi',
            'gaji_min'            => 'Gaji minimum',
            'gaji_max'            => 'Gaji maksimum',
            'silabus'             => 'Silabus',
            'foto_magang'         => 'Foto dokumentasi program',
            'luaran_project'      => 'Luaran / project program',
            'peserta_magang_teks' => 'Daftar peserta magang',
            'kuota'               => 'Kuota',
            'status'              => 'Status',
            'tgl_buka'            => 'Tanggal buka',
            'tgl_tutup'           => 'Tanggal tutup',
            'tgl_mulai'           => 'Tanggal mulai magang',
            'tgl_selesai'         => 'Tanggal selesai magang',

            'persyaratan'               => 'Persyaratan berkas',
            'persyaratan.*.nama_berkas' => 'Nama berkas',
            'persyaratan.*.format_file' => 'Format file',
            'persyaratan.*.wajib'       => 'Status persyaratan',
        ];
    }
}