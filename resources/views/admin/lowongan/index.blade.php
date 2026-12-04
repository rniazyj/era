@php
  $has = fn ($name) => \Illuminate\Support\Facades\Route::has($name);

  $createKerja  = $has('admin.lowongan.create') ? route('admin.lowongan.create', ['jenis' => 'kerja']) : '#';
  $createMagang = $has('admin.lowongan.create') ? route('admin.lowongan.create', ['jenis' => 'magang']) : '#';
  $editUrl      = fn ($row) => $has('admin.lowongan.edit')
      ? route('admin.lowongan.edit', ['jenis' => strtolower($row->jenis), 'id' => $row->id])
      : '#';

  // Data dari AdminLowonganController@index (gabungan lowongan_kerja + program_magang)
  $rows = collect($items ?? [])->map(fn ($r) => (object) $r);

  $totalLowongan = $rows->where('jenis', 'Kerja')->count();
  $totalProgram  = $rows->where('jenis', 'Magang')->count();
  $totalDibuka   = $rows->where('status', 'dibuka')->count();
  $totalLain     = $rows->count() - $totalDibuka;

  $fmt   = fn ($d) => $d ? \Carbon\Carbon::parse($d)->locale('id')->translatedFormat('d M Y') : '-';
  $today = now()->toDateString();

  $stats = [
    ['warna' => 'orange', 'label' => 'Total Lowongan', 'angka' => $totalLowongan, 'ket' => 'Lowongan kerja', 'badge' => 'Kerja',
     'icon' => '<rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M3 12h18M10 12v2h4v-2"/>'],
    ['warna' => 'gray', 'label' => 'Total Program', 'angka' => $totalProgram, 'ket' => 'Program magang', 'badge' => 'Magang',
     'icon' => '<path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3.5 3 8.5 3 12 0v-5"/>'],
    ['warna' => 'orange', 'label' => 'Sedang Dibuka', 'angka' => $totalDibuka, 'ket' => 'Status aktif', 'badge' => 'Dibuka',
     'icon' => '<circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/>'],
    ['warna' => 'gray', 'label' => 'Draft / Ditutup', 'angka' => $totalLain, 'ket' => 'Status lainnya', 'badge' => 'Draft / Ditutup',
     'icon' => '<rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/><circle cx="12" cy="16" r="1"/>'],
  ];

  // Data ringkas untuk filter di browser
  $dataFilter = $rows->map(function ($r) {
    $extra = collect([
      $r->judul ?? '',
      $r->nama_mentor ?? '',
      $r->luaran_project ?? '',
    ])->filter()->implode(' ');

    return [
      'jenis'  => $r->jenis,
      'status' => $r->status,
      'text'   => strtolower($extra),
    ];
  })->values();
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Kelola Lowongan - Galeri Magang</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: {
      fontFamily: { sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'] },
      colors: { paper: '#faf9fc', ewforange: '#f97316' }
    } } };
  </script>
  <style>
    [x-cloak] { display: none !important; }
    .soft-card { background: #fff; border: 1px solid rgba(24,24,27,.06); box-shadow: 0 8px 28px rgba(24,24,27,.05); }
    .scroll-rv { opacity: 0; transform: translateY(32px); }
    .field { width: 100%; border-radius: 1rem; border: 1.5px solid #e4e4e7; background: #fafafa; padding: .65rem 1rem; font-size: .8rem; font-weight: 500; color: #18181b; outline: none; transition: all .2s; }
    .field:focus { border-color: #f97316; background: #fff; box-shadow: 0 0 0 4px rgba(249,115,22,.14); }

    /* ---------- kartu statistik ---------- */
    .stat-card { position: relative; isolation: isolate; overflow: hidden; transition: box-shadow .35s ease; will-change: transform; }
    .stat-card-orange { background: linear-gradient(125deg, #f97316, #fb923c, #ea580c, #f97316); background-size: 300% 300%; animation: orangeGradient 10s ease infinite; }
    .stat-card-gray   { background: linear-gradient(125deg, #52525b, #71717a, #3f3f46, #52525b); background-size: 300% 300%; animation: grayGradient 10s ease infinite; }
    @keyframes orangeGradient { 0%, 100% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } }
    @keyframes grayGradient   { 0%, 100% { background-position: 100% 50%; } 50% { background-position: 0% 50%; } }
    .stat-decoration { position: absolute; z-index: 0; border-radius: 50%; pointer-events: none; will-change: transform; }
    .stat-decoration-one { width: 190px; height: 190px; top: -65px; right: -55px; background: rgba(255,255,255,.30); filter: blur(12px); animation: circleMoveOne 12s ease-in-out infinite alternate; }
    .stat-decoration-two { width: 140px; height: 140px; bottom: -55px; right: 35px; background: rgba(255,255,255,.20); filter: blur(16px); animation: circleMoveTwo 15s ease-in-out infinite alternate; }
    @keyframes circleMoveOne { 0% { transform: translate(0,0) scale(1); } 25% { transform: translate(-90px,55px) scale(1.1); } 50% { transform: translate(-150px,125px) scale(.95); } 75% { transform: translate(-60px,180px) scale(1.15); } 100% { transform: translate(-180px,220px) scale(1); } }
    @keyframes circleMoveTwo { 0% { transform: translate(0,0) scale(1); } 25% { transform: translate(-100px,-80px) scale(1.15); } 50% { transform: translate(-180px,-160px) scale(.9); } 75% { transform: translate(-70px,-220px) scale(1.1); } 100% { transform: translate(-200px,-260px) scale(1); } }
    .stat-card-inner { position: relative; z-index: 1; }
    .stat-icon { width: 48px; height: 48px; flex-shrink: 0; border-radius: 16px; display: flex; align-items: center; justify-content: center; color: #fff; background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.20); }
    .stat-card:hover { box-shadow: 0 18px 35px rgba(39,39,42,.16); }
    @media (prefers-reduced-motion: reduce) {
      .stat-card-orange, .stat-card-gray, .stat-decoration-one, .stat-decoration-two { animation: none; }
      .stat-card { transition: none; }
    }

    /* ---------- tab filter ---------- */
    .filter-tabs { position: relative; display: inline-flex; align-items: center; gap: 4px; padding: 4px; background: #18181b; border-radius: 9999px; isolation: isolate; }
    .filter-tab-indicator { position: absolute; z-index: 0; top: 4px; left: 4px; height: calc(100% - 8px); width: 0; border-radius: 9999px; background: #fff; box-shadow: 0 2px 8px rgba(0,0,0,.12); pointer-events: none; will-change: transform, width; }
    .filter-tab { position: relative; z-index: 1; display: inline-flex; align-items: center; justify-content: center; padding: 8px 18px; border-radius: 9999px; font-size: 11px; font-weight: 700; color: #a1a1aa; white-space: nowrap; cursor: pointer; transition: color .25s ease; }
    .filter-tab.active { color: #18181b; }
    .filter-tab:not(.active):hover { color: #fff; }
  </style>
</head>

<body class="bg-paper text-zinc-900 font-sans antialiased overflow-x-hidden">

  <div class="flex min-h-screen flex-col lg:flex-row">

    @include('partials.sidebar')

    <main class="min-w-0 w-full flex-1 px-4 sm:px-6 md:px-8 lg:px-10 pt-20 sm:pt-24 lg:pt-10 pb-20 sm:pb-24 space-y-6 sm:space-y-8">

      <div class="w-full max-w-6xl mx-auto space-y-6 sm:space-y-8 min-w-0"
           x-data="lowonganIndex(@js($dataFilter))">

        <!-- HEADER HALAMAN -->
        <div class="scroll-rv relative z-40 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 min-w-0">
          <div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[.18em] text-ewforange">
              Rekrutmen
            </span>
            <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-900">Kelola Lowongan</h1>
            <p class="mt-1 text-xs text-zinc-500">Kelola program magang dan lowongan kerja secara terpisah dan jelas.</p>
          </div>
        </div>

        @if(session('success'))
          <div class="scroll-rv rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-700">✓ {{ session('success') }}</div>
        @endif
        @if(session('warning'))
          <div class="scroll-rv rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs font-bold text-amber-700">⚠ {{ session('warning') }}</div>
        @endif
        @if(session('error'))
          <div class="scroll-rv rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-bold text-red-700">{{ session('error') }}</div>
        @endif

        <!-- KARTU STATISTIK -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6 scroll-rv min-w-0">
          @foreach($stats as $s)
            <div class="stat-card stat-card-{{ $s['warna'] }} rounded-[1.75rem] p-5 sm:p-6 shadow-sm text-white min-w-0">
              <div class="stat-decoration stat-decoration-one"></div>
              <div class="stat-decoration stat-decoration-two"></div>

              <div class="stat-card-inner flex flex-col gap-5">
                <div class="flex items-center gap-3 min-w-0">
                  <div class="stat-icon">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">{!! $s['icon'] !!}</svg>
                  </div>
                  <span class="text-xs font-bold text-white/90">{{ $s['label'] }}</span>
                </div>

                <h3 class="text-4xl font-extrabold tracking-tight count-target" data-target="{{ $s['angka'] }}">0</h3>

                <div class="flex items-center justify-between gap-2 pt-4 border-t border-white/20">
                  <span class="text-xs font-medium text-white/90">{{ $s['ket'] }}</span>
                  <span class="px-3 py-1.5 rounded-full bg-white {{ $s['warna'] === 'orange' ? 'text-orange-600' : 'text-zinc-700' }} text-[10px] font-extrabold">{{ $s['badge'] }}</span>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        <!-- WRAPPER DAFTAR -->
        <section class="soft-card scroll-rv rounded-[1.75rem] p-5 sm:p-7 space-y-6 min-w-0">

          <!-- Judul & Tombol Tambah -->
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-zinc-100 pb-5">
            <div>
              <h2 class="text-base sm:text-lg font-extrabold text-zinc-900">Daftar Program &amp; Lowongan</h2>
              <p class="mt-0.5 text-xs text-zinc-400">
                Kartu beraksen <span class="font-bold text-orange-600">oranye</span> untuk <b>Program Magang</b> dan aksen <span class="font-bold text-zinc-700">abu-abu</span> untuk <b>Lowongan Kerja</b>.
              </p>
            </div>

            <div class="flex items-center gap-2.5 self-start sm:self-auto" x-data="{ addOpen: false }" @click.outside="addOpen = false">
              <span class="rounded-full bg-orange-50 px-3.5 py-1.5 text-xs font-extrabold text-ewforange">
                <span x-text="visibleCount"></span> / {{ $rows->count() }} Data
              </span>

              <div class="relative">
                <button type="button" @click="addOpen = !addOpen"
                        class="inline-flex items-center gap-2 rounded-full bg-ewforange px-4 py-2.5 text-xs font-bold text-white shadow-lg shadow-orange-500/25 transition hover:-translate-y-0.5 hover:bg-orange-600">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/></svg>
                  Tambah Baru
                </button>

                <div x-show="addOpen" x-cloak x-transition
                     class="absolute right-0 mt-2 w-64 rounded-2xl border border-zinc-100 bg-white p-2 shadow-2xl z-[110]">
                  <a href="{{ $createMagang }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-orange-50 transition">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-orange-50 text-base">🎓</span>
                    <span>
                      <span class="block text-xs font-extrabold text-zinc-900">Program Magang</span>
                      <span class="block text-[11px] text-zinc-400">Silabus, luaran &amp; periode</span>
                    </span>
                  </a>
                  <a href="{{ $createKerja }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-zinc-100 transition">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-zinc-100 text-base">💼</span>
                    <span>
                      <span class="block text-xs font-extrabold text-zinc-900">Lowongan Kerja</span>
                      <span class="block text-[11px] text-zinc-400">Kualifikasi &amp; gaji pelamar</span>
                    </span>
                  </a>
                </div>
              </div>
            </div>
          </div>

          <!-- Filter & Pencarian -->
          <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <div class="filter-tabs self-start" x-ref="track" x-init="$nextTick(() => moveTab('Semua', false))">
              <div class="filter-tab-indicator" x-ref="indicator"></div>
              <button type="button" x-ref="tabSemua"  @click="moveTab('Semua')"  :class="{ 'active': filter === 'Semua' }"  class="filter-tab">Semua</button>
              <button type="button" x-ref="tabMagang" @click="moveTab('Magang')" :class="{ 'active': filter === 'Magang' }" class="filter-tab">Magang</button>
              <button type="button" x-ref="tabKerja"  @click="moveTab('Kerja')"  :class="{ 'active': filter === 'Kerja' }"  class="filter-tab">Kerja</button>
            </div>

            <div class="flex flex-col sm:flex-row gap-2.5 w-full lg:w-auto">
              <select x-model="status" class="field sm:w-44 !rounded-full">
                <option value="Semua">Semua status</option>
                @foreach($statusList as $st)
                  <option value="{{ $st }}">{{ ucfirst($st) }}</option>
                @endforeach
              </select>

              <div class="relative w-full sm:w-72">
                <svg class="w-4 h-4 text-zinc-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
                <input type="text" x-model="q" placeholder="Cari judul atau mentor..." class="field !pl-10 !rounded-full">
              </div>
            </div>
          </div>

          <!-- DAFTAR KARTU ITEM -->
          <div class="space-y-3.5">
            @foreach($rows as $row)
              @php
                $isMagang = $row->jenis === 'Magang';
                $statusKey = strtolower((string) ($row->status ?? 'draft'));
                $statusStyle = match ($statusKey) {
                  'dibuka'  => ['bg-emerald-50 text-emerald-700', 'bg-emerald-500'],
                  'ditutup' => ['bg-red-50 text-red-700', 'bg-red-500'],
                  default   => ['bg-zinc-100 text-zinc-600', 'bg-zinc-400'],
                };
                $lewat = $statusKey === 'dibuka' && $row->tgl_tutup && $row->tgl_tutup < $today;
                $jumlahPeserta = is_array($row->peserta_magang ?? null) ? count($row->peserta_magang) : 0;
              @endphp

              <article x-show="visible({{ $loop->index }})"
                       class="rounded-2xl border p-4 sm:p-5 transition hover:-translate-y-0.5 {{ $isMagang ? 'border-orange-200/80 bg-gradient-to-r from-orange-50/55 via-white to-white' : 'border-zinc-200/80 bg-white hover:bg-zinc-50/60' }}">

                <div class="space-y-3.5">

                  <!-- Baris Atas: Semua Badge Kategori Menyamping Penuh -->
                  <div class="flex flex-wrap items-center gap-1.5">
                    @if($isMagang)
                      <span class="shrink-0 inline-flex items-center gap-1.5 rounded-full bg-orange-100 px-3 py-1 text-[10px] font-extrabold text-orange-700 whitespace-nowrap">
                        🎓 Program Magang
                      </span>
                    @else
                      <span class="shrink-0 inline-flex items-center gap-1.5 rounded-full bg-zinc-200/80 px-3 py-1 text-[10px] font-extrabold text-zinc-800 whitespace-nowrap">
                        💼 Lowongan Kerja
                      </span>
                    @endif

                    <span class="shrink-0 inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-bold capitalize whitespace-nowrap {{ $statusStyle[0] }}">
                      <i class="h-1.5 w-1.5 rounded-full {{ $statusStyle[1] }}"></i>
                      {{ $row->status }}
                    </span>

                    @if($lewat)
                      <span class="shrink-0 rounded-full bg-amber-100 px-2.5 py-1 text-[10px] font-bold text-amber-700 whitespace-nowrap">
                        ⚠ Lewat tanggal tutup
                      </span>
                    @endif
                  </div>

                  <!-- Baris Bawah: Judul/Info Kiri, Jadwal & Kuota Tengah, Tombol Edit Kanan -->
                  <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">

                    <!-- Kiri: Judul & Detail Ringkas -->
                    <div class="min-w-0 flex-1 space-y-1">
                      <h3 class="text-base sm:text-lg font-extrabold text-zinc-900 break-words">
                        {{ $row->judul }}
                      </h3>

                      @if($isMagang)
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-zinc-500">
                          @if(!empty($row->nama_mentor))
                            <span>Mentor: <b class="font-bold text-zinc-700">{{ $row->nama_mentor }}</b></span>
                          @endif
                          @if(!empty($row->luaran_project))
                            <span class="text-orange-700 font-semibold">• Ada luaran project</span>
                          @endif
                          @if($jumlahPeserta > 0)
                            <span class="text-orange-700 font-semibold">• {{ $jumlahPeserta }} anak magang tercatat</span>
                          @endif
                        </div>
                      @endif
                    </div>

                    <!-- Tengah: Jadwal, Kuota & Pelamar -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 xl:w-[34rem] shrink-0">
                      <div class="rounded-2xl bg-zinc-50 px-3 py-2.5 border border-zinc-100">
                        <p class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">Daftar</p>
                        <p class="mt-0.5 text-xs font-bold text-zinc-800">{{ $fmt($row->tgl_buka) }}</p>
                        <p class="text-[10px] text-zinc-400">s/d {{ $fmt($row->tgl_tutup) }}</p>
                      </div>

                      <div class="rounded-2xl {{ $isMagang ? 'bg-orange-50/70 border-orange-100' : 'bg-zinc-50 border-zinc-100' }} px-3 py-2.5 border">
                        <p class="text-[10px] font-bold uppercase tracking-wide {{ $isMagang ? 'text-orange-500' : 'text-zinc-400' }}">Pelaksanaan</p>
                        @if($isMagang && $row->tgl_mulai)
                          <p class="mt-0.5 text-xs font-bold text-zinc-800">{{ $fmt($row->tgl_mulai) }}</p>
                          <p class="text-[10px] text-zinc-500">s/d {{ $fmt($row->tgl_selesai) }}</p>
                        @else
                          <p class="mt-1.5 text-xs font-bold text-zinc-400">-</p>
                          <p class="text-[10px] text-zinc-400">Khusus magang</p>
                        @endif
                      </div>

                      <div class="rounded-2xl bg-zinc-50 px-3 py-2.5 border border-zinc-100 text-center">
                        <p class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">Sisa Kuota</p>
                        <p class="mt-0.5 text-sm font-extrabold text-zinc-900">
                          {{ $row->sisa_kuota }} <span class="text-xs font-semibold text-zinc-400">/ {{ $row->kuota }}</span>
                        </p>
                        <p class="text-[10px] text-zinc-400">Tersedia</p>
                      </div>

                      <div class="rounded-2xl bg-zinc-50 px-3 py-2.5 border border-zinc-100 text-center">
                        <p class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">Pelamar</p>
                        <p class="mt-0.5 text-sm font-extrabold {{ $row->jumlah_pelamar > 0 ? 'text-ewforange' : 'text-zinc-500' }}">
                          {{ $row->jumlah_pelamar }}
                        </p>
                        <p class="text-[10px] text-zinc-400">Orang</p>
                      </div>
                    </div>

                    <!-- Kanan: Tombol Edit -->
                    <div class="flex items-center justify-end xl:justify-center shrink-0">
                      <a href="{{ $editUrl($row) }}"
                         class="inline-flex items-center gap-1.5 rounded-full bg-zinc-900 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-ewforange">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit
                      </a>
                    </div>

                  </div>

                </div>
              </article>
            @endforeach

            @if($rows->isEmpty())
              <div class="rounded-2xl border border-dashed border-zinc-200 py-14 text-center text-zinc-400 text-sm">
                <p class="text-3xl mb-2">📭</p>
                Belum ada lowongan atau program.<br>
                Klik <span class="font-bold text-ewforange">Tambah Baru</span> untuk membuat yang pertama.
              </div>
            @else
              <div x-show="visibleCount === 0" x-cloak class="rounded-2xl border border-dashed border-zinc-200 py-14 text-center text-zinc-400 text-sm">
                <p class="text-3xl mb-2">🔍</p>
                Tidak ada data yang cocok dengan filter atau pencarian.
                <button type="button" @click="reset()" class="block mx-auto mt-3 text-xs font-bold text-ewforange hover:underline">Reset filter</button>
              </div>
            @endif
          </div>

        </section>
      </div>
    </main>
  </div>

  <script>
    document.addEventListener('alpine:init', () => {
      Alpine.data('lowonganIndex', (rows) => ({
        rows: rows,
        filter: 'Semua',
        status: 'Semua',
        q: '',
        tabReady: false,

        visible(i) {
          const r = this.rows[i];
          if (!r) return false;
          return (this.filter === 'Semua' || this.filter === r.jenis)
              && (this.status === 'Semua' || this.status === r.status)
              && r.text.includes(this.q.toLowerCase().trim());
        },

        get visibleCount() {
          return this.rows.filter((_, i) => this.visible(i)).length;
        },

        reset() {
          this.q = '';
          this.status = 'Semua';
          this.moveTab('Semua');
        },

        moveTab(tab, animate = true) {
          const track = this.$refs.track;
          const indicator = this.$refs.indicator;
          const button = this.$refs['tab' + tab];
          if (!track || !indicator || !button) return;

          this.filter = tab;

          const targetX = button.getBoundingClientRect().left - track.getBoundingClientRect().left - 4;
          const targetWidth = button.getBoundingClientRect().width;

          if (typeof gsap === 'undefined') {
            indicator.style.transform = 'translateX(' + targetX + 'px)';
            indicator.style.width = targetWidth + 'px';
            this.tabReady = true;
            return;
          }

          if (!this.tabReady || !animate) {
            gsap.set(indicator, { x: targetX, width: targetWidth });
            this.tabReady = true;
            return;
          }

          const currentX = Number(gsap.getProperty(indicator, 'x')) || 0;
          const currentWidth = Number(gsap.getProperty(indicator, 'width')) || targetWidth;
          const movingRight = targetX > currentX;
          const stretchWidth = movingRight ? targetX - currentX + targetWidth : currentX - targetX + currentWidth;
          const stretchX = movingRight ? currentX : targetX;

          gsap.killTweensOf(indicator);
          gsap.timeline()
            .to(indicator, { x: stretchX, width: stretchWidth, duration: 0.35, ease: 'power2.inOut' })
            .to(indicator, { x: targetX, width: targetWidth, duration: 0.35, ease: 'power3.out' });
        },
      }));
    });
  </script>

  <!-- GSAP & ScrollTrigger -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
  <script>
    gsap.registerPlugin(ScrollTrigger);

    if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
    window.scrollTo(0, 0);

    const $ = (s, c = document) => [...c.querySelectorAll(s)];

    gsap.fromTo('.stat-card-inner', { y: 25, opacity: 0 },
      { y: 0, opacity: 1, duration: 0.8, stagger: 0.15, ease: 'power3.out', delay: 0.2 });

    $('.scroll-rv').forEach((section) => {
      gsap.fromTo(section, { y: 40, opacity: 0 },
        { y: 0, opacity: 1, duration: 0.9, ease: 'power3.out',
          scrollTrigger: { trigger: section, start: 'top 88%', toggleActions: 'play none none none' } });
    });

    $('.count-target').forEach((counter) => {
      const target = parseInt(counter.dataset.target) || 0;
      const obj = { val: 0 };
      gsap.to(obj, {
        val: target, duration: 1.5, ease: 'power1.out',
        scrollTrigger: { trigger: counter, start: 'top 88%', toggleActions: 'play none none none' },
        onUpdate: () => { counter.textContent = Math.round(obj.val); }
      });
    });

    $('.stat-card').forEach((card) => {
      card.addEventListener('pointerenter', () => gsap.to(card, { y: -6, scale: 1.02, duration: 0.3, ease: 'power2.out', overwrite: 'auto' }));
      card.addEventListener('pointerleave', () => gsap.to(card, { y: 0, scale: 1, duration: 0.4, ease: 'power2.out', overwrite: 'auto' }));
    });
  </script>
</body>
</html>