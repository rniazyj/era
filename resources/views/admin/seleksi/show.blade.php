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

  $fmt  = fn ($d) => $d ? \Carbon\Carbon::parse($d)->locale('id')->translatedFormat('d F Y') : '-';
  $isi  = fn ($v) => filled($v) ? $v : '-';
  $link = fn ($u) => filled($u) ? (preg_match('~^https?://~i', $u) ? $u : 'https://' . $u) : null;

  $fotoPelamarUrl = null;
  if ($profil && filled($profil->foto)) {
      $fotoPelamarUrl = \Illuminate\Support\Str::startsWith($profil->foto, ['http://', 'https://'])
          ? $profil->foto
          : asset('storage/' . ltrim($profil->foto, '/'));
  }

  $statusClass = fn ($st) => match (strtolower((string) $st)) {
    'diproses' => ['bg-sky-50 text-sky-700 border-sky-200', 'bg-sky-500'],
    'diterima' => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'bg-emerald-500'],
    'ditolak'  => ['bg-rose-50 text-rose-700 border-rose-200', 'bg-rose-500'],
    default    => ['bg-amber-50 text-amber-700 border-amber-200', 'bg-amber-500'],
  };
  $sc = $statusClass($status);

  $verifClass = fn ($st) => match (strtolower((string) $st)) {
    'valid', 'diterima', 'terverifikasi', 'disetujui' => 'bg-emerald-50 text-emerald-700',
    'ditolak', 'tidak valid'                          => 'bg-rose-50 text-rose-700',
    default                                           => 'bg-amber-50 text-amber-700',
  };

  $jTgl    = old('tgl_interview', $jadwal?->tgl_interview ? \Carbon\Carbon::parse($jadwal->tgl_interview)->format('Y-m-d') : '');
  $jJam    = old('jam_mulai', $jadwal?->jam_mulai ? substr($jadwal->jam_mulai, 0, 5) : '');
  $jLokasi = old('lokasi_atau_link', $jadwal?->lokasi_atau_link ?? '');
  $jCatat  = old('catatan', $jadwal?->catatan ?? '');

  $inisial = mb_strtoupper(mb_substr(trim($nama), 0, 1)) ?: 'P';

  $field = 'w-full rounded-2xl border-[1.5px] border-zinc-200 bg-zinc-50 px-4 py-2.5 text-xs sm:text-sm font-medium text-zinc-900 outline-none transition placeholder:font-normal placeholder:text-zinc-400 focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/15';
  $label = 'block text-[11px] font-bold text-zinc-600 mb-1.5';

  $jumlahBerkasTerunggah = collect($daftarBerkas ?? [])->filter(fn ($r) => !empty($r['berkas']))->count()
      + collect($berkasLain ?? [])->count();
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Detail Pelamar - {{ $nama }} | Galeri Magang</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'] },
          colors: { paper: '#faf9fc', ewforange: '#f97316' }
        }
      }
    };
  </script>
  <style>
    [x-cloak] { display: none !important; }
    .soft-card {
      background: #fff;
      border: 1px solid rgba(24, 24, 27, .06);
      box-shadow: 0 8px 28px rgba(24, 24, 27, .05);
    }
    .hero-banner {
      position: relative;
      overflow: hidden;
      background: linear-gradient(120deg, #fff7ed 0%, #ffffff 48%, #fafafa 100%);
      border: 1px solid rgba(249, 115, 22, .16);
      box-shadow: 0 12px 32px rgba(24, 24, 27, .05);
    }
    .hero-glow {
      position: absolute;
      right: -60px;
      top: -60px;
      width: 240px;
      height: 240px;
      border-radius: 9999px;
      background: radial-gradient(circle, rgba(249, 115, 22, .18) 0%, rgba(249, 115, 22, 0) 70%);
      pointer-events: none;
    }
    .scroll-rv { opacity: 0; transform: translateY(24px); }
  </style>
</head>

<body class="bg-paper text-zinc-900 font-sans antialiased overflow-x-hidden">
  <main class="min-h-screen w-full px-4 sm:px-6 md:px-8 lg:px-10 pt-7 sm:pt-9 pb-20">
    <div class="w-full max-w-6xl mx-auto space-y-6 sm:space-y-7 min-w-0">

      <!-- TOP BAR NAVIGASI -->
      <div class="scroll-rv flex flex-wrap items-center justify-between gap-3">
        <a href="{{ $backUrl }}"
           class="inline-flex items-center gap-2 rounded-full bg-white border border-zinc-200/80 px-4 py-2 text-xs font-bold text-zinc-700 shadow-xs transition hover:-translate-x-0.5 hover:border-orange-300 hover:text-ewforange">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
          </svg>
          Kembali ke Daftar Pelamar
        </a>

        <span class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 px-3.5 py-1.5 text-[10px] font-extrabold uppercase tracking-[.18em] text-ewforange">
          Seleksi &amp; Evaluasi Pelamar
        </span>
      </div>

      <!-- HERO HEADER PELAMAR -->
      <section class="scroll-rv hero-banner rounded-[1.85rem] p-5 sm:p-7">
        <div class="hero-glow"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
          <div class="flex items-start sm:items-center gap-4 min-w-0">
            <div class="grid h-16 w-16 sm:h-20 sm:w-20 shrink-0 place-items-center overflow-hidden rounded-2xl bg-ewforange text-2xl font-extrabold text-white shadow-lg shadow-orange-500/25">
              @if($fotoPelamarUrl)
                <img src="{{ $fotoPelamarUrl }}" alt="Foto {{ $nama }}" class="h-full w-full object-cover"
                     onerror="this.parentElement.innerHTML='{{ $inisial }}'">
              @else
                <span>{{ $inisial }}</span>
              @endif
            </div>

            <div class="min-w-0 space-y-1.5">
              <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[10px] font-extrabold {{ $isMagang ? 'bg-orange-100 text-orange-700' : 'bg-zinc-200/80 text-zinc-800' }}">
                  {{ $isMagang ? '🎓 Program Magang' : '💼 Lowongan Kerja' }}
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-[11px] font-bold capitalize {{ $sc[0] }}">
                  <i class="h-1.5 w-1.5 rounded-full {{ $sc[1] }}"></i>
                  {{ $status }}
                </span>
              </div>

              <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-900 break-words">
                {{ $nama }}
              </h1>
              <p class="text-xs sm:text-sm text-zinc-600 break-words">
                Melamar posisi <span class="font-extrabold text-zinc-900">{{ $posisi }}</span> · Diajukan <span class="font-semibold text-zinc-700">{{ $fmt($lamaran->tgl_pengajuan) }}</span>
              </p>
            </div>
          </div>

          <!-- Ringkasan Cepat di Kanan Hero -->
          <div class="grid grid-cols-3 gap-2.5 sm:gap-3 lg:w-[23rem] shrink-0">
            <div class="rounded-2xl bg-white/90 border border-zinc-200/70 px-3 py-2.5 text-center">
              <p class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">Berkas</p>
              <p class="mt-0.5 text-sm sm:text-base font-extrabold text-zinc-900">{{ $jumlahBerkasTerunggah }}</p>
              <p class="text-[10px] text-zinc-400">Terunggah</p>
            </div>

            <div class="rounded-2xl bg-white/90 border border-zinc-200/70 px-3 py-2.5 text-center">
              <p class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">Pendidikan</p>
              <p class="mt-0.5 text-sm sm:text-base font-extrabold text-zinc-900">{{ count($akademik ?? []) }}</p>
              <p class="text-[10px] text-zinc-400">Riwayat</p>
            </div>

            <div class="rounded-2xl bg-white/90 border border-orange-200/70 px-3 py-2.5 text-center">
              <p class="text-[10px] font-bold uppercase tracking-wide text-ewforange">CV Profil</p>
              <p class="mt-0.5 text-sm sm:text-base font-extrabold {{ $cv ? 'text-emerald-600' : 'text-amber-600' }}">
                {{ $cv ? 'Ada' : 'Kosong' }}
              </p>
              <p class="text-[10px] text-zinc-400">Status CV</p>
            </div>
          </div>
        </div>
      </section>

      <!-- ALERTS -->
      @if(session('success'))
        <div class="scroll-rv rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs sm:text-sm font-bold text-emerald-700">
          ✓ {{ session('success') }}
        </div>
      @endif

      @if(session('error'))
        <div class="scroll-rv rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs sm:text-sm font-bold text-rose-700">
          {{ session('error') }}
        </div>
      @endif

      @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs sm:text-sm text-rose-700">
          <p class="font-extrabold mb-1">Periksa kembali isian formulir:</p>
          <ul class="list-disc pl-5 space-y-0.5 font-medium">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- MAIN GRID 2 KOLOM -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-7 items-start">

        <!-- ================= KOLOM KIRI ================= -->
        <div class="lg:col-span-2 space-y-6 sm:space-y-7 min-w-0">

          <!-- RINGKASAN LAMARAN -->
          <section class="scroll-rv soft-card rounded-[1.75rem] p-5 sm:p-7 space-y-5">
            <div class="flex items-center justify-between gap-3 border-b border-zinc-100 pb-4">
              <div>
                <h2 class="text-sm sm:text-base font-extrabold text-zinc-900">Ringkasan Lamaran</h2>
                <p class="mt-0.5 text-xs text-zinc-400">Informasi pengajuan, jadwal pelaksanaan, dan catatan keputusan.</p>
              </div>
              <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-orange-50 text-ewforange">📋</span>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs sm:text-sm">
              <div class="rounded-2xl bg-zinc-50 border border-zinc-100 p-4">
                <dt class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">Posisi / Program</dt>
                <dd class="mt-1 font-extrabold text-zinc-900 break-words">{{ $posisi }}</dd>
              </div>

              <div class="rounded-2xl bg-zinc-50 border border-zinc-100 p-4">
                <dt class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">Tanggal Pengajuan</dt>
                <dd class="mt-1 font-extrabold text-zinc-900">{{ $fmt($lamaran->tgl_pengajuan) }}</dd>
              </div>

              @if($isMagang)
                <div class="rounded-2xl bg-orange-50/70 border border-orange-200/70 p-4">
                  <dt class="text-[10px] font-bold uppercase tracking-wide text-orange-600">Periode Magang Diajukan</dt>
                  <dd class="mt-1 font-extrabold text-zinc-900">
                    {{ $fmt($lamaran->tgl_mulai_magang) }} s/d {{ $fmt($lamaran->tgl_selesai_magang) }}
                  </dd>
                </div>

                <div class="rounded-2xl bg-zinc-50 border border-zinc-100 p-4">
                  <dt class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">Durasi Magang</dt>
                  <dd class="mt-1 font-extrabold text-zinc-900">{{ $lamaran->durasi_hari ? $lamaran->durasi_hari . ' Hari' : '-' }}</dd>
                </div>
              @endif

              @if(in_array($status, ['diterima', 'ditolak'], true))
                <div class="rounded-2xl bg-zinc-50 border border-zinc-100 p-4">
                  <dt class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">Tanggal Keputusan</dt>
                  <dd class="mt-1 font-extrabold text-zinc-900">{{ $fmt($lamaran->tgl_keputusan) }}</dd>
                </div>

                <div class="rounded-2xl bg-zinc-50 border border-zinc-100 p-4">
                  <dt class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">Catatan Seleksi</dt>
                  <dd class="mt-1 text-xs font-semibold text-zinc-700 whitespace-pre-line break-words">{{ $isi($lamaran->catatan_seleksi) }}</dd>
                </div>
              @endif
            </dl>
          </section>

          <!-- DATA PELAMAR -->
          <section class="scroll-rv soft-card rounded-[1.75rem] p-5 sm:p-7 space-y-5">
            <div class="flex items-center justify-between gap-3 border-b border-zinc-100 pb-4">
              <div>
                <h2 class="text-sm sm:text-base font-extrabold text-zinc-900">Data Pelamar</h2>
                <p class="mt-0.5 text-xs text-zinc-400">Identitas diri, kontak aktif, domisili, dan tautan portofolio.</p>
              </div>
              <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-orange-50 text-ewforange">👤</span>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 rounded-2xl bg-zinc-50/90 border border-zinc-100 p-4">
              <div class="flex items-center gap-3.5 min-w-0">
                <div class="grid h-12 w-12 shrink-0 place-items-center overflow-hidden rounded-2xl bg-orange-500 text-base font-extrabold text-white">
                  @if($fotoPelamarUrl)
                    <img src="{{ $fotoPelamarUrl }}" alt="Foto {{ $nama }}" class="h-full w-full object-cover"
                         onerror="this.parentElement.innerHTML='{{ $inisial }}'">
                  @else
                    <span>{{ $inisial }}</span>
                  @endif
                </div>
                <div class="min-w-0">
                  <p class="text-sm font-extrabold text-zinc-900 break-words">{{ $nama }}</p>
                  <p class="text-xs text-zinc-500 break-words">{{ $isi($user?->email) }}</p>
                </div>
              </div>

              @if(! $profil)
                <span class="self-start sm:self-center rounded-full bg-amber-50 border border-amber-200/70 px-3 py-1 text-[10px] font-bold text-amber-700">
                  Profil belum lengkap
                </span>
              @endif
            </div>

<<<<<<< HEAD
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
=======
            <dl class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3.5 text-xs">
              <div class="rounded-2xl bg-zinc-50 border border-zinc-100 p-3.5">
                <dt class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">No. Telepon</dt>
                <dd class="mt-1 font-bold text-zinc-900">{{ $isi($user?->no_telepon) }}</dd>
              </div>
>>>>>>> vina

              <div class="rounded-2xl bg-zinc-50 border border-zinc-100 p-3.5">
                <dt class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">Jenis Kelamin</dt>
                <dd class="mt-1 font-bold text-zinc-900">{{ $isi($profil?->jenis_kelamin) }}</dd>
              </div>

              <div class="rounded-2xl bg-zinc-50 border border-zinc-100 p-3.5">
                <dt class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">Kota Domisili</dt>
                <dd class="mt-1 font-bold text-zinc-900">{{ $isi($profil?->kota) }}</dd>
              </div>

              <div class="sm:col-span-2 md:col-span-3 rounded-2xl bg-zinc-50 border border-zinc-100 p-3.5">
                <dt class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">Tempat, Tanggal Lahir</dt>
                <dd class="mt-1 font-bold text-zinc-900">
                  {{ $isi($profil?->tempat_lahir) }}, {{ $fmt($profil?->tgl_lahir) }}
                </dd>
              </div>

              <div class="sm:col-span-2 md:col-span-3 rounded-2xl bg-zinc-50 border border-zinc-100 p-3.5">
                <dt class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">Alamat Lengkap</dt>
                <dd class="mt-1 font-bold text-zinc-900 whitespace-pre-line break-words">{{ $isi($profil?->alamat) }}</dd>
              </div>

              <div class="sm:col-span-1 md:col-span-2 rounded-2xl bg-zinc-50 border border-zinc-100 p-3.5">
                <dt class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">LinkedIn</dt>
                <dd class="mt-1 font-bold break-all">
                  @if($link($profil?->linkedin_url))
                    <a href="{{ $link($profil->linkedin_url) }}" target="_blank" rel="noopener" class="text-ewforange hover:underline">{{ $profil->linkedin_url }}</a>
                  @else
                    <span class="text-zinc-900">-</span>
                  @endif
                </dd>
              </div>

              <div class="rounded-2xl bg-zinc-50 border border-zinc-100 p-3.5">
                <dt class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">Portofolio</dt>
                <dd class="mt-1 font-bold break-all">
                  @if($link($profil?->portofolio_url))
                    <a href="{{ $link($profil->portofolio_url) }}" target="_blank" rel="noopener" class="text-ewforange hover:underline">{{ $profil->portofolio_url }}</a>
                  @else
                    <span class="text-zinc-900">-</span>
                  @endif
                </dd>
              </div>
            </dl>
          </section>

          <!-- RIWAYAT PENDIDIKAN (CV) -->
          <section class="scroll-rv soft-card rounded-[1.75rem] p-5 sm:p-7 space-y-4">
            <div class="flex items-center justify-between gap-3 border-b border-zinc-100 pb-4">
              <div>
                <h2 class="text-sm sm:text-base font-extrabold text-zinc-900">Riwayat Pendidikan (CV)</h2>
                <p class="mt-0.5 text-xs text-zinc-400">Latar belakang akademik, jurusan, IPK, dan catatan pendidikan.</p>
              </div>
              <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-orange-50 text-ewforange">🎓</span>
            </div>

            <div class="space-y-3">
              @forelse($akademik as $a)
                <div class="rounded-2xl bg-zinc-50/85 border border-zinc-100 p-4 text-xs">
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1.5">
                    <p class="text-sm font-extrabold text-zinc-900 break-words">{{ $a->institusi }}</p>
                    <span class="rounded-full bg-white border border-zinc-200/80 px-3 py-1 text-[10px] font-bold text-zinc-600 shrink-0 self-start sm:self-auto">
                      {{ $a->tahun_masuk ?? '?' }} – {{ $a->tahun_lulus ?? 'Sekarang' }}
                    </span>
                  </div>
                  <p class="mt-1 font-bold text-zinc-600">
                    {{ $a->jenjang }}@if(filled($a->jurusan)) · {{ $a->jurusan }}@endif
<<<<<<< HEAD
                    @if(filled($a->ipk)) · IPK / Nilai {{ number_format((float) $a->ipk, 2) }}@endif
=======
                    @if(filled($a->ipk)) · <span class="text-ewforange">IPK {{ number_format((float) $a->ipk, 2) }}</span>@endif
>>>>>>> vina
                  </p>
                  @if(filled($a->deskripsi))
                    <p class="mt-2 text-zinc-500 whitespace-pre-line break-words leading-relaxed">{{ $a->deskripsi }}</p>
                  @endif
                </div>
              @empty
                <div class="rounded-2xl border border-dashed border-zinc-200 p-6 text-center text-xs text-zinc-400">
                  Pelamar belum mengisi riwayat pendidikan di CV.
                </div>
              @endforelse
            </div>
          </section>

          <!-- CV PROFIL PELAMAR -->
          <section class="scroll-rv soft-card rounded-[1.75rem] p-5 sm:p-7">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 rounded-2xl bg-orange-50/50 border border-orange-200/60 p-4 sm:p-5">
              <div class="flex items-start gap-3.5 min-w-0">
                <div class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-orange-100 text-ewforange">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 3.75h7l5 5v11.5A1.75 1.75 0 0 1 17.25 22h-10.5A1.75 1.75 0 0 1 5 20.25V5.5A1.75 1.75 0 0 1 6.75 3.75Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 4v5h5M8 14h8M8 17h8" />
                  </svg>
                </div>

                <div class="min-w-0">
                  <h2 class="text-sm sm:text-base font-extrabold text-zinc-900">Curriculum Vitae</h2>
                  <p class="mt-0.5 text-xs text-zinc-500">Dokumen CV terstruktur yang dibuat oleh pelamar melalui halaman profil.</p>

                  @if($cv)
                    <span class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200/70 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700">
                      <i class="h-1.5 w-1.5 rounded-full bg-emerald-500"></i>
                      CV tersedia &amp; siap ditinjau
                    </span>
                  @else
                    <span class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-amber-50 border border-amber-200/70 px-2.5 py-0.5 text-[10px] font-bold text-amber-700">
                      <i class="h-1.5 w-1.5 rounded-full bg-amber-500"></i>
                      CV belum tersedia
                    </span>
                  @endif
                </div>
              </div>

              @if($cv)
                <a href="{{ route('admin.pelamar.cv', $lamaran->id_lamaran) }}"
                   target="_blank"
                   rel="noopener"
                   class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-ewforange hover:bg-orange-600 px-5 py-2.5 text-xs font-bold text-white shadow-lg shadow-orange-500/25 transition hover:-translate-y-0.5">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7Z" />
                    <circle cx="12" cy="12" r="3" />
                  </svg>
                  Lihat CV
                </a>
              @else
                <span class="rounded-full bg-white border border-zinc-200 px-3.5 py-1.5 text-xs font-bold text-zinc-400 shrink-0">
                  Belum ada CV
                </span>
              @endif
            </div>
          </section>

<<<<<<< HEAD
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
=======
          <!-- BERKAS PERSYARATAN -->
          <section class="scroll-rv soft-card rounded-[1.75rem] p-5 sm:p-7 space-y-4">
            <div class="flex items-center justify-between gap-3 border-b border-zinc-100 pb-4">
              <div>
                <h2 class="text-sm sm:text-base font-extrabold text-zinc-900">Berkas Persyaratan</h2>
                <p class="mt-0.5 text-xs text-zinc-400">Kelengkapan dokumen, status verifikasi, dan pemeriksaan integritas SHA-256.</p>
              </div>
              <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-orange-50 text-ewforange">📁</span>
            </div>

            <div class="space-y-3">
              @foreach($daftarBerkas as $row)
                @php
                  $s = $row['syarat'];
                  $b = $row['berkas'];
                @endphp
                <div class="rounded-2xl bg-zinc-50/85 border border-zinc-100 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                  <div class="flex items-center gap-3.5 min-w-0">
                    <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-orange-100/80 text-ewforange text-base">📄</div>
                    <div class="min-w-0">
                      <p class="text-xs sm:text-sm font-extrabold text-zinc-900 break-words">
                        {{ $s->nama_berkas }}
                        @if($s->wajib)<span class="text-rose-500">*</span>@endif
                      </p>
                      @if($b)
                        <p class="text-[11px] font-bold text-emerald-700 truncate" title="{{ $b->nama_file }}">✓ {{ $b->nama_file }}</p>
                      @else
                        <p class="text-[11px] text-zinc-400">Format {{ strtoupper($s->format_file) }}</p>
                      @endif
                    </div>
                  </div>

                  @if($b)
                    <div class="flex items-center gap-2 shrink-0 flex-wrap">
                      @if(filled($b->path_file) && \Illuminate\Support\Facades\Storage::disk('public')->exists($b->path_file))
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($b->path_file) }}"
                           target="_blank"
                           rel="noopener"
                           class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 border border-orange-200/70 px-3.5 py-1.5 text-[10px] font-bold text-ewforange transition hover:bg-orange-100">
                          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                          </svg>
                          Lihat Dokumen
                        </a>
                      @else
                        <span class="rounded-full bg-rose-50 px-2.5 py-1 text-[10px] font-bold text-rose-600">
                          File tidak ditemukan
                        </span>
                      @endif

                      <span class="rounded-full px-2.5 py-1 text-[10px] font-bold capitalize {{ $verifClass($b->status_verifikasi) }}">
                        {{ $b->status_verifikasi }}
                      </span>

                      @php
                        $integritas = $hasilIntegritas[$b->id_berkas] ?? 'gagal_diperiksa';
                      @endphp
                      <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $integritas === 'sesuai' ? 'bg-emerald-50 text-emerald-700' : (($integritas === 'tidak sesuai' || $integritas === 'file_tidak_ditemukan') ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">
                        {{ match($integritas) {
                            'sesuai' => '✓ Integritas cocok',
                            'tidak sesuai' => '⚠ Hash tidak cocok',
                            'hash_tidak_tersedia' => 'Hash belum tersedia',
                            'file_tidak_ditemukan' => 'File tidak ditemukan',
                            default => 'Gagal diperiksa'
                        } }}
                      </span>
                    </div>
                  @else
                    <span class="self-start sm:self-auto shrink-0 rounded-full px-3 py-1 text-[10px] font-bold {{ $s->wajib ? 'bg-rose-50 text-rose-600' : 'bg-zinc-100 text-zinc-600' }}">
                      {{ $s->wajib ? 'Belum diunggah' : 'Opsional' }}
                    </span>
                  @endif
>>>>>>> vina
                </div>

<<<<<<< HEAD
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
=======
              @foreach($berkasLain as $b)
                <div class="rounded-2xl bg-zinc-50/85 border border-zinc-100 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                  <div class="flex items-center gap-3.5 min-w-0">
                    <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-sky-50 text-sky-600 text-base">📎</div>
                    <div class="min-w-0">
                      <p class="text-xs sm:text-sm font-extrabold text-zinc-900">Berkas Lainnya</p>
                      <p class="text-[11px] font-bold text-emerald-700 truncate" title="{{ $b->nama_file }}">✓ {{ $b->nama_file }}</p>
                    </div>
                  </div>

                  <div class="flex items-center gap-2 shrink-0 flex-wrap">
                    @if(filled($b->path_file) && \Illuminate\Support\Facades\Storage::disk('public')->exists($b->path_file))
                      <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($b->path_file) }}"
                         target="_blank"
                         rel="noopener"
                         class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 border border-orange-200/70 px-3.5 py-1.5 text-[10px] font-bold text-ewforange transition hover:bg-orange-100">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                        </svg>
                        Lihat Dokumen
                      </a>
                    @else
                      <span class="rounded-full bg-rose-50 px-2.5 py-1 text-[10px] font-bold text-rose-600">
                        File tidak ditemukan
                      </span>
                    @endif

                    <span class="rounded-full px-2.5 py-1 text-[10px] font-bold capitalize {{ $verifClass($b->status_verifikasi) }}">
                      {{ $b->status_verifikasi }}
                    </span>

                    @php
                      $integritas = $hasilIntegritas[$b->id_berkas] ?? 'gagal_diperiksa';
                    @endphp
                    <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $integritas === 'sesuai' ? 'bg-emerald-50 text-emerald-700' : (($integritas === 'tidak sesuai' || $integritas === 'file_tidak_ditemukan') ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">
                      {{ match($integritas) {
                          'sesuai' => '✓ Integritas cocok',
                          'tidak sesuai' => '⚠ Hash tidak cocok',
                          'hash_tidak_tersedia' => 'Hash belum tersedia',
                          'file_tidak_ditemukan' => 'File tidak ditemukan',
                          default => 'Gagal diperiksa'
                      } }}
                    </span>
                  </div>
                </div>
              @endforeach

              @if($daftarBerkas->isEmpty() && $berkasLain->isEmpty())
                <div class="rounded-2xl border border-dashed border-zinc-200 p-6 text-center text-xs text-zinc-400">
                  Belum ada berkas yang diunggah, dan belum ada persyaratan berkas untuk {{ $isMagang ? 'program' : 'lowongan' }} ini.
                </div>
              @endif
            </div>
          </section>
>>>>>>> vina

        </div>

        <!-- ================= KOLOM KANAN ================= -->
        <div class="space-y-6 sm:space-y-7 min-w-0">

          <!-- STATUS PENERIMAAN -->
          <section class="scroll-rv soft-card rounded-[1.75rem] p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between gap-2 border-b border-zinc-100 pb-3.5">
              <div>
                <h2 class="text-sm font-extrabold text-zinc-900">Status Penerimaan</h2>
                <p class="mt-0.5 text-[11px] text-zinc-400">Kelola keputusan seleksi lamaran.</p>
              </div>
              <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-orange-50 text-ewforange text-sm">⚖️</span>
            </div>

            <div class="flex items-center justify-between rounded-2xl bg-zinc-50 border border-zinc-100 px-4 py-3">
              <span class="text-xs font-semibold text-zinc-500">Status saat ini</span>
              <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-[11px] font-bold capitalize {{ $sc[0] }}">
                <i class="h-1.5 w-1.5 rounded-full {{ $sc[1] }}"></i>
                {{ $status }}
              </span>
            </div>

            <form method="POST" action="{{ $statusUrl }}" class="space-y-3">
              @csrf
              @method('PATCH')

              @if(in_array($status, ['diajukan', 'diproses'], true))
                <div>
                  <label for="catatan" class="{{ $label }}">
                    Catatan seleksi <span class="font-normal text-zinc-400">(opsional)</span>
                  </label>
                  <textarea id="catatan" name="catatan" rows="3" maxlength="1000"
                            placeholder="Contoh: Profil sesuai kebutuhan tim..."
                            class="{{ $field }} resize-none">{{ old('catatan', $lamaran->catatan_seleksi) }}</textarea>
                </div>

                <div class="space-y-2 pt-1">
                  @if($status === 'diajukan')
                    <button type="submit" name="status" value="diproses"
                            onclick="return confirm('Tandai lamaran ini sebagai Diproses?')"
                            class="w-full rounded-full bg-sky-50 hover:bg-sky-100 px-5 py-2.5 text-xs font-bold text-sky-700 transition">
                      Proses Lamaran
                    </button>
                  @endif

                  <button type="submit" name="status" value="diterima"
                          onclick="return confirm('Terima lamaran {{ addslashes($nama) }}?')"
                          class="w-full rounded-full bg-emerald-500 hover:bg-emerald-600 px-5 py-2.5 text-xs font-bold text-white shadow-lg shadow-emerald-500/20 transition">
                    Terima Lamaran
                  </button>

                  <button type="submit" name="status" value="ditolak"
                          onclick="return confirm('Tolak lamaran {{ addslashes($nama) }}?')"
                          class="w-full rounded-full bg-rose-50 hover:bg-rose-100 px-5 py-2.5 text-xs font-bold text-rose-600 transition">
                    Tolak Lamaran
                  </button>
                </div>
              @else
                <div class="rounded-2xl bg-zinc-50 border border-zinc-100 p-3.5 text-xs text-zinc-500 leading-relaxed">
                  Keputusan diambil pada <span class="font-bold text-zinc-800">{{ $fmt($lamaran->tgl_keputusan) }}</span>.
                  Kembalikan ke Diproses jika perlu ditinjau ulang.
                </div>

                <button type="submit" name="status" value="diproses"
                        onclick="return confirm('Batalkan keputusan dan kembalikan ke Diproses?')"
                        class="w-full rounded-full bg-zinc-900 hover:bg-ewforange px-5 py-2.5 text-xs font-bold text-white transition">
                  Ubah Keputusan
                </button>
              @endif
            </form>
          </section>

          {{-- LETTER OF ACCEPTANCE MAGANG --}}
          @if($isMagang && $status === 'diterima')
            <section class="scroll-rv soft-card rounded-[1.75rem] p-5 sm:p-6 space-y-4">
              <div class="flex items-center justify-between gap-2 border-b border-zinc-100 pb-3.5">
                <div>
                  <h2 class="text-sm font-extrabold text-zinc-900">Letter of Acceptance</h2>
                  <p class="mt-0.5 text-[11px] text-zinc-400">Surat penerimaan peserta magang.</p>
                </div>
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-orange-50 text-ewforange text-sm">✉️</span>
              </div>

              @if($lamaran->surat && $lamaran->surat->status_penerbitan === 'terbit')
                <div class="rounded-2xl bg-emerald-50 border border-emerald-200/70 p-4 space-y-1.5">
                  <p class="text-xs font-extrabold text-emerald-700">✓ LOA Sudah Diterbitkan</p>
                  <p class="text-[11px] font-semibold text-emerald-700">Nomor: {{ $lamaran->surat->nomor_surat }}</p>
                  <p class="text-[11px] text-emerald-600">Tanggal terbit: {{ $fmt($lamaran->surat->tgl_terbit) }}</p>

                  @if(filled($lamaran->surat->file_surat) && \Illuminate\Support\Facades\Storage::disk('public')->exists($lamaran->surat->file_surat))
                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($lamaran->surat->file_surat) }}"
                       target="_blank"
                       rel="noopener"
                       class="mt-2 inline-flex w-full justify-center items-center gap-2 rounded-full bg-emerald-500 hover:bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white transition">
                      Lihat PDF LOA
                    </a>
