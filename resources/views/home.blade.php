<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Galeri Magang - Membangun Masa Depan Karier &amp; Talenta</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Caveat:wght@500;600&family=Bricolage+Grotesque:wght@800&family=Fraunces:opsz,wght@9..144,600&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: {
      fontFamily: { sans: ['Inter','system-ui','sans-serif'] },
      colors: { paper:'#faf9fc', lime:'#e9f56b', brand:'#34d3b0' } } } };
  </script>
  <style>
body.lock{overflow:hidden}

/* ===== HERO ===== */
#hero-h{font-family:'Bricolage Grotesque','Inter',system-ui,sans-serif;font-weight:800;font-size:clamp(2.8rem,9.5vw,6.5rem);line-height:1.02;letter-spacing:-.04em;color:#111;text-align:center}
#hero-h .ln{display:block}
#hero-h .wd{display:inline-block;white-space:nowrap;margin-inline:.06em}
#hero-h .ch{display:inline-block;opacity:0;will-change:transform;cursor:default}
#hero-h .ch.hl{padding:0 .08em;margin-inline:.02em;border:.045em solid #111;border-radius:.34em;background:var(--c,#fed7aa)}
#hero-h .ch.c0{--c:#fed7aa}
#hero-h .ch.c1{--c:#f97316;color:#fff}
#hero-h .ch.c2{--c:#fff}
#hero-h .ch.c3{--c:#e9f56b}

