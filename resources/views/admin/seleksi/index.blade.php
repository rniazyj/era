@php
  $has = fn ($name) => \Illuminate\Support\Facades\Route::has($name);

  $detailUrl = fn ($row) => $has('admin.pelamar.show') ? route('admin.pelamar.show', $row->id) : '#';
  $statusUrl = fn ($row) => $has('admin.pelamar.status') ? route('admin.pelamar.status', $row->id) : '#';

  $statusList = $statusList ?? ['diajukan', 'diproses', 'diterima', 'ditolak'];

  // Data dari SeleksiController@index
  $rows = collect($items ?? [])->map(fn ($r) => (object) $r);

  $total  = $rows->count();
  $jumlah = fn ($st) => $rows->where('status', $st)->count();

  $fmt = fn ($d) => $d ? \Carbon\Carbon::parse($d)->locale('id')->translatedFormat('d M Y') : '-';

  $stats = [
    ['warna' => 'orange', 'label' => 'Total Pelamar', 'angka' => $total, 'ket' => 'Lamaran masuk', 'badge' => 'Lamaran',
     'icon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
    ['warna' => 'gray', 'label' => 'Perlu Ditinjau', 'angka' => $jumlah('diajukan'), 'ket' => 'Menunggu review', 'badge' => 'Diajukan',
     'icon' => '<path d="M12 8v4"/><path d="M12 16h.01"/><path d="M10.3 3.86 1.82 18.14A2 2 0 0 0 3.54 21h16.92a2 2 0 0 0 1.72-2.86L13.7 3.86a2 2 0 0 0-3.4 0Z"/>'],
    ['warna' => 'orange', 'label' => 'Sedang Diproses', 'angka' => $jumlah('diproses'), 'ket' => 'Tahap seleksi', 'badge' => 'Diproses',
     'icon' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>'],
    ['warna' => 'gray', 'label' => 'Diterima', 'angka' => $jumlah('diterima'), 'ket' => 'Lolos seleksi', 'badge' => 'Diterima',
     'icon' => '<circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/>'],
  ];

  $jsPelamar = $rows->map(fn ($r) => [
      'id'     => $r->id,
      'nama'   => $r->nama ?? '',
      'email'  => $r->email ?? '',
      'posisi' => $r->posisi ?? '',
      'jenis'  => strtolower(trim((string) ($r->jenis ?? 'kerja'))),
      'status' => strtolower((string) ($r->status ?? 'diajukan')),
      't'      => strtolower(($r->nama ?? '') . ' ' . ($r->posisi ?? '') . ' ' . ($r->email ?? '') . ' ' . ($r->jenis ?? '')),
  ])->values();
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Kelola Lamaran - Galeri Magang</title>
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
    .scroll-rv { opacity: 0; transform: translateY(32px); }
    .field {
      width: 100%;
      border-radius: 9999px;
      border: 1.5px solid #e4e4e7;
      background: #fafafa;
      padding: .62rem 1rem;
      font-size: .8rem;
      font-weight: 500;
      color: #18181b;
      outline: none;
      transition: all .2s;
    }
    .field:focus {
      border-color: #f97316;
      background: #fff;
      box-shadow: 0 0 0 4px rgba(249, 115, 22, .14);
    }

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

  <div class="flex min-h-screen flex-col lg:flex-row">

    @include('partials.sidebar')

    <main class="min-w-0 w-full flex-1 px-4 sm:px-6 md:px-8 lg:px-10 pt-20 sm:pt-24 lg:pt-10 pb-20 sm:pb-24 space-y-6 sm:space-y-8">

      <div class="w-full max-w-6xl mx-auto space-y-6 sm:space-y-8 min-w-0"
           x-data="daftarPelamarMasuk(@js($jsPelamar))">

        <!-- HEADER HALAMAN -->
        <div class="scroll-rv min-w-0">
          <span class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[.18em] text-ewforange">
            Panel Administrator
          </span>
          <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-900 break-words">Kelola Lamaran</h1>
          <p class="mt-1 text-xs text-zinc-500">Pantau ringkasan seleksi dan kelola seluruh lamaran yang masuk.</p>
        </div>

        @if(session('success'))
          <div class="scroll-rv rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-bold text-emerald-700">
            ✓ {{ session('success') }}
          </div>
        @endif

        @if($errors->any())
          <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700">
            <p class="font-extrabold mb-1">Periksa kembali:</p>
            <ul class="list-disc pl-5 space-y-0.5 font-medium">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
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

        <!-- SECTION: DAFTAR PELAMAR MASUK -->
        <section class="soft-card scroll-rv rounded-[1.75rem] p-5 sm:p-7 space-y-5 min-w-0">

          <!-- Header Section + Badge Jumlah -->
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-zinc-100 pb-4">
            <div>
              <h2 class="text-lg sm:text-xl font-extrabold text-zinc-900">Daftar Lamaran Masuk</h2>
              <p class="text-xs text-zinc-400">Tinjau pelamar berdasarkan status seleksi, jenis lamaran, atau pencarian.</p>
            </div>
            <span class="self-start sm:self-auto rounded-full bg-orange-50 px-3.5 py-1.5 text-xs font-extrabold text-ewforange">
              <span x-text="filteredCount"></span> / {{ $total }} Pelamar
            </span>
          </div>

          <!-- Tab Status (Sliding Pill) + Dropdown Jenis (Magang / Kerja) + Search -->
          <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">
            <div class="filter-tabs" x-ref="track" x-init="$nextTick(() => moveTab('Semua', false))">
              <div class="filter-tab-indicator" x-ref="indicator"></div>

              <button type="button" x-ref="tabSemua" @click="moveTab('Semua')" :class="{ 'active': fStatus === 'Semua' }" class="filter-tab">
                Semua <span class="opacity-60">({{ $total }})</span>
              </button>

              @foreach($statusList as $st)
                <button type="button" x-ref="tab{{ ucfirst($st) }}" @click="moveTab('{{ ucfirst($st) }}')" :class="{ 'active': fStatus === '{{ $st }}' }" class="filter-tab">
                  {{ ucfirst($st) }} <span class="opacity-60">({{ $jumlah($st) }})</span>
                </button>
              @endforeach
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 shrink-0">
              <!-- Dropdown Jenis: Magang atau Kerja -->
              <select x-model="fJenis"
                      aria-label="Filter jenis lamaran"
                      class="field sm:w-44 cursor-pointer font-bold text-zinc-700">
                <option value="semua">Semua Jenis</option>
                <option value="magang">Magang</option>
                <option value="kerja">Kerja</option>
              </select>

              <!-- Search -->
              <div class="relative w-full sm:w-64">
                <svg class="w-4 h-4 text-zinc-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
                <input type="text" x-model="q" placeholder="Cari nama, posisi, atau email..." class="field !pl-10">
              </div>
            </div>
          </div>

          <!-- Daftar Pelamar Berwarna -->
          <div class="space-y-3">
            @forelse($rows as $idx => $row)
              @php
                $stKey = strtolower((string) ($row->status ?? 'diajukan'));
                $isMagang = strtolower((string) ($row->jenis ?? 'kerja')) === 'magang';
                $statusStyle = match ($stKey) {
                  'diproses' => [
                    'badge' => 'bg-sky-100 text-sky-800 border-sky-200',
                    'dot'   => 'bg-sky-500',
                    'nama'  => 'text-sky-950',
                  ],
                  'diterima' => [
                    'badge' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                    'dot'   => 'bg-emerald-500',
                    'nama'  => 'text-emerald-950',
                  ],
                  'ditolak'  => [
                    'badge' => 'bg-rose-100 text-rose-800 border-rose-200',
                    'dot'   => 'bg-rose-500',
                    'nama'  => 'text-rose-950',
                  ],
                  default    => [
                    'badge' => 'bg-amber-100 text-amber-800 border-amber-200',
                    'dot'   => 'bg-amber-500',
                    'nama'  => 'text-amber-950',
                  ],
                };
              @endphp

              <div x-show="rowVisible({{ $idx }})"
                   class="rounded-2xl border p-4 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3.5 transition hover:-translate-y-0.5 {{ $isMagang ? 'border-orange-200/90 bg-gradient-to-r from-orange-50/75 via-amber-50/35 to-white hover:border-orange-300' : 'border-zinc-200/90 bg-gradient-to-r from-zinc-100/75 via-zinc-50/45 to-white hover:border-zinc-300' }}">
                <div class="min-w-0 space-y-1">
                  <div class="flex flex-wrap items-center gap-2">
                    <p class="text-sm font-extrabold break-words {{ $statusStyle['nama'] }}">{{ $row->nama }}</p>

                    <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[10px] font-extrabold {{ $isMagang ? 'bg-orange-100 text-orange-700' : 'bg-zinc-200/85 text-zinc-800' }}">
                      {{ $isMagang ? '🎓 Magang' : '💼 Kerja' }}
                    </span>

                    <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[10px] font-bold capitalize {{ $statusStyle['badge'] }}">
                      <i class="h-1.5 w-1.5 rounded-full {{ $statusStyle['dot'] }}"></i>
                      {{ $row->status }}
                    </span>
                  </div>

                  <p class="text-xs font-bold {{ $isMagang ? 'text-orange-900/80' : 'text-zinc-700' }} break-words">
                    {{ $row->posisi }}
                  </p>

                  <p class="text-[11px] text-zinc-500 break-all">
                    {{ $row->email }} · <span class="text-zinc-400">Dikirim {{ $fmt($row->tgl) }}</span>
                  </p>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-2 shrink-0">
                  <a href="{{ $detailUrl($row) }}"
                     class="inline-flex items-center rounded-full bg-zinc-900 hover:bg-ewforange px-4 py-2 text-[11px] font-bold text-white transition">
                    Selengkapnya
                  </a>

                  <form method="POST" action="{{ $statusUrl($row) }}">
                    @csrf
                    @method('PATCH')
                    <select name="status"
                            @change="ubahStatus($el, @js($row->nama))"
                            class="rounded-full border border-zinc-200 bg-white hover:border-ewforange px-3 py-2 text-[11px] font-bold text-zinc-700 focus:outline-none focus:border-ewforange cursor-pointer capitalize">
                      <option value="" selected disabled>Ubah status</option>
                      @foreach($statusList as $st)
                        @if($st !== $row->status)
                          <option value="{{ $st }}">{{ ucfirst($st) }}</option>
                        @endif
                      @endforeach
                    </select>
                  </form>
                </div>
              </div>
            @empty
              <div class="rounded-2xl border border-dashed border-zinc-200 py-12 text-center text-zinc-400 text-sm">
                <p class="text-3xl mb-2">📭</p>
                Belum ada pelamar yang mengirim lamaran.
              </div>
            @endforelse

            @if($rows->count() > 0)
              <div x-show="filteredCount === 0" x-cloak class="rounded-2xl border border-dashed border-zinc-200 py-12 text-center text-zinc-400 text-sm">
                <p class="text-3xl mb-2">🔍</p>
                Tidak ada pelamar yang cocok dengan filter status, jenis lamaran, atau pencarian.
                <button type="button" @click="fJenis = 'semua'; q = ''; moveTab('Semua')" class="block mx-auto mt-3 text-xs font-bold text-ewforange hover:underline">
                  Reset filter
                </button>
              </div>
            @endif
          </div>

        </section>

      </div>
    </main>
  </div>

  <script>
    document.addEventListener('alpine:init', () => {
      Alpine.data('daftarPelamarMasuk', (pelamar) => ({
        pelamar: pelamar,
        fStatus: 'Semua',
        fJenis: 'semua',
        q: '',
        tabReady: false,

        moveTab(tab, animate = true) {
          const track = this.$refs.track;
          const indicator = this.$refs.indicator;
          const button = this.$refs['tab' + tab];
          if (!track || !indicator || !button) return;

          const status = tab === 'Semua' ? 'Semua' : tab.toLowerCase();
          this.fStatus = status;

          const trackRect = track.getBoundingClientRect();
          const buttonRect = button.getBoundingClientRect();
          const targetX = buttonRect.left - trackRect.left - 4;
          const targetWidth = buttonRect.width;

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

        rowVisible(idx) {
          const p = this.pelamar[idx];
          if (!p) return false;
          const keyword = this.q.toLowerCase().trim();
          return (this.fStatus === 'Semua' || this.fStatus === p.status)
              && (this.fJenis === 'semua' || this.fJenis === p.jenis)
              && (!keyword || p.t.includes(keyword));
        },

        get filteredCount() {
          return this.pelamar.filter((_, i) => this.rowVisible(i)).length;
        },

        ubahStatus(el, nama) {
          if (!el.value) return;
          const label = el.options[el.selectedIndex].text;
          if (confirm('Ubah status lamaran ' + nama + ' menjadi "' + label + '"?')) {
            el.form.submit();
          } else {
            el.value = '';
          }
        },
      }));
    });
  </script>

  <!-- GSAP & ScrollTrigger -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
  <script>
    gsap.registerPlugin(ScrollTrigger);

    gsap.fromTo('.stat-card-inner',
      { y: 25, opacity: 0 },
      { y: 0, opacity: 1, duration: 0.8, stagger: 0.15, ease: 'power3.out', delay: 0.2 }
    );

    if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
    window.scrollTo(0, 0);

    const $ = (s, c = document) => [...c.querySelectorAll(s)];

    $('.scroll-rv').forEach((section) => {
      gsap.fromTo(section,
        { y: 40, opacity: 0 },
        { y: 0, opacity: 1, duration: 0.9, ease: 'power3.out',
          scrollTrigger: { trigger: section, start: 'top 88%', toggleActions: 'play none none none' } }
      );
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
      card.addEventListener('pointerenter', () => {
        gsap.to(card, { y: -6, scale: 1.02, duration: 0.3, ease: 'power2.out', overwrite: 'auto' });
      });
      card.addEventListener('pointerleave', () => {
        gsap.to(card, { y: 0, scale: 1, duration: 0.4, ease: 'power2.out', overwrite: 'auto' });
      });
    });
  </script>
</body>
</html>