<<<<<<< HEAD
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
=======
>>>>>>> vina
                  @endif
                </div>

                <a href="{{ route('admin.pelamar.loa.form', $lamaran->id_lamaran) }}"
                   class="inline-flex w-full justify-center items-center rounded-full bg-orange-50 hover:bg-orange-100 px-4 py-2.5 text-xs font-bold text-ewforange transition">
                  Perbarui LOA
                </a>
              @else
                <p class="text-xs text-zinc-500 leading-relaxed">
                  Pelamar diterima sebagai peserta magang, tetapi surat penerimaan belum diterbitkan.
                </p>

                <a href="{{ route('admin.pelamar.loa.form', $lamaran->id_lamaran) }}"
                   class="inline-flex w-full justify-center items-center gap-2 rounded-full bg-ewforange hover:bg-orange-600 px-4 py-3 text-xs font-bold text-white shadow-lg shadow-orange-500/25 transition">
                  Buat LOA Magang
                </a>
              @endif
            </section>
          @endif

          {{-- SERTIFIKAT MAGANG --}}
          @if($isMagang && $status === 'diterima')
            <section class="scroll-rv soft-card rounded-[1.75rem] p-5 sm:p-6 space-y-4">
              <div class="flex items-center justify-between gap-2 border-b border-zinc-100 pb-3.5">
                <div>
                  <h2 class="text-sm font-extrabold text-zinc-900">Sertifikat Magang</h2>
                  <p class="mt-0.5 text-[11px] text-zinc-400">Penerbitan dan unduhan sertifikat peserta.</p>
                </div>
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-orange-50 text-ewforange text-sm">🏅</span>
              </div>

              @if($lamaran->sertifikat)
                <div class="rounded-2xl bg-emerald-50 border border-emerald-200/70 p-4 space-y-1.5">
                  <p class="text-xs font-extrabold text-emerald-700">✓ Sertifikat Sudah Diterbitkan</p>
                  <p class="text-[11px] font-semibold text-emerald-700 break-all">Nomor: {{ $lamaran->sertifikat->nomor_sertifikat }}</p>
                  <p class="text-[11px] text-emerald-600">Tanggal terbit: {{ $fmt($lamaran->sertifikat->tgl_terbit) }}</p>

                  @if(filled($lamaran->sertifikat->file_sertifikat) && \Illuminate\Support\Facades\Storage::disk('public')->exists($lamaran->sertifikat->file_sertifikat))
                    <a href="{{ route('admin.sertifikat.download', $lamaran->sertifikat->id_sertifikat) }}"
                       class="mt-2 inline-flex w-full justify-center items-center gap-2 rounded-full bg-emerald-500 hover:bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white transition">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M5 19h14"/>
                      </svg>
                      Download Sertifikat PDF
                    </a>
                  @else
                    <p class="text-[11px] font-semibold text-rose-600">File sertifikat tidak ditemukan.</p>
                  @endif
                </div>
              @elseif($sertifikatBisaDiterbitkan)
                <div class="rounded-2xl bg-orange-50 border border-orange-200/70 p-4 space-y-1">
                  <p class="text-xs font-extrabold text-orange-700">Periode Magang Telah Selesai</p>
                  <p class="text-[11px] text-orange-700/85">Peserta telah menyelesaikan periode magang dan sertifikat siap diterbitkan.</p>
                </div>

                <form method="POST"
                      action="{{ route('admin.sertifikat.store', $lamaran->id_lamaran) }}"
                      onsubmit="return confirm('Terbitkan sertifikat magang untuk {{ addslashes($nama) }}? Sertifikat yang sudah diterbitkan tidak dapat diterbitkan ulang.')">
                  @csrf
                  <button type="submit"
                          class="inline-flex w-full justify-center items-center gap-2 rounded-full bg-ewforange hover:bg-orange-600 px-4 py-3 text-xs font-bold text-white shadow-lg shadow-orange-500/25 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M5 19h14"/>
                    </svg>
                    Terbitkan Sertifikat
                  </button>
                </form>
              @else
                <div class="rounded-2xl bg-amber-50 border border-amber-200/70 p-4 space-y-2">
                  <p class="text-xs font-extrabold text-amber-700">Sertifikat Belum Dapat Diterbitkan</p>
                  <p class="text-[11px] text-amber-700/85">Dapat diterbitkan setelah seluruh periode magang selesai.</p>
                  <div class="pt-2 border-t border-amber-200/60">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-amber-600">Tanggal selesai magang</p>
                    <p class="text-xs font-extrabold text-amber-800">{{ $fmt($tanggalSelesaiMagang) }}</p>
                  </div>
                </div>
              @endif
            </section>
          @endif

          <!-- JADWAL INTERVIEW -->
          <section class="scroll-rv soft-card rounded-[1.75rem] p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between gap-2 border-b border-zinc-100 pb-3.5">
              <div>
                <h2 class="text-sm font-extrabold text-zinc-900">Jadwal Interview</h2>
                <p class="mt-0.5 text-[11px] text-zinc-400">Atur waktu dan lokasi atau tautan wawancara.</p>
              </div>
              <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-orange-50 text-ewforange text-sm">🗓️</span>
            </div>

            @if($jadwal)
              <div class="rounded-2xl bg-sky-50 border border-sky-200/70 p-4 text-xs space-y-1.5">
                <p class="font-extrabold text-sky-800">
                  {{ $fmt($jadwal->tgl_interview) }}, pukul {{ substr($jadwal->jam_mulai, 0, 5) }}
                </p>
                <p class="text-sky-700 break-all">
                  @if(preg_match('~^https?://~i', $jadwal->lokasi_atau_link))
                    <a href="{{ $jadwal->lokasi_atau_link }}" target="_blank" rel="noopener" class="font-semibold underline">{{ $jadwal->lokasi_atau_link }}</a>
                  @else
                    {{ $jadwal->lokasi_atau_link }}
                  @endif
                </p>
                @if(filled($jadwal->catatan))
                  <p class="text-sky-700/85 whitespace-pre-line break-words">{{ $jadwal->catatan }}</p>
                @endif
                <p class="pt-1 text-[10px] font-extrabold uppercase tracking-wider text-sky-600">{{ $jadwal->status_jadwal }}</p>
              </div>
            @else
              <div class="rounded-2xl border border-dashed border-zinc-200 p-4 text-center text-xs text-zinc-400">
                Belum ada jadwal interview untuk pelamar ini.
              </div>
            @endif

            <form method="POST" action="{{ $jadwalUrl }}" class="space-y-3">
              @csrf
              <p class="text-[11px] font-bold text-zinc-500">{{ $jadwal ? 'Ubah jadwal' : 'Atur jadwal baru' }}</p>

              <div>
                <label for="tgl_interview" class="{{ $label }}">Tanggal <span class="text-rose-500">*</span></label>
                <input type="date" id="tgl_interview" name="tgl_interview" value="{{ $jTgl }}"
                       min="{{ now()->toDateString() }}" required class="{{ $field }}">
              </div>

              <div>
                <label for="jam_mulai" class="{{ $label }}">Jam Mulai <span class="text-rose-500">*</span></label>
                <input type="time" id="jam_mulai" name="jam_mulai" value="{{ $jJam }}" required class="{{ $field }}">
              </div>

              <div>
                <label for="lokasi_atau_link" class="{{ $label }}">Lokasi atau Link <span class="text-rose-500">*</span></label>
                <input type="text" id="lokasi_atau_link" name="lokasi_atau_link" value="{{ $jLokasi }}"
                       maxlength="255" required placeholder="Contoh: Ruang Meeting 2 / link Google Meet" class="{{ $field }}">
              </div>

              <div>
                <label for="jadwal_catatan" class="{{ $label }}">Catatan <span class="font-normal text-zinc-400">(opsional)</span></label>
                <textarea id="jadwal_catatan" name="catatan" rows="2" maxlength="1000"
                          placeholder="Contoh: Bawa laptop dan portofolio." class="{{ $field }} resize-none">{{ $jCatat }}</textarea>
              </div>

              <button type="submit"
                      class="w-full rounded-full bg-ewforange hover:bg-orange-600 px-5 py-2.5 text-xs font-bold text-white shadow-lg shadow-orange-500/25 transition">
                {{ $jadwal ? 'Perbarui Jadwal' : 'Simpan Jadwal' }}
              </button>
            </form>
          </section>

        </div>
      </div>

    </div>
  </main>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script>
    if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
    window.scrollTo(0, 0);

    gsap.fromTo('.scroll-rv',
      { y: 24, opacity: 0 },
      { y: 0, opacity: 1, duration: 0.75, ease: 'power3.out', stagger: 0.08 }
    );
  </script>
</body>
</html>