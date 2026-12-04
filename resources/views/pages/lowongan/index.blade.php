{{--
  Halaman Lowongan Kerja (route: lowongan.index)
  Letakkan sebagai view index lowongan (mis. resources/views/pages/lowongan/index.blade.php, sesuai yang dipakai LowonganController).

  - Navbar & footer diambil dari partials (partials.navbar, partials.footer).
  - Tidak ada hero lagi: halaman langsung mulai dari bagian utama.
  - Data lowongan diambil dari $daftarLowongan
    (field yang dipakai: id, judul, huruf, kategori, posisi, urgent, status, gaji, gaji_max, deskripsi).
    Tombol "Lamar" menuju route('lowongan.show', id), jadi id harus cocok dengan data di database.
--}}
@php
  use Illuminate\Support\Str;

  $totalPosisi = array_sum(array_column($daftarLowongan, 'posisi'));

  $panah = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M7 17 17 7M8 7h9v9"/></svg>';

  $jobPalettes = [
      ['bg' => 'linear-gradient(155deg,#ffffff 0%,#fff7ed 65%,#ffedd5 135%)', 'badge' => 'bg-[#e9f56b] text-zinc-900', 'icon' => 'bg-orange-500 text-white'],
      ['bg' => 'linear-gradient(155deg,#ffffff 0%,#faf9fc 60%,#fed7aa 135%)', 'badge' => 'bg-orange-100 text-orange-700', 'icon' => 'bg-zinc-900 text-white'],
      ['bg' => 'linear-gradient(155deg,#fff7ed 0%,#fed7aa 75%,#fdba74 140%)', 'badge' => 'bg-white text-zinc-900', 'icon' => 'bg-orange-500 text-white'],
  ];
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lowongan Kerja - PT Equityworld Futures</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: { extend: {
        fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'], head: ['Outfit', '"Plus Jakarta Sans"', 'sans-serif'] },
        colors: { ink: '#141414', sand: '#fff7ed', ewforange: '#f97316', lime: '#e9f56b' }
      } }
    };
  </script>
  {{-- Animasi aktif hanya kalau pengguna tidak meminta "reduced motion" --}}
  <script>if (!matchMedia('(prefers-reduced-motion: reduce)').matches) document.documentElement.classList.add('js');</script>
  <style>
    :root { --spring: cubic-bezier(.34, 1.56, .64, 1); }
    html.js .rv { opacity: 0; }
    html.js .job { opacity: 0; }

    body.gm-lowongan-theme {
      background-color: #faf9fc;
      background-image:
        radial-gradient(rgba(249, 115, 22, .16) 1.4px, transparent 1.4px),
        linear-gradient(rgba(17, 17, 17, .03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(17, 17, 17, .03) 1px, transparent 1px);
      background-size: 28px 28px, 44px 44px, 44px 44px;
      color: #18181b;
    }

    .pattern-dots {
      background-image: radial-gradient(rgba(249, 115, 22, .22) 1.5px, transparent 1.5px);
      background-size: 22px 22px;
    }

    .pattern-stripes {
      background-image: repeating-linear-gradient(
        -45deg,
        rgba(249, 115, 22, .11) 0,
        rgba(249, 115, 22, .11) 6px,
        transparent 6px,
        transparent 16px
      );
    }

    .sticker-pill {
      display: inline-flex;
      align-items: center;
      gap: .35rem;
      padding: .35rem .85rem;
      border-radius: 9999px;
      background: #fff;
      color: #111;
      border: 2px solid #111;
      box-shadow: 3px 3px 0 #111;
      font-size: 10px;
      font-weight: 800;
      letter-spacing: .14em;
      text-transform: uppercase;
    }

    /* tombol: membal, tertekan, ada bayangan tegas */
    .press {
      border: 2px solid #111;
      box-shadow: 3px 3px 0 #111;
      transition: background .2s, color .2s, border-color .2s, box-shadow .2s, transform .2s;
      -webkit-tap-highlight-color: transparent;
    }
    .press:hover {
      transform: translate(-1px, -1px);
      box-shadow: 4px 4px 0 #f97316;
    }
    .press.dk:hover {
      box-shadow: 4px 4px 0 #111;
    }
    .press:active {
      transform: translate(1px, 1px);
      box-shadow: 1px 1px 0 #111;
      transition-duration: .08s;
    }
    .press:focus-visible { outline: 2px solid #141414; outline-offset: 3px; }

    /* filter */
    .switch {
      position: relative;
      width: 2.85rem;
      height: 1.65rem;
      border-radius: 99px;
      background: #e4e4e7;
      border: 2px solid #111;
      box-shadow: 2px 2px 0 #111;
      transition: background .25s;
      flex: none;
    }
    .switch::after {
      content: "";
      position: absolute;
      top: .16rem;
      left: .16rem;
      width: 1.1rem;
      height: 1.1rem;
      border-radius: 50%;
      background: #fff;
      border: 1.5px solid #111;
      transition: transform .35s var(--spring);
    }
    .switch[aria-checked="true"] { background: #f97316; }
    .switch[aria-checked="true"]::after { transform: translateX(1.15rem); }

    /* baris lowongan: gaya stiker/bento selaras dengan home */
    .job {
      position: relative;
      overflow: hidden;
      isolation: isolate;
      cursor: pointer;
      border: 2px solid #111;
      box-shadow: 5px 5px 0 #111;
      transition: color .35s, box-shadow .25s, transform .25s;
    }
    .job::before {
      content: "";
      position: absolute;
      inset: 0;
      background: #141414;
      transform: scaleX(0);
      transform-origin: left;
      transition: transform .55s cubic-bezier(.2,.8,.2,1);
      z-index: -1;
    }
    .job:hover::before, .job:focus-visible::before { transform: scaleX(1); }
    .job:hover, .job:focus-visible {
      color: #fff;
      outline: none;
      transform: translate(-2px, -2px);
      box-shadow: 7px 7px 0 #f97316;
    }
    .job .j-muted { transition: color .35s; }
    .job:hover .j-muted, .job:focus-visible .j-muted { color: rgba(255,255,255,.72); }
    .job .j-chip { transition: background .35s, border-color .35s, color .35s; }
    .job:hover .j-chip, .job:focus-visible .j-chip { background: rgba(255,255,255,.12); border-color: rgba(255,255,255,.28); color: #fff; }
    .job .j-arrow {
      border: 2px solid #111;
      box-shadow: 2px 2px 0 #111;
      transition: background .35s, color .35s, transform .5s var(--spring);
    }
    .job:hover .j-arrow, .job:focus-visible .j-arrow { background: #f97316; color: #141414; transform: rotate(45deg); }

    /* drawer detail */
    #drawer { pointer-events: none; }
    #drawer.open { pointer-events: auto; }
    #drawerBg { opacity: 0; transition: opacity .35s; }
    #drawer.open #drawerBg { opacity: 1; }
    #drawerPanel {
      transform: translateX(100%);
      border-left: 2px solid #111;
      transition: transform .55s cubic-bezier(.2,.9,.2,1);
    }
    #drawer.open #drawerPanel { transform: none; }

    /* alur seleksi */
    #flowFill { transform-origin: 0 50%; }
    .js #flowFill { transform: scaleX(0); }
    .flow-step .dot {
      border: 2px solid #111;
      box-shadow: 3px 3px 0 #111;
      transition: background .4s, color .4s, border-color .4s, transform .5s var(--spring);
    }
    .flow-step.on .dot, html:not(.js) .flow-step .dot { background: #f97316; border-color: #111; color: #fff; transform: scale(1.08); }

    /* FAQ */
    .faq-card {
      border: 2px solid #111;
      box-shadow: 4px 4px 0 #111;
      transition: background .3s, box-shadow .25s, transform .25s;
    }
    .faq-card:hover {
      transform: translate(-1px, -1px);
      box-shadow: 5px 5px 0 #f97316;
    }
    .faq-card.open { background: linear-gradient(155deg, #fff7ed 0%, #fed7aa 140%); box-shadow: 5px 5px 0 #f97316; }
    .faq-content { display: grid; grid-template-rows: 0fr; transition: grid-template-rows .35s ease; }
    .faq-content.open { grid-template-rows: 1fr; }
    .faq-inner { overflow: hidden; }
    .faq-btn .plus {
      border: 1.5px solid #111;
      transition: transform .35s var(--spring), background .25s, color .25s;
    }
    .faq-btn.active .plus { transform: rotate(45deg); background: #f97316; color: #fff; }

    /* marquee & animasi dekoratif */
    @keyframes mq { to { transform: translateX(-50%); } }
    .mq-track { display: flex; width: max-content; animation: mq 38s linear infinite; }
    .mq:hover .mq-track { animation-play-state: paused; }
    @keyframes floaty { 0%, 100% { transform: translateY(0) rotate(var(--r, 0deg)); } 50% { transform: translateY(-10px) rotate(var(--r, 0deg)); } }

    @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; } html { scroll-behavior: auto; } }
  </style>
</head>
<body class="gm-lowongan-theme overflow-x-hidden font-sans text-zinc-900 antialiased">

@include('partials.navbar')

<main class="relative z-10 pt-28">

  {{-- ============ DAFTAR LOWONGAN (langsung tanpa hero) ============ --}}
  <section id="daftar" class="mx-auto max-w-7xl px-6 pb-24 md:px-10">
    <div class="rv relative mb-10 overflow-hidden rounded-[2rem] border-2 border-zinc-900 p-6 shadow-[6px_6px_0_#111] md:p-9"
         style="background:linear-gradient(120deg,#fff7ed 0%,#ffffff 52%,#ffedd5 100%)">
      <div class="pattern-dots pointer-events-none absolute inset-0 opacity-65" aria-hidden="true"></div>
      <div class="relative flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
        <div class="max-w-4xl">
          <div class="flex flex-wrap items-center gap-2.5">
            <span class="sticker-pill" style="rotate:-2deg">
              <span class="h-2 w-2 rounded-full bg-orange-500"></span>
              Lowongan kerja · Surabaya, On-Site
            </span>
            <span class="inline-block rounded-full border-2 border-zinc-900 bg-[#e9f56b] px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-zinc-900 shadow-[2px_2px_0_#111]" style="rotate:2deg">
              {{ $totalPosisi }} Posisi Terbuka
            </span>
          </div>
          <h1 class="mt-4 font-head text-3xl font-extrabold leading-[1.35] tracking-tight text-zinc-900 md:text-5xl md:leading-[1.3]">
            Posisi yang
            <span class="box-decoration-clone rounded-2xl border-2 border-zinc-900 bg-[#e9f56b] px-3.5 py-1 text-zinc-900 shadow-[3px_3px_0_#111]">sedang dibuka.</span>
          </h1>
          <p class="mt-4 text-sm font-semibold text-zinc-700">
            {{ count($daftarLowongan) }} lowongan · {{ $totalPosisi }} posisi terbuka · Trillium Office &amp; Residence, Surabaya
          </p>
        </div>
        <p class="max-w-xs rounded-2xl border-2 border-zinc-900 bg-white/90 p-4 text-xs font-semibold leading-relaxed text-zinc-700 shadow-[3px_3px_0_#111]">
          Klik salah satu posisi untuk melihat ringkasan tanpa meninggalkan halaman ini.
        </p>
      </div>
    </div>

    <div class="grid gap-8 lg:grid-cols-[18rem_1fr]">
      {{-- Filter --}}
      <aside class="rv lg:sticky lg:top-24 lg:self-start">
        <div class="rounded-[1.75rem] border-2 border-zinc-900 bg-white p-5 shadow-[5px_5px_0_#111]" style="background:linear-gradient(160deg,#fff7ed 0%,#ffffff 65%,#ffedd5 140%)">
          <span class="sticker-pill mb-4" style="rotate:-1deg">Filter Pencarian</span>

          <label class="mb-4 flex items-center gap-2 rounded-full border-2 border-zinc-900/20 bg-white px-4 py-2.5 focus-within:border-zinc-900">
            <svg class="h-4 w-4 shrink-0 text-orange-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <input type="text" id="q" class="w-full bg-transparent text-sm font-medium text-zinc-900 outline-none placeholder:text-zinc-400" placeholder="Cari posisi / keahlian..." autocomplete="off">
          </label>

          <div class="mt-4 flex items-center justify-between gap-3 rounded-2xl border-2 border-zinc-900 bg-white px-4 py-3 shadow-[2px_2px_0_#111]">
            <span class="text-sm font-bold text-zinc-900">Hanya yang urgent</span>
            <button type="button" id="swUrgent" class="switch" role="switch" aria-checked="false" aria-label="Hanya yang urgent"></button>
          </div>

          <label class="mt-4 block">
            <span class="mb-1.5 block text-[11px] font-extrabold uppercase tracking-[.12em] text-zinc-600">Urutkan</span>
            <select id="sortSel" class="w-full cursor-pointer rounded-2xl border-2 border-zinc-900 bg-white px-4 py-2.5 text-sm font-bold text-zinc-900 shadow-[2px_2px_0_#111] outline-none focus:bg-[#fff7ed]">
              <option value="rek">Rekomendasi</option>
              <option value="gaji">Gaji tertinggi</option>
              <option value="posisi">Posisi terbanyak</option>
            </select>
          </label>

          <button type="button" id="btnReset" class="press dk mt-5 w-full rounded-full bg-[#e9f56b] px-4 py-2 text-center text-xs font-extrabold text-zinc-900">Atur ulang filter</button>
        </div>

        <div class="pattern-dots mt-4 flex items-start gap-3 rounded-[1.5rem] border-2 border-zinc-900 bg-[#fed7aa] p-4 text-xs font-medium leading-relaxed text-zinc-900 shadow-[4px_4px_0_#111]">
          <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full border-2 border-zinc-900 bg-orange-500 text-white">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10"/></svg>
          </span>
          <span><strong class="font-extrabold text-zinc-900">Rekrutmen 100% gratis.</strong> Kami tidak pernah meminta biaya akomodasi, transportasi, atau biaya apa pun kepada kandidat.</span>
        </div>
      </aside>

      {{-- Daftar --}}
      <div>
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
          <p class="text-sm font-semibold text-zinc-600">
            Menampilkan <strong class="rounded-lg border border-zinc-900 bg-[#e9f56b] px-2 py-0.5 text-zinc-900" id="jmlTampil">{{ count($daftarLowongan) }}</strong> dari {{ count($daftarLowongan) }} lowongan
          </p>
        </div>

        <div class="grid gap-4" id="jobList">
          @foreach($daftarLowongan as $j)
            @php
              $pal = $jobPalettes[$loop->index % count($jobPalettes)];
            @endphp
            <article class="job rounded-[1.75rem] {{ $j['urgent'] ? 'bg-orange-500 text-white' : 'text-zinc-900' }}"
                     style="{{ $j['urgent'] ? '' : 'background:' . $pal['bg'] }}"
                     tabindex="0" role="button" aria-label="Lihat ringkasan {{ $j['judul'] }}"
                     data-id="{{ $j['id'] }}" data-idx="{{ $loop->index }}"
                     data-urgent="{{ $j['urgent'] ? '1' : '0' }}"
                     data-judul="{{ Str::lower($j['judul']) }}" data-desk="{{ Str::lower($j['deskripsi']) }}"
                     data-gaji="{{ $j['gaji_max'] }}" data-posisi="{{ $j['posisi'] }}">
              <div class="flex items-center gap-4 p-4 sm:gap-6 sm:p-5">
                <div class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl border-2 border-zinc-900 font-head text-xl font-extrabold shadow-[3px_3px_0_#111] sm:h-14 sm:w-14 {{ $j['urgent'] ? 'bg-zinc-900 text-white' : $pal['icon'] }}">{{ $j['huruf'] }}</div>

                <div class="min-w-0 flex-1">
                  <div class="flex flex-wrap items-center gap-2">
                    <h3 class="font-head text-lg font-bold tracking-tight sm:text-xl">{{ $j['judul'] }}</h3>
                    @if($j['urgent'])
                      <span class="rounded-full border border-zinc-900 bg-[#e9f56b] px-2.5 py-0.5 text-[10px] font-extrabold tracking-wider text-zinc-900 shadow-[2px_2px_0_#111]">URGENT</span>
                    @endif
                  </div>
                  <p class="j-muted mt-1 line-clamp-1 text-sm {{ $j['urgent'] ? 'text-white/85' : 'text-zinc-600' }}">{{ $j['deskripsi'] }}</p>
                  <div class="mt-2.5 flex flex-wrap gap-1.5 text-[11px] font-bold">
                    <span class="j-chip rounded-full border border-zinc-900 px-2.5 py-1 {{ $j['urgent'] ? 'bg-zinc-900 text-white' : $pal['badge'] }}">Surabaya · On-Site</span>
                    <span class="j-chip rounded-full border border-zinc-900 bg-white px-2.5 py-1 text-zinc-900">Full-Time</span>
                  </div>
                </div>

                <div class="hidden shrink-0 text-right sm:block">
                  <p class="font-head text-lg font-extrabold">{{ $j['gaji'] }}</p>
                  <p class="j-muted text-[11px] font-medium {{ $j['urgent'] ? 'text-white/80' : 'text-zinc-600' }}">per bulan · {{ $j['posisi'] }} posisi</p>
                  <p class="j-muted mt-1 text-[11px] font-bold {{ $j['urgent'] ? 'text-[#e9f56b]' : 'text-orange-700' }}">{{ $j['status'] }}</p>
                </div>

                <span class="j-arrow grid h-10 w-10 shrink-0 place-items-center rounded-full bg-orange-500 text-white">{!! $panah !!}</span>
              </div>
            </article>
          @endforeach
        </div>

        <div id="emptyState" class="hidden rounded-[1.75rem] border-2 border-dashed border-zinc-900 bg-white px-6 py-16 text-center shadow-[4px_4px_0_#111]">
          <p class="font-head text-2xl font-bold text-zinc-900">Belum ada yang cocok.</p>
          <p class="mx-auto mt-2 max-w-xs text-sm text-zinc-500">Coba kata kunci lain atau atur ulang filter untuk melihat semua posisi.</p>
          <button type="button" id="btnReset2" class="press dk mt-6 rounded-full bg-orange-500 px-6 py-2.5 text-sm font-bold text-white">Atur ulang filter</button>
        </div>
      </div>
    </div>
  </section>

  {{-- ============ ALUR SELEKSI ============ --}}
  <section class="pattern-stripes border-y-2 border-zinc-900 bg-[#fff7ed] py-24">
    <div class="mx-auto max-w-7xl px-6 md:px-10">
      <div class="rv mx-auto mb-14 max-w-2xl text-center">
        <span class="sticker-pill" style="rotate:-2deg">Alur seleksi</span>
        <h2 class="mt-4 font-head text-3xl font-extrabold tracking-tight text-zinc-900 md:text-5xl">
          Dari daftar sampai <span class="rounded-xl border-2 border-zinc-900 bg-[#e9f56b] px-2.5 text-zinc-900 shadow-[3px_3px_0_#111]">pengumuman.</span>
        </h2>
        <p class="mt-4 text-sm font-medium text-zinc-600">Estimasi 7 sampai 14 hari kerja sejak pendaftaran lowongan ditutup.</p>
      </div>

      <ol class="relative grid gap-6 md:grid-cols-4" id="flow">
        <div class="absolute left-6 right-6 top-6 hidden h-1 rounded-full bg-zinc-900/15 md:block"><span id="flowFill" class="block h-full rounded-full bg-orange-500"></span></div>
        @foreach([
          ['Daftar & kirim CV',     'Buat akun lalu kirim CV secara online lewat portal ini.', '#ffffff'],
          ['Seleksi administrasi',  'Tim HR menyaring berkas dan kecocokan profilmu.', '#fff7ed'],
          ['Tes & wawancara',       'Tes tertulis, lalu wawancara dengan HR dan divisi terkait (User).', '#ffffff'],
          ['Pengumuman',            'Hasil final diumumkan lewat portal dan email resmi perusahaan.', '#fed7aa'],
        ] as $i => [$jdl, $isi, $bgStep])
          <li class="flow-step rv relative flex gap-5 rounded-[1.75rem] border-2 border-zinc-900 p-5 shadow-[4px_4px_0_#111] md:block" style="background:{{ $bgStep }}">
            <span class="dot relative z-10 grid h-12 w-12 shrink-0 place-items-center rounded-full bg-white font-head text-lg font-extrabold text-zinc-900">{{ $i + 1 }}</span>
            <div class="md:mt-5">
              <h3 class="font-head text-xl font-bold tracking-tight text-zinc-900">{{ $jdl }}</h3>
              <p class="mt-1.5 text-sm leading-relaxed text-zinc-700">{{ $isi }}</p>
            </div>
          </li>
        @endforeach
      </ol>
    </div>
  </section>

  {{-- ============ FITUR (kartu bertumpuk) ============ --}}
  <section class="mx-auto max-w-6xl px-6 py-24 md:px-10">
    <div class="rv mb-12 max-w-2xl">
      <span class="sticker-pill" style="rotate:-2deg">Fitur pendukung</span>
      <h2 class="mt-4 font-head text-3xl font-extrabold tracking-tight text-zinc-900 md:text-5xl">
        Karier lebih mudah <span class="text-orange-500">dari satu akun.</span>
      </h2>
    </div>

    <div class="space-y-8 pb-6">
      {{-- 1 --}}
      <article class="stack-card sticky grid min-h-[24rem] gap-8 overflow-hidden rounded-[2rem] border-2 border-zinc-900 bg-orange-500 p-8 text-white shadow-[6px_6px_0_#111] md:grid-cols-2 md:p-12" style="top:5.5rem;transform-origin:50% 0">
        <div class="flex flex-col justify-between">
          <div>
            <span class="rounded-full border border-zinc-900 bg-[#e9f56b] px-3 py-1 text-[10px] font-extrabold tracking-wider text-zinc-900 shadow-[2px_2px_0_#111]">01</span>
            <h3 class="mt-5 font-head text-3xl font-bold leading-tight tracking-tight md:text-4xl">Pencocokan posisi berbasis AI &amp; keahlian</h3>
          </div>
          <p class="mt-6 max-w-sm text-sm leading-relaxed text-white/90">Sistem cerdas membaca resume, riwayat studi, dan portofolio Anda untuk merekomendasikan lowongan dengan tingkat kecocokan tertinggi.</p>
        </div>
        <div class="grid place-items-center">
          <div class="w-full max-w-xs rounded-3xl border-2 border-zinc-900 bg-white p-5 text-zinc-900 shadow-[5px_5px_0_#111]" style="animation: floaty 6s ease-in-out infinite">
            <div class="flex items-center gap-4">
              <svg viewBox="0 0 44 44" class="h-16 w-16 -rotate-90"><circle cx="22" cy="22" r="18" fill="none" stroke="#f1f1f3" stroke-width="5"/><circle cx="22" cy="22" r="18" fill="none" stroke="#f97316" stroke-width="5" stroke-linecap="round" stroke-dasharray="113.1" stroke-dashoffset="2.3"/></svg>
              <div><p class="font-head text-3xl font-extrabold leading-none">98%</p><p class="mt-1 text-[11px] font-bold text-zinc-500">Kecocokan profil</p></div>
            </div>
            <p class="mt-4 text-xs font-bold">UI/UX Product Designer</p>
            <p class="text-[11px] text-zinc-500">PT Equityworld</p>
            <div class="mt-3 flex gap-2 text-[10px] font-bold"><span class="rounded-full border border-zinc-900 bg-[#e9f56b] px-2.5 py-1">Figma Skills</span><span class="rounded-full border border-zinc-900 bg-[#fff7ed] px-2.5 py-1">Design System</span></div>
          </div>
        </div>
      </article>

      {{-- 2 --}}
      <article class="stack-card sticky grid min-h-[24rem] gap-8 overflow-hidden rounded-[2rem] border-2 border-zinc-900 bg-zinc-900 p-8 text-white shadow-[6px_6px_0_#f97316] md:grid-cols-2 md:p-12" style="top:6.5rem;transform-origin:50% 0">
        <div class="flex flex-col justify-between">
          <div>
            <span class="rounded-full border border-zinc-900 bg-orange-500 px-3 py-1 text-[10px] font-extrabold tracking-wider text-white">02</span>
            <h3 class="mt-5 font-head text-3xl font-bold leading-tight tracking-tight md:text-4xl">Kelola dokumen praktis</h3>
          </div>
          <p class="mt-6 max-w-sm text-sm leading-relaxed text-white/75">Simpan portofolio, CV, dan berkas lamaran di satu akun untuk melamar ke banyak posisi tanpa ribet.</p>
        </div>
        <div class="flex items-center justify-center gap-4">
          @foreach([['DOC', '#fed7aa', '-6deg', '0s'], ['PDF', '#ffedd5', '3deg', '.6s'], ['IMG', '#e9f56b', '-2deg', '1.2s']] as [$tipe, $warna, $rot, $delay])
            <div class="grid h-28 w-20 place-items-center rounded-2xl border-2 border-zinc-900 text-sm font-extrabold text-zinc-900 shadow-[4px_4px_0_#f97316]" style="background:{{ $warna }};--r:{{ $rot }};animation: floaty 5s ease-in-out {{ $delay }} infinite">{{ $tipe }}</div>
          @endforeach
        </div>
      </article>

      {{-- 3 --}}
      <article class="stack-card pattern-dots sticky grid min-h-[24rem] gap-8 overflow-hidden rounded-[2rem] border-2 border-zinc-900 bg-[#fff7ed] p-8 text-zinc-900 shadow-[6px_6px_0_#111] md:grid-cols-2 md:p-12" style="top:7.5rem;transform-origin:50% 0">
        <div class="flex flex-col justify-between">
          <div>
            <span class="rounded-full border border-zinc-900 bg-[#e9f56b] px-3 py-1 text-[10px] font-extrabold tracking-wider text-zinc-900">03</span>
            <h3 class="mt-5 font-head text-3xl font-bold leading-tight tracking-tight md:text-4xl">Filter cerdas &amp; bebas bias</h3>
          </div>
          <p class="mt-6 max-w-sm text-sm leading-relaxed text-zinc-700">Penyaringan awal murni berdasarkan keahlian, bukan identitas. Kami fokus pada kualitas bakat untuk budaya kerja yang setara.</p>
        </div>
        <div class="flex flex-wrap content-center gap-3">
          @foreach(['Kemampuan Logika', 'Portofolio', 'Keahlian Teknis', 'Tanpa Batas Usia'] as $n => $tag)
            <span class="rounded-full border-2 border-zinc-900 px-4 py-2.5 text-sm font-bold shadow-[3px_3px_0_#111] {{ $n === 1 ? 'bg-[#e9f56b] text-zinc-900' : ($n === 3 ? 'bg-orange-500 text-white' : 'bg-white text-zinc-900') }}" style="animation: floaty {{ 5 + $n }}s ease-in-out {{ $n * .4 }}s infinite">{{ $tag }}</span>
          @endforeach
        </div>
      </article>

      {{-- 4 --}}
      <article class="stack-card pattern-stripes sticky grid min-h-[24rem] gap-8 overflow-hidden rounded-[2rem] border-2 border-zinc-900 bg-white p-8 text-zinc-900 shadow-[6px_6px_0_#111] md:grid-cols-2 md:p-12" style="top:8.5rem;transform-origin:50% 0">
        <div class="flex flex-col justify-between">
          <div>
            <span class="rounded-full border border-zinc-900 bg-zinc-900 px-3 py-1 text-[10px] font-extrabold tracking-wider text-white">04</span>
            <h3 class="mt-5 font-head text-3xl font-bold leading-tight tracking-tight md:text-4xl">Integrasi akun portofolio &amp; sertifikasi</h3>
          </div>
          <p class="mt-6 max-w-sm text-sm leading-relaxed text-zinc-700">Tautkan akun GitHub, LinkedIn, Dribbble, atau lampirkan lisensi WPPE/WAK/WMI langsung ke profil pelamar Anda.</p>
        </div>
        <div class="flex flex-col justify-center gap-4">
          <div class="flex gap-3">
            <span class="grid h-12 w-12 place-items-center rounded-2xl border-2 border-zinc-900 bg-zinc-900 text-xs font-extrabold text-white shadow-[3px_3px_0_#111]">GH</span>
            <span class="grid h-12 w-12 place-items-center rounded-2xl border-2 border-zinc-900 bg-[#fed7aa] text-xs font-extrabold text-zinc-900 shadow-[3px_3px_0_#111]">IN</span>
            <span class="grid h-12 w-12 place-items-center rounded-2xl border-2 border-zinc-900 bg-[#e9f56b] text-xs font-extrabold text-zinc-900 shadow-[3px_3px_0_#111]">DR</span>
          </div>
          <div class="grid gap-2.5 sm:grid-cols-3">
            <div class="rounded-2xl border-2 border-zinc-900 bg-white p-3 shadow-[2px_2px_0_#111]"><p class="text-[10px] font-semibold text-zinc-500">Status verifikasi</p><p class="mt-1 text-xs font-extrabold text-orange-600">✓ Otomatis diterima</p></div>
            <div class="rounded-2xl border-2 border-zinc-900 bg-white p-3 shadow-[2px_2px_0_#111]"><p class="text-[10px] font-semibold text-zinc-500">Sertifikasi</p><p class="mt-1 text-xs font-extrabold text-zinc-900">Mitra terverifikasi</p></div>
            <div class="rounded-2xl border-2 border-zinc-900 bg-[#e9f56b] p-3 shadow-[2px_2px_0_#111]"><p class="text-[10px] font-semibold text-zinc-700">Perekrutan</p><p class="mt-1 text-xs font-extrabold text-zinc-900">3x lebih cepat</p></div>
          </div>
        </div>
      </article>
    </div>
  </section>

  {{-- ============ FAQ ============ --}}
  <section class="mx-auto max-w-7xl px-6 pb-24 md:px-10">
    <div class="grid gap-12 lg:grid-cols-[1fr_1.4fr]">
      <div class="lg:sticky lg:top-28 lg:self-start">
        <div class="rv">
          <span class="sticker-pill" style="rotate:-2deg">FAQ</span>
          <h2 class="mt-4 font-head text-3xl font-extrabold tracking-tight text-zinc-900 md:text-5xl">
            Pertanyaan yang <span class="text-orange-500">sering diajukan.</span>
          </h2>
          <p class="mt-4 text-sm font-medium text-zinc-600">Informasi seputar alur rekrutmen dan prosedur seleksi PT Equityworld Futures.</p>
        </div>

        <div class="rv pattern-dots mt-8 rounded-[1.75rem] border-2 border-zinc-900 bg-[#fed7aa] p-6 text-zinc-900 shadow-[5px_5px_0_#111]">
          <p class="font-head text-xl font-extrabold">Punya pertanyaan khusus?</p>
          <p class="mt-1.5 text-xs font-medium leading-relaxed text-zinc-700">Tim Rekrutmen EWF siap membantu menanyakan status aplikasi atau informasi lainnya.</p>
          <div class="mt-5 flex flex-wrap gap-2">
            <a href="https://wa.me/6289673014646" class="press dk rounded-full bg-orange-500 px-5 py-2.5 text-xs font-extrabold text-white hover:bg-zinc-900">WhatsApp</a>
          </div>
        </div>
      </div>

      <div class="rv space-y-4">
        @foreach([
          ['Bagaimana tahapan rekrutmen di kantor kami?', 'Proses dimulai dari pendaftaran CV secara online di portal ini. Jika lolos seleksi administrasi, Anda akan diundang untuk tes tertulis dan wawancara dengan HR dan divisi terkait (User). Hasil final diumumkan melalui portal ini dan email resmi perusahaan.'],
          ['Berapa lama estimasi proses seleksi hingga penawaran kerja?', 'Standar proses seleksi kami memakan waktu 7 hingga 14 hari kerja terhitung dari tanggal penutupan pendaftaran lowongan.'],
          ['Apakah mahasiswa akhir atau fresh graduate dapat melamar?', 'Tentu. Lowongan kerja kami terbuka untuk fresh graduate hingga profesional berpengalaman sesuai kualifikasi pada deskripsi pekerjaan.'],
          ['Apakah seluruh proses rekrutmen ini dipungut biaya?', 'Tidak. Seluruh proses rekrutmen PT Equityworld Futures bersifat 100% gratis. Kami tidak pernah meminta biaya akomodasi, transportasi, atau biaya apa pun kepada kandidat.'],
        ] as $i => [$tanya, $jawab])
          <div class="faq-card rounded-[1.75rem] bg-white {{ $i === 0 ? 'open' : '' }}">
            <button type="button" class="faq-btn flex w-full items-center gap-4 p-5 text-left {{ $i === 0 ? 'active' : '' }}" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}">
              <span class="rounded-full border border-zinc-900 bg-[#e9f56b] px-2.5 py-0.5 font-head text-xs font-extrabold text-zinc-900">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
              <span class="flex-1 text-[15px] font-bold text-zinc-900">{{ $tanya }}</span>
              <span class="plus grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#fff7ed] text-lg font-bold leading-none text-zinc-900">+</span>
            </button>
            <div class="faq-content {{ $i === 0 ? 'open' : '' }}">
              <div class="faq-inner"><p class="px-5 pb-5 pl-14 pr-10 text-sm leading-relaxed text-zinc-700">{{ $jawab }}</p></div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ============ CTA ============ --}}
  <section class="mx-auto max-w-7xl px-6 pb-24 md:px-10">
    <div class="rv relative overflow-hidden rounded-[2rem] border-2 border-zinc-900 bg-orange-500 py-16 text-center shadow-[7px_7px_0_#111]">
      <div class="mq pointer-events-none absolute inset-x-0 top-5 overflow-hidden" aria-hidden="true">
        <div class="mq-track">
          @for($n = 0; $n < 8; $n++)
            @foreach($daftarLowongan as $j)
              <span class="mx-6 whitespace-nowrap font-head text-5xl font-extrabold uppercase tracking-tight text-zinc-950/10 md:text-7xl">{{ $j['judul'] }} ✦</span>
            @endforeach
          @endfor
        </div>
      </div>

      <div class="relative px-6 pt-16">
        <span class="inline-block rounded-full border-2 border-zinc-900 bg-[#e9f56b] px-4 py-1 text-[10px] font-extrabold uppercase tracking-[.16em] text-zinc-900 shadow-[2px_2px_0_#111]">Karier Impian</span>
        <h2 class="mx-auto mt-4 max-w-2xl font-head text-3xl font-extrabold leading-tight tracking-tight text-zinc-900 md:text-5xl">
          Siap mengambil langkah baru <span class="text-white">dalam karier Anda?</span>
        </h2>
        <p class="mx-auto mt-4 max-w-md text-sm font-medium text-zinc-900/80">Bergabunglah bersama talenta berbakat yang mewujudkan impian karier profesional di PT Equityworld Futures.</p>
        <div class="mt-9 flex flex-wrap justify-center gap-3">
          @guest
            <a href="{{ route('register') }}" class="press dk rounded-full bg-zinc-900 px-8 py-3.5 text-sm font-bold text-white hover:bg-[#e9f56b] hover:text-zinc-900">Daftar Akun</a>
          @endguest
          <a href="{{ route('program.index') }}" class="press dk rounded-full bg-white px-8 py-3.5 text-sm font-bold text-zinc-900 hover:bg-[#e9f56b]">Lihat Program Magang</a>
        </div>
      </div>
    </div>
  </section>
</main>

{{-- ============ DRAWER RINGKASAN LOWONGAN ============ --}}
<div id="drawer" class="fixed inset-0 z-[70]" aria-hidden="true">
  <div id="drawerBg" class="absolute inset-0 bg-zinc-950/55 backdrop-blur-sm"></div>
  <aside id="drawerPanel" class="absolute right-0 top-0 flex h-full w-full max-w-md flex-col bg-white shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="dwJudul">
    <div class="flex items-center justify-between border-b-2 border-zinc-900 bg-[#fff7ed] px-6 py-5">
      <span class="sticker-pill">Ringkasan lowongan</span>
      <button type="button" id="dwClose" class="press dk grid h-10 w-10 place-items-center rounded-full bg-white text-zinc-900" aria-label="Tutup">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
      </button>
    </div>

    <div class="flex-1 overflow-y-auto px-6 pb-6 pt-5">
      <div class="dw-i flex items-center gap-4">
        <div id="dwHuruf" class="grid h-16 w-16 shrink-0 place-items-center rounded-2xl border-2 border-zinc-900 bg-orange-500 font-head text-2xl font-extrabold text-white shadow-[3px_3px_0_#111]"></div>
        <div>
          <span id="dwUrgent" class="mb-1 hidden rounded-full border border-zinc-900 bg-[#e9f56b] px-2.5 py-0.5 text-[10px] font-extrabold tracking-wider text-zinc-900">URGENT</span>
          <h3 id="dwJudul" class="font-head text-2xl font-bold tracking-tight text-zinc-900"></h3>
        </div>
      </div>

      <p id="dwDesk" class="dw-i mt-6 text-sm leading-relaxed text-zinc-600"></p>

      <dl class="dw-i mt-6 grid grid-cols-2 gap-3 text-sm">
        <div class="rounded-2xl border-2 border-zinc-900 bg-[#fff7ed] p-4"><dt class="text-[11px] font-bold text-zinc-500">Gaji</dt><dd id="dwGaji" class="mt-1 font-head text-lg font-extrabold text-orange-600"></dd></div>
        <div class="rounded-2xl border-2 border-zinc-900 bg-[#e9f56b]/65 p-4"><dt class="text-[11px] font-bold text-zinc-600">Posisi tersedia</dt><dd id="dwPosisi" class="mt-1 font-head text-lg font-extrabold text-zinc-900"></dd></div>
        <div class="rounded-2xl border-2 border-zinc-900 bg-[#faf9fc] p-4"><dt class="text-[11px] font-bold text-zinc-500">Lokasi</dt><dd class="mt-1 font-bold text-zinc-900">Surabaya (On-Site)</dd></div>
        <div class="rounded-2xl border-2 border-zinc-900 bg-[#fed7aa]/55 p-4"><dt class="text-[11px] font-bold text-zinc-600">Tipe kerja</dt><dd class="mt-1 font-bold text-zinc-900">Full-Time</dd></div>
      </dl>

      <p id="dwStatus" class="dw-i mt-4 rounded-2xl border-2 border-zinc-900 bg-[#fff7ed] px-4 py-3 text-xs font-bold text-zinc-800"></p>
      <p class="dw-i mt-4 text-xs leading-relaxed text-zinc-500">Proses rekrutmen 100% gratis. Kami tidak pernah meminta biaya apa pun kepada kandidat.</p>
    </div>

    <div class="border-t-2 border-zinc-900 bg-[#fff7ed] p-6">
      <a id="dwLamar" href="#" class="press flex items-center justify-center gap-2 rounded-full bg-orange-500 px-8 py-3.5 text-sm font-bold text-white hover:bg-zinc-900">Lihat Detail &amp; Lamar {!! $panah !!}</a>
    </div>
  </aside>
</div>

{{-- GSAP dimuat SEBELUM footer, supaya skrip interaktif di footer (kalau ada) menemukan gsap --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

<div class="relative z-30 bg-white">
  @include('partials.footer')
</div>

<script>
(function () {
  const root = document.documentElement;
  const $  = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const hasGsap = !!(window.gsap && window.ScrollTrigger) && root.classList.contains('js');

  const JOBS   = @json($daftarLowongan);
  const LAMAR  = @json(route('lowongan.show', ['id' => '__ID__']));

  /* ===== Filter, cari, urutkan ===== */
  const list = $('#jobList'), rows = $$('.job', list), empty = $('#emptyState'), jml = $('#jmlTampil');
  const state = { q: '', urgent: false, sort: 'rek' };
  let shown = rows.length;

  function apply(animate = true) {
    const q = state.q.trim().toLowerCase();
    const vis = rows.filter(r =>
      (!q || r.dataset.judul.includes(q) || r.dataset.desk.includes(q)) &&
      (!state.urgent || r.dataset.urgent === '1'));
    const val = { rek: r => +r.dataset.idx, gaji: r => -r.dataset.gaji, posisi: r => -r.dataset.posisi }[state.sort];
    vis.sort((a, b) => (val(a) - val(b)) || (a.dataset.idx - b.dataset.idx));

    rows.forEach(r => r.classList.toggle('hidden', !vis.includes(r)));
    vis.forEach(r => list.appendChild(r));
    empty.classList.toggle('hidden', vis.length > 0);

    if (hasGsap && animate) {
      gsap.killTweensOf(vis);
      gsap.fromTo(vis, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: .5, stagger: .06, ease: 'power3.out' });
      const o = { v: shown };
      gsap.to(o, { v: vis.length, duration: .5, onUpdate: () => jml.textContent = Math.round(o.v) });
    } else {
      vis.forEach(r => r.style.opacity = 1);
      jml.textContent = vis.length;
    }
    shown = vis.length;
  }

  $('#q').addEventListener('input', e => { state.q = e.target.value; apply(); });

  const sw = $('#swUrgent');
  sw.addEventListener('click', () => { state.urgent = !state.urgent; sw.setAttribute('aria-checked', state.urgent); apply(); });
  $('#sortSel').addEventListener('change', e => { state.sort = e.target.value; apply(); });

  const reset = () => {
    Object.assign(state, { q: '', urgent: false, sort: 'rek' });
    $('#q').value = '';
    sw.setAttribute('aria-checked', 'false');
    $('#sortSel').value = 'rek';
    apply();
  };
  $('#btnReset').addEventListener('click', reset);
  $('#btnReset2').addEventListener('click', reset);

  /* ===== Drawer ringkasan ===== */
  const drawer = $('#drawer'); let lastTrigger = null;
  function openDrawer(id, trigger) {
    const j = JOBS.find(x => x.id == id); if (!j) return;
    lastTrigger = trigger;
    $('#dwHuruf').textContent = j.huruf;
    $('#dwJudul').textContent = j.judul;
    $('#dwDesk').textContent  = j.deskripsi;
    $('#dwGaji').textContent  = j.gaji + ' / bulan';
    $('#dwPosisi').textContent = j.posisi + ' posisi';
    $('#dwStatus').textContent = j.status;
    $('#dwUrgent').classList.toggle('hidden', !j.urgent);
    $('#dwLamar').href = LAMAR.replace('__ID__', j.id);
    drawer.classList.add('open'); drawer.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    if (hasGsap) gsap.fromTo($$('.dw-i'), { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: .5, stagger: .07, delay: .15, ease: 'power3.out' });
    setTimeout(() => $('#dwClose').focus(), 300);
  }
  function closeDrawer() {
    drawer.classList.remove('open'); drawer.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    if (lastTrigger) lastTrigger.focus({ preventScroll: true });
  }
  rows.forEach(r => {
    r.addEventListener('click', () => openDrawer(r.dataset.id, r));
    r.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openDrawer(r.dataset.id, r); } });
  });
  $('#dwClose').addEventListener('click', closeDrawer);
  $('#drawerBg').addEventListener('click', closeDrawer);
  addEventListener('keydown', e => { if (e.key === 'Escape' && drawer.classList.contains('open')) closeDrawer(); });

  /* ===== FAQ ===== */
  $$('.faq-btn').forEach(btn => btn.addEventListener('click', () => {
    const card = btn.closest('.faq-card');
    const content = card.querySelector('.faq-content');
    const open = content.classList.contains('open');
    $$('.faq-card').forEach(c => c.classList.remove('open'));
    $$('.faq-content').forEach(c => c.classList.remove('open'));
    $$('.faq-btn').forEach(b => { b.classList.remove('active'); b.setAttribute('aria-expanded', 'false'); });
    if (!open) { card.classList.add('open'); content.classList.add('open'); btn.classList.add('active'); btn.setAttribute('aria-expanded', 'true'); }
  }));

  /* ===== Animasi ===== */
  if (!hasGsap) { root.classList.remove('js'); rows.forEach(r => r.style.opacity = 1); return; }
  gsap.registerPlugin(ScrollTrigger);

  // Saat reload, tunggu splash ERA selesai dulu. Pindah halaman biasa: langsung jalan.
  const whenReady = fn => (window.eraSplash && window.eraSplash.active && !window.eraSplash.revealed)
    ? document.addEventListener('era:reveal', fn, { once: true })
    : fn();

  whenReady(() => {
    // Reveal umum
    gsap.set('.rv', { y: 30 });
    ScrollTrigger.batch('.rv', {
      start: 'top 90%', once: true,
      onEnter: els => gsap.to(els, { opacity: 1, y: 0, duration: .85, stagger: .09, ease: 'power3.out' })
    });

    // Baris lowongan muncul bergantian
    gsap.set(rows, { y: 34 });
    ScrollTrigger.create({
      trigger: list, start: 'top 92%', once: true,
      onEnter: () => gsap.to(rows.filter(r => !r.classList.contains('hidden')), { opacity: 1, y: 0, duration: .8, stagger: .1, ease: 'power3.out' })
    });

    // Alur seleksi: garis terisi, langkah menyala
    gsap.fromTo('#flowFill', { scaleX: 0 }, { scaleX: 1, ease: 'none', scrollTrigger: { trigger: '#flow', start: 'top 75%', end: 'bottom 60%', scrub: .4 } });
    $$('.flow-step').forEach(s => ScrollTrigger.create({
      trigger: s, start: 'top 72%',
      onEnter: () => s.classList.add('on'), onLeaveBack: () => s.classList.remove('on')
    }));

    // Kartu fitur bertumpuk: kartu di belakang mengecil saat kartu berikutnya menimpa
    const cards = $$('.stack-card');
    cards.forEach((c, i) => {
      if (i === cards.length - 1) return;
      gsap.to(c, { scale: .94, ease: 'none', scrollTrigger: { trigger: cards[i + 1], start: 'top 85%', end: 'top 25%', scrub: true } });
    });
  });
})();
</script>
</body>
</html>