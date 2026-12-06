<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilPerusahaan;
use App\Models\TimPerusahaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminKontenController extends Controller
{
    private function panelDariTipe(string $tipe, ?string $kategori = null): string
    {
        if ($tipe === 'hero' || $tipe === 'hero_foto' || $tipe === 'galeri_bawah') {
            return $kategori === 'beranda' || $tipe !== 'hero' ? 'beranda-header' : 'lobby';
        }

        return match ($tipe) {
            'profil'   => 'tentang-profil',
            'visi',
            'misi'     => 'tentang-visi-misi',
            'kegiatan' => 'tentang-kegiatan',
            'fakta'    => 'tentang-funfact',
            'tim'      => 'tentang-tim',
            default    => 'lobby',
        };
    }

    public function index(Request $request)
    {
        ProfilPerusahaan::pastikanHero();

        $heroBeranda = ProfilPerusahaan::tipe('hero')
            ->where('kategori', 'beranda')
            ->first();

        $heroFotoLima = ProfilPerusahaan::tipe('hero_foto')
            ->orderBy('urutan')
            ->orderBy('id_profil')
            ->take(5)
            ->get();

        $galeriBawah = ProfilPerusahaan::tipe('galeri_bawah')
            ->orderBy('urutan')
            ->orderBy('id_profil')
            ->get();

        $profil = ProfilPerusahaan::firstOrCreate(
            ['tipe' => 'profil'],
            ['aktif' => true, 'urutan' => 1]
        );

        $visi = ProfilPerusahaan::firstOrCreate(
            ['tipe' => 'visi'],
            ['aktif' => true, 'urutan' => 1]
        );

        $misi = ProfilPerusahaan::firstOrCreate(
            ['tipe' => 'misi'],
            ['aktif' => true, 'urutan' => 2]
        );

        $kegiatan = ProfilPerusahaan::tipe('kegiatan')
            ->orderBy('urutan')
            ->orderBy('id_profil')
            ->get();

        $fakta = ProfilPerusahaan::tipe('fakta')
            ->orderBy('urutan')
            ->orderBy('id_profil')
            ->get();

        $tim = ProfilPerusahaan::tipe('tim')
            ->orderBy('urutan')
            ->orderBy('id_profil')
            ->get();

        return view('admin.konten.index', [
            'halaman'      => ProfilPerusahaan::navigasi(),
            'heroBeranda'  => $heroBeranda,
            'heroFotoLima' => $heroFotoLima,
            'galeriBawah'  => $galeriBawah,
            'profil'       => $profil,
            'visi'         => $visi,
            'misi'         => $misi,
            'kegiatan'     => $kegiatan,
            'fakta'        => $fakta,
            'tim'          => $tim,
            'bagianAktif'  => $request->query('bagian', 'lobby'),
        ]);
    }

    public function daftar(string $tipe)
    {
        $cfg = $this->cfg($tipe);

        if ($cfg['mode'] === 'tetap') {
            $row = ProfilPerusahaan::tipe('hero')->where('kategori', 'galeri')->first()
                ?? ProfilPerusahaan::tipe('hero')->firstOrFail();

            return redirect()->route('admin.konten.edit', ['hero', $row->getKey()]);
        }

        if ($cfg['mode'] === 'tunggal') {
            $row = ProfilPerusahaan::firstOrCreate(['tipe' => $tipe], ['aktif' => true]);

            return redirect()->route('admin.konten.edit', [$tipe, $row->getKey()]);
        }

        return redirect()->route('admin.konten.index', [
            'bagian' => $this->panelDariTipe($tipe),
        ]);
    }

    public function create(string $tipe)
    {
        $cfg = $this->cfg($tipe);
        abort_unless($cfg['mode'] === 'daftar', 404);

        return view('admin.konten.form', $this->konteks($tipe, $cfg) + [
            'row'        => null,
            'urutanBaru' => (int) ProfilPerusahaan::tipe($tipe)->max('urutan') + 1,
        ]);
    }

    public function store(Request $request, string $tipe): RedirectResponse
    {
        $cfg = $this->cfg($tipe);
        abort_unless($cfg['mode'] === 'daftar', 404);

        $row = $this->simpan($request, $cfg, $tipe, null);
        if ($tipe === 'tim') {
    $this->sinkronkanTimPerusahaan($row);
}
        $panel = $request->input('_panel') ?: $this->panelDariTipe($tipe, $row->kategori);

        return redirect()->route('admin.konten.index', ['bagian' => $panel])
            ->with('success', $cfg['nama'] . ' berhasil ditambahkan.');
    }

    public function edit(string $tipe, int $id)
    {
        $cfg = $this->cfg($tipe);
        $row = $this->baris($tipe, $id);

        return view('admin.konten.form', $this->konteks($tipe, $cfg, $tipe === 'hero' ? $row->kategori : null) + [
            'row'        => $row,
            'urutanBaru' => null,
        ]);
    }

    public function update(Request $request, string $tipe, int $id): RedirectResponse
    {
        $cfg = $this->cfg($tipe);
        $row = $this->baris($tipe, $id);
        $panel = $request->input('_panel') ?: $this->panelDariTipe($tipe, $row->kategori);

        if ($tipe === 'hero' && $request->filled('hapus_foto_bawah_id')) {
            $itemHapus = ProfilPerusahaan::tipe('galeri_bawah')
                ->where('id_profil', $request->integer('hapus_foto_bawah_id'))
                ->first();

            if ($itemHapus) {
                $this->hapusFile($itemHapus->foto);
                $itemHapus->delete();
            }

            return redirect()->route('admin.konten.index', ['bagian' => $panel])
                ->with('success', 'Foto bagian bawah berhasil dihapus.');
        }

        $this->simpan($request, $cfg, $tipe, $row);

        if ($tipe === 'tim') {
    $this->sinkronkanTimPerusahaan($row);
}

        if ($tipe === 'hero') {
            $request->validate([
                'hero_foto'         => ['nullable', 'array'],
                'hero_foto.*'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
                'hero_foto_judul'   => ['nullable', 'array'],
                'hero_foto_judul.*' => ['nullable', 'string', 'max:255'],
                'foto_pengertian'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
                'foto_bawah'        => ['nullable', 'array'],
                'foto_bawah.*'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
                'foto_bawah_judul'  => ['nullable', 'string', 'max:255'],
            ], $this->pesan());

            $existingHero = ProfilPerusahaan::tipe('hero_foto')
                ->orderBy('urutan')
                ->orderBy('id_profil')
                ->get()
                ->values();

            for ($i = 1; $i <= 5; $i++) {
                $slot = $existingHero->get($i - 1) ?? new ProfilPerusahaan([
                    'tipe'     => 'hero_foto',
                    'kategori' => 'beranda',
                ]);

                $slot->tipe = 'hero_foto';
                $slot->kategori = $slot->kategori ?: 'beranda';
                $slot->urutan = $i;
                $slot->aktif = true;

                $judulInput = $request->input("hero_foto_judul.$i");
                if (filled($judulInput)) {
                    $slot->judul = trim((string) $judulInput);
                } elseif (blank($slot->judul)) {
                    $slot->judul = 'Foto Hero ' . $i;
                }

                if ($request->hasFile("hero_foto.$i")) {
                    $this->hapusFile($slot->foto);
                    $slot->foto = $request->file("hero_foto.$i")->store('profil/hero', 'public');
                }

                if ($slot->exists || filled($slot->foto) || filled($judulInput)) {
                    $slot->save();
                }
            }

            if ($request->hasFile('foto_pengertian')) {
                $profilRow = ProfilPerusahaan::firstOrCreate(
                    ['tipe' => 'profil'],
                    ['aktif' => true, 'urutan' => 1]
                );
                $this->hapusFile($profilRow->foto);
                $profilRow->foto = $request->file('foto_pengertian')->store('profil/pengertian', 'public');
                $profilRow->aktif = true;
                $profilRow->save();
            }

            if ($request->hasFile('foto_bawah')) {
                $urutanBawah = (int) ProfilPerusahaan::tipe('galeri_bawah')->max('urutan');
                $filesBawah = $request->file('foto_bawah');

                foreach ($filesBawah as $idx => $fileBawah) {
                    if (! $fileBawah || ! $fileBawah->isValid()) {
                        continue;
                    }
                    $urutanBawah++;
                    $judulDasar = trim((string) $request->input('foto_bawah_judul'));
                    $judulBawah = $judulDasar !== ''
                        ? ($judulDasar . (count($filesBawah) > 1 ? ' #' . ($idx + 1) : ''))
                        : 'Galeri Bawah ' . $urutanBawah;

                    ProfilPerusahaan::create([
                        'tipe'     => 'galeri_bawah',
                        'kategori' => 'beranda',
                        'judul'    => $judulBawah,
                        'foto'     => $fileBawah->store('profil/galeri-bawah', 'public'),
                        'urutan'   => $urutanBawah,
                        'aktif'    => true,
                    ]);
                }
            }
        }

        return redirect()->route('admin.konten.index', ['bagian' => $panel])
            ->with('success', 'Perubahan ' . Str::lower($cfg['nama']) . ' berhasil disimpan.');
    }

    public function destroy(string $tipe, int $id): RedirectResponse
    {
        $cfg = $this->cfg($tipe);
        abort_unless($cfg['mode'] === 'daftar', 404);

        $row = $this->baris($tipe, $id);
        $panel = $this->panelDariTipe($tipe, $row->kategori);

        if ($tipe === 'tim') {
    TimPerusahaan::where('id_profil', $row->id_profil)->delete();
}

        $this->hapusFile($row->foto);
        $row->delete();

        return redirect()->route('admin.konten.index', ['bagian' => $panel])
            ->with('success', 'Data berhasil dihapus.');
    }

    public function logo(Request $request): RedirectResponse
    {
        $request->validate([
            'logo' => ['required', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
        ], [
            'logo.required' => 'Pilih file logo terlebih dahulu.',
            'logo.max'      => 'Ukuran logo maksimal 2 MB.',
        ]);

        $row = ProfilPerusahaan::firstOrNew(['tipe' => 'logo']);
        $lama = $row->foto;

        $row->foto = $request->file('logo')->store('identitas', 'public');
        $row->aktif = true;
        $row->save();

        if (filled($lama)) {
            $this->hapusFile($lama);
        }

        return redirect()->route('admin.konten.index')
            ->with('success', 'Logo website berhasil diperbarui.');
    }

    public function hapusLogo(): RedirectResponse
    {
        $row = ProfilPerusahaan::where('tipe', 'logo')->first();

        if ($row) {
            $this->hapusFile($row->foto);
            $row->delete();
        }

        return redirect()->route('admin.konten.index')
            ->with('success', 'Logo tambahan dihapus. Logo bawaan kembali digunakan.');
    }

    private function cfg(string $tipe): array
    {
        return ProfilPerusahaan::TIPE[$tipe] ?? abort(404);
    }

    private function baris(string $tipe, int $id): ProfilPerusahaan
    {
        return ProfilPerusahaan::tipe($tipe)->where('id_profil', $id)->firstOrFail();
    }

    private function konteks(string $tipe, array $cfg, ?string $halamanKini = null): array
    {
        $halamanKini ??= $cfg['halaman'];
        $h = ProfilPerusahaan::HALAMAN[$halamanKini] ?? abort(404);

        return [
            'tipe'        => $tipe,
            'cfg'         => $cfg,
            'halamanKini' => $halamanKini,
            'halaman'     => $h,
            'urlSitus'    => route($h['route']) . (! empty($cfg['anchor']) ? '#' . $cfg['anchor'] : ''),
        ];
    }

    private function simpan(Request $request, array $cfg, string $tipe, ?ProfilPerusahaan $row): ProfilPerusahaan
    {
        $data = $request->validate($this->aturan($cfg), $this->pesan(), $this->namaAtribut($cfg));

        $row ??= new ProfilPerusahaan(['tipe' => $tipe]);

        foreach ($cfg['field'] as $kolom => $f) {
            if ($f['tipe'] === 'foto') {
                continue;
            }
            if ($f['tipe'] === 'centang') {
                $row->{$kolom} = $request->boolean($kolom);
                continue;
            }
            $nilai = $data[$kolom] ?? null;
            $row->{$kolom} = ($nilai === null || trim((string) $nilai) === '') ? null : trim((string) $nilai);
        }

        if ($cfg['mode'] === 'daftar') {
            $row->urutan = (int) ($data['urutan'] ?? 0);
            $row->aktif  = $request->boolean('aktif');
        }

        if (isset($cfg['field']['foto'])) {
            if ($request->hasFile('foto')) {
                $this->hapusFile($row->foto);
                $row->foto = $request->file('foto')->store('profil', 'public');
            } elseif ($request->boolean('hapus_foto')) {
                $this->hapusFile($row->foto);
                $row->foto = null;
            }
        }

        $row->save();

        if ($tipe === 'cabang' && $row->is_utama) {
            ProfilPerusahaan::tipe('cabang')->where('id_profil', '!=', $row->getKey())->update(['is_utama' => false]);
        }

        return $row;
    }

    private function hapusFile(?string $path): void
    {
        if (filled($path) && ! Str::startsWith($path, ['http://', 'https://'])) {
            Storage::disk('public')->delete($path);
        }
    }

    private function aturan(array $cfg): array
    {
        $aturan = [];

        foreach ($cfg['field'] as $kolom => $f) {
            $aturan[$kolom] = match ($f['tipe']) {
                'foto'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
                'centang' => 'nullable|boolean',
                default   => $f['aturan'] ?? 'nullable|string|max:255',
            };
        }

        if ($cfg['mode'] === 'daftar') {
            $aturan['urutan'] = 'nullable|integer|min:0|max:9999';
            $aturan['aktif']  = 'nullable|boolean';
        }
        $aturan['hapus_foto'] = 'nullable|boolean';

        return $aturan;
    }

    private function namaAtribut(array $cfg): array
    {
        return collect($cfg['field'])->map(fn ($f) => $f['label'])->all()
            + ['urutan' => 'Urutan', 'aktif' => 'Status tayang'];
    }

    private function pesan(): array
    {
        return [
            'required'    => ':attribute wajib diisi.',
            'string'      => ':attribute harus berupa teks.',
            'max.string'  => ':attribute maksimal :max karakter.',
            'max.file'    => 'Ukuran :attribute maksimal :max KB.',
            'image'       => ':attribute harus berupa gambar.',
            'mimes'       => ':attribute harus berformat jpg, png, atau webp.',
            'uploaded'    => ':attribute gagal diunggah. Coba file yang lebih kecil.',
            'url'         => 'Format :attribute tidak valid, awali dengan https://',
            'integer'     => ':attribute harus berupa angka.',
            'digits'      => ':attribute harus :digits digit (contoh: 2015).',
            'min.numeric' => ':attribute minimal :min.',
            'max.numeric' => ':attribute maksimal :max.',
            'boolean'     => ':attribute tidak valid.',
        ];
    }

    private function sinkronkanTimPerusahaan(ProfilPerusahaan $row): void
{
    if ($row->tipe !== 'tim') {
        return;
    }

    TimPerusahaan::updateOrCreate(
        ['id_profil' => $row->id_profil],
        [
            'nama'        => $row->judul,
            'jabatan'     => $row->label,
            'divisi'      => $row->kategori ?: 'Manajemen',
            'foto'        => $row->foto,
            'bio'         => $row->deskripsi,
            'linkedin_url'=> $row->tautan,
            'urutan'      => $row->urutan,
            'aktif'       => $row->aktif,
        ]
    );
}
}