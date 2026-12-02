@php
  $has = fn ($name) => \Illuminate\Support\Facades\Route::has($name);

  $backUrl   = $has('admin.pelamar.index') ? route('admin.pelamar.index') : '#';
  $statusUrl = route('admin.pelamar.status', $lamaran->id_lamaran);
  $jadwalUrl = route('admin.pelamar.jadwal', $lamaran->id_lamaran);

  $user     = $lamaran->pelamar;
  $nama     = $user?->name ?? '-';
  $isMagang = ! empty($lamaran->id_program);
  $jenis    = $isMagang ? 'Magang' : 'Kerja';
  $posisi   = $isMagang
      ? ($lamaran->program?->nama_program ?? '-')
      : ($lamaran->lowongan?->judul ?? '-');

  $status = $lamaran->status_lamaran;

  $fmt = fn ($d) => $d ? \Carbon\Carbon::parse($d)->translatedFormat('d F Y') : '-';
  $isi = fn ($v) => filled($v) ? $v : '-';
  $link = fn ($u) => filled($u) ? (preg_match('~^https?://~i', $u) ? $u : 'https://' . $u) : null;

  $statusClass = fn ($st) => match ($st) {
    'diproses' => ['bg-sky-50 text-sky-600', 'bg-sky-500'],
    'diterima' => ['bg-emerald-50 text-emerald-600', 'bg-emerald-500'],
    'ditolak'  => ['bg-rose-50 text-rose-500', 'bg-rose-500'],
    default    => ['bg-amber-50 text-amber-600', 'bg-amber-500'],
  };
  $sc = $statusClass($status);

  $verifClass = fn ($st) => match (strtolower((string) $st)) {
    'valid', 'diterima', 'terverifikasi', 'disetujui' => 'bg-emerald-50 text-emerald-600',
    'ditolak', 'tidak valid'                          => 'bg-rose-50 text-rose-500',
    default                                           => 'bg-amber-50 text-amber-600',
  };

  // Nilai awal form jadwal (kalau validasi gagal pakai input lama)
  $jTgl    = old('tgl_interview', $jadwal?->tgl_interview ? \Carbon\Carbon::parse($jadwal->tgl_interview)->format('Y-m-d') : '');
  $jJam    = old('jam_mulai', $jadwal?->jam_mulai ? substr($jadwal->jam_mulai, 0, 5) : '');
  $jLokasi = old('lokasi_atau_link', $jadwal?->lokasi_atau_link ?? '');
  $jCatat  = old('catatan', $jadwal?->catatan ?? '');

  $inisial = mb_strtoupper(mb_substr($nama, 0, 1));
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Detail Pelamar - Galeri Magang</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Caveat:wght@500;600&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: {
      fontFamily: { sans: ['Inter','system-ui','sans-serif'] },
      colors: { paper:'#faf9fc', lime:'#e9f56b', brand:'#34d3b0', ewforange:'#f97316' } } } };
  </script>
  <style>
    [x-cloak] { display: none !important; }
    .scroll-rv { opacity: 0; transform: translateY(40px); }
    .field { width: 100%; border-radius: 0.75rem; border: 1px solid rgba(0,0,0,.1); background: #fff; padding: .6rem .9rem; font-size: .8rem; outline: none; transition: all .2s; }
    .field:focus { border-color: #f97316; box-shadow: 0 0 0 3px rgba(249,115,22,.15); }
  </style>
</head>

<body class="bg-paper text-zinc-900 font-sans antialiased overflow-x-hidden">

  <div class="flex min-h-screen flex-col lg:flex-row">

    @include('partials.sidebar')

    <main class="min-w-0 w-full flex-1 px-4 sm:px-6 md:px-8 lg:px-10 pt-20 sm:pt-24 lg:pt-10 pb-20 sm:pb-24 space-y-6 sm:space-y-8">

      <div class="w-full max-w-6xl mx-auto space-y-6 sm:space-y-8 min-w-0">

        <!-- HEADER HALAMAN -->
        <div class="scroll-rv min-w-0">
          <a href="{{ $backUrl }}"
             class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-zinc-400 hover:text-ewforange transition mb-3">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Daftar Pelamar
          </a>

          <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
            <div class="min-w-0">
              <span class="text-[10px] tracking-[.2em] font-bold text-ewforange bg-orange-50 px-3 py-1 rounded-full uppercase">DETAIL PELAMAR</span>
              <h1 class="text-xl sm:text-2xl md:text-3xl font-semibold tracking-tight mt-2 break-words">{{ $nama }}</h1>
              <p class="text-xs text-zinc-500 mt-1.5 break-words">
                Melamar sebagai <span class="font-semibold text-zinc-700">{{ $posisi }}</span>
              </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <span class="px-2.5 py-1 rounded-md font-semibold text-[10px] {{ $isMagang ? 'bg-orange-50 text-ewforange' : 'bg-zinc-100 text-zinc-800' }}">{{ $jenis }}</span>
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-semibold text-[11px] capitalize {{ $sc[0] }}">
                <i class="w-1.5 h-1.5 rounded-full {{ $sc[1] }}"></i>
                {{ $status }}
              </span>
            </div>
          </div>
        </div>

        @if(session('success'))
          <div class="scroll-rv rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-700 text-xs font-medium px-5 py-3">
            {{ session('success') }}
          </div>
        @endif

        @if(session('error'))
    <div class="scroll-rv rounded-2xl bg-rose-50 border border-rose-100 text-rose-700 text-xs font-medium px-5 py-3">
        {{ session('error') }}
    </div>
@endif  

        @if($errors->any())
          <div class="rounded-2xl bg-rose-50 border border-rose-100 text-rose-600 text-xs px-5 py-3 space-y-0.5">
            @foreach($errors->all() as $err)
              <p>• {{ $err }}</p>
            @endforeach
          </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8 items-start">

          <!-- ================= KOLOM KIRI ================= -->
          <div class="lg:col-span-2 space-y-6 sm:space-y-8 min-w-0">

            <!-- RINGKASAN LAMARAN -->
            <section class="scroll-rv bg-white rounded-2xl sm:rounded-3xl border border-black/5 p-4 sm:p-6 md:p-8 shadow-sm space-y-4">
              <h3 class="text-sm font-bold tracking-wide text-zinc-900 uppercase pb-3 border-b border-black/5">Ringkasan Lamaran</h3>

              <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-xs">
                <div>
                  <dt class="text-[11px] font-semibold text-zinc-400">Posisi / Program</dt>
                  <dd class="mt-1 font-semibold text-zinc-900 break-words">{{ $posisi }}</dd>
                </div>
                <div>
                  <dt class="text-[11px] font-semibold text-zinc-400">Tanggal Pengajuan</dt>
                  <dd class="mt-1 font-semibold text-zinc-900">{{ $fmt($lamaran->tgl_pengajuan) }}</dd>
                </div>

                @if($isMagang)
                  <div>
                    <dt class="text-[11px] font-semibold text-zinc-400">Periode Magang yang Diajukan</dt>
                    <dd class="mt-1 font-semibold text-zinc-900">
                      {{ $fmt($lamaran->tgl_mulai_magang) }} s/d {{ $fmt($lamaran->tgl_selesai_magang) }}
                    </dd>
                  </div>
                  <div>
                    <dt class="text-[11px] font-semibold text-zinc-400">Durasi</dt>
                    <dd class="mt-1 font-semibold text-zinc-900">{{ $lamaran->durasi_hari ? $lamaran->durasi_hari . ' Hari' : '-' }}</dd>
                  </div>
                @endif

                @if(in_array($status, ['diterima', 'ditolak'], true))
                  <div>
                    <dt class="text-[11px] font-semibold text-zinc-400">Tanggal Keputusan</dt>
                    <dd class="mt-1 font-semibold text-zinc-900">{{ $fmt($lamaran->tgl_keputusan) }}</dd>
                  </div>
                  <div>
                    <dt class="text-[11px] font-semibold text-zinc-400">Catatan Seleksi</dt>
                    <dd class="mt-1 text-zinc-700 whitespace-pre-line break-words">{{ $isi($lamaran->catatan_seleksi) }}</dd>
                  </div>
                @endif
              </dl>
            </section>

            <!-- DATA PELAMAR -->
            <section class="scroll-rv bg-white rounded-2xl sm:rounded-3xl border border-black/5 p-4 sm:p-6 md:p-8 shadow-sm space-y-5">
              <h3 class="text-sm font-bold tracking-wide text-zinc-900 uppercase pb-3 border-b border-black/5">Data Pelamar</h3>

              <div class="flex items-center gap-4">
                <div class="relative w-16 h-16 rounded-full bg-orange-500 text-white text-xl font-bold flex items-center justify-center shrink-0 overflow-hidden shadow-md">
                  <span>{{ $inisial }}</span>
                  @if($profil && filled($profil->foto))
                    <img src="{{ asset('storage/' . $profil->foto) }}" alt="Foto {{ $nama }}"
                         class="absolute inset-0 w-full h-full object-cover"
                         onerror="this.remove()">
                  @endif
                </div>
                <div class="min-w-0">
                  <p class="text-sm font-bold text-zinc-900 break-words">{{ $nama }}</p>
                  <p class="text-xs text-zinc-400 break-words">{{ $isi($user?->email) }}</p>
                </div>
              </div>

              <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-xs">
                <div>
                  <dt class="text-[11px] font-semibold text-zinc-400">No. Telepon</dt>
                  <dd class="mt-1 font-semibold text-zinc-900">{{ $isi($user?->no_telepon) }}</dd>
                </div>
                <div>
                  <dt class="text-[11px] font-semibold text-zinc-400">Jenis Kelamin</dt>
                  <dd class="mt-1 font-semibold text-zinc-900">{{ $isi($profil?->jenis_kelamin) }}</dd>
                </div>
                <div>
                  <dt class="text-[11px] font-semibold text-zinc-400">Tempat, Tanggal Lahir</dt>
                  <dd class="mt-1 font-semibold text-zinc-900">
                    {{ $isi($profil?->tempat_lahir) }}, {{ $fmt($profil?->tgl_lahir) }}
                  </dd>
                </div>
                <div>
                  <dt class="text-[11px] font-semibold text-zinc-400">Kota</dt>
                  <dd class="mt-1 font-semibold text-zinc-900">{{ $isi($profil?->kota) }}</dd>
                </div>
                <div class="sm:col-span-2">
                  <dt class="text-[11px] font-semibold text-zinc-400">Alamat</dt>
                  <dd class="mt-1 font-semibold text-zinc-900 whitespace-pre-line break-words">{{ $isi($profil?->alamat) }}</dd>
                </div>
                <div>
                  <dt class="text-[11px] font-semibold text-zinc-400">LinkedIn</dt>
                  <dd class="mt-1 font-semibold break-all">
                    @if($link($profil?->linkedin_url))
                      <a href="{{ $link($profil->linkedin_url) }}" target="_blank" rel="noopener" class="text-ewforange hover:underline">{{ $profil->linkedin_url }}</a>
                    @else
                      <span class="text-zinc-900">-</span>
                    @endif
                  </dd>
                </div>
                <div>
                  <dt class="text-[11px] font-semibold text-zinc-400">Portofolio</dt>
                  <dd class="mt-1 font-semibold break-all">
                    @if($link($profil?->portofolio_url))
                      <a href="{{ $link($profil->portofolio_url) }}" target="_blank" rel="noopener" class="text-ewforange hover:underline">{{ $profil->portofolio_url }}</a>
                    @else
                      <span class="text-zinc-900">-</span>
                    @endif
                  </dd>
                </div>
              </dl>

              @if(! $profil)
                <p class="text-[11px] text-zinc-400">Pelamar ini belum melengkapi profilnya.</p>
              @endif
            </section>

{{-- ANGGOTA TIM PELAMAR --}}
@if($anggotaTim->where('is_ketua', false)->isNotEmpty())
    <section class="scroll-rv bg-white rounded-2xl sm:rounded-3xl border border-black/5 p-4 sm:p-6 md:p-8 shadow-sm space-y-5">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-3 border-b border-black/5">
            <div>
                <h3 class="text-sm font-bold tracking-wide text-zinc-900 uppercase">
                    Anggota Tim Pelamar
                </h3>
                <p class="text-[11px] text-zinc-400 mt-1">
                    Informasi ketua dan anggota yang mendaftar secara berkelompok.
                </p>
            </div>

            <span class="self-start px-3 py-1 rounded-full bg-orange-50 text-ewforange text-[10px] font-bold">
                {{ $anggotaTim->count() }} Orang
            </span>
        </div>

        <div class="space-y-3">
            @foreach($anggotaTim as $anggota)
                <div class="rounded-2xl bg-paper border border-black/5 p-4 space-y-3">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <p class="text-sm font-bold text-zinc-900 break-words">
                                {{ $anggota->nama ?? '-' }}
                            </p>
                            <p class="text-[11px] text-zinc-400">
                                {{ $anggota->email ?? '-' }}
                            </p>
                        </div>

                        @if($anggota->is_ketua)
                            <span class="self-start px-2.5 py-1 rounded-full bg-orange-50 text-ewforange text-[10px] font-bold">
                                Ketua Tim
                            </span>
                        @else
                            <span class="self-start px-2.5 py-1 rounded-full bg-zinc-100 text-zinc-600 text-[10px] font-semibold">
                                Anggota Tim
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-xs">

                        <div>
                            <p class="text-[11px] font-semibold text-zinc-400">No. Telepon</p>
                            <p class="mt-1 font-semibold text-zinc-800 break-words">
                                {{ $anggota->no_telepon ?: '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-semibold text-zinc-400">NPM</p>
                            <p class="mt-1 font-semibold text-zinc-800 break-words">
                                {{ $anggota->npm ?: '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-semibold text-zinc-400">Institusi</p>
                            <p class="mt-1 font-semibold text-zinc-800 break-words">
                                {{ $anggota->institusi ?: '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-semibold text-zinc-400">Fakultas</p>
                            <p class="mt-1 font-semibold text-zinc-800 break-words">
                                {{ $anggota->fakultas ?: '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-semibold text-zinc-400">Program Studi</p>
                            <p class="mt-1 font-semibold text-zinc-800 break-words">
                                {{ $anggota->program_studi ?: '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-semibold text-zinc-400">Jenjang</p>
                            <p class="mt-1 font-semibold text-zinc-800 break-words">
                                {{ $anggota->jenjang ?: '-' }}
                            </p>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif


            <!-- RIWAYAT PENDIDIKAN (CV) -->
            <section class="scroll-rv bg-white rounded-2xl sm:rounded-3xl border border-black/5 p-4 sm:p-6 md:p-8 shadow-sm space-y-4">
              <h3 class="text-sm font-bold tracking-wide text-zinc-900 uppercase pb-3 border-b border-black/5">Riwayat Pendidikan (CV)</h3>

              @forelse($akademik as $a)
                <div class="rounded-2xl bg-paper border border-black/5 p-4 text-xs">
                  <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-1">
                    <p class="font-bold text-zinc-900 break-words">{{ $a->institusi }}</p>
                    <span class="text-[11px] text-zinc-400 shrink-0">
                      {{ $a->tahun_masuk ?? '?' }} – {{ $a->tahun_lulus ?? 'sekarang' }}
                    </span>
                  </div>
                  <p class="text-zinc-600 mt-0.5">
                    {{ $a->jenjang }}@if(filled($a->jurusan)) · {{ $a->jurusan }}@endif
                    @if(filled($a->ipk)) · IPK / Nilai {{ number_format((float) $a->ipk, 2) }}@endif
                  </p>
                  @if(filled($a->deskripsi))
                    <p class="text-zinc-500 mt-2 whitespace-pre-line break-words">{{ $a->deskripsi }}</p>
                  @endif
                </div>
              @empty
                <p class="text-xs text-zinc-400">Pelamar belum mengisi riwayat pendidikan di CV.</p>
              @endforelse
            </section>

            {{-- CV PROFIL PELAMAR --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div class="flex items-start gap-3">
            <div class="w-11 h-11 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-6 h-6"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M7 3.75h7l5 5v11.5A1.75 1.75 0 0 1 17.25 22h-10.5A1.75 1.75 0 0 1 5 20.25V5.5A1.75 1.75 0 0 1 6.75 3.75Z" />
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M14 4v5h5M8 14h8M8 17h8" />
                </svg>
            </div>

            <div>
                <h3 class="font-bold text-gray-800 text-sm sm:text-base">
                    Curriculum Vitae
                </h3>

                <p class="text-xs text-gray-500 mt-1">
                    CV yang dibuat oleh pelamar melalui halaman profil.
                </p>

                @if($cv)
                    <span class="inline-flex items-center gap-1.5 mt-2 text-[11px] font-semibold text-emerald-600">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        CV tersedia
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 mt-2 text-[11px] font-semibold text-amber-600">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        CV belum tersedia
                    </span>
                @endif
            </div>
        </div>

        @if($cv)
            <a href="{{ route('admin.pelamar.cv', $lamaran->id_lamaran) }}"
                target="_blank"
                rel="noopener"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold transition shadow-sm shrink-0">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-4 h-4"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7Z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>

                Lihat CV
            </a>
        @else
            <span class="text-xs text-gray-400 font-medium">
                Belum ada CV
            </span>
        @endif

    </div>
</div>

            

{{-- BERKAS LAMARAN --}}
<section class="scroll-rv bg-white rounded-2xl sm:rounded-3xl border border-black/5 p-4 sm:p-6 md:p-8 shadow-sm space-y-4">

    <div class="pb-3 border-b border-black/5">
        <h3 class="text-sm font-bold tracking-wide text-zinc-900 uppercase">
            Berkas Lamaran
        </h3>
        <p class="text-[11px] text-zinc-400 mt-1">
            Dokumen persyaratan yang diunggah oleh pelamar.
        </p>
    </div>

    @forelse($berkasLamaran as $b)

        <div class="rounded-xl bg-paper border border-black/5 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

            <div class="flex items-center gap-3.5 min-w-0">

                <div class="w-10 h-10 rounded-xl bg-orange-50 text-ewforange flex items-center justify-center text-base shrink-0">
                    📄
                </div>

                <div class="min-w-0">
                    <p class="text-xs font-bold text-zinc-900 break-words">
                        {{ $b->persyaratan?->nama_berkas ?? 'Dokumen Lamaran' }}
                    </p>

                    <p class="text-[11px] text-green-600 font-semibold truncate"
                       title="{{ $b->nama_file }}">
                        ✔ {{ $b->nama_file }}
                    </p>
                </div>

            </div>

            <div class="flex items-center gap-2 shrink-0 flex-wrap">

                {{-- TOMBOL LIHAT DOKUMEN --}}
                @if(filled($b->path_file) && \Illuminate\Support\Facades\Storage::disk('public')->exists($b->path_file))

                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($b->path_file) }}"
                       target="_blank"
                       rel="noopener"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-orange-50 text-ewforange hover:bg-orange-100 text-[10px] font-bold transition">

                        <svg class="w-3.5 h-3.5"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                        </svg>

                        Lihat Dokumen
                    </a>

                @else

                    <span class="text-[10px] text-rose-500 font-semibold">
                        File tidak ditemukan
                    </span>

                @endif

                {{-- STATUS VERIFIKASI --}}
                <span class="px-2.5 py-1 rounded-full font-semibold text-[10px] capitalize {{ $verifClass($b->status_verifikasi ?? 'menunggu') }}">
                    {{ $b->status_verifikasi ?? 'menunggu' }}
                </span>

                {{-- STATUS INTEGRITAS SHA-256 --}}
                @php
                    $integritas = $hasilIntegritas[$b->id_berkas] ?? 'gagal_diperiksa';
                @endphp

                <span class="px-2.5 py-1 rounded-full font-semibold text-[10px]
                    {{ $integritas === 'sesuai'
                        ? 'bg-emerald-50 text-emerald-600'
                        : ($integritas === 'tidak sesuai' || $integritas === 'file_tidak_ditemukan'
                            ? 'bg-rose-50 text-rose-500'
                            : 'bg-amber-50 text-amber-600') }}">

                    {{ match($integritas) {
                        'sesuai' => '✓ Integritas cocok',
                        'tidak sesuai' => '⚠ Hash tidak cocok',
                        'hash_tidak_tersedia' => 'Hash belum tersedia',
                        'file_tidak_ditemukan' => 'File tidak ditemukan',
                        'gagal_diperiksa' => 'Gagal diperiksa',
                        default => 'Gagal diperiksa'
                    } }}

                </span>

            </div>

        </div>

    @empty

        <div class="rounded-xl bg-paper border border-dashed border-zinc-200 p-4">
            <p class="text-[11px] text-zinc-400">
                Belum ada berkas yang diunggah oleh pelamar.
            </p>
        </div>

    @endforelse

    {{-- JUMLAH BERKAS --}}
    @if($berkasLamaran->isNotEmpty())
        <div class="pt-3 border-t border-black/5 flex justify-between items-center">
            <span class="text-[11px] text-zinc-400">
                Total berkas yang diunggah
            </span>

            <span class="text-xs font-bold text-zinc-700">
                {{ $berkasLamaran->count() }} Dokumen
            </span>
        </div>
    @endif

</section>

          </div>

          <!-- ================= KOLOM KANAN ================= -->
          <div class="space-y-6 sm:space-y-8 min-w-0">

            <!-- STATUS LAMARAN -->
            <section class="scroll-rv bg-white rounded-2xl sm:rounded-3xl border border-black/5 p-4 sm:p-6 shadow-sm space-y-4">
              <h3 class="text-sm font-bold tracking-wide text-zinc-900 uppercase pb-3 border-b border-black/5">Status Penerimaan</h3>

              <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-zinc-400">Status saat ini</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-semibold text-[11px] capitalize {{ $sc[0] }}">
                  <i class="w-1.5 h-1.5 rounded-full {{ $sc[1] }}"></i>
                  {{ $status }}
                </span>
              </div>

              <form method="POST" action="{{ $statusUrl }}" class="space-y-3">
                @csrf
                @method('PATCH')

                @if(in_array($status, ['diajukan', 'diproses'], true))
                  <div>
                    <label for="catatan" class="block text-[11px] font-semibold text-zinc-500 mb-1.5">
                      Catatan seleksi <span class="font-normal text-zinc-400">(opsional, tersimpan saat menerima atau menolak)</span>
                    </label>
                    <textarea id="catatan" name="catatan" rows="3" maxlength="1000"
                              placeholder="Contoh: Profil sesuai kebutuhan tim..."
                              class="field resize-none">{{ old('catatan', $lamaran->catatan_seleksi) }}</textarea>
                  </div>

                  <div class="space-y-2">
                    @if($status === 'diajukan')
                      <button type="submit" name="status" value="diproses"
                              onclick="return confirm('Tandai lamaran ini sebagai Diproses?')"
                              class="w-full px-5 py-2.5 rounded-full bg-sky-50 hover:bg-sky-100 text-sky-600 text-xs font-bold transition">
                        Proses Lamaran
                      </button>
                    @endif

                    <button type="submit" name="status" value="diterima"
                            onclick="return confirm('Terima lamaran {{ addslashes($nama) }}?')"
                            class="w-full px-5 py-2.5 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold shadow-lg shadow-emerald-500/20 transition">
                      Terima
                    </button>

                    <button type="submit" name="status" value="ditolak"
                            onclick="return confirm('Tolak lamaran {{ addslashes($nama) }}?')"
                            class="w-full px-5 py-2.5 rounded-full bg-rose-50 hover:bg-rose-100 text-rose-500 text-xs font-bold transition">
                      Tolak
                    </button>
                  </div>
                @else
                  <p class="text-xs text-zinc-500">
                    Keputusan sudah diambil pada <span class="font-semibold text-zinc-700">{{ $fmt($lamaran->tgl_keputusan) }}</span>.
                    Kalau perlu ditinjau ulang, kembalikan status ke Diproses.
                  </p>

                  <button type="submit" name="status" value="diproses"
                          onclick="return confirm('Batalkan keputusan dan kembalikan ke Diproses?')"
                          class="w-full px-5 py-2.5 rounded-full bg-zinc-100 hover:bg-zinc-200 text-zinc-700 text-xs font-bold transition">
                    Ubah Keputusan
                  </button>
                @endif
              </form>
            </section>


{{-- LETTER OF ACCEPTANCE MAGANG --}}
@if($isMagang && $status === 'diterima')
    <section class="scroll-rv bg-white rounded-2xl sm:rounded-3xl border border-black/5 p-4 sm:p-6 shadow-sm space-y-4">

        <h3 class="text-sm font-bold tracking-wide text-zinc-900 uppercase pb-3 border-b border-black/5">
            Letter of Acceptance
        </h3>

        @if($lamaran->surat && $lamaran->surat->status_penerbitan === 'terbit')
            <div class="rounded-2xl bg-emerald-50 border border-emerald-100 p-4 space-y-2">
                <p class="text-xs font-bold text-emerald-700">
                    ✓ LOA Sudah Diterbitkan
                </p>

                <p class="text-[11px] text-emerald-600">
                    Nomor: {{ $lamaran->surat->nomor_surat }}
                </p>

                <p class="text-[11px] text-emerald-600">
                    Tanggal terbit:
                    {{ $fmt($lamaran->surat->tgl_terbit) }}
                </p>

                @if(filled($lamaran->surat->file_surat) &&
                    \Illuminate\Support\Facades\Storage::disk('public')->exists($lamaran->surat->file_surat))

                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($lamaran->surat->file_surat) }}"
                       target="_blank"
                       rel="noopener"
                       class="inline-flex w-full justify-center items-center gap-2 px-4 py-2.5 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold transition">
                        Lihat PDF LOA
                    </a>
                @endif
            </div>

            <a href="{{ route('admin.pelamar.loa.form', $lamaran->id_lamaran) }}"
               class="inline-flex w-full justify-center items-center px-4 py-2.5 rounded-full bg-orange-50 hover:bg-orange-100 text-ewforange text-xs font-bold transition">
                Perbarui LOA
            </a>

        @else
            <p class="text-xs text-zinc-500">
                Pelamar telah diterima sebagai peserta magang, tetapi belum memiliki surat penerimaan.
            </p>

            <a href="{{ route('admin.pelamar.loa.form', $lamaran->id_lamaran) }}"
               class="inline-flex w-full justify-center items-center gap-2 px-4 py-3 rounded-full bg-ewforange hover:bg-orange-600 text-white text-xs font-bold shadow-lg shadow-orange-500/20 transition">
                Buat LOA Magang
            </a>
        @endif

    </section>
@endif



{{-- SERTIFIKAT MAGANG --}}
@if($isMagang && $status === 'diterima')
    @php
        $sertifikatAnggota = $lamaran->sertifikat->keyBy('id_anggota');
        $jumlahAnggota = $anggotaTim->count();
        $jumlahSertifikat = $sertifikatAnggota->count();
    @endphp

    <section class="scroll-rv bg-white rounded-2xl sm:rounded-3xl border border-black/5 p-4 sm:p-6 shadow-sm space-y-4">

        <div class="pb-3 border-b border-black/5">
            <h3 class="text-sm font-bold tracking-wide text-zinc-900 uppercase">
                Sertifikat Magang
            </h3>
            <p class="text-[11px] text-zinc-400 mt-1">
                Sertifikat individual untuk setiap anggota tim.
            </p>
        </div>

        <div class="flex items-center justify-between gap-2">
            <span class="text-[11px] text-zinc-500 font-medium">
                Sertifikat diterbitkan
            </span>

            <span class="px-3 py-1 rounded-full bg-orange-50 text-ewforange text-[10px] font-bold">
                {{ $jumlahSertifikat }} / {{ $jumlahAnggota }} Anggota
            </span>
        </div>

        <div class="space-y-3">
            @foreach($anggotaTim as $anggota)
                @php
                    $sertifikat = $sertifikatAnggota->get($anggota->id_anggota);
                @endphp

                <div class="rounded-2xl bg-paper border border-black/5 p-4 space-y-3">

                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">

                        <div class="min-w-0">
                            <p class="text-xs font-bold text-zinc-900 break-words">
                                {{ $anggota->nama ?: '-' }}
                            </p>

                            @if($anggota->is_ketua)
                                <span class="inline-flex mt-1 px-2 py-0.5 rounded-full bg-orange-50 text-ewforange text-[9px] font-bold">
                                    Ketua Tim
                                </span>
                            @else
                                <span class="inline-flex mt-1 px-2 py-0.5 rounded-full bg-zinc-100 text-zinc-500 text-[9px] font-semibold">
                                    Anggota Tim
                                </span>
                            @endif
                        </div>

                        @if($sertifikat)
                            <span class="self-start px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-bold">
                                Sudah Diterbitkan
                            </span>
                        @else
                            <span class="self-start px-2.5 py-1 rounded-full bg-amber-50 text-amber-600 text-[10px] font-bold">
                                Belum Diterbitkan
                            </span>
                        @endif

                    </div>

                    @if($sertifikat)
                        <div class="space-y-1 text-[11px]">
                            <p class="text-zinc-400">
                                Nomor Sertifikat
                            </p>
                            <p class="font-semibold text-zinc-700 break-all">
                                {{ $sertifikat->nomor_sertifikat }}
                            </p>

                            <p class="text-zinc-400 pt-1">
                                Tanggal Terbit
                            </p>
                            <p class="font-semibold text-zinc-700">
                                {{ $fmt($sertifikat->tgl_terbit) }}
                            </p>
                        </div>

                        @if(
                            filled($sertifikat->file_sertifikat) &&
                            \Illuminate\Support\Facades\Storage::disk('public')
                                ->exists($sertifikat->file_sertifikat)
                        )
                            <a href="{{ route('admin.sertifikat.download', $sertifikat->id_sertifikat) }}"
                               class="inline-flex w-full justify-center items-center gap-2 px-4 py-2.5 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold transition">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                     stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 3v12m0 0 4-4m-4 4-4-4M5 19h14"/>
                                </svg>

                                Download Sertifikat PDF
                            </a>
                        @else
                            <p class="text-[10px] text-rose-500 font-medium">
                                File sertifikat tidak ditemukan.
                            </p>
                        @endif
                    @else
                        <p class="text-[10px] text-zinc-400">
                            Sertifikat untuk anggota ini belum diterbitkan.
                        </p>
                    @endif

                </div>
            @endforeach
        </div>

        @if($jumlahSertifikat < $jumlahAnggota && $sertifikatBisaDiterbitkan)

            <div class="rounded-2xl bg-orange-50 border border-orange-100 p-4 space-y-2">
                <p class="text-xs font-bold text-orange-700">
                    Periode Magang Telah Selesai
                </p>

                <p class="text-[11px] text-orange-600">
                    Masih ada {{ $jumlahAnggota - $jumlahSertifikat }}
                    anggota yang belum mendapatkan sertifikat.
                </p>
            </div>

            <form method="POST"
                  action="{{ route('admin.sertifikat.store', $lamaran->id_lamaran) }}"
                  onsubmit="return confirm('Terbitkan sertifikat untuk anggota yang belum memilikinya?')">
                @csrf

                <button type="submit"
                        class="inline-flex w-full justify-center items-center gap-2 px-4 py-3 rounded-full bg-ewforange hover:bg-orange-600 text-white text-xs font-bold shadow-lg shadow-orange-500/20 transition">

                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                         stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 3v12m0 0 4-4m-4 4-4-4M5 19h14"/>
                    </svg>

                    Terbitkan Sertifikat
                </button>
            </form>

        @elseif($jumlahSertifikat === $jumlahAnggota && $jumlahAnggota > 0)

            <div class="rounded-2xl bg-emerald-50 border border-emerald-100 p-3">
                <p class="text-xs font-bold text-emerald-700">
                    ✓ Seluruh anggota tim sudah memiliki sertifikat.
                </p>
            </div>

        @elseif(!$sertifikatBisaDiterbitkan && $jumlahSertifikat < $jumlahAnggota)

            <div class="rounded-2xl bg-amber-50 border border-amber-100 p-4 space-y-2">
                <p class="text-xs font-bold text-amber-700">
                    Sertifikat Belum Dapat Diterbitkan
                </p>

                <p class="text-[11px] text-amber-600">
                    Sertifikat dapat diterbitkan setelah periode magang selesai.
                </p>

                <div class="pt-2 border-t border-amber-100">
                    <p class="text-[10px] font-semibold text-amber-600">
                        Tanggal selesai magang
                    </p>
                    <p class="text-xs font-bold text-amber-700">
                        {{ $fmt($tanggalSelesaiMagang) }}
                    </p>
                </div>
            </div>

        @endif

    </section>
@endif


            <!-- JADWAL INTERVIEW -->
            <section class="scroll-rv bg-white rounded-2xl sm:rounded-3xl border border-black/5 p-4 sm:p-6 shadow-sm space-y-4">
              <h3 class="text-sm font-bold tracking-wide text-zinc-900 uppercase pb-3 border-b border-black/5">Jadwal Interview</h3>

              @if($jadwal)
                <div class="rounded-2xl bg-sky-50 border border-sky-100 p-4 text-xs space-y-1.5">
                  <p class="font-bold text-sky-700">
                    {{ $fmt($jadwal->tgl_interview) }}, pukul {{ substr($jadwal->jam_mulai, 0, 5) }}
                  </p>
                  <p class="text-sky-700 break-all">
                    @if(preg_match('~^https?://~i', $jadwal->lokasi_atau_link))
                      <a href="{{ $jadwal->lokasi_atau_link }}" target="_blank" rel="noopener" class="underline">{{ $jadwal->lokasi_atau_link }}</a>
                    @else
                      {{ $jadwal->lokasi_atau_link }}
                    @endif
                  </p>
                  @if(filled($jadwal->catatan))
                    <p class="text-sky-600 whitespace-pre-line break-words">{{ $jadwal->catatan }}</p>
                  @endif
                  <p class="text-[10px] font-semibold uppercase tracking-wide text-sky-500 pt-1">{{ $jadwal->status_jadwal }}</p>
                </div>
              @else
                <p class="text-xs text-zinc-400">Belum ada jadwal interview untuk pelamar ini.</p>
              @endif

              <form method="POST" action="{{ $jadwalUrl }}" class="space-y-3">
                @csrf

                <p class="text-[11px] font-semibold text-zinc-500">{{ $jadwal ? 'Ubah jadwal' : 'Atur jadwal' }}</p>

                <div>
                  <label for="tgl_interview" class="block text-[11px] font-semibold text-zinc-500 mb-1.5">Tanggal <span class="text-rose-500">*</span></label>
                  <input type="date" id="tgl_interview" name="tgl_interview" value="{{ $jTgl }}"
                         min="{{ now()->toDateString() }}" required class="field">
                </div>

                <div>
                  <label for="jam_mulai" class="block text-[11px] font-semibold text-zinc-500 mb-1.5">Jam Mulai <span class="text-rose-500">*</span></label>
                  <input type="time" id="jam_mulai" name="jam_mulai" value="{{ $jJam }}" required class="field">
                </div>

                <div>
                  <label for="lokasi_atau_link" class="block text-[11px] font-semibold text-zinc-500 mb-1.5">Lokasi atau Link <span class="text-rose-500">*</span></label>
                  <input type="text" id="lokasi_atau_link" name="lokasi_atau_link" value="{{ $jLokasi }}"
                         maxlength="255" required placeholder="Contoh: Ruang Meeting 2 / link Google Meet" class="field">
                </div>

                <div>
                  <label for="jadwal_catatan" class="block text-[11px] font-semibold text-zinc-500 mb-1.5">Catatan <span class="font-normal text-zinc-400">(opsional)</span></label>
                  <textarea id="jadwal_catatan" name="catatan" rows="2" maxlength="1000"
                            placeholder="Contoh: Bawa laptop dan portofolio." class="field resize-none">{{ $jCatat }}</textarea>
                </div>

                <button type="submit"
                        class="w-full px-5 py-2.5 rounded-full bg-ewforange hover:bg-orange-600 text-white text-xs font-bold shadow-lg shadow-orange-500/30 transition">
                  {{ $jadwal ? 'Perbarui Jadwal' : 'Simpan Jadwal' }}
                </button>
              </form>
            </section>

          </div>
        </div>

      </div>
    </main>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script>
    if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
    window.scrollTo(0, 0);

    gsap.fromTo('.scroll-rv',
      { y: 40, opacity: 0 },
      { y: 0, opacity: 1, duration: 0.9, ease: 'power3.out', stagger: 0.1 }
    );
  </script>
</body>
</html>