.bubble-x{position:relative;display:inline-flex;align-items:center;gap:.4rem;padding:.45rem .9rem;border-radius:9999px;background:#fff;color:#111;border:2px solid #111;box-shadow:3px 3px 0 #111;font-weight:700;font-size:.74rem;line-height:1;white-space:nowrap;animation:bob 2.4s ease-in-out infinite;transition:background .25s,color .25s,box-shadow .25s}
.bubble-x::after{content:"";position:absolute;left:1.1rem;top:100%;width:.7rem;height:.7rem;background:inherit;border-right:2px solid #111;border-bottom:2px solid #111;transform:translateY(-.38rem) rotate(45deg);transition:background .25s}
.bubble-x:hover{background:#f97316;color:#fff;box-shadow:5px 5px 0 #111}
.bubble-x svg{width:.9rem;height:.9rem;transition:transform .25s}
.bubble-x:hover svg{transform:translateX(3px)}
.bubble-o{background:#f97316;color:#fff;animation-delay:-1.1s}
.bubble-o:hover{background:#111}

.cutout-person{object-fit:contain;object-position:bottom center;filter:drop-shadow(0 14px 18px rgba(0,0,0,.16));transition:translate .35s cubic-bezier(.22,1,.36,1)}
.cutout-person:hover{translate:0 -10px}

.hero-grid{background-image:linear-gradient(rgba(0,0,0,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(0,0,0,.04) 1px,transparent 1px);background-size:44px 44px;animation:gridmove 22s linear infinite;-webkit-mask-image:linear-gradient(#000 40%,transparent);mask-image:linear-gradient(#000 40%,transparent)}
.blob{position:absolute;border-radius:9999px;filter:blur(64px);opacity:.55;animation:blobmove 14s ease-in-out infinite alternate}
.spark{animation:twinkle 3.2s ease-in-out infinite}
.floaty{animation:floaty 6s ease-in-out infinite}
.spin-slow{animation:spin 18s linear infinite}
@keyframes gridmove{to{background-position:44px 44px}}
@keyframes blobmove{to{transform:translate(50px,-36px) scale(1.18)}}
@keyframes twinkle{0%,100%{transform:scale(.7) rotate(0);opacity:.55}50%{transform:scale(1.15) rotate(45deg);opacity:1}}
@keyframes floaty{50%{transform:translateY(-14px) rotate(8deg)}}
@keyframes spin{to{transform:rotate(360deg)}}
@keyframes bob{50%{transform:translateY(-5px)}}
@media (prefers-reduced-motion:reduce){.hero-grid,.blob,.spark,.floaty,.spin-slow,.bubble-x{animation:none}}

/* ===== MARQUEE (strip teks lurus & logo kampus) ===== */
.marq-track{display:flex;width:max-content;animation:marq 38s linear infinite}
.marq:hover .marq-track{animation-play-state:paused}
.marq-grp{display:flex;flex:none;align-items:center;gap:3rem;padding-right:3rem}
.marq-txt .marq-grp{gap:1.5rem;padding-right:1.5rem;font-weight:600;font-size:.9rem;white-space:nowrap}
.marq-txt .marq-grp i{width:.45rem;height:.45rem;border-radius:9999px;background:#fff;flex:none}
.marq-logo{-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.logo-item{flex:none;display:flex;align-items:center;justify-content:center;height:6rem;width:10rem}
@media(min-width:768px){.logo-item{height:8rem;width:14rem}}
.logo-item img{max-height:100%;max-width:100%;object-fit:contain;filter:grayscale(1);opacity:.7;transition:filter .3s,opacity .3s,transform .3s}
.logo-item:hover img{filter:none;opacity:1;transform:scale(1.08)}
@keyframes marq{to{transform:translateX(-50%)}}
@media (prefers-reduced-motion:reduce){.marq-track{animation:none}}

/* ===== BENTO ===== */
.bento-card{border-radius:1.85rem;border:2px solid #111;transition:transform .28s cubic-bezier(.22,1,.36,1),box-shadow .28s cubic-bezier(.22,1,.36,1)}
.bento-card:hover{transform:translate(-3px,-3px)}
.kegiatan-slide{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0;transform:scale(1.05);transition:opacity .7s ease,transform 3.6s ease;pointer-events:none}
.kegiatan-slide.is-active{opacity:1;transform:scale(1)}
.pill-f{display:inline-block;padding:.5rem 1.05rem;border-radius:9999px;background:#fff;color:#111;border:2px solid #111;font-size:.78rem;font-weight:700;box-shadow:3px 3px 0 #111;white-space:nowrap;animation:bob 3.6s ease-in-out infinite;transition:background .2s,color .2s}
.pill-f:hover{background:#111;color:#fff}
.mini-card{display:flex;align-items:center;gap:.75rem;padding:.7rem .85rem;border-radius:1rem;background:#fff;border:2px solid #111;box-shadow:3px 3px 0 #111;font-size:.75rem;font-weight:600;line-height:1.35;color:#111;transition:transform .2s ease}
.mini-card:hover{transform:translateX(3px)}
.mini-card img{width:2.75rem;height:2.75rem;border-radius:.65rem;object-fit:cover;border:1.5px solid #111;flex:none}
.mini-card i{flex:none;width:2.75rem;height:2.75rem;border-radius:.65rem;background:#ffedd5;border:1.5px solid #111;display:flex;align-items:center;justify-content:center;font-style:normal;font-size:1.1rem}
@media (prefers-reduced-motion:reduce){.pill-f,.kegiatan-slide{animation:none;transition:none}}

/* ===== JOIN ===== */
#join-cluster{container-type:inline-size}
.head{position:absolute;width:auto;z-index:2;object-fit:contain;filter:drop-shadow(0 14px 16px rgba(0,0,0,.18));animation:bob 4.2s ease-in-out infinite;transition:scale .3s}
.head:hover{scale:1.06}
.head-round{border-radius:9999px;object-fit:cover;aspect-ratio:1;border:3px solid #fff;box-shadow:0 14px 22px -10px rgba(0,0,0,.3)}
.keycap{position:absolute;z-index:4;display:inline-flex;align-items:center;justify-content:center;padding:.35em .85em;border-radius:.9em;background:var(--k,#fff);color:var(--t,#111);border:2px solid #111;box-shadow:0 .22em 0 #111;font-weight:700;font-size:clamp(.72rem,3.6cqw,1.55rem);line-height:1.1;white-space:nowrap}
@media (prefers-reduced-motion:reduce){.head,.pill-f{animation:none}}

/* ===== LOWONGAN MAGANG ===== */
.mg-card{position:relative;display:flex;flex-direction:column;padding:1.4rem;border-radius:1.5rem;background:#fff;border:2px solid #111;box-shadow:5px 5px 0 #111;transition:translate .25s,box-shadow .25s}
.mg-card:hover{translate:-2px -2px;box-shadow:8px 8px 0 #f97316}

/* ===== REVIEW ===== */
.no-scrollbar{scrollbar-width:none}
.no-scrollbar::-webkit-scrollbar{display:none}
.testi-card{flex:none;scroll-snap-align:start;width:17rem;background:#fff;border-radius:1.25rem;padding:1.25rem;box-shadow:0 14px 30px -16px rgba(0,0,0,.25);display:flex;flex-direction:column}
@media(min-width:768px){.testi-card{width:19rem}}
  </style>
</head>
<body class="bg-paper text-zinc-900 font-sans antialiased overflow-x-hidden">

{{-- Navbar + splash ERA (splash otomatis hanya muncul saat halaman di-reload) --}}
@include('partials.navbar')

<main>
<!-- 1. HERO (5 FOTO HERO) -->
@php
  $heroLima = collect($heroOrang ?? [])->take(5)->values();
@endphp
<section id="hero" class="relative min-h-[36rem] md:min-h-[44rem] pt-24 md:pt-28 overflow-hidden flex flex-col justify-between">

  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="spark" viewBox="0 0 24 24"><path d="M12 0C12 7 17 12 24 12C17 12 12 17 12 24C12 17 7 12 0 12C7 12 12 7 12 0Z" fill="currentColor"/></symbol>
  </svg>

  {{-- BACKGROUND ANIMATIF --}}
  <div id="hero-bg" class="absolute inset-0 z-0 overflow-hidden pointer-events-none" aria-hidden="true"
       style="background:linear-gradient(180deg,#fff7ed 0%,#ffffff 55%,#faf9fc 100%)">
    <div class="hero-grid absolute inset-0"></div>

    <div class="blob bg-orange-300 w-72 h-72 md:w-96 md:h-96 -left-16 top-24"></div>
    <div class="blob bg-orange-200 w-72 h-72 md:w-[26rem] md:h-[26rem] right-[-4rem] top-10" style="animation-delay:-4s"></div>
    <div class="blob bg-amber-200 w-60 h-60 md:w-80 md:h-80 left-[38%] top-[42%]" style="animation-delay:-8s;opacity:.35"></div>

    @php
      // [left, top, ukuran, warna, delay, kedalaman parallax]
      $sparks = [
        ['5%',  '16%', 'w-7 h-7',   'text-orange-500', '0s',    26],
        ['14%', '46%', 'w-4 h-4',   'text-zinc-900',   '-1.2s', 18],
        ['9%',  '70%', 'w-6 h-6',   'text-orange-400', '-2s',   34],
        ['30%', '12%', 'w-4 h-4',   'text-lime-500',   '-.6s',  22],
        ['48%', '8%',  'w-5 h-5',   'text-orange-400', '-1.8s', 30],
        ['66%', '14%', 'w-4 h-4',   'text-zinc-900',   '-2.4s', 16],
        ['86%', '20%', 'w-8 h-8',   'text-orange-500', '-.3s',  38],
        ['92%', '52%', 'w-5 h-5',   'text-zinc-900',   '-1.5s', 24],
        ['80%', '72%', 'w-4 h-4',   'text-orange-400', '-2.8s', 20],
      ];
    @endphp
    @foreach($sparks as [$sl, $st, $sz, $sc, $sd, $sp])
      <span class="plx absolute" data-depth="{{ $sp }}" style="left:{{ $sl }};top:{{ $st }}">
        <svg class="spark {{ $sz }} {{ $sc }}" style="animation-delay:{{ $sd }}"><use href="#spark"/></svg>
      </span>
    @endforeach

    <span class="plx absolute" data-depth="30" style="left:22%;top:30%"><span class="floaty block w-9 h-9 rounded-full border-[5px] border-orange-300"></span></span>
    <span class="plx absolute" data-depth="22" style="left:74%;top:34%"><span class="floaty block w-6 h-6 rounded-full bg-lime" style="animation-delay:-2s"></span></span>
    <span class="plx absolute" data-depth="36" style="left:58%;top:60%"><span class="floaty block w-5 h-5 rounded-full bg-orange-300" style="animation-delay:-3.4s"></span></span>
    <span class="plx absolute" data-depth="28" style="left:40%;top:26%">
      <svg class="spin-slow w-8 h-8 text-zinc-900" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 3v18M3 12h18"/></svg>
    </span>
    <span class="plx absolute" data-depth="24" style="left:84%;top:40%">
      <svg class="floaty w-16 h-6 text-orange-500" viewBox="0 0 64 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" style="animation-delay:-1s"><path d="M3 12c6-10 10 10 16 0s10 10 16 0 10 10 16 0 6 0 10-4"/></svg>
    </span>
    <span class="plx absolute" data-depth="20" style="left:3%;top:36%">
      <svg class="floaty w-14 h-6 text-zinc-900" viewBox="0 0 64 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" style="animation-delay:-3s"><path d="M3 12c6-10 10 10 16 0s10 10 16 0 10 10 16 0 6 0 10-4"/></svg>
    </span>
  </div>

  
{{-- JUDUL 2 BARIS --}}
<div id="hero-copy" class="relative z-20 flex flex-col items-center text-center px-4 pt-2 md:pt-4">

  <div class="relative inline-block mt-5 md:mt-8 px-1">
    <div class="flex justify-center gap-3 mb-4 md:mb-0">
      <div class="hero-sticker md:absolute md:-top-8 md:left-0 z-30" style="rotate:-4deg">
        <a href="#magang" class="bubble-x bubble-o">{{ $lowongan->count() + $program->count() }} Peluang Aktif</a>
      </div>

      <div class="hero-sticker md:absolute md:-top-8 md:right-0 z-30" style="rotate:4deg">
        <a href="{{ route('tentang') }}" class="bubble-x" aria-label="Explore, tentang Galeri Magang">
          Explore
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 12h14M13 6l6 6-6 6"/>
          </svg>
        </a>
      </div>
    </div>

    <h1 id="hero-h">
      <span class="hero-line block">{{ filled($hero['baris1'] ?? null) ? $hero['baris1'] : 'Galeri Magang' }}</span>

      @if(filled($hero['baris2'] ?? null))
        <span class="hero-line block">{!! \App\Models\ProfilPerusahaan::tebal($hero['baris2']) !!}</span>
      @endif
    </h1>
  </div>

  <p class="hero-sub mt-5 text-xs md:text-sm text-black/60 max-w-[92vw] md:max-w-2xl truncate">{{ $hero['deskripsi'] }}</p>
</div>


  {{-- 5 FOTO HERO --}}
  @if($heroLima->isNotEmpty())
    <div id="hero-photos" class="relative z-10 w-full max-w-6xl mx-auto px-4 mt-8 flex items-end justify-center gap-2 md:gap-4 h-44 md:h-64 lg:h-72">
      @foreach($heroLima as $o)
        <figure class="hero-photo min-w-0 flex-1 h-full max-w-[14rem] flex items-end justify-center">
          <img src="{{ $o->fotoUrl() }}"
               alt="{{ $o->judul ?? 'Talenta Galeri Magang' }}"
               draggable="false"
               class="cutout-person w-full h-full select-none">
        </figure>
      @endforeach
    </div>
  @else
    <div class="h-10"></div>
  @endif
</section>

<!-- 2. PENGERTIAN / TENTANG SINGKAT (1 FOTO) -->
@php
  $marqueeTeks = ['Magang lebih dari sekadar sertifikat', 'Lowongan kerja yang transparan', 'Didampingi mentor berpengalaman', 'Terhubung dengan kampus & industri'];
  $marqueeTeks = array_merge($marqueeTeks, $marqueeTeks, $marqueeTeks);
  $fotoTentang = $tentang['foto'] ?: ($hero['foto'] ?: ($mediaHome->first()?->fotoUrl()));
@endphp
<section id="tentang-singkat" class="relative pb-16 md:pb-24 overflow-hidden">
  {{-- Garis pembatas lurus di bawah hero --}}
  <div class="marq marq-txt overflow-hidden bg-orange-500 text-white border-y-2 border-zinc-900 py-2.5">
    <div class="marq-track">
      @for($g = 0; $g < 2; $g++)
        <div class="marq-grp" @if($g) aria-hidden="true" @endif>
          @foreach($marqueeTeks as $t)<span>{{ $t }}</span><i></i>@endforeach
        </div>
      @endfor
    </div>
  </div>

  <div class="rv relative max-w-4xl mx-auto mt-14 px-6">
    <div class="relative rounded-[2rem] bg-orange-100 px-6 md:px-14 pt-10 pb-12 text-center">
      <h2 class="text-2xl md:text-4xl font-semibold tracking-tight leading-snug text-zinc-900">{{ $tentang['judul'] }}</h2>
      <p class="mt-4 text-2xl md:text-3xl text-orange-600" style="font-family:'Caveat',cursive;font-weight:600">{{ $tentang['label'] }}</p>
      <svg class="absolute left-0 right-0 top-[calc(100%-1px)] w-full h-6 text-orange-100" viewBox="0 0 800 24" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0H800V8C750 28 700 -4 650 12S550 24 500 10S400 -2 350 12S250 24 200 10S100 -2 50 12S10 20 0 8Z" fill="currentColor"/></svg>
    </div>

    <div class="mt-16 grid md:grid-cols-[3fr_2fr] gap-10 md:gap-12 items-center">
      <div class="space-y-4 text-sm text-black/70 leading-relaxed">
        @foreach($tentang['paragraf']->take(4) as $k => $p)
          <p class="{{ $k === 0 ? 'text-base font-medium text-zinc-900' : '' }}">{{ $p }}</p>
        @endforeach
        <div class="pt-3 flex items-center gap-4">
          <a href="{{ route('tentang') }}" class="inline-block px-6 py-2.5 rounded-full bg-zinc-900 text-white text-xs font-medium hover:bg-orange-500 transition">Kenali Galeri Magang</a>
          <span class="hidden sm:flex items-center gap-1 text-xl text-orange-600" style="font-family:'Caveat',cursive;font-weight:600">
            ini yang bisa kami bantu
            <svg class="w-8 h-8 -rotate-12" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 22c8 4 16 0 20-12M18 10l6-1 1 6"/></svg>
          </span>
        </div>
      </div>

      @if($fotoTentang)
        <div class="relative mx-auto w-full max-w-xs">
          <div class="rounded-3xl border-2 border-zinc-900 bg-white p-2 shadow-[6px_6px_0_#111] rotate-2 hover:rotate-0 transition-transform duration-300">
            <img src="{{ $fotoTentang }}" alt="Tentang Galeri Magang" class="w-full aspect-[4/5] object-cover rounded-2xl">
          </div>
          <span class="absolute -top-4 -left-3 px-3 py-1 rounded-md bg-orange-500 text-white text-xl border-2 border-white shadow-md -rotate-6" style="font-family:'Caveat',cursive;font-weight:600">Galeri Magang</span>
        </div>
      @endif
    </div>
  </div>
</section>

<!-- 3. LOGO KAMPUS MITRA -->
@if($mitraKampus->isNotEmpty())
  @php
    $ulang = max(1, (int) ceil(8 / $mitraKampus->count()));
    $unitLogo = collect(range(1, $ulang))->flatMap(fn () => $mitraKampus);
  @endphp
  <section id="mitra-kampus" class="rv px-6 pb-20 max-w-7xl mx-auto">
    <p class="text-center text-[10px] tracking-[.2em] font-semibold mb-2">KAMPUS <span class="text-orange-500">MITRA</span></p>
    <h2 class="text-center text-2xl md:text-4xl font-semibold tracking-tight">Dipercaya {{ $mitraKampus->count() }} kampus &amp; mitra</h2>
    <div class="marq marq-logo mt-10 overflow-hidden">
      <div class="marq-track" style="animation-duration:{{ max(28, $unitLogo->count() * 5) }}s">
        @for($g = 0; $g < 2; $g++)
          <div class="marq-grp" @if($g) aria-hidden="true" @endif>
            @foreach($unitLogo as $m)
              <div class="logo-item" title="{{ $m->judul }}"><img src="{{ $m->fotoUrl() }}" alt="{{ $g ? '' : ($m->judul ?? 'Mitra Galeri Magang') }}" loading="lazy" draggable="false"></div>
            @endforeach
          </div>
        @endfor
      </div>
    </div>
  </section>
@endif

<!-- 4. BENTO: apa saja yang kamu dapatkan -->
@php
  $kg = $kegiatan->filter(fn ($k) => filled($k->foto))->values();
  $slidesKegiatan = $kg->take(6)->values();
  $kgLain = $kg->slice(1, 2)->values();

  $benefitList = $benefit->isNotEmpty() ? $benefit : collect(['Mentoring langsung', 'Proyek industri nyata', 'Sertifikat nasional', 'Konversi SKS', 'Uang saku bulanan', 'Networking profesional', 'Portofolio siap pakai']);

  $faktaTampil = $faktaBiasa->isNotEmpty()
    ? $faktaBiasa->take(3)->map(fn ($f) => ['k' => $f->judul, 'v' => $f->deskripsi ?: $f->label])->values()
    : collect([
        ['k' => $mentor . '+', 'v' => 'Mentor pendamping'],
        ['k' => ($lowongan->count() + $program->count()) . '', 'v' => 'Peluang aktif saat ini'],
        ['k' => $mitraKampus->count() . '+', 'v' => 'Kampus & mitra terhubung'],
      ]);
  $pillRot = [-6, 4, -3, 5, -4, 3, -5];
@endphp
<section id="bento" class="px-6 md:px-16 pb-20 max-w-6xl mx-auto">
  <div class="rv text-center mb-10">
    <p class="text-[10px] tracking-[.2em] font-semibold mb-2">SELAMA <span class="text-orange-500">MAGANG</span></p>
    <h2 class="text-2xl md:text-4xl font-semibold tracking-tight">Apa saja yang kamu dapatkan?</h2>
  </div>

  <div class="rv grid gap-5 md:grid-cols-3 md:auto-rows-[minmax(15.5rem,auto)]">
    <!-- A: kegiatan (full sekotak dengan foto berubah-ubah) -->
    <div id="kegiatan-box"
         data-count="{{ $slidesKegiatan->count() }}"
         class="bento-card relative md:row-span-2 overflow-hidden flex flex-col justify-between text-white min-h-[30rem] shadow-[6px_6px_0_#111] hover:shadow-[9px_9px_0_#f97316]"
         style="background:linear-gradient(160deg,#18181b 0%,#27272a 55%,#7c2d12 140%)">
      @if($slidesKegiatan->isNotEmpty())
        @foreach($slidesKegiatan as $idx => $slide)
          <img src="{{ $slide->fotoUrl() }}"
               alt="{{ $slide->judul ?? 'Kegiatan Galeri Magang' }}"
               loading="lazy"
               data-slide-index="{{ $idx }}"
               data-judul="{{ $slide->judul ?? 'Kegiatan Seru' }}"
               data-deskripsi="{{ $slide->deskripsi ?: 'Dari kelas bareng mentor, proyek tim, sampai kegiatan kantor yang bikin kamu betah belajar.' }}"
               class="kegiatan-slide {{ $idx === 0 ? 'is-active' : '' }}">
        @endforeach
        <div class="absolute inset-0 bg-gradient-to-t from-zinc-950/90 via-zinc-950/35 to-zinc-950/20 pointer-events-none"></div>
      @else
        <div class="absolute inset-0 flex items-center justify-center text-6xl opacity-40 pointer-events-none">📸</div>
        <div class="absolute inset-0 bg-gradient-to-t from-zinc-950/85 via-transparent to-transparent pointer-events-none"></div>
      @endif

      <div class="relative z-10 p-6 flex items-center justify-between gap-2">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/95 text-zinc-900 border border-zinc-900 text-[10px] font-bold tracking-wider uppercase shadow-sm">
          <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
          Kegiatan
        </span>

        @if($slidesKegiatan->count() > 1)
          <div class="flex items-center gap-1.5" role="tablist" aria-label="Pilih foto kegiatan">
            @foreach($slidesKegiatan as $idx => $slide)
              <button type="button"
                      data-slide-btn="{{ $idx }}"
                      aria-label="Foto kegiatan {{ $idx + 1 }}"
                      class="h-2 rounded-full transition-all duration-300 {{ $idx === 0 ? 'w-6 bg-lime' : 'w-2 bg-white/60 hover:bg-white' }}"></button>
            @endforeach
          </div>
        @endif
      </div>

      <div class="relative z-10 p-6 pt-12">
        <h3 id="kegiatan-judul" class="text-xl font-bold tracking-tight text-white">
          {{ $slidesKegiatan->first()?->judul ?: 'Kegiatan Seru' }}
        </h3>
        <p id="kegiatan-deskripsi" class="mt-2 text-xs text-white/80 leading-relaxed">
          {{ $slidesKegiatan->first()?->deskripsi ?: 'Dari kelas bareng mentor, proyek tim, sampai kegiatan kantor yang bikin kamu betah belajar.' }}
        </p>
      </div>
    </div>

    <!-- B: yang kamu dapat -->
    <div class="bento-card relative md:col-span-2 overflow-hidden p-6 md:p-8 min-h-[15.5rem] shadow-[6px_6px_0_#111] hover:shadow-[9px_9px_0_#111]"
         style="background:linear-gradient(115deg,#ffedd5 0%,#fed7aa 48%,#fb923c 100%)">
      <div class="relative z-10 max-w-[16.5rem]">
        <span class="inline-block px-2.5 py-0.5 rounded-md bg-white border border-zinc-900 text-[10px] font-bold tracking-wider uppercase text-zinc-900 mb-2">Keuntungan</span>
        <h3 class="text-xl font-bold tracking-tight text-zinc-900">Yang Kamu Dapat</h3>
        <p class="mt-2 text-xs text-zinc-800/80 leading-relaxed">Pengalaman kerja nyata, dukungan mentor, dan bekal yang langsung berguna untuk kariermu.</p>
      </div>
      <div class="mt-6 flex flex-wrap gap-2.5 md:mt-0 md:absolute md:right-6 md:top-6 md:bottom-6 md:w-[53%] md:content-center md:justify-end">
        @foreach($benefitList->take(8) as $i => $b)
          <span class="pill-f" style="rotate:{{ $pillRot[$i % count($pillRot)] }}deg;animation-delay:-{{ $i * .5 }}s">{{ $b }}</span>
        @endforeach
      </div>
    </div>

    <!-- C: fun fact -->
    <div class="bento-card p-6 bg-white shadow-[6px_6px_0_#111] hover:shadow-[9px_9px_0_#f97316] flex flex-col justify-between">
      <div class="flex items-center justify-between border-b-2 border-zinc-900/10 pb-3">
        <h3 class="text-lg font-bold tracking-tight text-zinc-900">Fun Fact</h3>
        <span class="px-2.5 py-0.5 rounded-full bg-lime border border-zinc-900 text-[10px] font-bold text-zinc-900">Fakta</span>
      </div>
      <div class="mt-4 flex-1 flex flex-col justify-center gap-3.5">
        @foreach($faktaTampil as $f)
          <div class="flex items-center gap-3.5 rounded-2xl bg-orange-50/80 border border-orange-200/80 px-3.5 py-2.5">
            <span class="text-2xl md:text-3xl font-extrabold tracking-tight text-orange-500 leading-none shrink-0">{{ $f['k'] }}</span>
            <span class="text-xs font-medium text-zinc-700 leading-snug">{{ $f['v'] }}</span>
          </div>
        @endforeach
      </div>
    </div>

    <!-- D: dokumentasi -->
    <div class="bento-card p-6 shadow-[6px_6px_0_#111] hover:shadow-[9px_9px_0_#111] flex flex-col justify-between"
         style="background:linear-gradient(180deg,#fff7ed 0%,#fed7aa 100%)">
      <div class="flex items-center justify-between border-b-2 border-zinc-900/10 pb-3">
        <h3 class="text-lg font-bold tracking-tight text-zinc-900">Dokumentasi</h3>
        <span class="px-2.5 py-0.5 rounded-full bg-white border border-zinc-900 text-[10px] font-bold text-zinc-900">Highlight</span>
      </div>
      <div class="mt-4 flex-1 flex flex-col justify-end gap-3">
        @forelse($kgLain as $k)
          <div class="mini-card">
            <img src="{{ $k->fotoUrl() }}" alt="" loading="lazy">
            <span class="line-clamp-2">{{ $k->judul ?? 'Kegiatan' }}</span>
          </div>
        @empty
          <div class="mini-card"><i>🛠️</i><span>Mengerjakan proyek industri nyata</span></div>
          <div class="mini-card"><i>💬</i><span>Review portofolio bersama mentor</span></div>
        @endforelse
      </div>
    </div>
  </div>
</section>

<!-- 5. LOWONGAN MAGANG TERSEDIA (dari tabel program_magang) -->
<section id="magang" class="px-6 md:px-16 pb-24 max-w-7xl mx-auto">
  <div class="rv flex flex-wrap items-end justify-between gap-4 mb-10">
    <div>
      <p class="text-[10px] tracking-[.2em] font-semibold mb-2">PROGRAM <span class="text-orange-500">MAGANG</span></p>
      <h2 class="text-2xl md:text-4xl font-semibold tracking-tight">Lowongan magang yang tersedia</h2>
      <p class="mt-3 text-sm text-black/60 max-w-lg">Pilih program yang cocok dengan jurusan dan minatmu, lalu daftar langsung dari sini.</p>
    </div>
    <a href="{{ route('program.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-zinc-900 text-white text-xs font-medium hover:bg-orange-500 transition">Lihat semua program
      <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
    </a>
  </div>

  @if($program->isNotEmpty())
    <div class="rv grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
      @foreach($program as $p)
        <article class="mg-card">
          <div class="flex items-center justify-between gap-2">
            <span class="px-3 py-1 rounded-full bg-orange-100 text-orange-600 text-[10px] font-bold tracking-wider">MAGANG</span>
            @if(filled($p->tgl_buka))
              <span class="text-[11px] text-black/50">Dibuka {{ \Illuminate\Support\Carbon::parse($p->tgl_buka)->format('d M Y') }}</span>
            @endif
          </div>

          <h3 class="mt-4 text-lg font-semibold leading-snug text-zinc-900">{{ $p->nama_program }}</h3>

          @if(filled($p->deskripsi ?? null))
            <p class="mt-2 text-xs text-black/60 leading-relaxed">{{ \Illuminate\Support\Str::limit(strip_tags($p->deskripsi), 110) }}</p>
          @endif

          <div class="mt-4 space-y-1.5 text-xs text-black/60">
            @if(filled($p->nama_mentor))
              <p class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>Mentor: <strong class="text-zinc-900 font-semibold">{{ $p->nama_mentor }}</strong></p>
            @endif
            @if(filled($p->tgl_tutup ?? null))
              <p class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>Batas daftar: <strong class="text-zinc-900 font-semibold">{{ \Illuminate\Support\Carbon::parse($p->tgl_tutup)->format('d M Y') }}</strong></p>
            @endif
          </div>

          <a href="{{ route('program.show', $p->getKey()) }}" class="mt-6 inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-orange-500 text-white text-xs font-semibold hover:bg-zinc-900 transition">Lihat detail &amp; daftar
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
        </article>
      @endforeach
    </div>
  @else
    <div class="rv rounded-3xl border-2 border-dashed border-black/15 bg-white px-6 py-14 text-center">
      <p class="text-lg font-semibold">Belum ada lowongan magang yang dibuka</p>
      <p class="mt-2 text-sm text-black/60">Pantau terus halaman ini, program baru akan muncul di sini.</p>
    </div>
  @endif
</section>

<!-- 6. REVIEW ALUMNI (konten_website: jenis_konten = "review", status tayang) -->
@php $pillWarna = ['#fed7aa', '#e9f56b', '#fff', '#111']; @endphp
<section id="review" class="relative py-16 overflow-hidden bg-orange-100" style="background-image:radial-gradient(rgba(249,115,22,.16) 1.5px,transparent 1.5px);background-size:30px 30px">
  <div class="rv">
    <h2 class="text-center px-6 text-2xl md:text-4xl font-semibold tracking-tight text-zinc-900">Kata mereka yang sudah magang</h2>

    @if($reviewAlumni->isNotEmpty())
      <div id="testi-track" class="mt-10 flex gap-4 overflow-x-auto snap-x snap-mandatory no-scrollbar px-6 md:px-[max(1.5rem,calc((100vw-72rem)/2))] pb-4">
        @foreach($reviewAlumni as $i => $t)
          @php $w = $pillWarna[$i % 4]; @endphp
          <article class="testi-card">
            <div class="flex items-center justify-between gap-3">
              <h3 class="text-base font-semibold leading-snug text-zinc-900">{{ $t['nama'] }}</h3>
              <span class="w-10 h-10 rounded-full bg-orange-500 text-white text-sm font-bold flex items-center justify-center flex-none" aria-hidden="true">{{ mb_strtoupper(mb_substr($t['nama'], 0, 1)) }}</span>
            </div>
            <p class="mt-1 text-orange-500 text-xs tracking-widest" aria-label="Bintang {{ $t['rating'] }} dari 5">{{ str_repeat('★', $t['rating']) }}<span class="text-black/20">{{ str_repeat('★', 5 - $t['rating']) }}</span></p>
            <hr class="my-3 border-black/10">
            <p class="text-xs text-black/60 leading-relaxed flex-1">{{ $t['isi'] }}</p>
            @if(filled($t['peran']))
              <span class="self-start mt-4 px-3 py-1.5 rounded-full text-[10px] font-bold" style="background:{{ $w }};color:{{ $w === '#111' ? '#fff' : '#111' }};{{ $w === '#fff' ? 'border:1px solid rgba(0,0,0,.15)' : '' }}">{{ $t['peran'] }}</span>
            @endif
          </article>
        @endforeach
      </div>
      <div class="mt-6 flex justify-center gap-4">
        <button id="testi-prev" type="button" aria-label="Sebelumnya" class="w-11 h-11 rounded-full bg-white border-2 border-zinc-900 flex items-center justify-center hover:bg-orange-500 hover:text-white transition"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 6l-6 6 6 6"/></svg></button>
        <button id="testi-next" type="button" aria-label="Berikutnya" class="w-11 h-11 rounded-full bg-white border-2 border-zinc-900 flex items-center justify-center hover:bg-orange-500 hover:text-white transition"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
      </div>
    @else
      <div class="mt-10 mx-auto max-w-xl px-6">
        <div class="rounded-3xl border-2 border-dashed border-black/15 bg-white px-6 py-12 text-center">
          <p class="text-lg font-semibold">Belum ada review dari alumni</p>
          <p class="mt-2 text-sm text-black/60">Review akan muncul di sini setelah peserta magang membagikan pengalamannya.</p>
        </div>
      </div>
    @endif
  </div>
</section>

<!-- 7. JOIN / AJAKAN -->
@php
  $kepalaAsli = $kepala->isNotEmpty();
  $kepalaList = ($kepalaAsli ? $kepala : $tim->filter(fn ($t) => filled($t->foto)))->take(6)->values();
  // [left%, top%, tinggi%, rotasi]
  $headSpots = [[3, 3, 36, -4], [32, 0, 40, 3], [62, 4, 38, -3], [0, 52, 42, 4], [40, 62, 38, -2], [66, 50, 40, 3]];
@endphp
<section id="join" class="relative pt-20">
  <div class="px-6 md:px-16 pb-16 max-w-7xl mx-auto grid lg:grid-cols-[2fr_3fr] gap-12 lg:gap-8 items-center">
    <div class="rv text-center lg:text-left">
      <span class="inline-block px-3 py-1.5 rounded-md bg-orange-200 border-2 border-white shadow-md text-[10px] font-bold tracking-wider text-zinc-900" style="font-family:ui-monospace,monospace;rotate:-2deg">KOMUNITAS MAGANG</span>
      <h2 class="mt-5 text-4xl md:text-6xl leading-[1.02] tracking-tight text-zinc-900" style="font-family:'Fraunces',serif;font-weight:600">gabung bareng<br>talenta lainnya</h2>
      <p class="mt-5 text-sm text-black/60 max-w-md mx-auto lg:mx-0 leading-relaxed">Di sini kamu bukan cuma melamar. Kamu jadi bagian dari komunitas peserta dan alumni yang saling berbagi info, tips, dan peluang.</p>
      @guest
        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 mt-7 px-6 py-3 rounded-full bg-white border border-black/10 shadow-sm text-xs font-semibold hover:border-zinc-900 transition"><i class="w-2 h-2 rounded-full bg-orange-500"></i>Daftar &amp; Gabung</a>
      @else
        <a href="{{ route('program.index') }}" class="inline-flex items-center gap-2 mt-7 px-6 py-3 rounded-full bg-white border border-black/10 shadow-sm text-xs font-semibold hover:border-zinc-900 transition"><i class="w-2 h-2 rounded-full bg-orange-500"></i>Jelajahi Program</a>
      @endguest
    </div>

    <div class="rv relative w-full max-w-xl mx-auto">
      <div id="join-cluster" class="relative w-full aspect-[5/4]">
        @foreach($kepalaList as $i => $h)
          @php [$hl, $ht, $hh, $hr] = $headSpots[$i]; @endphp
          <img class="head {{ $kepalaAsli ? '' : 'head-round' }}" src="{{ $h->fotoUrl() }}" alt="{{ $h->judul ?? 'Anggota komunitas' }}" draggable="false" loading="lazy"
               style="left:{{ $hl }}%;top:{{ $ht }}%;height:{{ $hh }}%;rotate:{{ $hr }}deg;animation-delay:-{{ $i * .7 }}s">
        @endforeach

        <span class="keycap" style="--k:#fff;left:24%;top:33%;rotate:-6deg">the</span>
        <span class="keycap" style="--k:#fed7aa;left:33%;top:42%;rotate:-9deg">magang</span>
        <span class="keycap" style="--k:#fff;left:41%;top:52%;rotate:-4deg">community</span>
        <span class="keycap" style="--k:#111;--t:#fff;left:67%;top:37%;rotate:4deg">chat.</span>
        <span class="keycap" style="--k:#e9f56b;left:31%;top:56%;rotate:10deg">&lt;3</span>
        <span class="keycap" style="--k:#e9f56b;left:55%;top:27%;rotate:6deg;padding:.45em .6em"><svg class="w-[1em] h-[1em]" viewBox="0 0 24 24" fill="#111" aria-hidden="true"><path d="M5 3l14 8-6 1.5L10 19z"/></svg></span>

        <span class="absolute z-10 right-0 bottom-[2%] px-3 py-1.5 bg-lime text-zinc-900 font-bold text-[11px] md:text-sm rounded-md border-2 border-white shadow-md" style="rotate:-5deg">{{ $pesertaMagang > 0 ? $pesertaMagang . '+ Peserta' : 'Ayo gabung!' }}</span>
      </div>
    </div>
  </div>
</section>

<!-- 8. BEBERAPA FOTO DI BAGIAN BAWAH -->
@if(isset($galeriBawah) && $galeriBawah->isNotEmpty())
  <section id="galeri-bawah" class="rv px-6 md:px-16 pb-20 max-w-7xl mx-auto">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
      <div>
        <p class="text-[10px] tracking-[.2em] font-semibold mb-2">MOMEN <span class="text-orange-500">GALERI MAGANG</span></p>
        <h2 class="text-2xl md:text-3xl font-semibold tracking-tight">Cuplikan kegiatan &amp; suasana</h2>
      </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      @foreach($galeriBawah as $gb)
        @if($gb->fotoUrl())
          <figure class="rounded-2xl overflow-hidden bg-white border-2 border-zinc-900 p-2 shadow-[4px_4px_0_#111] transition hover:-translate-y-1">
            <img src="{{ $gb->fotoUrl() }}" alt="{{ $gb->judul ?? 'Galeri Magang' }}" loading="lazy" class="w-full aspect-[4/3] object-cover rounded-xl">
            @if(filled($gb->judul))
              <figcaption class="px-2 pt-2.5 pb-1 text-xs font-semibold text-zinc-900 truncate">{{ $gb->judul }}</figcaption>
            @endif
          </figure>
        @endif
      @endforeach
    </div>
  </section>
@endif

</main>

{{-- FOOTER: file sendiri di partials --}}
@include('partials.footer')

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<script>
gsap.registerPlugin(ScrollTrigger);

if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
window.scrollTo(0, 0);
window.addEventListener('beforeunload', () => window.scrollTo(0, 0));
window.addEventListener('load', () => window.scrollTo(0, 0));
const $ = (s, c = document) => [...c.querySelectorAll(s)];

/* HERO: judul dipecah jadi 2 baris, lalu per huruf. */
document.body.classList.add('lock');


const heroH = document.getElementById('hero-h');
const heroText = heroH.textContent.trim();

let letterNo = 0;

// Animasi huruf untuk kedua baris judul
const heroLines = heroH.querySelectorAll('.hero-line');

heroLines.forEach(line => {
  const walker = document.createTreeWalker(line, NodeFilter.SHOW_TEXT);
  const textNodes = [];

  while (walker.nextNode()) {
    textNodes.push(walker.currentNode);
  }

  textNodes.forEach(node => {
    const fragment = document.createDocumentFragment();

    [...node.textContent].forEach(c => {
      if (c === ' ') {
        fragment.appendChild(document.createTextNode(' '));
        return;
      }

      const k = letterNo++;
      const hl = k % 3 === 1;
      const rot = hl ? [-4, 3, -2, 5][(k >> 1) % 4] : 0;

      const span = document.createElement('span');
      span.className = `ch${hl ? ' hl c' + (Math.floor(k / 3) % 4) : ''}`;
      span.dataset.rot = rot;
      span.textContent = c;

      fragment.appendChild(span);
    });

    node.parentNode.replaceChild(fragment, node);
  });
});

heroH.setAttribute('aria-label', heroText);

const chars = $('#hero-h .ch');

gsap.set(chars, { y: 80, opacity: 0, rotation: () => gsap.utils.random(-18, 18) });
gsap.set('.hero-sub', { y: 20, opacity: 0 });
gsap.set('#hero .hero-sticker', { scale: 0, opacity: 0 });
gsap.set('#hero .hero-photo', { y: 140, opacity: 0 });

chars.forEach(el => el.addEventListener('pointerenter', () => {
  const r = parseFloat(el.dataset.rot) || 0;
  gsap.fromTo(el, { y: 0 }, { y: -14, rotation: r + gsap.utils.random(-10, 10), duration: .22, yoyo: true, repeat: 1, ease: 'power2.out', overwrite: 'auto',
    onComplete: () => gsap.set(el, { y: 0, rotation: r }) });
}));

gsap.to('#hero-bg', {
  y: 70,
  ease: 'none',
  scrollTrigger: { trigger: '#hero', start: 'top top', end: 'bottom top', scrub: true }
});

/* parallax mouse untuk bintang & bentuk di background */
if (!matchMedia('(prefers-reduced-motion:reduce)').matches && matchMedia('(hover:hover)').matches) {
  const heroEl = document.getElementById('hero');
  const movers = $('.plx').map(el => ({
    d: parseFloat(el.dataset.depth) || 20,
    x: gsap.quickTo(el, 'x', { duration: .9, ease: 'power3.out' }),
    y: gsap.quickTo(el, 'y', { duration: .9, ease: 'power3.out' })
  }));
  heroEl.addEventListener('pointermove', e => {
    const r = heroEl.getBoundingClientRect();
    const nx = (e.clientX - r.left) / r.width - .5, ny = (e.clientY - r.top) / r.height - .5;
    movers.forEach(m => { m.x(-nx * m.d * 2); m.y(-ny * m.d * 2); });
  });
  heroEl.addEventListener('pointerleave', () => movers.forEach(m => { m.x(0); m.y(0); }));
}

/* animasi masuk hero */
const heroIntro = () => gsap.timeline({ defaults: { ease: 'power3.out' } })
  .to(chars, { y: 0, opacity: 1, rotation: (i, el) => parseFloat(el.dataset.rot) || 0, stagger: .045, duration: .7, ease: 'back.out(1.8)' })
  .to('.hero-sub', { y: 0, opacity: 1, stagger: .1, duration: .55 }, '-=.35')
  .to('#hero .hero-sticker', { scale: 1, opacity: 1, stagger: .1, duration: .6, ease: 'back.out(2.2)' }, '-=.4')
  .to('#hero .hero-photo', { y: 0, opacity: 1, duration: .9, stagger: .06 }, '-=.6')
  .add(() => { document.body.classList.remove('lock'); ScrollTrigger.refresh(); });

/* Reload: tunggu splash ERA sampai navbar muncul. Pindah halaman biasa: langsung jalan. */
if (window.eraSplash && window.eraSplash.active && !window.eraSplash.revealed) {
  document.addEventListener('era:reveal', heroIntro, { once: true });
} else {
  heroIntro();
}

/* Reveal umum */
$('.rv').forEach(el => gsap.from(el, { y: 40, opacity: 0, duration: .9, ease: 'power3.out',
  scrollTrigger: { trigger: el, start: 'top 88%' } }));

/* Slideshow foto otomatis di kotak Kegiatan */
const kegiatanBox = document.getElementById('kegiatan-box');
if (kegiatanBox) {
  const slides = $('.kegiatan-slide', kegiatanBox);
  const btns = $('[data-slide-btn]', kegiatanBox);
  const judulEl = document.getElementById('kegiatan-judul');
  const descEl = document.getElementById('kegiatan-deskripsi');
  let activeIdx = 0;

  function tampilkanSlide(idx) {
    if (!slides.length) return;
    activeIdx = ((idx % slides.length) + slides.length) % slides.length;
    slides.forEach((img, i) => img.classList.toggle('is-active', i === activeIdx));
    btns.forEach((b, i) => {
      const on = i === activeIdx;
      b.classList.toggle('w-6', on);
      b.classList.toggle('bg-lime', on);
      b.classList.toggle('w-2', !on);
      b.classList.toggle('bg-white/60', !on);
    });
    const current = slides[activeIdx];
    if (judulEl && current.dataset.judul) judulEl.textContent = current.dataset.judul;
    if (descEl && current.dataset.deskripsi) descEl.textContent = current.dataset.deskripsi;
  }

  btns.forEach(btn => {
    btn.addEventListener('click', () => tampilkanSlide(parseInt(btn.dataset.slideBtn, 10)));
  });

  if (slides.length > 1) {
    let timer = setInterval(() => tampilkanSlide(activeIdx + 1), 3400);
    kegiatanBox.addEventListener('pointerenter', () => clearInterval(timer));
    kegiatanBox.addEventListener('pointerleave', () => {
      clearInterval(timer);
      timer = setInterval(() => tampilkanSlide(activeIdx + 1), 3400);
    });
  }
}

/* Carousel review: tombol panah menggeser satu kartu */
const testiTrack = document.getElementById('testi-track');
if (testiTrack) {
  const stepW = () => (testiTrack.firstElementChild ? testiTrack.firstElementChild.getBoundingClientRect().width + 16 : 300);
  document.getElementById('testi-prev').addEventListener('click', () => testiTrack.scrollBy({ left: -stepW(), behavior: 'smooth' }));
  document.getElementById('testi-next').addEventListener('click', () => testiTrack.scrollBy({ left: stepW(), behavior: 'smooth' }));
}
</script>
</body>
</html>