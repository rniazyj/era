<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jadwal Interview - Galeri Magang</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  {{-- Alpine.js: dibutuhkan partials/sidebar.blade.php (lipat/buka sidebar & drawer mobile) --}}
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'] },
          colors: {
            paper: '#faf9fc',
            lime: '#e9f56b',
            brand: '#34d3b0',
            ewforange: '#f97316'
          }
        }
      }
    };
  </script>
  <style>
    .soft-card {
      background: #fff;
      border: 1px solid rgba(24, 24, 27, .06);
      box-shadow: 0 8px 28px rgba(24, 24, 27, .05);
    }
    .panel-kalender {
      background: linear-gradient(160deg, #fff7ed 0%, #ffffff 42%, #fffbf5 100%);
    }
    .panel-agenda {
      background: linear-gradient(160deg, #f0f9ff 0%, #ffffff 45%, #f0fdfa 100%);
    }
    .panel-daftar {
      background: linear-gradient(160deg, #fffbeb 0%, #ffffff 38%, #fff7ed 100%);
    }
    .scroll-rv { opacity: 0; transform: translateY(32px); }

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

    /* ---------- tab filter (sliding pill) ---------- */
    .filter-tabs {
      position: relative;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 4px;
      background: #18181b;
      border-radius: 9999px;
      isolation: isolate;
      max-width: 100%;
      overflow-x: auto;
      scrollbar-width: none;
    }
    .filter-tabs::-webkit-scrollbar { display: none; }
    .filter-tab-indicator {
      position: absolute;
      z-index: 0;
      top: 4px;
      left: 4px;
      height: calc(100% - 8px);
      width: 0;
      border-radius: 9999px;
      background: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,.12);
      pointer-events: none;
      will-change: transform, width;
    }
    .filter-tab {
      position: relative;
      z-index: 1;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 4px;
      padding: 8px 15px;
      border-radius: 9999px;
      font-size: 11px;
      font-weight: 700;
      color: #a1a1aa;
      white-space: nowrap;
      flex-shrink: 0;
      cursor: pointer;
      transition: color .25s ease;
    }
    .filter-tab.active { color: #18181b; }
    .filter-tab:not(.active):hover { color: #fff; }
  </style>
</head>

<body class="bg-paper text-zinc-900 font-sans antialiased overflow-x-hidden">

@php
  $tab = [
    'mendatang'  => 'Mendatang',
    'hariini'    => 'Hari ini',
    'terlewat'   => 'Perlu tindak lanjut',
    'selesai'    => 'Selesai',
    'dibatalkan' => 'Dibatalkan',
    'semua'      => 'Semua',
  ];
  $namaHari = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

  // Helper URL (menjaga pencarian & mode tampilan)
  $url = fn (array $p = []) => route('admin.jadwal.index', array_filter(array_merge(['q' => $cari, 'bulan' => $bulan->format('Y-m'), 'tampil' => $tampil], $p), fn ($v) => $v !== null && $v !== ''));

  $prev = $bulan->copy()->subMonth()->format('Y-m');
  $next = $bulan->copy()->addMonth()->format('Y-m');

  $stats = [
    [
      'warna' => 'orange',
      'label' => 'Hari ini',
      'angka' => $stat['hariini'],
      'ket'   => 'Jadwal berlangsung hari ini',
      'badge' => 'Hari ini',
      'href'  => $url(['tampil' => 'hariini']) . '#daftar',
      'ring'  => 'hover:border-ewforange/40',
      'icon'  => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    ],
    [
      'warna' => 'gray',
      'label' => '7 hari ke depan',
      'angka' => $stat['pekan'],
      'ket'   => 'Agenda pekan berjalan',
      'badge' => 'Mendatang',
      'href'  => $url(['tampil' => 'mendatang']) . '#daftar',
      'ring'  => 'hover:border-zinc-400',
      'icon'  => '<rect x="3" y="4" width="18" height="18" rx="4"/><path d="M16 2v4M8 2v4M3 10h18"/>',
    ],
    [
      'warna' => $stat['terlewat'] > 0 ? 'orange' : 'gray',
      'label' => 'Perlu tindak lanjut',
      'angka' => $stat['terlewat'],
      'ket'   => 'Tanggal lewat, belum selesai',
      'badge' => 'Tindak lanjut',
      'href'  => $url(['tampil' => 'terlewat']) . '#daftar',
      'ring'  => 'hover:border-amber-300',
      'icon'  => '<path d="M12 8v4"/><path d="M12 16h.01"/><path d="M10.3 3.86 1.82 18.14A2 2 0 0 0 3.54 21h16.92a2 2 0 0 0 1.72-2.86L13.7 3.86a2 2 0 0 0-3.4 0Z"/>',
    ],
  ];
@endphp

<div class="flex min-h-screen flex-col lg:flex-row">

  @include('partials.sidebar')

  <main class="min-w-0 w-full flex-1 px-4 sm:px-6 md:px-8 lg:px-10 pt-20 sm:pt-24 lg:pt-10 pb-20 sm:pb-24 space-y-6 sm:space-y-8">

    {{-- Header --}}
    <div class="w-full max-w-6xl mx-auto flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 scroll-rv">
      <div>
        <span class="inline-flex items-center gap-1.5 text-[10px] tracking-[.2em] font-extrabold text-ewforange bg-orange-50 px-3 py-1 rounded-full uppercase">Panel Administrator</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-900 mt-2">Jadwal Interview</h1>
        <p class="text-xs text-zinc-500 mt-1">Atur, ubah, dan pantau jadwal interview semua pelamar.</p>
      </div>
    </div>

    {{-- Notifikasi (error validasi tampil di dalam modal) --}}
    <div class="w-full max-w-6xl mx-auto space-y-3 empty:hidden">
      @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 text-emerald-800 text-xs font-bold px-4 py-3">✓ {{ session('success') }}</div>
      @endif
      @if(session('warning'))
        <div class="rounded-2xl border border-amber-200 bg-amber-50 text-amber-800 text-xs font-bold px-4 py-3">⚠ {{ session('warning') }}</div>
      @endif
    </div>

    {{-- Statistik --}}
    <div class="w-full max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 scroll-rv">
      @foreach($stats as $s)
        <a href="{{ $s['href'] }}"
           class="stat-card stat-card-{{ $s['warna'] }} rounded-[1.75rem] p-5 sm:p-6 shadow-sm text-white block {{ $s['ring'] }}">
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
        </a>
      @endforeach
    </div>

    {{-- ====================================================================== --}}
    {{-- TAMPILAN KALENDER                                                      --}}
    {{-- ====================================================================== --}}

    {{-- Toolbar bulan --}}
    <div class="w-full max-w-6xl mx-auto flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 scroll-rv">
      <div class="flex flex-wrap items-center gap-2">
        <a href="{{ $url(['bulan' => $prev]) }}" aria-label="Bulan sebelumnya" class="w-9 h-9 grid place-items-center rounded-full bg-white border border-black/10 hover:border-ewforange hover:text-ewforange transition font-bold">‹</a>
        <h2 class="min-w-[9.5rem] text-center text-base sm:text-lg font-extrabold tracking-tight text-zinc-900 bg-white border border-black/5 px-4 py-1.5 rounded-full shadow-2xs">{{ $bulan->copy()->locale('id')->translatedFormat('F Y') }}</h2>
        <a href="{{ $url(['bulan' => $next]) }}" aria-label="Bulan berikutnya" class="w-9 h-9 grid place-items-center rounded-full bg-white border border-black/10 hover:border-ewforange hover:text-ewforange transition font-bold">›</a>
        <a href="{{ $url(['bulan' => today()->format('Y-m')]) }}" class="ml-1 px-4 py-2 rounded-full bg-white border border-black/10 text-xs font-bold text-zinc-600 hover:border-ewforange hover:text-ewforange transition">Hari ini</a>
      </div>

      <form method="GET" action="{{ route('admin.jadwal.index') }}" class="flex flex-wrap items-center gap-2">
        <input type="hidden" name="bulan" value="{{ $bulan->format('Y-m') }}">
        <input type="hidden" name="tampil" value="{{ $tampil }}">
        <input type="search" name="q" value="{{ $cari }}" placeholder="Cari nama pelamar…" class="w-full sm:w-64 rounded-full border border-black/10 bg-white px-4 py-2 text-xs font-medium focus:outline-none focus:border-ewforange transition">
        <button class="px-4 py-2 rounded-full bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-bold transition cursor-pointer">Cari</button>
        <button type="button" onclick="bukaFormJadwal({mode:'baru'})" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-full bg-ewforange hover:bg-orange-600 text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
          Atur Jadwal
        </button>
      </form>
    </div>

    <div class="w-full max-w-6xl mx-auto grid grid-cols-1 xl:grid-cols-[minmax(0,1fr)_24rem] gap-6 items-start scroll-rv">

      {{-- Grid kalender --}}
      <div class="soft-card panel-kalender rounded-[1.75rem] p-3 sm:p-5">
        <div class="grid grid-cols-7 mb-2">
          @foreach($namaHari as $i => $h)
            <div class="text-center text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wide py-1 {{ $i >= 5 ? 'text-rose-500' : 'text-orange-900/60' }}">{{ $h }}</div>
          @endforeach
        </div>

        <div class="grid grid-cols-7 gap-1 sm:gap-1.5">
          @foreach(\Carbon\CarbonPeriod::create($awalGrid, $akhirGrid) as $d)
            @php
              $tgl       = $d->toDateString();
              $items     = $kalender->get($tgl, collect());
              $diBulan   = $d->isSameMonth($bulan);
              $adalahIni = $tgl === $hariIni;
              $lalu      = $tgl < $hariIni;
              $label     = $d->copy()->locale('id')->translatedFormat('l, d F Y');
              $butuh     = $items->contains(fn ($x) => $x->terlewat);
            @endphp
            <button type="button"
                    class="sel-hari relative text-left rounded-xl sm:rounded-2xl border p-1.5 sm:p-2 min-h-[3.75rem] sm:min-h-[6.5rem] flex flex-col gap-1 transition hover:-translate-y-0.5 hover:border-ewforange/60 hover:bg-orange-50/70 focus:outline-none focus-visible:ring-2 focus-visible:ring-ewforange cursor-pointer
                           {{ $diBulan ? 'bg-white/90 border-orange-200/50' : 'bg-white/40 border-transparent text-zinc-400' }}"
                    data-tgl="{{ $tgl }}" data-label="{{ $label }}" data-lalu="{{ $lalu ? 1 : 0 }}" data-jumlah="{{ $items->count() }}"
                    aria-label="{{ $label }}, {{ $items->count() }} jadwal" aria-pressed="false">

              <span class="inline-flex items-center justify-center w-6 h-6 sm:w-7 sm:h-7 rounded-full text-[11px] sm:text-xs font-extrabold
                           {{ $adalahIni ? 'bg-ewforange text-white' : ($diBulan ? 'bg-orange-50 text-zinc-800' : 'text-zinc-400') }}">{{ $d->day }}</span>

              @if($butuh)
                <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-amber-500 ring-2 ring-amber-200" title="Ada jadwal yang perlu tindak lanjut"></span>
              @endif

              {{-- Desktop: chip jam + nama --}}
              <div class="hidden sm:flex flex-col gap-1 w-full">
                @foreach($items->take(2) as $x)
                  <span class="truncate rounded-full px-2 py-0.5 text-[10px] font-bold {{ $x->chip_kelas }}">{{ $x->jam }} {{ $x->lamaran->pelamar->name ?? 'Pelamar' }}</span>
                @endforeach
                @if($items->count() > 2)
                  <span class="text-[10px] font-bold text-orange-600 px-1">+{{ $items->count() - 2 }} lagi</span>
                @endif
              </div>

              {{-- Mobile: titik --}}
              @if($items->isNotEmpty())
                <div class="flex sm:hidden flex-wrap gap-0.5">
                  @foreach($items->take(4) as $x)
                    <span class="w-1.5 h-1.5 rounded-full {{ $x->titik_kelas }}"></span>
                  @endforeach
                </div>
              @endif
            </button>
          @endforeach
        </div>

        {{-- Legenda --}}
        <div class="flex flex-wrap gap-x-4 gap-y-1.5 mt-4 pt-3 border-t border-orange-200/40 text-[11px] font-medium text-zinc-600">
          <span class="inline-flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded-full bg-red-600"></i>Terjadwal</span>
          <span class="inline-flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded-full bg-amber-500"></i>Terlewat (perlu tindak lanjut)</span>
          <span class="inline-flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded-full bg-emerald-500"></i>Selesai</span>
          <span class="inline-flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded-full bg-zinc-300"></i>Dibatalkan</span>
        </div>
      </div>

      {{-- Panel agenda tanggal terpilih --}}
      <aside id="panelAgenda" class="soft-card panel-agenda rounded-[1.75rem] p-4 sm:p-5 xl:sticky xl:top-6 space-y-4">
        <div class="flex items-start justify-between gap-3 border-b border-sky-200/60 pb-3">
          <div>
            <p class="text-[10px] font-extrabold tracking-[.18em] text-sky-600 uppercase">✨ Agenda Harian</p>
            <h3 id="panelJudul" class="text-sm font-extrabold text-zinc-900 mt-0.5">—</h3>
            <p id="panelHitung" class="text-[11px] font-semibold text-sky-700/70 mt-0.5"></p>
          </div>
          <button type="button" id="btnTambahHari" class="shrink-0 px-3 py-1.5 rounded-full bg-sky-100 text-sky-700 text-[11px] font-extrabold hover:bg-sky-200/80 transition cursor-pointer">+ Jadwal</button>
        </div>

        <div id="panelIsi" class="space-y-3">
          @foreach($kalender as $tgl => $items)
            <div class="agenda-hari hidden space-y-3" data-tgl="{{ $tgl }}">
              @foreach($items as $j)
                @include('admin.jadwal._kartu', ['j' => $j, 'kompak' => true])
              @endforeach
            </div>
          @endforeach

          <div id="panelKosong" class="hidden rounded-2xl border border-dashed border-sky-200 bg-white/75 px-4 py-8 text-center">
            <p class="text-lg mb-1">🎈</p>
            <p class="text-xs font-bold text-zinc-700">Tidak ada interview di tanggal ini</p>
            <p class="text-[11px] text-zinc-400 mt-1">Klik "+ Jadwal" untuk menambahkan.</p>
          </div>
        </div>
      </aside>
    </div>

    <script>
      (function () {
        const sel    = [...document.querySelectorAll('.sel-hari')];
        const isi    = [...document.querySelectorAll('.agenda-hari')];
        const judul  = document.getElementById('panelJudul');
        const hitung = document.getElementById('panelHitung');
        const kosong = document.getElementById('panelKosong');
        const tambah = document.getElementById('btnTambahHari');
        const panel  = document.getElementById('panelAgenda');
        let aktif = null;

        function pilih(tgl, gulir) {
          const sel1 = sel.find(s => s.dataset.tgl === tgl);
          if (!sel1) return;
          aktif = tgl;

          sel.forEach(s => {
            const on = s === sel1;
            s.setAttribute('aria-pressed', on ? 'true' : 'false');
            s.classList.toggle('ring-2', on);
            s.classList.toggle('ring-ewforange', on);
            s.classList.toggle('bg-orange-50', on);
          });

          let ada = 0;
          isi.forEach(b => {
            const cocok = b.dataset.tgl === tgl;
            b.classList.toggle('hidden', !cocok);
            if (cocok) ada = b.children.length;
          });

          judul.textContent  = sel1.dataset.label;
          hitung.textContent = ada ? ada + ' jadwal' : '';
          kosong.classList.toggle('hidden', ada > 0);
          tambah.classList.toggle('hidden', sel1.dataset.lalu === '1');   // tidak bisa menjadwal di masa lalu

          if (gulir && window.innerWidth < 1280) panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        sel.forEach(s => s.addEventListener('click', () => pilih(s.dataset.tgl, true)));
        tambah.addEventListener('click', () => bukaFormJadwal({ mode: 'baru', tgl: aktif }));

        pilih(@json($pilih), false);
      })();
    </script>

    {{-- ====================================================================== --}}
    {{-- DAFTAR INTERVIEW (di bawah kalender)                                   --}}
    {{-- ====================================================================== --}}
    <section id="daftar" class="w-full max-w-6xl mx-auto scroll-mt-6 soft-card panel-daftar rounded-[1.75rem] p-5 sm:p-7 space-y-6 scroll-rv">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-amber-200/60 pb-4">
        <div>
          <h2 class="text-lg sm:text-xl font-extrabold tracking-tight text-zinc-900">🎯 Daftar Interview</h2>
          <p class="text-xs text-zinc-500 mt-0.5">Semua jadwal, dikelompokkan per tanggal. Gunakan tab untuk menyaring.</p>
        </div>
        <span class="self-start sm:self-auto rounded-full bg-amber-100/90 border border-amber-200 px-3.5 py-1.5 text-xs font-extrabold text-amber-800">
          {{ $perTanggal->flatten(1)->count() }} Jadwal
        </span>
      </div>

      {{-- Filter & pencarian (sliding pill) --}}
      <div>
        <div class="filter-tabs" data-jadwal-tabs>
          <div class="filter-tab-indicator" data-jadwal-indicator></div>
          @foreach($tab as $kode => $label)
            <a href="{{ $url(['tampil' => $kode]) . '#daftar' }}"
               data-jadwal-tab
               class="filter-tab {{ $tampil === $kode ? 'active' : '' }}">{{ $label }}</a>
          @endforeach
        </div>
      </div>

      {{-- Agenda per tanggal --}}
      <div class="space-y-8">
        @forelse($perTanggal as $tgl => $items)
          @php $c = \Carbon\Carbon::parse($tgl)->locale('id'); @endphp
          <section class="rounded-2xl border border-amber-200/70 bg-white/85 p-4 sm:p-5 space-y-3.5">
            <div class="flex items-center gap-3">
              <h3 class="text-sm font-extrabold text-zinc-900">{{ $c->translatedFormat('l, d F Y') }}</h3>
              @if($c->isToday())
                <span class="text-[10px] font-extrabold bg-ewforange text-white px-2.5 py-1 rounded-full">🌟 Hari ini</span>
              @elseif($c->isTomorrow())
                <span class="text-[10px] font-bold bg-amber-100 text-amber-800 px-2.5 py-1 rounded-full">🎈 Besok</span>
              @endif
              <span class="flex-1 h-px bg-amber-200/60"></span>
              <span class="rounded-full bg-amber-50 border border-amber-200/70 px-2.5 py-0.5 text-[11px] font-bold text-amber-700">{{ $items->count() }} jadwal</span>
            </div>

            <div class="space-y-3">
              @foreach($items as $j)
                @include('admin.jadwal._kartu', ['j' => $j])
              @endforeach
            </div>
          </section>
        @empty
          <div class="rounded-3xl border border-dashed border-amber-300/80 bg-white/75 px-6 py-14 text-center">
            <p class="text-2xl mb-1">🎈</p>
            <p class="text-sm font-bold text-zinc-700">Belum ada jadwal pada tampilan ini</p>
            <p class="text-xs text-zinc-400 mt-1">Klik "Atur Jadwal" untuk menjadwalkan interview pelamar.</p>
          </div>
        @endforelse
      </div>
    </section>

  </main>
</div>

{{-- Modal form tunggal (juga dipakai halaman detail pelamar) --}}
@include('admin.jadwal._form-jadwal', ['lamaranOpsi' => $lamaranOpsi])

{{-- GSAP & ScrollTrigger --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<script>
  (function () {
    const track = document.querySelector('[data-jadwal-tabs]');
    const indicator = document.querySelector('[data-jadwal-indicator]');
    const tabLinks = track ? [...track.querySelectorAll('[data-jadwal-tab]')] : [];
    let navigating = false;

    const getTabMetrics = (el) => {
      const tRect = track.getBoundingClientRect();
      const bRect = el.getBoundingClientRect();
      return {
        x: bRect.left - tRect.left - 4,
        width: bRect.width
      };
    };

    const syncActiveIndicator = (animate = false) => {
      const activeTab = tabLinks.find((el) => el.classList.contains('active'));
      if (!track || !indicator || !activeTab) return;
      const { x, width } = getTabMetrics(activeTab);

      if (typeof gsap === 'undefined') {
        indicator.style.transform = 'translateX(' + x + 'px)';
        indicator.style.width = width + 'px';
        return;
      }

      gsap.killTweensOf(indicator);
      if (!animate) {
        gsap.set(indicator, { x, width });
        return;
      }
      gsap.to(indicator, { x, width, duration: 0.35, ease: 'power3.out' });
    };

    if (track && indicator && tabLinks.length) {
      requestAnimationFrame(() => syncActiveIndicator(false));
      window.addEventListener('resize', () => syncActiveIndicator(false));
      window.addEventListener('pageshow', () => {
        navigating = false;
        syncActiveIndicator(false);
      });

      tabLinks.forEach((el) => {
        el.addEventListener('click', (e) => {
          if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
          if (navigating) {
            e.preventDefault();
            return;
          }

          const href = el.getAttribute('href');
          if (!href || href === '#') return;

          if (el.classList.contains('active')) return;

          e.preventDefault();
          navigating = true;

          tabLinks.forEach((t) => t.classList.remove('active'));
          el.classList.add('active');

          const { x: targetX, width: targetWidth } = getTabMetrics(el);
          const go = () => {
            window.location.href = href;
          };

          if (typeof gsap === 'undefined') {
            indicator.style.transform = 'translateX(' + targetX + 'px)';
            indicator.style.width = targetWidth + 'px';
            setTimeout(go, 140);
            return;
          }

          const currentX = Number(gsap.getProperty(indicator, 'x')) || 0;
          const currentWidth = Number(gsap.getProperty(indicator, 'width')) || targetWidth;
          const movingRight = targetX > currentX;
          const stretchWidth = movingRight
            ? (targetX - currentX) + targetWidth
            : (currentX - targetX) + currentWidth;
          const stretchX = movingRight ? currentX : targetX;

          gsap.killTweensOf(indicator);
          gsap.timeline({ onComplete: go })
            .to(indicator, { x: stretchX, width: stretchWidth, duration: 0.24, ease: 'power2.inOut' })
            .to(indicator, { x: targetX, width: targetWidth, duration: 0.26, ease: 'power3.out' });
        });
      });
    }

    if (typeof gsap === 'undefined') return;
    if (typeof ScrollTrigger !== 'undefined') gsap.registerPlugin(ScrollTrigger);

    gsap.fromTo('.stat-card-inner',
      { y: 24, opacity: 0 },
      { y: 0, opacity: 1, duration: 0.75, stagger: 0.12, ease: 'power3.out', delay: 0.15 }
    );

    const $ = (s, c = document) => [...c.querySelectorAll(s)];

    $('.scroll-rv').forEach((section) => {
      if (typeof ScrollTrigger !== 'undefined') {
        gsap.fromTo(section,
          { y: 36, opacity: 0 },
          { y: 0, opacity: 1, duration: 0.85, ease: 'power3.out',
            scrollTrigger: { trigger: section, start: 'top 90%', toggleActions: 'play none none none' } }
        );
      } else {
        gsap.to(section, { y: 0, opacity: 1, duration: 0.6 });
      }
    });

    $('.count-target').forEach((counter) => {
      const target = parseInt(counter.dataset.target, 10) || 0;
      const obj = { val: 0 };
      const anim = {
        val: target, duration: 1.3, ease: 'power1.out',
        onUpdate: () => { counter.textContent = Math.round(obj.val); }
      };
      if (typeof ScrollTrigger !== 'undefined') {
        gsap.to(obj, { ...anim, scrollTrigger: { trigger: counter, start: 'top 90%', toggleActions: 'play none none none' } });
      } else {
        gsap.to(obj, anim);
      }
    });

    $('.stat-card').forEach((card) => {
      card.addEventListener('pointerenter', () => {
        gsap.to(card, { y: -6, scale: 1.02, duration: 0.3, ease: 'power2.out', overwrite: 'auto' });
      });
      card.addEventListener('pointerleave', () => {
        gsap.to(card, { y: 0, scale: 1, duration: 0.4, ease: 'power2.out', overwrite: 'auto' });
      });
    });
  })();
</script>

</body>
</html>