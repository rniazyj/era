{{--
  Halaman Program Magang / Internship (route: program.index)
  Letakkan sebagai view index program (resources/views/pages/program/index.blade.php, sesuai yang dipakai ProgramController).

  - Navbar & footer diambil dari partials (partials.navbar, partials.footer).
  - Tidak ada hero lagi: halaman langsung mulai dari bagian utama.
  - Data program diambil dari $programs (field yang dipakai: id, judul, huruf, kategori, posisi, urgent, status, deskripsi).
    Tombol "Lamar" menuju route('program.show', id), jadi id harus cocok dengan data di database.
--}}
@php
  use Illuminate\Support\Str;

  // Mengubah data database ke format yang digunakan desain kartu
  $daftarProgram = $programs->map(function ($program) {
      return [
          'id'        => $program->id_program,
          'judul'     => $program->nama_program,
          'huruf'     => mb_strtoupper(mb_substr($program->nama_program, 0, 1)),
          'kategori'  => 'Program Magang',
          'posisi'    => (int) ($program->sisa_kuota ?? $program->kuota),
          'urgent'    => false,
          'status'    => 'Pendaftaran dibuka',
          'deskripsi' => $program->deskripsi ?? '',
      ];
  })->values()->all();

  // Menghitung total posisi yang tersedia
  $totalPosisi = array_sum(array_column($daftarProgram, 'posisi'));

  // Menghindari error jika belum ada program atau semua kuota bernilai 0
  $maxPosisi = max(1, count($daftarProgram)
      ? max(array_column($daftarProgram, 'posisi'))
      : 1);

  $panah = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M7 17 17 7M8 7h9v9"/></svg>';

  $cek = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="m5 12 5 5 9-10"/></svg>';

  // Variasi warna kartu ala bento/home
  $cardPalettes = [
      ['bg' => 'linear-gradient(155deg,#ffffff 0%,#fff7ed 62%,#fed7aa 135%)', 'badge' => 'bg-[#e9f56b] text-zinc-900', 'icon' => 'bg-orange-500 text-white'],
      ['bg' => 'linear-gradient(155deg,#ffffff 0%,#faf9fc 58%,#ffedd5 135%)', 'badge' => 'bg-orange-100 text-orange-700', 'icon' => 'bg-zinc-900 text-white'],
      ['bg' => 'linear-gradient(155deg,#fff7ed 0%,#fed7aa 75%,#fdba74 140%)', 'badge' => 'bg-white text-zinc-900', 'icon' => 'bg-orange-500 text-white'],
  ];
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Program Magang - PT Equityworld Futures</title>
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
    html.js .prog { opacity: 0; }

    body.gm-prog-theme {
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

    /* toolbar: indikator geser */
    .seg-btn { position: relative; z-index: 1; flex: none; padding: .55rem 1.15rem; border-radius: 99px; font-size: .8rem; font-weight: 700; color: #52525b; white-space: nowrap; transition: color .25s; cursor: pointer; }
    .seg-btn:hover { color: #141414; }
    .seg-btn.on { color: #fff; }
    #segInd { transition: transform .5s var(--spring), width .5s var(--spring); }

    /* kartu program: gaya stiker/bento selaras dengan home */
    .prog {
      position: relative;
      overflow: hidden;
      isolation: isolate;
      cursor: pointer;
      border: 2px solid #111;
      box-shadow: 6px 6px 0 #111;
      transition: color .35s, box-shadow .25s, transform .25s;
    }
    .prog::after {
      content: "";
      position: absolute;
      right: 1.5rem;
      bottom: 1.5rem;
      width: 2.75rem;
      height: 2.75rem;
      border-radius: 50%;
      background: #f97316;
      transform: scale(0);
      transition: transform .7s cubic-bezier(.2,.8,.2,1);
      z-index: -1;
    }
    .prog:hover::after, .prog:focus-visible::after { transform: scale(28); }
    .prog:hover, .prog:focus-visible {
      transform: translate(-2px, -2px);
      box-shadow: 8px 8px 0 #f97316;
      outline: none;
    }
    .prog.feat:hover, .prog.feat:focus-visible { color: #141414; }
    .prog .p-muted { transition: color .35s; }
    .prog:hover .p-muted, .prog:focus-visible .p-muted { color: rgba(20,20,20,.78); }
    .prog .p-chip { transition: background .35s, border-color .35s, color .35s; }
    .prog:hover .p-chip, .prog:focus-visible .p-chip { background: #fff; border-color: #111; color: #141414; }
    .prog .p-arrow {
      border: 2px solid #111;
      box-shadow: 2px 2px 0 #111;
      transition: background .35s, color .35s, transform .45s var(--spring);
    }
    .prog:hover .p-arrow, .prog:focus-visible .p-arrow { background: #141414; color: #fff; transform: rotate(45deg); }
    .ring { stroke-dasharray: 113.1; transition: stroke .35s; }
    .js .ring { stroke-dashoffset: 113.1; }
    .ring-track { stroke: rgba(20,20,20,.14); transition: stroke .35s; }
    .prog.feat .ring-track { stroke: rgba(255,255,255,.22); }
    .prog:hover .ring { stroke: #141414; }
    .prog:hover .ring-track { stroke: rgba(20,20,20,.18); }
    @keyframes stroll-a { 0%, 100% { transform: translate(0,0) scale(1); } 40% { transform: translate(120px, 60px) scale(1.25); } 70% { transform: translate(-60px, 90px) scale(.8); } }
    @keyframes stroll-b { 0%, 100% { transform: translate(0,0) scale(1); } 40% { transform: translate(-110px, -70px) scale(1.3); } 70% { transform: translate(70px, -50px) scale(.75); } }

    /* modal */
    #modal { pointer-events: none; }
    #modal.open { pointer-events: auto; }
    #modalBg { opacity: 0; transition: opacity .3s; }
    #modal.open #modalBg { opacity: 1; }
    #modalPanel {
      opacity: 0;
      transform: translateY(24px) scale(.95);
      border: 2px solid #111;
      box-shadow: 8px 8px 0 #111;
      transition: opacity .3s, transform .5s var(--spring);
    }
    #modal.open #modalPanel { opacity: 1; transform: none; }

    /* alur: garis terisi */
    #tlFill { transform-origin: 50% 0; }
    .js #tlFill { transform: scaleY(0); }
    .tl-step {
      border: 2px solid #111;
      box-shadow: 4px 4px 0 #111;
    }
    .tl-step .node { transition: background .35s, border-color .35s, color .35s, transform .45s var(--spring); }
    .tl-step.on .node, html:not(.js) .tl-step .node { background: #f97316; border-color: #111; color: #141414; transform: scale(1.1); }
    .tl-step .big { -webkit-text-stroke: 1.5px rgba(249,115,22,.28); color: transparent; transition: -webkit-text-stroke-color .35s, color .35s; }
    .tl-step.on .big, html:not(.js) .tl-step .big { -webkit-text-stroke-color: #f97316; }

    /* tab fitur */
    .tab-item {
      display: block;
      cursor: pointer;
      border-radius: 1.5rem;
      padding: 1.1rem 1.25rem;
      text-align: left;
      width: 100%;
      background: #fff;
      border: 2px solid #111;
      box-shadow: 3px 3px 0 #111;
      transition: background .25s, border-color .25s, box-shadow .25s, transform .2s;
    }
    .tab-item:hover {
      background: #fff7ed;
      transform: translate(-1px, -1px);
      box-shadow: 4px 4px 0 #f97316;
    }
    .tab-item.on {
      background: linear-gradient(120deg, #fff7ed 0%, #fed7aa 120%);
      border-color: #111;
      box-shadow: 5px 5px 0 #f97316;
    }
    .tab-item .t-desc { display: grid; grid-template-rows: 0fr; transition: grid-template-rows .4s ease; }
    .tab-item.on .t-desc { grid-template-rows: 1fr; }
    .tab-item .t-in { display: block; min-height: 0; overflow: hidden; }
    .tab-item .t-no { border: 1.5px solid #111; transition: background .25s, color .25s; }
    .tab-item.on .t-no { background: #f97316; color: #fff; }
    .tab-bar { transform-origin: 0 50%; transform: scaleX(0); }
    .pane { position: absolute; inset: 0; opacity: 0; transform: translateY(18px) scale(.98); transition: opacity .45s, transform .6s var(--spring); pointer-events: none; }
    .pane.on { opacity: 1; transform: none; pointer-events: auto; }
    @keyframes floaty { 0%, 100% { transform: translateY(0) rotate(var(--r, 0deg)); } 50% { transform: translateY(-10px) rotate(var(--r, 0deg)); } }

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
    .faq-card.open .faq-content { grid-template-rows: 1fr; }
    .faq-inner { overflow: hidden; }
    .faq-card .plus { border: 1.5px solid #111; transition: transform .4s var(--spring), background .25s, color .25s; }
    .faq-card.open .plus { transform: rotate(45deg); background: #f97316; color: #fff; }
    .faq-card.open .f-muted { color: rgba(20,20,20,.82); }

    @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; } html { scroll-behavior: auto; } }
  </style>
</head>
<body class="gm-prog-theme overflow-x-hidden font-sans text-zinc-900 antialiased">

@include('partials.navbar')

<main class="relative z-10 pt-28">

  {{-- ============ PROGRAM (langsung tanpa hero) ============ --}}
  <section id="program" class="relative mx-auto max-w-7xl px-6 pb-24 md:px-10">
    <div class="rv relative mb-8 overflow-hidden rounded-[2rem] border-2 border-zinc-900 p-6 shadow-[6px_6px_0_#111] md:p-9"
         style="background:linear-gradient(120deg,#fff7ed 0%,#ffffff 52%,#ffedd5 100%)">
      <div class="pattern-dots pointer-events-none absolute inset-0 opacity-65" aria-hidden="true"></div>
      <div class="relative flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
        <div class="max-w-4xl">
          <div class="flex flex-wrap items-center gap-2.5">
            <span class="sticker-pill" style="rotate:-2deg">
              <span class="h-2 w-2 rounded-full bg-orange-500"></span>
              Program magang · PT Equityworld Futures
            </span>
            <span class="inline-block rounded-full border-2 border-zinc-900 bg-[#e9f56b] px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-zinc-900 shadow-[2px_2px_0_#111]" style="rotate:2deg">
              {{ $totalPosisi }} Posisi Terbuka
            </span>
          </div>
          <h1 class="mt-4 font-head text-3xl font-extrabold leading-[1.35] tracking-tight text-zinc-900 md:text-5xl md:leading-[1.3]">
            Pilih bidang yang
            <span class="box-decoration-clone rounded-2xl border-2 border-zinc-900 bg-[#e9f56b] px-3.5 py-1 text-zinc-900 shadow-[3px_3px_0_#111]">paling kamu minati.</span>
          </h1>
          <p class="mt-4 text-sm font-semibold text-zinc-700">
            {{ count($daftarProgram) }} program · {{ $totalPosisi }} posisi tersedia · Surabaya, On-Site, Full-Time
          </p>
        </div>

        <div class="flex flex-wrap gap-2.5 text-xs font-bold">
          <span class="rounded-full border-2 border-zinc-900 bg-orange-500 px-3.5 py-1.5 text-white shadow-[3px_3px_0_#111]">On-Site Surabaya</span>
          <span class="rounded-full border-2 border-zinc-900 bg-white px-3.5 py-1.5 text-zinc-900 shadow-[3px_3px_0_#111]">100% Gratis</span>
        </div>
      </div>
    </div>

    {{-- Toolbar yang menempel saat scroll --}}
    <div class="sticky top-[4.75rem] z-40 mb-8">
      <div class="flex flex-col gap-3 rounded-[1.75rem] border-2 border-zinc-900 bg-white p-2.5 shadow-[4px_4px_0_#111] md:flex-row md:items-center md:justify-between md:rounded-full">
        <div id="seg" class="relative flex overflow-x-auto rounded-full border border-zinc-900/15 bg-[#fff7ed] p-1" style="scrollbar-width:none">
          <span id="segInd" class="absolute bottom-1 left-0 top-1 w-0 rounded-full bg-orange-500"></span>
          <button type="button" class="seg-btn on" data-kat="semua">Semua Program ({{ count($daftarProgram) }})</button>
        </div>

        <label class="flex items-center gap-2.5 rounded-full border-2 border-zinc-900/20 bg-[#faf9fc] px-4 py-2.5 focus-within:border-zinc-900 focus-within:bg-[#fff7ed] md:mr-1 md:w-72">
          <svg class="h-4 w-4 shrink-0 text-orange-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
          <input id="q" type="text" class="w-full bg-transparent text-sm font-medium text-zinc-900 outline-none placeholder:text-zinc-400" placeholder="Cari program, mis. Developer" autocomplete="off">
        </label>
      </div>
    </div>

    {{-- Grid bento --}}
    <div id="grid" class="grid grid-flow-dense gap-5 sm:grid-cols-2 lg:grid-cols-3">
      @foreach($daftarProgram as $idx => $p)
        @php
          $off = round(113.1 * (1 - $p['posisi'] / $maxPosisi), 1);
          $pal = $cardPalettes[$idx % count($cardPalettes)];
        @endphp
        <article class="prog {{ $p['urgent'] ? 'feat bg-zinc-900 text-white lg:col-span-2 lg:row-span-2' : 'text-zinc-900' }} flex min-h-[18rem] flex-col rounded-[1.75rem] p-6 {{ $p['urgent'] ? 'lg:min-h-[36.5rem] lg:p-9' : '' }}"
                 style="{{ $p['urgent'] ? '' : 'background:' . $pal['bg'] }}"
                 tabindex="0" role="button" aria-label="Lihat detail program {{ $p['judul'] }}"
                 data-id="{{ $p['id'] }}" data-kat="{{ $p['kategori'] }}"
                 data-judul="{{ Str::lower($p['judul']) }}" data-desk="{{ Str::lower($p['deskripsi']) }}">

          @if($p['urgent'])
            <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden" aria-hidden="true">
              <div class="absolute left-1/4 top-0 h-64 w-64 rounded-full bg-orange-500/30 blur-[80px]" style="animation: stroll-a 8s ease-in-out infinite"></div>
              <div class="absolute bottom-0 right-1/4 h-64 w-64 rounded-full bg-white/10 blur-[80px]" style="animation: stroll-b 10s ease-in-out infinite"></div>
            </div>
          @else
            <div class="pattern-dots pointer-events-none absolute inset-0 -z-10 opacity-35" aria-hidden="true"></div>
          @endif

          <div class="flex items-start justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
              <span class="p-chip rounded-full border-2 border-zinc-900 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider shadow-[2px_2px_0_#111] {{ $p['urgent'] ? 'border-white/25 bg-white/10 text-white' : $pal['badge'] }}">{{ $p['kategori'] }}</span>
              @if($p['urgent'])
                <span class="rounded-full border border-zinc-900 bg-[#e9f56b] px-2.5 py-1 text-[10px] font-bold tracking-wider text-zinc-900">URGENT</span>
              @endif
            </div>

            <div class="relative shrink-0 rounded-full bg-white/85 p-0.5 {{ $p['urgent'] ? 'h-20 w-20' : 'h-14 w-14' }}" title="{{ $p['posisi'] }} posisi tersedia">
              <svg viewBox="0 0 44 44" class="h-full w-full -rotate-90">
                <circle class="ring-track" cx="22" cy="22" r="18" fill="none" stroke-width="4.5"/>
                <circle class="ring" cx="22" cy="22" r="18" fill="none" stroke="#f97316" stroke-width="4.5" stroke-linecap="round" stroke-dashoffset="{{ $off }}" data-off="{{ $off }}"/>
              </svg>
              <span class="absolute inset-0 grid place-items-center text-center leading-none">
                <span><b class="font-head {{ $p['urgent'] ? 'text-2xl' : 'text-lg' }} font-extrabold">{{ $p['posisi'] }}</b><small class="p-muted {{ $p['urgent'] ? 'text-white/65' : 'text-zinc-600' }} mt-0.5 block text-[8px] font-bold uppercase tracking-wider">posisi</small></span>
              </span>
            </div>
          </div>

          <div class="mt-auto pt-10">
            <div class="mb-3 grid h-11 w-11 place-items-center rounded-2xl border-2 border-zinc-900 font-head text-lg font-extrabold shadow-[3px_3px_0_#111] {{ $p['urgent'] ? 'bg-orange-500 text-white' : $pal['icon'] }}">{{ $p['huruf'] }}</div>
            <h3 class="font-head font-bold tracking-tight {{ $p['urgent'] ? 'text-4xl md:text-5xl' : 'text-2xl' }}">{{ $p['judul'] }}</h3>
            <p class="p-muted mt-2.5 text-sm leading-relaxed {{ $p['urgent'] ? 'max-w-md text-white/70 md:text-base' : 'line-clamp-3 text-zinc-700' }}">{{ $p['deskripsi'] }}</p>

            <div class="mt-6 flex items-end justify-between gap-3">
              <span class="p-muted rounded-full border border-zinc-900 px-3 py-1 text-[11px] font-bold {{ $p['urgent'] ? 'bg-white/10 text-orange-300' : 'bg-[#e9f56b] text-zinc-900' }}">{{ $p['status'] }}</span>
              <span class="p-arrow grid h-11 w-11 shrink-0 place-items-center rounded-full bg-orange-500 text-white">{!! $panah !!}</span>
            </div>
          </div>
        </article>
      @endforeach
    </div>

    <div id="empty" class="hidden rounded-[1.75rem] border-2 border-dashed border-zinc-900 bg-white px-6 py-16 text-center shadow-[4px_4px_0_#111]">
      <p class="font-head text-2xl font-bold text-zinc-900">Belum ada program yang cocok.</p>
      <p class="mx-auto mt-2 max-w-xs text-sm text-zinc-500">Coba kata kunci lain atau pilih "Semua Program".</p>
      <button type="button" id="btnReset" class="press dk mt-6 rounded-full bg-orange-500 px-6 py-2.5 text-sm font-bold text-white">Atur ulang</button>
    </div>
  </section>

  {{-- ============ SYARAT & ALUR ============ --}}
  <section class="pattern-stripes relative border-y-2 border-zinc-900 bg-[#fff7ed] py-24">
    <div class="mx-auto grid max-w-7xl gap-14 px-6 md:px-10 lg:grid-cols-[1fr_1.1fr]">
      <div class="lg:sticky lg:top-28 lg:self-start">
        <div class="rv rounded-[1.85rem] border-2 border-zinc-900 bg-white p-6 shadow-[5px_5px_0_#111]">
          <span class="sticker-pill" style="rotate:-2deg">Syarat &amp; alur</span>
          <h2 class="mt-4 font-head text-3xl font-extrabold tracking-tight text-zinc-900 md:text-5xl">
            Terbuka untuk kamu yang <span class="text-orange-500">siap belajar.</span>
          </h2>
          <p class="mt-4 max-w-md text-sm leading-relaxed text-zinc-600">Program magang kami terbuka bagi beberapa kalangan berikut. Seluruh prosesnya gratis, tanpa biaya akomodasi maupun transportasi.</p>
        </div>

        <div class="mt-6 grid gap-3.5">
          @foreach(['Mahasiswa semester 5 ke atas', 'Mahasiswa tingkat akhir yang sedang menyusun skripsi', 'Fresh graduate'] as $k => $syarat)
            <div class="rv flex items-center gap-4 rounded-2xl border-2 border-zinc-900 p-4 shadow-[4px_4px_0_#111]"
                 style="background:{{ $k === 1 ? '#fed7aa' : '#ffffff' }}">
              <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full border-2 border-zinc-900 bg-orange-500 text-white">{!! $cek !!}</span>
              <span class="text-sm font-bold text-zinc-900">{{ $syarat }}</span>
            </div>
          @endforeach
        </div>
      </div>

      <ol id="tl" class="relative space-y-6 pl-14">
        <div class="absolute bottom-3 left-[1.15rem] top-3 w-1 rounded-full bg-zinc-900/15"><span id="tlFill" class="block h-full w-full rounded-full bg-orange-500"></span></div>
        @foreach([
          ['Daftar & kirim CV',     'Buat akun, lengkapi profil, lalu kirim CV secara online lewat portal ini.', '#ffffff'],
          ['Seleksi administrasi',  'Tim HR menyaring berkas dan kecocokan profilmu dengan program yang dipilih.', '#fff7ed'],
          ['Tes & wawancara',       'Tes tertulis, lalu wawancara dengan HR dan divisi terkait (User).', '#ffffff'],
          ['Pengumuman hasil',      'Hasil final diumumkan lewat portal dan email resmi perusahaan, estimasi 7 sampai 14 hari kerja.', '#fed7aa'],
        ] as $i => [$jdl, $isi, $bgStep])
          <li class="tl-step rv relative rounded-[1.75rem] p-6" style="background:{{ $bgStep }}">
            <span class="node absolute -left-14 top-6 grid h-10 w-10 place-items-center rounded-full border-2 border-zinc-900 bg-white font-head text-base font-bold text-zinc-900 shadow-[2px_2px_0_#111]">{{ $i + 1 }}</span>
            <span class="big pointer-events-none absolute right-5 top-2 select-none font-head text-6xl font-bold">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
            <h3 class="relative font-head text-xl font-bold tracking-tight text-zinc-900">{{ $jdl }}</h3>
            <p class="relative mt-1.5 max-w-sm text-sm leading-relaxed text-zinc-700">{{ $isi }}</p>
          </li>
        @endforeach
      </ol>
    </div>
  </section>

  {{-- ============ FITUR (tab otomatis berganti) ============ --}}
  <section class="mx-auto max-w-7xl px-6 py-24 md:px-10">
    <div class="rv mb-12 max-w-2xl">
      <span class="sticker-pill" style="rotate:-2deg">Fitur pendukung</span>
      <h2 class="mt-4 font-head text-3xl font-extrabold tracking-tight text-zinc-900 md:text-5xl">
        Semua kebutuhan magangmu, <span class="rounded-xl border-2 border-zinc-900 bg-[#e9f56b] px-2.5 text-zinc-900 shadow-[3px_3px_0_#111]">satu akun.</span>
      </h2>
    </div>

    <div id="tabs" class="grid items-stretch gap-6 lg:grid-cols-[1fr_1.2fr]">
      <div class="grid content-start gap-3.5">
        @foreach([
          ['Pencocokan posisi berbasis AI & keahlian', 'Sistem cerdas membaca resume, riwayat studi, dan portofolio kamu untuk merekomendasikan program dengan kecocokan tertinggi.'],
          ['Kelola dokumen praktis',                   'Simpan portofolio, CV, dan berkas lamaran di satu akun untuk melamar ke banyak program tanpa ribet.'],
          ['Filter cerdas & bebas bias',               'Penyaringan awal murni berdasarkan keahlian, bukan identitas, untuk budaya kerja yang setara.'],
          ['Integrasi portofolio & sertifikasi',       'Tautkan GitHub, LinkedIn, Dribbble, atau lampirkan lisensi WPPE/WAK/WMI langsung ke profil pelamar.'],
        ] as $i => [$jdl, $isi])
          <button type="button" class="tab-item {{ $i === 0 ? 'on' : '' }}" data-tab="{{ $i }}">
            <span class="flex items-center gap-3">
              <span class="t-no grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#fff7ed] font-head text-sm font-bold text-zinc-900">{{ $i + 1 }}</span>
              <span class="font-head text-lg font-bold tracking-tight text-zinc-900">{{ $jdl }}</span>
            </span>
            <span class="t-desc"><span class="t-in"><span class="block pb-1 pl-11 pt-2 text-sm leading-relaxed text-zinc-700">{{ $isi }}</span></span></span>
            <span class="mt-3 block h-1 overflow-hidden rounded-full bg-zinc-900/15"><i class="tab-bar block h-full w-full bg-orange-500"></i></span>
          </button>
        @endforeach
      </div>

      <div class="relative h-[26rem] overflow-hidden rounded-[2rem] border-2 border-zinc-900 shadow-[6px_6px_0_#111] lg:h-auto lg:min-h-[28rem]">
        {{-- 1 --}}
        <div class="pane on pattern-dots grid place-items-center bg-orange-500 p-8" data-pane="0">
          <div class="w-full max-w-xs rounded-3xl border-2 border-zinc-900 bg-white p-5 shadow-[5px_5px_0_#111]" style="animation: floaty 6s ease-in-out infinite">
            <div class="flex items-center gap-4">
              <svg viewBox="0 0 44 44" class="h-16 w-16 -rotate-90"><circle cx="22" cy="22" r="18" fill="none" stroke="#f1f1f3" stroke-width="5"/><circle cx="22" cy="22" r="18" fill="none" stroke="#f97316" stroke-width="5" stroke-linecap="round" stroke-dasharray="113.1" stroke-dashoffset="2.3"/></svg>
              <div><p class="font-head text-3xl font-extrabold leading-none text-zinc-900">98%</p><p class="mt-1 text-[11px] font-bold text-zinc-500">Kecocokan profil</p></div>
            </div>
            <p class="mt-4 text-xs font-bold text-zinc-900">UI/UX Product Designer</p>
            <p class="text-[11px] text-zinc-500">PT Equityworld</p>
            <div class="mt-3 flex gap-2 text-[10px] font-bold"><span class="rounded-full border border-zinc-900 bg-[#e9f56b] px-2.5 py-1">Figma Skills</span><span class="rounded-full border border-zinc-900 bg-[#fff7ed] px-2.5 py-1">Design System</span></div>
          </div>
        </div>
        {{-- 2 --}}
        <div class="pane flex items-center justify-center gap-4 bg-zinc-900 p-8" data-pane="1">
          @foreach([['DOC', '#fed7aa', '-6deg', '0s'], ['PDF', '#ffedd5', '3deg', '.6s'], ['IMG', '#e9f56b', '-2deg', '1.2s']] as [$tipe, $warna, $rot, $delay])
            <div class="grid h-32 w-24 place-items-center rounded-2xl border-2 border-zinc-900 text-sm font-extrabold text-zinc-900 shadow-[4px_4px_0_#f97316]" style="background:{{ $warna }};--r:{{ $rot }};animation: floaty 5s ease-in-out {{ $delay }} infinite">{{ $tipe }}</div>
          @endforeach
        </div>
        {{-- 3 --}}
        <div class="pane pattern-dots flex flex-wrap content-center justify-center gap-3 bg-[#fff7ed] p-8" data-pane="2">
          @foreach(['Kemampuan Logika', 'Portofolio', 'Keahlian Teknis', 'Tanpa Batas Usia'] as $n => $tag)
            <span class="rounded-full border-2 border-zinc-900 px-5 py-3 text-sm font-bold shadow-[3px_3px_0_#111] {{ $n === 1 ? 'bg-[#e9f56b] text-zinc-900' : ($n === 3 ? 'bg-orange-500 text-white' : 'bg-white text-zinc-900') }}" style="animation: floaty {{ 5 + $n }}s ease-in-out {{ $n * .4 }}s infinite">{{ $tag }}</span>
          @endforeach
        </div>
        {{-- 4 --}}
        <div class="pane pattern-stripes flex flex-col justify-center gap-5 bg-white p-8" data-pane="3">
          <div class="flex gap-3">
            <span class="grid h-14 w-14 place-items-center rounded-2xl border-2 border-zinc-900 bg-zinc-900 text-xs font-extrabold text-white shadow-[3px_3px_0_#111]">GH</span>
            <span class="grid h-14 w-14 place-items-center rounded-2xl border-2 border-zinc-900 bg-[#fed7aa] text-xs font-extrabold text-zinc-900 shadow-[3px_3px_0_#111]">IN</span>
            <span class="grid h-14 w-14 place-items-center rounded-2xl border-2 border-zinc-900 bg-[#e9f56b] text-xs font-extrabold text-zinc-900 shadow-[3px_3px_0_#111]">DR</span>
          </div>
          <div class="grid gap-2.5 sm:grid-cols-3">
            <div class="rounded-2xl border-2 border-zinc-900 bg-white p-3 shadow-[2px_2px_0_#111]"><p class="text-[10px] font-semibold text-zinc-500">Status verifikasi</p><p class="mt-1 text-xs font-extrabold text-orange-600">✓ Otomatis diterima</p></div>
            <div class="rounded-2xl border-2 border-zinc-900 bg-white p-3 shadow-[2px_2px_0_#111]"><p class="text-[10px] font-semibold text-zinc-500">Sertifikasi</p><p class="mt-1 text-xs font-extrabold text-zinc-900">Mitra terverifikasi</p></div>
            <div class="rounded-2xl border-2 border-zinc-900 bg-[#e9f56b] p-3 shadow-[2px_2px_0_#111]"><p class="text-[10px] font-semibold text-zinc-700">Perekrutan</p><p class="mt-1 text-xs font-extrabold text-zinc-900">3x lebih cepat</p></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ============ FAQ ============ --}}
  <section class="mx-auto max-w-5xl px-6 pb-24 md:px-10">
    <div class="rv mb-10 text-center">
      <span class="sticker-pill" style="rotate:2deg">FAQ</span>
      <h2 class="mt-4 font-head text-3xl font-extrabold tracking-tight text-zinc-900 md:text-5xl">
        Yang sering <span class="text-orange-500">ditanyakan.</span>
      </h2>
    </div>

    <div class="grid items-start gap-4 md:grid-cols-2">
      @foreach([
        ['Bagaimana tahapan rekrutmen magang di kantor kami?', 'Proses dimulai dari pendaftaran CV secara online di portal ini. Jika lolos seleksi administrasi, Anda akan diundang untuk tes tertulis dan wawancara dengan HR dan divisi terkait (User). Hasil final diumumkan melalui portal ini dan email resmi perusahaan.'],
        ['Berapa lama estimasi proses seleksi hingga penawaran?', 'Standar proses seleksi kami memakan waktu 7 hingga 14 hari kerja terhitung dari tanggal penutupan pendaftaran.'],
        ['Apakah mahasiswa akhir atau fresh graduate dapat melamar?', 'Tentu. Program magang kami terbuka bagi mahasiswa semester 5 ke atas, mahasiswa tingkat akhir yang sedang menyusun skripsi, maupun fresh graduate.'],
        ['Apakah seluruh proses rekrutmen ini dipungut biaya?', 'Tidak. Seluruh proses rekrutmen PT Equityworld Futures bersifat 100% gratis. Kami tidak pernah meminta biaya akomodasi, transportasi, atau biaya apa pun kepada kandidat.'],
      ] as $i => [$tanya, $jawab])
        <div class="faq-card rv rounded-[1.75rem] bg-white {{ $i === 0 ? 'open' : '' }}">
          <button type="button" class="faq-btn flex w-full items-center gap-4 p-6 text-left" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}">
            <span class="flex-1 font-head text-lg font-bold leading-snug tracking-tight text-zinc-900">{{ $tanya }}</span>
            <span class="plus grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#fff7ed] text-xl font-bold leading-none text-zinc-900">+</span>
          </button>
          <div class="faq-content"><div class="faq-inner"><p class="f-muted px-6 pb-6 text-sm leading-relaxed text-zinc-600">{{ $jawab }}</p></div></div>
        </div>
      @endforeach
    </div>

    <div class="rv pattern-dots mt-8 flex flex-col items-center justify-between gap-4 rounded-[1.75rem] border-2 border-zinc-900 bg-[#fed7aa] p-6 shadow-[5px_5px_0_#111] md:flex-row">
      <div class="text-center md:text-left">
        <p class="font-head text-xl font-extrabold text-zinc-900">Punya pertanyaan khusus?</p>
        <p class="mt-1 text-sm font-medium text-zinc-700">Tim Rekrutmen EWF siap membantu menanyakan status aplikasi atau informasi lainnya.</p>
      </div>
      <div class="flex gap-2">
        <a href="https://wa.me/6289673014646" class="press dk rounded-full bg-orange-500 px-6 py-3 text-xs font-extrabold text-white hover:bg-zinc-900">Konsultasi via WhatsApp</a>
      </div>
    </div>
  </section>

  {{-- ============ CTA ============ --}}
  <section class="mx-auto max-w-7xl px-6 pb-24 md:px-10">
    <div class="rv relative overflow-hidden rounded-[2rem] border-2 border-zinc-900 bg-zinc-900 px-8 py-20 text-center text-white shadow-[7px_7px_0_#f97316]">
      <div class="pointer-events-none absolute left-1/4 top-0 h-64 w-64 rounded-full bg-orange-500/30 blur-[80px]" style="animation: stroll-a 8s ease-in-out infinite" aria-hidden="true"></div>
      <div class="pointer-events-none absolute bottom-0 right-1/4 h-64 w-64 rounded-full bg-white/10 blur-[80px]" style="animation: stroll-b 10s ease-in-out infinite" aria-hidden="true"></div>

      <span class="relative inline-block rounded-full border border-white/25 bg-white/10 px-4 py-1 text-[10px] font-bold uppercase tracking-[.16em] text-[#e9f56b]">Mulai Perjalananmu</span>
      <h2 class="relative mx-auto mt-4 max-w-2xl font-head text-3xl font-bold leading-tight tracking-tight md:text-5xl">Siap mengambil langkah baru <span class="text-orange-400">dalam kariermu?</span></h2>
      <p class="relative mx-auto mt-4 max-w-md text-sm text-white/70">Bergabunglah bersama talenta berbakat yang mewujudkan impian karier profesional di PT Equityworld Futures.</p>
      <div class="relative mt-9 flex flex-wrap justify-center gap-3">
        @guest
          <a href="{{ route('register') }}" class="press rounded-full bg-orange-500 px-8 py-3.5 text-sm font-bold text-white hover:bg-[#e9f56b] hover:text-zinc-900">
            Daftar Akun
          </a>
        @endguest

        <a href="{{ route('lowongan.index') }}" class="press dk rounded-full border-white/30 bg-white/10 px-8 py-3.5 text-sm font-bold text-white hover:bg-white hover:text-zinc-900">
          Lihat Lowongan Kerja
        </a>
      </div>
    </div>
  </section>
</main>

{{-- ============ MODAL DETAIL PROGRAM ============ --}}
<div id="modal" class="fixed inset-0 z-[70] grid place-items-center p-4" aria-hidden="true">
  <div id="modalBg" class="absolute inset-0 bg-zinc-950/60 backdrop-blur-sm"></div>
  <div id="modalPanel" class="relative max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-[2rem] bg-white p-7" role="dialog" aria-modal="true" aria-labelledby="pmJudul">
    <button type="button" id="pmClose" class="press dk absolute right-5 top-5 grid h-10 w-10 place-items-center rounded-full bg-[#fff7ed] text-zinc-900" aria-label="Tutup">
      <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
    </button>

    <div class="flex items-center gap-4 pr-12">
      <div id="pmHuruf" class="grid h-16 w-16 shrink-0 place-items-center rounded-2xl border-2 border-zinc-900 bg-orange-500 font-head text-2xl font-extrabold text-white shadow-[3px_3px_0_#111]"></div>
      <div>
        <span id="pmUrgent" class="mb-1 hidden rounded-full border border-zinc-900 bg-[#e9f56b] px-2.5 py-0.5 text-[10px] font-bold tracking-wider text-zinc-900">URGENT</span>
        <h3 id="pmJudul" class="font-head text-2xl font-bold tracking-tight text-zinc-900"></h3>
        <p id="pmKat" class="text-xs font-bold text-zinc-500"></p>
      </div>
    </div>

    <p id="pmDesk" class="mt-6 text-sm leading-relaxed text-zinc-600"></p>

    <dl class="mt-6 grid grid-cols-2 gap-3 text-sm">
      <div class="rounded-2xl border-2 border-zinc-900 bg-[#fff7ed] p-4"><dt class="text-[11px] font-bold text-zinc-500">Posisi tersedia</dt><dd id="pmPosisi" class="mt-1 font-head text-lg font-extrabold text-orange-600"></dd></div>
      <div class="rounded-2xl border-2 border-zinc-900 bg-[#e9f56b]/60 p-4"><dt class="text-[11px] font-bold text-zinc-600">Status</dt><dd id="pmStatus" class="mt-1 font-bold text-zinc-900"></dd></div>
      <div class="rounded-2xl border-2 border-zinc-900 bg-[#faf9fc] p-4"><dt class="text-[11px] font-bold text-zinc-500">Lokasi</dt><dd class="mt-1 font-bold text-zinc-900">Surabaya (On-Site)</dd></div>
      <div class="rounded-2xl border-2 border-zinc-900 bg-[#fed7aa]/50 p-4"><dt class="text-[11px] font-bold text-zinc-600">Tipe</dt><dd class="mt-1 font-bold text-zinc-900">Full-Time</dd></div>
    </dl>

    <p class="mt-4 rounded-2xl border-2 border-zinc-900 bg-[#fff7ed] px-4 py-3 text-xs font-medium leading-relaxed text-zinc-800">Terbuka untuk mahasiswa semester 5 ke atas, mahasiswa tingkat akhir, dan fresh graduate. Proses rekrutmen 100% gratis.</p>

    <a id="pmLamar" href="#" class="press mt-6 flex items-center justify-center gap-2 rounded-full bg-orange-500 px-8 py-3.5 text-sm font-bold text-white hover:bg-zinc-900">Lihat Detail &amp; Lamar {!! $panah !!}</a>
  </div>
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

  const PROGRAMS = @json($daftarProgram);
  const LAMAR    = @json(route('program.show', ['id' => '__ID__']));

  /* ===== Toolbar: indikator geser ===== */
  const seg = $('#seg'), ind = $('#segInd'), segBtns = $$('.seg-btn');
  const moveInd = (b, anim = true) => {
    if (!anim) ind.style.transition = 'none';
    ind.style.width = b.offsetWidth + 'px';
    ind.style.transform = 'translateX(' + b.offsetLeft + 'px)';
    if (!anim) requestAnimationFrame(() => ind.style.transition = '');
  };
  const activeBtn = () => segBtns.find(b => b.classList.contains('on'));
  moveInd(activeBtn(), false);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(() => moveInd(activeBtn(), false));
  addEventListener('resize', () => moveInd(activeBtn(), false));

  /* ===== Filter & cari ===== */
  const grid = $('#grid'), cards = $$('.prog', grid), empty = $('#empty');
  const state = { q: '', kat: 'semua' };

  function apply(animate = true) {
    const q = state.q.trim().toLowerCase();
    const vis = cards.filter(c =>
      (state.kat === 'semua' || c.dataset.kat === state.kat) &&
      (!q || c.dataset.judul.includes(q) || c.dataset.desk.includes(q)));
    cards.forEach(c => c.classList.toggle('hidden', !vis.includes(c)));
    empty.classList.toggle('hidden', vis.length > 0);

    if (hasGsap && animate) {
      gsap.killTweensOf(vis);
      gsap.fromTo(vis, { opacity: 0, y: 24, scale: .97 }, { opacity: 1, y: 0, scale: 1, duration: .55, stagger: .07, ease: 'power3.out' });
    } else {
      vis.forEach(c => c.style.opacity = 1);
    }
  }

  segBtns.forEach(b => b.addEventListener('click', () => {
    segBtns.forEach(x => x.classList.toggle('on', x === b));
    moveInd(b);
    state.kat = b.dataset.kat; apply();
  }));
  $('#q').addEventListener('input', e => { state.q = e.target.value; apply(); });
  $('#btnReset').addEventListener('click', () => {
    state.q = ''; state.kat = 'semua'; $('#q').value = '';
    segBtns.forEach(x => x.classList.toggle('on', x.dataset.kat === 'semua')); moveInd(segBtns[0]); apply();
  });

  /* ===== Modal detail ===== */
  const modal = $('#modal'); let lastTrigger = null;
  function openModal(id, trigger) {
    const p = PROGRAMS.find(x => x.id == id); if (!p) return;
    lastTrigger = trigger;
    $('#pmHuruf').textContent = p.huruf;
    $('#pmJudul').textContent = p.judul;
    $('#pmKat').textContent   = p.kategori;
    $('#pmDesk').textContent  = p.deskripsi;
    $('#pmPosisi').textContent = p.posisi + ' posisi';
    $('#pmStatus').textContent = p.status;
    $('#pmUrgent').classList.toggle('hidden', !p.urgent);
    $('#pmLamar').href = LAMAR.replace('__ID__', p.id);
    modal.classList.add('open'); modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    setTimeout(() => $('#pmClose').focus(), 250);
  }
  function closeModal() {
    modal.classList.remove('open'); modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    if (lastTrigger) lastTrigger.focus({ preventScroll: true });
  }
  cards.forEach(c => {
    c.addEventListener('click', () => openModal(c.dataset.id, c));
    c.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openModal(c.dataset.id, c); } });
  });
  $('#pmClose').addEventListener('click', closeModal);
  $('#modalBg').addEventListener('click', closeModal);
  addEventListener('keydown', e => { if (e.key === 'Escape' && modal.classList.contains('open')) closeModal(); });

  /* ===== FAQ ===== */
  $$('.faq-btn').forEach(btn => btn.addEventListener('click', () => {
    const card = btn.closest('.faq-card'), open = card.classList.contains('open');
    $$('.faq-card').forEach(c => { c.classList.remove('open'); c.querySelector('.faq-btn').setAttribute('aria-expanded', 'false'); });
    if (!open) { card.classList.add('open'); btn.setAttribute('aria-expanded', 'true'); }
  }));

  /* ===== Tab fitur ===== */
  const tabs = $$('.tab-item'), panes = $$('.pane'), bars = $$('.tab-bar');
  let cur = 0, barTween = null, hovering = false;
  function setTab(i) {
    cur = i;
    tabs.forEach((t, k) => t.classList.toggle('on', k === i));
    panes.forEach((p, k) => p.classList.toggle('on', k === i));
    if (!hasGsap) return;
    if (barTween) barTween.kill();
    gsap.set(bars, { scaleX: 0 });
    barTween = gsap.to(bars[i], { scaleX: 1, duration: 5.5, ease: 'none', onComplete: () => setTab((cur + 1) % tabs.length) });
    if (hovering) barTween.pause();
  }
  tabs.forEach((t, k) => t.addEventListener('click', () => setTab(k)));
  $('#tabs').addEventListener('mouseenter', () => { hovering = true;  if (barTween) barTween.pause(); });
  $('#tabs').addEventListener('mouseleave', () => { hovering = false; if (barTween) barTween.resume(); });

  /* ===== Animasi ===== */
  if (!hasGsap) { root.classList.remove('js'); cards.forEach(c => c.style.opacity = 1); return; }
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

    // Kartu program muncul bergantian, cincin kuota terisi
    gsap.set(cards, { y: 36 });
    ScrollTrigger.create({
      trigger: grid, start: 'top 92%', once: true,
      onEnter: () => {
        gsap.to(cards.filter(c => !c.classList.contains('hidden')), { opacity: 1, y: 0, duration: .8, stagger: .1, ease: 'power3.out' });
        $$('.ring').forEach(r => gsap.fromTo(r, { strokeDashoffset: 113.1 }, { strokeDashoffset: +r.dataset.off, duration: 1.4, delay: .3, ease: 'power3.out' }));
      }
    });

    // Alur: garis terisi, langkah menyala
    gsap.fromTo('#tlFill', { scaleY: 0 }, { scaleY: 1, ease: 'none', scrollTrigger: { trigger: '#tl', start: 'top 70%', end: 'bottom 60%', scrub: .4 } });
    $$('.tl-step').forEach(s => ScrollTrigger.create({
      trigger: s, start: 'top 68%',
      onEnter: () => s.classList.add('on'), onLeaveBack: () => s.classList.remove('on')
    }));

    // Tab fitur mulai berputar saat terlihat
    ScrollTrigger.create({ trigger: '#tabs', start: 'top 80%', once: true, onEnter: () => setTab(0) });
  });
})();
</script>
</body>
</html>