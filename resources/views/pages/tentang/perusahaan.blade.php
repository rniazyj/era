{{-- resources/views/pages/tentang/perusahaan.blade.php  (halaman "Galeri Magang", route: tentang) --}}
@extends('pages.tentang.layout')

@section('title', 'Galeri Magang')

{{-- Hero foto penuh sampai ke atas layar, jadi padding atas main dimatikan --}}
@section('main_class', 'no-pad')

@push('styles')
<style>
  /* =====================================================================
     HERO  (putih, aksen oranye & garis tegas selaras navbar/home)
     ===================================================================== */
  :root { --gm-orange: #f97316; --gm-orange-d: #ea580c; --gm-ink: #111111; }

  .gm-hero {
    position: relative; isolation: isolate;
    min-height: min(100svh, 46rem); display: flex; align-items: center;
    padding: 7.5rem 0 9.5rem;
    color: var(--gm-ink); overflow: hidden;
    background:
      radial-gradient(46rem 28rem at 18% 35%, rgba(249,115,22,.14), transparent 68%),
      radial-gradient(40rem 26rem at 85% 65%, rgba(249,115,22,.10), transparent 70%),
      #ffffff;
    border-bottom: 2px solid var(--gm-ink);
  }
  .gm-hero-bg { position: absolute; inset: 0; z-index: -2; pointer-events: none; overflow: hidden; }
  .gm-hero-bg img { display: none; }

  /* Simbol kilauan / sparkle / bintang bergerak di hero */
  .gm-sparkles {
    position: absolute; inset: 0; z-index: -1; pointer-events: none; overflow: hidden;
  }
  .gm-spark {
    position: absolute;
    color: var(--gm-orange);
    opacity: .75;
    filter: drop-shadow(0 0 8px rgba(249,115,22,.28));
    animation: gmFloatSpark var(--dur, 6s) ease-in-out var(--delay, 0s) infinite;
  }
  .gm-spark.alt {
    color: var(--gm-ink);
    opacity: .22;
    filter: none;
  }
  .gm-spark.s1 { left: 7%; top: 18%; width: 22px; height: 22px; --dur: 5.5s; --delay: 0s; }
  .gm-spark.s2 { left: 42%; top: 16%; width: 16px; height: 16px; --dur: 6.8s; --delay: -1.4s; }
  .gm-spark.s3 { left: 26%; bottom: 20%; width: 20px; height: 20px; --dur: 7.2s; --delay: -2.2s; }
  .gm-spark.s4 { right: 12%; top: 20%; width: 24px; height: 24px; --dur: 6.2s; --delay: -0.9s; }
  .gm-spark.s5 { right: 34%; bottom: 24%; width: 15px; height: 15px; --dur: 5.8s; --delay: -3.1s; }
  .gm-spark.s6 { left: 52%; top: 54%; width: 14px; height: 14px; --dur: 6.5s; --delay: -1.8s; }

  @keyframes gmFloatSpark {
    0%, 100% {
      transform: translate3d(0, 0, 0) rotate(0deg) scale(.92);
      opacity: .45;
    }
    50% {
      transform: translate3d(6px, -12px, 0) rotate(24deg) scale(1.16);
      opacity: .95;
    }
  }

  .gm-hero-inner {
    width: min(1200px, 100% - 3rem);
    margin-inline: auto;
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr);
    align-items: center;
    gap: clamp(2rem, 5vw, 4.5rem);
  }

  .gm-hero-logo-wrap {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: .85rem;
  }
  .gm-logo-decors {
    position: absolute;
    inset: -1.2rem;
    z-index: 0;
    pointer-events: none;
  }
  .gm-logo-decor {
    position: absolute;
    color: var(--gm-orange);
    animation: gmFloatSpark var(--dur, 5.5s) ease-in-out var(--delay, 0s) infinite;
  }
  .gm-logo-decor.dot {
    border-radius: 999px;
    background: var(--gm-orange);
    opacity: .45;
  }
  .gm-logo-decor.dot.ink {
    background: var(--gm-ink);
    opacity: .18;
  }
  .gm-logo-decor.d1 { left: 6%; top: 10%; width: 18px; height: 18px; --dur: 5.2s; --delay: 0s; }
  .gm-logo-decor.d2 { right: 8%; top: 14%; width: 14px; height: 14px; --dur: 6.1s; --delay: -1.2s; }
  .gm-logo-decor.d3 { left: 12%; bottom: 18%; width: 16px; height: 16px; --dur: 6.6s; --delay: -2.1s; }
  .gm-logo-decor.d4 { right: 10%; bottom: 16%; width: 15px; height: 15px; --dur: 5.7s; --delay: -0.7s; }
  .gm-logo-decor.p1 { left: 22%; top: 4%; width: 8px; height: 8px; --dur: 4.8s; --delay: -0.4s; }
  .gm-logo-decor.p2 { right: 20%; top: 6%; width: 10px; height: 10px; --dur: 5.4s; --delay: -1.7s; }
  .gm-logo-decor.p3 { left: 4%; top: 48%; width: 9px; height: 9px; --dur: 6.2s; --delay: -2.5s; }
  .gm-logo-decor.p4 { right: 4%; top: 52%; width: 8px; height: 8px; --dur: 5.1s; --delay: -1.1s; }

  .gm-hero-logo-frame {
    position: relative;
    z-index: 1;
    width: clamp(16rem, 29vw, 24rem);
    aspect-ratio: 1 / 1;
    display: grid;
    place-items: center;
    background: transparent;
    border: 0;
    box-shadow: none;
    padding: 0;
    transition: transform .35s cubic-bezier(.22,1,.36,1);
  }
  .gm-hero-logo-frame:hover {
    transform: translateY(-4px) scale(1.03);
  }
  .gm-hero-logo-frame img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    filter: drop-shadow(0 12px 24px rgba(17, 17, 17, .12));
    transition: transform .4s ease;
  }
  .gm-hero-logo-badge {
    position: relative;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    padding: .35rem .9rem;
    border-radius: 999px;
    background: #fff7ed;
    border: 2px solid var(--gm-ink);
    box-shadow: 3px 3px 0 var(--gm-orange);
    font-size: .75rem;
    font-weight: 700;
    color: var(--gm-ink);
  }
  .gm-hero-logo-badge i {
    font-style: normal;
    color: var(--gm-orange);
  }

  .gm-hero-copy { max-width: 38rem; }

  .gm-pill {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .42rem .95rem; border-radius: 999px;
    font-size: .78rem; font-weight: 600; letter-spacing: .01em;
    background: #fff7ed; color: var(--gm-ink);
    border: 2px solid var(--gm-ink);
    box-shadow: 3px 3px 0 var(--gm-orange);
  }
  .gm-pill::before { content: ""; width: .5rem; height: .5rem; border-radius: 50%; background: var(--gm-orange); }
  .gm-hero h1 {
    margin: 1.15rem 0 .9rem; font-weight: 700;
    font-size: clamp(2rem, 4vw, 3.1rem); line-height: 1.1; letter-spacing: -.03em;
    color: var(--gm-ink);
  }
  .gm-hero h1 em { font-style: normal; color: var(--gm-orange); }
  .gm-hero p.lead {
    margin: 0 0 .85rem; max-width: 35rem;
    font-size: clamp(.92rem, 1.15vw, 1.02rem); line-height: 1.65; color: #27272a;
  }
  .gm-hero p.gm-desc-sub {
    margin: 0; max-width: 35rem;
    font-size: clamp(.86rem, 1.05vw, .96rem); line-height: 1.68; color: #52525b;
  }

  .gm-count {
    position: absolute; right: clamp(1rem, 4vw, 3.5rem); bottom: 2rem;
    display: flex; align-items: center; gap: 1rem;
    width: min(24rem, calc(100% - 2rem));
    padding: .6rem 1.1rem .6rem .6rem; border-radius: 18px;
    background: #fff; color: var(--gm-ink); text-decoration: none;
    border: 2px solid var(--gm-ink);
    box-shadow: 5px 5px 0 var(--gm-ink);
    transition: transform .3s, box-shadow .3s;
  }
  .gm-count:hover { transform: translate(-2px, -3px); box-shadow: 8px 8px 0 var(--gm-orange); }
  .gm-count:focus-visible { outline: 2px solid var(--gm-orange); outline-offset: 3px; }
  .gm-count-img { flex: none; width: 6.2rem; height: 5.2rem; border-radius: 13px; overflow: hidden; background: linear-gradient(135deg, #fff7ed, #ffedd5); border: 1.5px solid var(--gm-ink); }
  .gm-count-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s; }
  .gm-count:hover .gm-count-img img { transform: scale(1.08); }
  .gm-count-body { min-width: 0; flex: 1; }
  .gm-count-top { display: flex; align-items: center; gap: .6rem; }
  .gm-avatars { display: flex; }
  .gm-avatars img, .gm-avatars b {
    width: 1.7rem; height: 1.7rem; border-radius: 50%; object-fit: cover;
    border: 2px solid #fff; margin-left: -.45rem; background: #e5e5e5;
  }
  .gm-avatars > :first-child { margin-left: 0; }
  .gm-avatars b { display: grid; place-items: center; font-size: .6rem; font-weight: 700; color: var(--gm-ink); background: #fde4d0; }
  .gm-count-num { font-size: 1.5rem; font-weight: 700; color: var(--gm-orange); letter-spacing: -.02em; line-height: 1; }
  .gm-count-label { margin: .45rem 0 0; font-size: .74rem; line-height: 1.4; color: #555; }
  .gm-count-go {
    flex: none; display: grid; place-items: center; width: 1.9rem; height: 1.9rem; border-radius: 50%;
    background: #fff7ed; border: 1.5px solid var(--gm-ink); color: var(--gm-ink); transition: background .25s, color .25s, transform .25s;
  }
  .gm-count-go svg { width: .85rem; height: .85rem; }
  .gm-count:hover .gm-count-go { background: var(--gm-orange); color: #fff; transform: rotate(45deg); }

  .ab-sheet { border-radius: 0 !important; margin-top: 0 !important; }
  .ab-kicker { color: var(--gm-orange-d); }
  .ab-h2 em { color: var(--gm-orange); font-style: normal; }

  @media (max-width: 900px) {
    .gm-hero-inner {
      grid-template-columns: 1fr;
      text-align: center;
      gap: 2rem;
    }
    .gm-hero-logo-wrap { margin-inline: auto; }
    .gm-hero-copy { margin-inline: auto; }
    .gm-hero p.lead, .gm-hero p.gm-desc-sub { margin-inline: auto; }
  }
  @media (max-width: 720px) {
    .gm-hero { align-items: flex-start; padding-bottom: 11rem; }
    .gm-count { left: 1rem; right: 1rem; width: auto; bottom: 1.5rem; }
  }
  @media (prefers-reduced-motion: reduce) {
    .gm-spark, .gm-logo-decor { animation: none; }
    .gm-hero-logo-frame, .gm-hero-logo-frame img, .gm-count, .gm-count-img img, .gm-count-go { transition: none; }
  }

  /* =====================================================================
     1. VISI & MISI
     ===================================================================== */
  .gm-vm-grid {
    display: grid;
    gap: 1.5rem;
    grid-template-columns: minmax(0, .92fr) minmax(0, 1.18fr);
    align-items: stretch;
  }
  .gm-vm-visi,
  .gm-vm-misi {
    height: 22rem;
    min-height: 22rem;
    max-height: 22rem;
    display: flex;
    flex-direction: column;
  }
  .gm-vm-visi {
    justify-content: space-between;
    gap: 1.25rem;
    padding: 2rem;
    border-radius: 1.5rem;
    background: #fff7ed;
    border: 2px solid var(--gm-ink);
    box-shadow: 7px 7px 0 var(--gm-orange);
    overflow: hidden;
  }
  .gm-vm-pill {
    align-self: flex-start;
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    padding: .35rem .85rem;
    border-radius: 999px;
    background: var(--gm-orange);
    color: #fff;
    border: 1.5px solid var(--gm-ink);
    font-size: .75rem;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
  }
  .gm-vm-visi h3 {
    margin: 0;
    font-size: clamp(1.15rem, 1.75vw, 1.45rem);
    line-height: 1.42;
    font-weight: 700;
    color: var(--gm-ink);
    overflow-y: auto;
    padding-right: .25rem;
  }
  .gm-vm-foot-note {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    font-size: .78rem;
    font-weight: 600;
    color: #52525b;
  }
  .gm-vm-misi {
    padding: 2rem;
    border-radius: 1.5rem;
    background: #ffffff;
    border: 2px solid var(--gm-ink);
    box-shadow: 7px 7px 0 var(--gm-ink);
    overflow: hidden;
  }
  .gm-vm-misi-top {
    flex: none;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .75rem;
    margin-bottom: 1rem;
  }
  .gm-vm-misi-badge {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    padding: .35rem .85rem;
    border-radius: 999px;
    background: var(--gm-ink);
    color: #fff;
    font-size: .75rem;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
  }
  .gm-vm-misi-controls {
    display: inline-flex;
    align-items: center;
    gap: .55rem;
  }
  .gm-vm-scroll-btns {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
  }
  .gm-vm-scroll-btn {
    width: 1.9rem;
    height: 1.9rem;
    border-radius: 999px;
    display: grid;
    place-items: center;
    background: #fff7ed;
    color: var(--gm-ink);
    border: 1.5px solid var(--gm-ink);
    box-shadow: 2px 2px 0 var(--gm-orange);
    font: inherit;
    font-size: .82rem;
    font-weight: 800;
    line-height: 1;
    cursor: pointer;
    transition: transform .15s, background .15s, color .15s, opacity .15s;
  }
  .gm-vm-scroll-btn:hover:not(:disabled) {
    transform: translate(-1px, -1px);
    background: var(--gm-orange);
    color: #fff;
  }
  .gm-vm-scroll-btn:disabled {
    opacity: .38;
    cursor: not-allowed;
    box-shadow: none;
  }
  .gm-vm-scroll-btn:focus-visible {
    outline: 2px solid var(--gm-orange);
    outline-offset: 2px;
  }
  .gm-vm-misi-list {
    flex: 1;
    min-height: 0;
    list-style: none;
    margin: 0;
    padding: .15rem .35rem .15rem 0;
    display: flex;
    flex-direction: column;
    gap: .75rem;
    overflow-y: auto;
    scroll-behavior: smooth;
    scrollbar-width: thin;
    scrollbar-color: var(--gm-orange) #f4f4f5;
  }
  .gm-vm-misi-list::-webkit-scrollbar { width: 5px; }
  .gm-vm-misi-list::-webkit-scrollbar-track { background: #f4f4f5; border-radius: 999px; }
  .gm-vm-misi-list::-webkit-scrollbar-thumb { background: var(--gm-orange); border-radius: 999px; }
  .gm-vm-misi-item {
    flex: none;
    display: flex;
    align-items: flex-start;
    gap: .85rem;
    padding: .85rem 1rem;
    border-radius: 1rem;
    background: #fafafa;
    border: 1.5px solid rgba(17,17,17,.14);
    transition: transform .2s, border-color .2s, background .2s;
  }
  .gm-vm-misi-item:hover {
    transform: translateX(4px);
    border-color: var(--gm-orange);
    background: #fff7ed;
  }
  .gm-vm-idx {
    flex: none;
    width: 1.7rem;
    height: 1.7rem;
    border-radius: 999px;
    display: grid;
    place-items: center;
    background: #fff;
    border: 2px solid var(--gm-ink);
    box-shadow: 2px 2px 0 var(--gm-orange);
    font-size: .76rem;
    font-weight: 800;
    color: var(--gm-ink);
  }
  .gm-vm-misi-item span:last-child {
    font-size: .92rem;
    line-height: 1.52;
    color: #27272a;
    font-weight: 500;
  }
  @media (max-width: 860px) {
    .gm-vm-grid { grid-template-columns: 1fr; }
    .gm-vm-visi { height: auto; min-height: 0; max-height: none; }
    .gm-vm-misi { height: 22rem; min-height: 22rem; max-height: 22rem; }
  }

  /* =====================================================================
     2. KEGIATAN
     ===================================================================== */
  .gm-kg-sec { position: relative; }
  .gm-kg-sec .ab-sec-head { margin-bottom: 1.8rem !important; }
  .gm-kg-wrap { position: relative; }
  .gm-kg-deco { position: absolute; pointer-events: none; z-index: 0; }
  .gm-kg-deco.blob { right: -3rem; top: 8rem; width: 16rem; height: 16rem; border-radius: 50%; background: rgba(253,186,116,.35); filter: blur(46px); }
  .gm-kg-deco.spark { left: -.4rem; top: -.4rem; width: 2rem; height: 2rem; color: var(--gm-orange); animation: gmFloatSpark 6s ease-in-out infinite; }

  .gm-kg-masonry { position: relative; z-index: 1; column-count: 3; column-gap: 1.6rem; }
  .gm-kg-item {
    position: relative; display: block; break-inside: avoid; margin: 0 0 1.6rem;
    overflow: hidden; border-radius: 1.6rem; background: #fff; color: var(--gm-ink);
    border: 2px solid var(--gm-ink); box-shadow: 5px 5px 0 var(--gm-ink);
    transform: rotate(var(--kr, 0deg));
    transition: transform .35s cubic-bezier(.34,1.56,.64,1), box-shadow .3s;
  }
  .gm-kg-item:hover { transform: rotate(0deg) translate(-2px, -4px); box-shadow: 8px 8px 0 var(--gm-orange); }

  .gm-kg-photo { position: relative; aspect-ratio: var(--ar, 4 / 5); overflow: hidden; background: #fff7ed; border-bottom: 2px solid var(--gm-ink); }
  .gm-kg-photo img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .6s ease; }
  .gm-kg-item:hover .gm-kg-photo img { transform: scale(1.06); }
  .gm-kg-photo .ph {
    width: 100%; height: 100%; display: grid; place-items: center; color: var(--gm-orange);
    background: repeating-linear-gradient(45deg, #fff7ed, #fff7ed 12px, #ffedd5 12px, #ffedd5 24px);
  }
  .gm-kg-photo .ph svg { width: 3rem; height: 3rem; }
  .gm-kg-tag {
    position: absolute; z-index: 2; left: .8rem; top: .8rem; max-width: calc(100% - 1.6rem);
    padding: .28rem .8rem; border-radius: 999px; background: #fff; border: 2px solid var(--gm-ink);
    box-shadow: 2px 2px 0 var(--gm-orange); font-size: .72rem; font-weight: 700; color: var(--gm-ink);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
  }
  .gm-kg-body { padding: 1.1rem 1.3rem 1.4rem; }
  .gm-kg-body h4 { margin: 0; font-size: 1.1rem; font-weight: 700; line-height: 1.3; }
  .gm-kg-body p { margin: .45rem 0 0; font-size: .86rem; line-height: 1.6; color: #52525b; }

  .gm-kg-item.v1 { --ar: 4 / 5; --kr: -1deg; }
  .gm-kg-item.v1::before {
    content: ""; position: absolute; z-index: 3; top: -.5rem; left: 50%; width: 5rem; height: 1.4rem;
    background: rgba(254,215,170,.92); border: 1.5px solid rgba(17,17,17,.25); transform: translateX(-50%) rotate(-3deg);
  }
  .gm-kg-item.v2 { --ar: 1 / 1; --kr: 1.2deg; border-radius: 3rem .8rem 3rem .8rem; }
  .gm-kg-item.v3 { --ar: 16 / 10; --kr: -.8deg; border-radius: .8rem 3rem .8rem 3rem; background: var(--gm-orange); color: #fff; }
  .gm-kg-item.v3 .gm-kg-body p { color: rgba(255,255,255,.9); }
  .gm-kg-item.v4 { --ar: 3 / 4; --kr: 0deg; border-radius: 999px 999px 1.6rem 1.6rem; }
  .gm-kg-item.v5 { --ar: 1 / 1; --kr: .8deg; background: #ffedd5; border-radius: 2rem; }
  .gm-kg-item.v6 { --ar: 4 / 3; --kr: -1.2deg; background: var(--gm-ink); color: #fff; border-radius: 2.4rem 2.4rem .8rem 2.4rem; box-shadow: 5px 5px 0 var(--gm-orange); }
  .gm-kg-item.v6 .gm-kg-body p { color: rgba(255,255,255,.78); }
  .gm-kg-item.v6 .gm-kg-photo { border-bottom-color: #fff; }

  .gm-kg-item.over .gm-kg-photo { border-bottom: 0; }
  .gm-kg-item.over .gm-kg-body {
    position: absolute; left: 0; right: 0; bottom: 0; padding: 3.2rem 1.4rem 1.4rem; color: #fff;
    background: linear-gradient(0deg, rgba(17,17,17,.88) 0%, rgba(17,17,17,.55) 55%, transparent 100%);
  }
  .gm-kg-item.over .gm-kg-body p { color: rgba(255,255,255,.85); }
  .gm-kg-item.v4 .gm-kg-body { text-align: center; padding-bottom: 1.8rem; }
  .gm-kg-item.v4 .gm-kg-tag { left: 50%; transform: translateX(-50%); top: 1.2rem; }

  @media (max-width: 960px) { .gm-kg-masonry { column-count: 2; } }
  @media (max-width: 560px) { .gm-kg-masonry { column-count: 1; } }
  @media (prefers-reduced-motion: reduce) { .gm-kg-item, .gm-kg-photo img, .gm-kg-deco.spark { transition: none; animation: none; } }

  /* =====================================================================
     3. FUN FACT
     ===================================================================== */
  .gm-deck-wrap {
    display: grid;
    grid-template-columns: minmax(0, .8fr) minmax(0, 1.2fr);
    align-items: center;
    gap: clamp(2rem, 5vw, 4rem);
  }
  .gm-deck-info { display: flex; flex-direction: column; align-items: flex-start; gap: 1.1rem; }
  .gm-deck-tag {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .35rem .9rem; border-radius: 999px;
    background: var(--gm-orange); color: #fff; border: 2px solid var(--gm-ink);
    box-shadow: 3px 3px 0 var(--gm-ink);
    font-size: .75rem; font-weight: 800; letter-spacing: .04em; text-transform: uppercase;
  }
  .gm-deck-hint { margin: 0; max-width: 22rem; font-size: .92rem; line-height: 1.65; color: #52525b; }
  .gm-deck-dots { display: flex; align-items: center; gap: .4rem; flex-wrap: wrap; }
  .gm-deck-dot { width: .5rem; height: .5rem; border-radius: 999px; background: #d4d4d8; transition: width .25s, background .25s; }
  .gm-deck-dot.on { width: 1.4rem; background: var(--gm-orange); }
  .gm-deck-actions { display: flex; align-items: center; gap: 1rem; flex-wrap: wrap; }
  .gm-deck-btn {
    display: inline-flex; align-items: center; gap: .55rem;
    padding: .7rem 1.3rem; border-radius: 999px;
    background: var(--gm-ink); color: #fff; border: 2px solid var(--gm-ink);
    box-shadow: 4px 4px 0 var(--gm-orange);
    font: inherit; font-size: .85rem; font-weight: 700; cursor: pointer;
    transition: transform .2s cubic-bezier(.34,1.56,.64,1), box-shadow .2s, background .2s;
  }
  .gm-deck-btn:hover { background: var(--gm-orange); box-shadow: 6px 6px 0 var(--gm-ink); }
  .gm-deck-btn:active { transform: translate(4px, 4px); box-shadow: 0 0 0 var(--gm-ink); }
  .gm-deck-btn:focus-visible, .gm-deck-stack:focus-visible { outline: 2px solid var(--gm-orange); outline-offset: 3px; }
  .gm-deck-count { font-size: .8rem; font-weight: 700; color: #71717a; }
  .gm-deck-count b { color: var(--gm-orange-d); }

  .gm-deck-stack { position: relative; height: 19rem; cursor: pointer; border-radius: 1.5rem; }
  .gm-deck-card {
    position: absolute; left: 0; top: 0;
    width: calc(100% - 2rem); height: calc(100% - 2rem);
    display: flex; flex-direction: column; gap: .9rem;
    padding: 1.6rem 1.8rem;
    border-radius: 1.5rem; background: #fff; border: 2px solid var(--gm-ink);
    box-shadow: 5px 5px 0 var(--gm-ink);
    transition: transform .4s cubic-bezier(.34,1.56,.64,1), opacity .3s, background .3s;
  }
  .gm-deck-card[data-pos="0"] { z-index: 4; transform: rotate(-1deg); }
  .gm-deck-card[data-pos="1"] { z-index: 3; transform: translate(1rem, 1rem) rotate(1.5deg); background: #fff7ed; }
  .gm-deck-card[data-pos="2"] { z-index: 2; transform: translate(2rem, 2rem) rotate(-1.5deg); background: #ffedd5; }
  .gm-deck-card[data-pos="3"] { z-index: 1; transform: translate(2rem, 2rem); opacity: 0; pointer-events: none; }
  .gm-deck-card.fly { transform: translate(-115%, -8%) rotate(-14deg) !important; opacity: 0; transition: transform .26s ease-in, opacity .26s ease-in; }
  .gm-deck-card.snap { transition: none !important; }
  .gm-deck-inner { display: flex; flex-direction: column; gap: .9rem; min-height: 0; height: 100%; transition: opacity .25s; }
  .gm-deck-card:not([data-pos="0"]) .gm-deck-inner { opacity: 0; }
  .gm-deck-top { flex: none; display: flex; align-items: center; justify-content: space-between; gap: .6rem; }
  .gm-deck-top span:first-child {
    display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .7rem;
    border-radius: 6px; background: #fff7ed; color: var(--gm-orange-d); border: 1.5px solid var(--gm-ink);
    font-size: .7rem; font-weight: 800; letter-spacing: .04em; text-transform: uppercase;
  }
  .gm-deck-top span:last-child { font-size: .78rem; font-weight: 800; color: #a1a1aa; }
  .gm-deck-text {
    flex: 1; min-height: 0; margin: 0; overflow-y: auto;
    display: flex; align-items: center;
    font-size: clamp(1.05rem, 1.8vw, 1.35rem); font-weight: 700; line-height: 1.45; color: var(--gm-ink);
  }
  .gm-deck-spark { position: absolute; right: 1.1rem; bottom: .9rem; width: 1.5rem; height: 1.5rem; color: var(--gm-orange); opacity: .8; }
  @media (max-width: 860px) {
    .gm-deck-wrap { grid-template-columns: 1fr; }
    .gm-deck-stack { height: 20rem; }
  }
  @media (prefers-reduced-motion: reduce) {
    .gm-deck-card, .gm-deck-card.fly, .gm-deck-btn { transition: none; }
  }

  /* =====================================================================
     4. LOWONGAN
     ===================================================================== */
  .gm-job-sec .ab-sec-head { margin-bottom: 1.8rem !important; }
  .gm-job-tabs { display: flex; flex-wrap: wrap; justify-content: center; gap: .7rem; margin: 0 0 2rem; }
  .gm-job-tabs button {
    padding: .6rem 1.15rem; border-radius: 999px; border: 2px solid var(--gm-ink); background: #fff; color: var(--gm-ink);
    box-shadow: 3px 3px 0 var(--gm-orange); font: inherit; font-size: .85rem; font-weight: 700; cursor: pointer;
    transition: transform .2s cubic-bezier(.34,1.56,.64,1), box-shadow .2s, background .2s, color .2s;
  }
  .gm-job-tabs button small { opacity: .65; margin-left: .35rem; font-weight: 600; }
  .gm-job-tabs button:hover { background: #fff7ed; }
  .gm-job-tabs button:active { transform: translate(3px, 3px); box-shadow: 0 0 0 var(--gm-ink); }
  .gm-job-tabs button.on { background: var(--gm-ink); color: #fff; }
  .gm-job-tabs button:focus-visible { outline: 2px solid var(--gm-orange); outline-offset: 3px; }

  .gm-job-grid { display: grid; gap: 1.6rem; grid-template-columns: repeat(auto-fill, minmax(17rem, 1fr)); }
  .gm-job {
    position: relative; display: flex; flex-direction: column; padding: 1.4rem; border-radius: 1.5rem; background: #fff;
    border: 2px solid var(--gm-ink); box-shadow: 5px 5px 0 var(--gm-ink);
    transition: transform .3s cubic-bezier(.34,1.56,.64,1), box-shadow .3s;
  }
  .gm-job:hover { transform: translate(-2px, -3px); box-shadow: 8px 8px 0 var(--gm-orange); }
  .gm-job-top { display: flex; align-items: center; justify-content: space-between; gap: .6rem; }
  .gm-job-tag { padding: .28rem .75rem; border-radius: 999px; border: 1.5px solid var(--gm-ink); font-size: .68rem; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; }
  .gm-job-tag.magang { background: #ffedd5; color: var(--gm-orange-d); }
  .gm-job-tag.kerja { background: var(--gm-ink); color: #fff; }
  .gm-job-date { font-size: .72rem; color: #71717a; }
  .gm-job h3 { margin: 1rem 0 0; font-size: 1.12rem; font-weight: 700; line-height: 1.3; color: var(--gm-ink); }
  .gm-job-desc { margin: .55rem 0 0; font-size: .84rem; line-height: 1.6; color: #52525b; }
  .gm-job-meta { list-style: none; margin: 1rem 0 0; padding: 0; display: grid; gap: .4rem; font-size: .8rem; color: #52525b; }
  .gm-job-meta li { display: flex; align-items: center; gap: .5rem; }
  .gm-job-meta li::before { content: ""; flex: none; width: .4rem; height: .4rem; border-radius: 50%; background: var(--gm-orange); }
  .gm-job-meta strong { color: var(--gm-ink); font-weight: 700; }
  .gm-job-cta { margin-top: auto; padding-top: 1.3rem; }

  .gm-job-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
    padding: .7rem 1.25rem; border-radius: 999px; border: 2px solid var(--gm-ink);
    background: var(--gm-orange); color: #fff; box-shadow: 3px 3px 0 var(--gm-ink);
    font: inherit; font-size: .8rem; font-weight: 700; text-decoration: none; cursor: pointer;
    transition: transform .25s cubic-bezier(.34,1.56,.64,1), box-shadow .25s, background .2s, color .2s;
  }
  .gm-job-btn svg { width: 1rem; height: 1rem; transition: transform .25s; }
  .gm-job-btn:hover { background: var(--gm-ink); box-shadow: 5px 5px 0 var(--gm-orange); }
  .gm-job-btn:hover svg { transform: translateX(3px); }
  .gm-job-btn:active { transform: translate(3px, 3px); box-shadow: 0 0 0 var(--gm-ink); }
  .gm-job-btn.ghost { background: #fff; color: var(--gm-ink); }
  .gm-job-btn.ghost:hover { background: var(--gm-orange); color: #fff; }
  .gm-job-btn:focus-visible { outline: 2px solid var(--gm-orange); outline-offset: 3px; }
  .gm-job-more { display: flex; flex-wrap: wrap; justify-content: center; gap: 1rem; margin-top: 2.4rem; }

  .gm-job-empty { padding: 3rem 1.5rem; border-radius: 1.5rem; border: 2px dashed rgba(17,17,17,.3); background: #fff; text-align: center; }
  .gm-job-empty strong { display: block; font-size: 1.1rem; }
  .gm-job-empty p { margin: .5rem 0 0; font-size: .9rem; color: #52525b; }
  .gm-kosong { text-align: center; color: #555; padding: 2rem 0; }
  @media (prefers-reduced-motion: reduce) { .gm-job, .gm-job-btn, .gm-job-tabs button { transition: none; } }

  /* =====================================================================
     5. TIM — struktur & tampilan dasar kartu remi
     ===================================================================== */
  .gm-tim-sec { position: relative; padding-bottom: 5rem !important; }
  .gm-tim-sec .ab-sec-head { margin-bottom: 2.6rem !important; }
  .gm-tim-sec .gm-tim-lead { margin: .8rem auto 0; max-width: 32rem; font-size: .95rem; line-height: 1.65; color: #52525b; }

  .gm-pk-hand {
    position: relative; display: flex; flex-wrap: wrap; justify-content: center;
    gap: 2.2rem 1.8rem; padding: 1.2rem 0 2rem;
  }
  .gm-pk-hand::before {
    content: ""; position: absolute; left: 50%; top: 50%; width: min(46rem, 90%); aspect-ratio: 2 / 1;
    transform: translate(-50%, -50%); border-radius: 50%;
    background: radial-gradient(closest-side, rgba(249,115,22,.16), transparent 75%); pointer-events: none;
  }

  .gm-pk {
    --r: 0deg; --y: 0rem;
    position: relative; z-index: 1;
    width: min(14rem, 43vw); aspect-ratio: 5 / 7.3;
    display: flex; flex-direction: column; align-items: center;
    padding: 2.5rem 1rem 1.3rem;
    border-radius: 1.2rem; background: #fff; color: var(--gm-ink);
    border: 2px solid var(--gm-ink); box-shadow: 5px 5px 0 var(--gm-ink);
    transform: translateY(var(--y)) rotate(var(--r));
    cursor: pointer;
  }
  .gm-pk:focus-visible { outline: 2px solid var(--gm-orange); outline-offset: 3px; }
  .gm-pk::before {
    content: ""; position: absolute; inset: .45rem; border: 1.5px dashed rgba(249,115,22,.6);
    border-radius: .8rem; pointer-events: none;
  }
  .gm-pk::after {
    content: var(--suit, "✦"); position: absolute; inset: 0; display: grid; place-items: center;
    font-size: 9rem; line-height: 1; color: rgba(249,115,22,.09); pointer-events: none; z-index: 0;
  }

  .gm-pk-corner {
    position: absolute; z-index: 3; display: flex; flex-direction: column; align-items: center; line-height: 1;
    font-weight: 800; font-size: 1.1rem; color: var(--gm-ink);
  }
  .gm-pk-corner i { font-style: normal; font-size: 1rem; margin-top: .1rem; }
  .gm-pk-corner.tl { top: .75rem; left: .85rem; }
  .gm-pk-corner.br { bottom: .75rem; right: .85rem; transform: rotate(180deg); }
  .gm-pk.red .gm-pk-corner { color: var(--gm-orange-d); }

  .gm-pk-frame {
    position: relative; z-index: 1; width: 100%; flex: 1; min-height: 0; overflow: hidden;
    border: 2px solid var(--gm-ink); border-radius: 999px 999px 1rem 1rem;
    background: #ffedd5; box-shadow: 3px 3px 0 var(--gm-orange);
  }
  .gm-pk-frame img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .gm-pk-frame .ini {
    width: 100%; height: 100%; display: grid; place-items: center; background: #fde4d0;
    font-size: 3.6rem; font-weight: 800; color: var(--gm-ink);
  }

  .gm-pk-name {
    position: relative; z-index: 2; width: calc(100% + .8rem); margin-top: -1rem; padding: .5rem .6rem;
    text-align: center; background: #fff; border: 2px solid var(--gm-ink); border-radius: .6rem;
    box-shadow: 2px 2px 0 var(--gm-ink); rotate: -2deg;
  }
  .gm-pk-name h4 {
    margin: 0; font-size: .92rem; font-weight: 700; line-height: 1.2;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
  }
  .gm-pk-name p { margin: .2rem 0 0; font-size: .7rem; font-weight: 700; color: var(--gm-orange-d); line-height: 1.25; }

  .gm-pk-sp { position: absolute; z-index: 4; top: -.8rem; right: -.6rem; width: 1.5rem; height: 1.5rem; color: var(--gm-orange); }

  .gm-pk-empty {
    position: relative; z-index: 1; width: min(24rem, 100%); padding: 2.4rem 1.5rem; text-align: center;
    border: 2px dashed rgba(17,17,17,.3); border-radius: 1.5rem; background: #fff;
  }
  .gm-pk-empty strong { display: block; font-size: 1.05rem; }
  .gm-pk-empty p { margin: .5rem 0 0; font-size: .88rem; color: #52525b; }

  @media (max-width: 560px) {
    .gm-pk-hand { gap: 1.8rem 1rem; }
    .gm-pk { width: 44vw; padding: 2.3rem .7rem 1rem; }
    .gm-pk::after { font-size: 6rem; }
    .gm-pk-name h4 { font-size: .8rem; }
  }
</style>
@endpush

@section('konten')

@php
  $panah = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg>';
  $kanan = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
  $kilauan = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 1.5 14.7 9.3 22.5 12 14.7 14.7 12 22.5 9.3 14.7 1.5 12 9.3 9.3 12 1.5Z"/></svg>';

  $peserta     = $peserta ?? collect();
  $aktif       = $peserta->where('status', 'aktif');
  $jumlahAktif = $jumlahAktif ?? $aktif->count();
  $avatarStack = $aktif->take(3);
  $sisa        = max($jumlahAktif - $avatarStack->count(), 0);

  $fotoKartu = $hero['foto_kartu'] ?? $hero['foto'] ?? null;
  $logoHero = \App\Models\ProfilPerusahaan::logoUrl();
  $judul = fn ($t) => str_replace(['&lt;em&gt;', '&lt;/em&gt;'], ['<em>', '</em>'], e((string) $t));
  $inisial = fn ($nama) => mb_strtoupper(mb_substr(trim((string) $nama), 0, 1));
  $fotoOrang = fn ($p) => method_exists($p, 'fotoUrl') ? $p->fotoUrl() : ($p->foto ?? null);

  $misi     = $misi     ?? [];
  $kegiatan = $kegiatan ?? collect();
  $funfact  = $funfact  ?? collect();
  $mentor   = $mentor   ?? collect();

  $program  = $program  ?? collect();
  $lowongan = $lowongan ?? collect();
  $totalPeluang = $program->count() + $lowongan->count();

  $rute = fn ($nama, $param = null) => \Illuminate\Support\Facades\Route::has($nama) ? route($nama, $param) : '#';
  $tgl  = fn ($v) => filled($v) ? \Illuminate\Support\Carbon::parse($v)->translatedFormat('d M Y') : null;

  $varianKg = ['v1', 'v2 over', 'v3', 'v4 over', 'v5', 'v6'];

  $lambang = ['♠', '♥', '♣', '♦'];
  $miring  = [-4, 3, -2, 5, -3, 2];
  $naik    = ['0rem', '1.4rem', '.4rem', '1.8rem', '.2rem', '1.1rem'];
@endphp

{{-- ============ HERO ============ --}}
<header class="gm-hero" id="atas">
  <div class="gm-hero-bg" aria-hidden="true">
    @if(!empty($hero['foto']))
      <img src="{{ $hero['foto'] }}" alt="">
    @endif
  </div>

  <div class="gm-sparkles" aria-hidden="true">
    <span class="gm-spark s1">{!! $kilauan !!}</span>
    <span class="gm-spark alt s2">{!! $kilauan !!}</span>
    <span class="gm-spark s3">{!! $kilauan !!}</span>
    <span class="gm-spark s4">{!! $kilauan !!}</span>
    <span class="gm-spark alt s5">{!! $kilauan !!}</span>
    <span class="gm-spark s6">{!! $kilauan !!}</span>
  </div>

  <div class="gm-hero-inner">
    <div class="gm-hero-logo-wrap">
      <div class="gm-logo-decors" aria-hidden="true">
        <span class="gm-logo-decor d1">{!! $kilauan !!}</span>
        <span class="gm-logo-decor dot d2"></span>
        <span class="gm-logo-decor dot ink d3"></span>
        <span class="gm-logo-decor d4">{!! $kilauan !!}</span>
        <span class="gm-logo-decor dot p1"></span>
        <span class="gm-logo-decor dot p2"></span>
        <span class="gm-logo-decor dot ink p3"></span>
        <span class="gm-logo-decor dot p4"></span>
      </div>

      <div class="gm-hero-logo-frame">
        <img src="{{ $logoHero }}" alt="Logo Galeri Magang" fetchpriority="high">
      </div>

      <span class="gm-hero-logo-badge">
        <i>✦</i>
        <span>{{ filled($hero['label'] ?? null) ? $hero['label'] : 'Galeri Magang' }}</span>
      </span>
    </div>

    <div class="gm-hero-copy">
      @if(filled($hero['label'] ?? null))<span class="gm-pill">{{ $hero['label'] }}</span>@endif

      <h1>
        {!! $judul($hero['baris1'] ?? 'Apa itu <em>Galeri Magang</em>?') !!}
        {!! $judul($hero['baris2'] ?? '') !!}
      </h1>

      @if(filled($hero['deskripsi'] ?? null))
        <p class="lead">{{ $hero['deskripsi'] }}</p>
      @endif

      @if(filled($profil ?? null))
        <p class="gm-desc-sub">{{ $profil }}</p>
      @endif
    </div>
  </div>

  @if($jumlahAktif > 0)
  <a href="#tim" class="gm-count" data-goto-tim aria-label="Kenali mentor yang membimbing {{ $jumlahAktif }} peserta magang">
    <div class="gm-count-img">
      @if($fotoKartu)
        <img src="{{ $fotoKartu }}" alt="" loading="lazy">
      @endif
    </div>

    <div class="gm-count-body">
      <div class="gm-count-top">
        <div class="gm-avatars" aria-hidden="true">
          @foreach($avatarStack as $p)
            @if($fotoOrang($p))
              <img src="{{ $fotoOrang($p) }}" alt="">
            @else
              <b>{{ $inisial($p->nama) }}</b>
            @endif
          @endforeach
          @if($sisa > 0 && $avatarStack->isEmpty())
            <b>+{{ $sisa }}</b>
          @endif
        </div>
        <span class="gm-count-num">{{ $jumlahAktif }}</span>
      </div>
      <p class="gm-count-label">Peserta yang sedang magang &amp; bimbingan mentor di Galeri Magang</p>
    </div>

    <span class="gm-count-go" aria-hidden="true">{!! $panah !!}</span>
  </a>
  @endif
</header>

{{-- ============ LAPISAN PUTIH ============ --}}
<div class="ab-sheet">
  {{-- ============ 1. VISI & MISI ============ --}}
  <section id="fondasi" class="ab-wrap ab-sec" style="padding-bottom:2rem">
    <div class="ab-sec-head">
      <p class="ab-kicker" data-reveal>Visi &amp; Misi</p>
      <h2 class="ab-h2" data-split>Arah dan langkah <em>Galeri Magang.</em></h2>
    </div>

    <div class="gm-vm-grid" data-stagger>
      <article class="gm-vm-visi">
        <div>
          <span class="gm-vm-pill">✦ Visi</span>
        </div>
        <h3>{{ filled($visi ?? null) ? $visi : 'Visi belum diisi.' }}</h3>
        <span class="gm-vm-foot-note">
          <span>✦</span>
          <span>Komitmen jangka panjang Galeri Magang</span>
        </span>
      </article>

      <article class="gm-vm-misi" data-misi-box>
        <div class="gm-vm-misi-top">
          <span class="gm-vm-misi-badge">★ Misi</span>
          <div class="gm-vm-misi-controls">
            <span class="gm-vm-foot-note">{{ count($misi) }} poin utama</span>
            @if(count($misi) > 1)
              <div class="gm-vm-scroll-btns" role="group" aria-label="Gulir daftar misi">
                <button type="button" class="gm-vm-scroll-btn" data-misi-up aria-label="Scroll misi ke atas" title="Scroll ke atas">↑</button>
                <button type="button" class="gm-vm-scroll-btn" data-misi-down aria-label="Scroll misi ke bawah" title="Scroll ke bawah">↓</button>
              </div>
            @endif
          </div>
        </div>

        @if(count($misi))
          <ul class="gm-vm-misi-list" data-misi-list>
            @foreach($misi as $idx => $m)
              <li class="gm-vm-misi-item">
                <span class="gm-vm-idx">{{ $idx + 1 }}</span>
                <span>{{ $m }}</span>
              </li>
            @endforeach
          </ul>
        @else
          <p class="gm-vm-foot-note">Misi belum diisi.</p>
        @endif
      </article>
    </div>
  </section>

  {{-- ============ 2. KEGIATAN ============ --}}
  @if($kegiatan->isNotEmpty())
    <section id="kegiatan" class="ab-wrap ab-sec gm-kg-sec" style="padding-top:1rem;padding-bottom:1rem">
      <div class="ab-sec-head center" style="text-align:center">
        <p class="ab-kicker" data-reveal>Kegiatan</p>
        <h2 class="ab-h2" data-split>Rangkaian kegiatan <em>kami.</em></h2>
      </div>

      <div class="gm-kg-wrap">
        <span class="gm-kg-deco blob" aria-hidden="true"></span>
        <span class="gm-kg-deco spark" aria-hidden="true">{!! $kilauan !!}</span>

        <div class="gm-kg-masonry">
          @foreach($kegiatan as $k)
            @php $v = $varianKg[$loop->index % count($varianKg)]; @endphp
            <article class="gm-kg-item {{ $v }}">
              <div class="gm-kg-photo">
                @if($k->fotoUrl())
                  <img src="{{ $k->fotoUrl() }}" alt="{{ $k->judul }}" loading="lazy">
                @else
                  <div class="ph" aria-hidden="true">{!! $kilauan !!}</div>
                @endif
                @if(filled($k->label)) <span class="gm-kg-tag">{{ $k->label }}</span> @endif
              </div>
              <div class="gm-kg-body">
                <h4>{{ $k->judul }}</h4>
                @if(filled($k->deskripsi)) <p>{{ $k->deskripsi }}</p> @endif
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- ============ 3. FUN FACT ============ --}}
  @if($funfact->isNotEmpty())
    <section id="funfact" class="ab-wrap ab-sec" style="padding-top:1rem;padding-bottom:2rem">
      <div class="ab-sec-head center" style="text-align:center">
        <p class="ab-kicker" data-reveal>Fun Fact</p>
        <h2 class="ab-h2" data-split>Hal menarik seputar <em>Galeri Magang.</em></h2>
      </div>

      <div class="gm-deck-wrap" data-deck data-reveal>
        <div class="gm-deck-info">
          <span class="gm-deck-tag">✦ Tahukah kamu?</span>
          <p class="gm-deck-hint">Klik kartu atau tombol di bawah untuk membuka fakta berikutnya.</p>

          <div class="gm-deck-dots" aria-hidden="true">
            @foreach($funfact as $i => $_)
              <span class="gm-deck-dot {{ $i === 0 ? 'on' : '' }}" data-deck-dot></span>
            @endforeach
          </div>

          <div class="gm-deck-actions">
            <button type="button" class="gm-deck-btn" data-deck-next>
              <span>Fakta lain</span>
              <span aria-hidden="true">→</span>
            </button>
            <span class="gm-deck-count"><b data-deck-now>1</b> / {{ $funfact->count() }}</span>
          </div>
        </div>

        <div class="gm-deck-stack" data-deck-stack aria-live="polite">
          @foreach($funfact as $i => $f)
            <article class="gm-deck-card" data-pos="{{ min($i, 3) }}">
              <div class="gm-deck-inner">
                <div class="gm-deck-top">
                  <span>✦ Fakta</span>
                  <span>#{{ $i + 1 }}</span>
                </div>
                <p class="gm-deck-text">{{ $f->deskripsi }}</p>
              </div>
              <span class="gm-deck-spark">{!! $kilauan !!}</span>
            </article>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- ============ 4. LOWONGAN MAGANG & KERJA YANG DIBUKA ============ --}}
  <section id="lowongan" class="ab-wrap ab-sec gm-job-sec" style="padding-top:2rem">
    <div class="ab-sec-head center" style="text-align:center">
      <p class="ab-kicker" data-reveal>Peluang</p>
      <h2 class="ab-h2" data-split>Lowongan magang &amp; kerja <em>yang dibuka.</em></h2>
      <p data-reveal>Pilih program yang cocok dengan jurusan dan minatmu, lalu daftar langsung dari sini.</p>
    </div>

    @if($totalPeluang > 0)
      <div class="gm-job-tabs" role="tablist" aria-label="Filter lowongan">
        <button type="button" role="tab" class="on" data-job-tab="semua" aria-selected="true">Semua<small>{{ $totalPeluang }}</small></button>
        <button type="button" role="tab" data-job-tab="magang" aria-selected="false">Magang<small>{{ $program->count() }}</small></button>
        <button type="button" role="tab" data-job-tab="kerja" aria-selected="false">Kerja<small>{{ $lowongan->count() }}</small></button>
      </div>

      <div class="gm-job-grid" id="jobGrid">
        @foreach($program as $p)
          <article class="gm-job" data-jenis="magang">
            <div class="gm-job-top">
              <span class="gm-job-tag magang">Magang</span>
              @if($tgl($p->tgl_buka ?? null)) <span class="gm-job-date">Dibuka {{ $tgl($p->tgl_buka) }}</span> @endif
            </div>
            <h3>{{ $p->nama_program }}</h3>
            @if(filled($p->deskripsi ?? null))
              <p class="gm-job-desc">{{ \Illuminate\Support\Str::limit(strip_tags($p->deskripsi), 110) }}</p>
            @endif
            <ul class="gm-job-meta">
              @if(filled($p->nama_mentor ?? null)) <li>Mentor: <strong>{{ $p->nama_mentor }}</strong></li> @endif
              @if($tgl($p->tgl_tutup ?? null)) <li>Batas daftar: <strong>{{ $tgl($p->tgl_tutup) }}</strong></li> @endif
            </ul>
            <div class="gm-job-cta">
              <a class="gm-job-btn" href="{{ $rute('program.show', $p->getKey()) }}">Lihat detail &amp; daftar {!! $kanan !!}</a>
            </div>
          </article>
        @endforeach

        @foreach($lowongan as $w)
          @php
            $wJudul   = $w->judul ?? $w->nama_lowongan ?? $w->posisi ?? $w->nama_posisi ?? 'Lowongan kerja';
            $wLokasi  = $w->lokasi ?? $w->penempatan ?? null;
            $wTutup   = $w->tgl_tutup ?? $w->batas_daftar ?? $w->deadline ?? null;
            $wBuka    = $w->tgl_buka ?? $w->created_at ?? null;
            $wDesk    = $w->deskripsi ?? $w->deskripsi_pekerjaan ?? null;
            $wTipe    = $w->tipe ?? $w->jenis ?? $w->tipe_pekerjaan ?? null;
            $wUrl     = \Illuminate\Support\Facades\Route::has('lowongan.show') ? route('lowongan.show', $w->getKey()) : $rute('lowongan.index');
          @endphp
          <article class="gm-job" data-jenis="kerja">
            <div class="gm-job-top">
              <span class="gm-job-tag kerja">Kerja</span>
              @if($tgl($wBuka)) <span class="gm-job-date">Dibuka {{ $tgl($wBuka) }}</span> @endif
            </div>
            <h3>{{ $wJudul }}</h3>
            @if(filled($wDesk))
              <p class="gm-job-desc">{{ \Illuminate\Support\Str::limit(strip_tags($wDesk), 110) }}</p>
            @endif
            <ul class="gm-job-meta">
              @if(filled($wTipe)) <li>Tipe: <strong>{{ $wTipe }}</strong></li> @endif
              @if(filled($wLokasi)) <li>Lokasi: <strong>{{ $wLokasi }}</strong></li> @endif
              @if($tgl($wTutup)) <li>Batas daftar: <strong>{{ $tgl($wTutup) }}</strong></li> @endif
            </ul>
            <div class="gm-job-cta">
              <a class="gm-job-btn" href="{{ $wUrl }}">Lihat detail &amp; lamar {!! $kanan !!}</a>
            </div>
          </article>
        @endforeach
      </div>

      <p class="gm-kosong" id="jobKosong" hidden>Belum ada lowongan di kategori ini.</p>

      <div class="gm-job-more">
        <a class="gm-job-btn ghost" href="{{ $rute('program.index') }}">Lihat semua program magang {!! $kanan !!}</a>
        <a class="gm-job-btn" href="{{ $rute('lowongan.index') }}">Lihat semua lowongan kerja {!! $kanan !!}</a>
      </div>
    @else
      <div class="gm-job-empty">
        <strong>Belum ada lowongan yang dibuka</strong>
        <p>Pantau terus halaman ini, lowongan magang dan kerja terbaru akan muncul di sini.</p>
      </div>
    @endif
  </section>

  {{-- ============ 5. TIM: MENTOR & PEMBIMBING ============ --}}
  <section id="tim" class="ab-wrap ab-sec gm-tim-sec" style="padding-top:2rem">
    <div class="ab-sec-head center" style="text-align:center">
      <p class="ab-kicker" data-reveal>Tim</p>
      <h2 class="ab-h2" data-split>Mentor &amp; pembimbing <em>kamu.</em></h2>
      <p class="gm-tim-lead" data-reveal>Klik satu kartu untuk membalik dan melihat detail mentor yang menemanimu magang.</p>
    </div>

    @if($mentor->isNotEmpty())
      @php
        $mentorPayload = $mentor->map(function ($m, $idx) use ($fotoOrang, $inisial, $lambang) {
          $nama    = is_array($m) ? ($m['nama'] ?? 'Mentor') : ($m->nama ?? $m->judul ?? 'Mentor');
          $jabatan = is_array($m) ? ($m['jabatan'] ?? null) : ($m->jabatan ?? $m->sub ?? null);
          $bidang  = is_array($m) ? ($m['bidang'] ?? null) : ($m->divisi ?? $m->kategori ?? null);
          $bio     = is_array($m) ? ($m['bio'] ?? null) : ($m->bio ?? $m->deskripsi ?? null);
          $foto    = is_array($m) ? ($m['foto'] ?? null) : $fotoOrang($m);
          $tautan  = is_array($m) ? ($m['tautan'] ?? null) : ($m->linkedin_url ?? $m->tautan ?? null);
          $prog    = is_array($m) ? ($m['program'] ?? []) : [];
          $lb      = $lambang[$idx % count($lambang)];
          $huruf   = $inisial($nama) ?: '✦';

          return [
            'nama'    => $nama,
            'jabatan' => $jabatan,
            'bidang'  => $bidang,
            'peran'   => 'Mentor',
            'bio'     => $bio,
            'foto'    => $foto,
            'tautan'  => $tautan,
            'program' => $prog,
            'lambang' => $lb,
            'huruf'   => $huruf,
          ];
        })->values();
      @endphp

      <div class="gm-pk-hand" data-pk-hand>
        @foreach($mentor as $m)
          @php
            $namaMentor = is_array($m) ? ($m['nama'] ?? 'Mentor') : ($m->nama ?? $m->judul ?? 'Mentor');
            $jabatan    = is_array($m) ? ($m['jabatan'] ?? $m['bidang'] ?? null) : ($m->jabatan ?? $m->sub ?? null);
            $foto       = is_array($m) ? ($m['foto'] ?? null) : $fotoOrang($m);
            $lb         = $lambang[$loop->index % count($lambang)];
            $merah      = in_array($lb, ['♥', '♦']);
            $rot        = $miring[$loop->index % count($miring)];
            $nk         = $naik[$loop->index % count($naik)];
            $huruf      = $inisial($namaMentor) ?: '✦';
          @endphp
          <article
            class="gm-pk {{ $merah ? 'red' : '' }}"
            style="--r:{{ $rot }}deg;--y:{{ $nk }};--i:{{ $loop->index }};--suit:'{{ $lb }}'"
            role="button"
            tabindex="0"
            aria-label="Buka detail {{ $namaMentor }}"
            data-team-card
            data-team='@json($mentorPayload[$loop->index])'
          >
            @if($loop->odd) <span class="gm-pk-sp" aria-hidden="true">{!! $kilauan !!}</span> @endif

            <div class="gm-pk-corner tl" aria-hidden="true"><b>{{ $huruf }}</b><i>{{ $lb }}</i></div>

            <div class="gm-pk-frame">
              @if($foto)
                <img src="{{ $foto }}" alt="{{ $namaMentor }}" loading="lazy">
              @else
                <div class="ini" aria-hidden="true">{{ $huruf }}</div>
              @endif
            </div>

            <div class="gm-pk-name">
              <h4>{{ $namaMentor }}</h4>
              @if(filled($jabatan)) <p>{{ $jabatan }}</p> @endif
            </div>

            <div class="gm-pk-corner br" aria-hidden="true"><b>{{ $huruf }}</b><i>{{ $lb }}</i></div>
          </article>
        @endforeach
      </div>

      @include('pages.tentang.partials.team-flip-card')
    @else
      <div class="gm-pk-hand">
        <div class="gm-pk-empty">
          <strong>Kartu mentor belum dibagikan</strong>
          <p>Data mentor dan pembimbing akan muncul di sini.</p>
        </div>
      </div>
    @endif
  </section>
</div>{{-- /.ab-sheet --}}

@endsection

@push('scripts')
<script>
(function () {
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // ---------- Scroll daftar misi dengan tombol ----------
  document.querySelectorAll('[data-misi-box]').forEach(box => {
    const list = box.querySelector('[data-misi-list]');
    const up   = box.querySelector('[data-misi-up]');
    const down = box.querySelector('[data-misi-down]');
    if (!list || !up || !down) return;

    const syncButtons = () => {
      const canScroll = list.scrollHeight > list.clientHeight + 2;
      up.hidden = !canScroll;
      down.hidden = !canScroll;
      up.disabled = list.scrollTop <= 2;
      down.disabled = list.scrollTop + list.clientHeight >= list.scrollHeight - 2;
    };

    const step = () => Math.max(130, Math.round(list.clientHeight * 0.65));

    up.addEventListener('click', () => {
      list.scrollBy({ top: -step(), behavior: 'smooth' });
    });
    down.addEventListener('click', () => {
      list.scrollBy({ top: step(), behavior: 'smooth' });
    });

    list.addEventListener('scroll', syncButtons, { passive: true });
    window.addEventListener('resize', syncButtons);
    syncButtons();
  });

  // ---------- Fun fact: tumpukan kartu ----------
  document.querySelectorAll('[data-deck]').forEach(wrap => {
    const stack = wrap.querySelector('[data-deck-stack]');
    const cards = [...wrap.querySelectorAll('.gm-deck-card')];
    const dots  = wrap.querySelectorAll('[data-deck-dot]');
    const now   = wrap.querySelector('[data-deck-now]');
    const btn   = wrap.querySelector('[data-deck-next]');
    const n = cards.length;
    let cur = 0, busy = false;

    const paint = () => {
      cards.forEach((c, idx) => {
        const p = (idx - cur + n) % n;
        c.dataset.pos = Math.min(p, 3);
        c.setAttribute('aria-hidden', p === 0 ? 'false' : 'true');
      });
      dots.forEach((d, idx) => d.classList.toggle('on', idx === cur));
      if (now) now.textContent = cur + 1;
    };

    if (n < 2) { if (btn) btn.hidden = true; paint(); return; }

    const maju = () => {
      if (busy) return;
      busy = true;
      const top = cards[cur];
      if (reduce) { cur = (cur + 1) % n; paint(); busy = false; return; }
      top.classList.add('fly');
      setTimeout(() => {
        top.classList.add('snap');
        top.classList.remove('fly');
        cur = (cur + 1) % n;
        paint();
        void top.offsetWidth;
        top.classList.remove('snap');
        busy = false;
      }, 260);
    };

    if (btn) btn.addEventListener('click', maju);
    if (stack) {
      stack.setAttribute('role', 'button');
      stack.setAttribute('tabindex', '0');
      stack.setAttribute('aria-label', 'Buka fakta berikutnya');
      stack.addEventListener('click', maju);
      stack.addEventListener('keydown', e => {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); maju(); }
      });
    }
    paint();
  });

  // ---------- Filter lowongan (Semua / Magang / Kerja) ----------
  const jobTabs  = document.querySelectorAll('[data-job-tab]');
  const jobCards = document.querySelectorAll('#jobGrid .gm-job');
  const jobKosong = document.getElementById('jobKosong');
  jobTabs.forEach(t => t.addEventListener('click', () => {
    const f = t.dataset.jobTab;
    let tampil = 0;
    jobCards.forEach(c => {
      const ok = f === 'semua' || c.dataset.jenis === f;
      c.hidden = !ok;
      if (ok) tampil++;
    });
    jobTabs.forEach(x => {
      const on = x === t;
      x.classList.toggle('on', on);
      x.setAttribute('aria-selected', on ? 'true' : 'false');
    });
    if (jobKosong) jobKosong.hidden = tampil !== 0;
  }));

  // ---------- Klik kartu hero -> scroll mulus ke bagian Tim ----------
  const goto = document.querySelector('[data-goto-tim]');
  const tim  = document.getElementById('tim');
  if (goto && tim) {
    goto.addEventListener('click', e => {
      e.preventDefault();
      tim.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
      history.replaceState(null, '', '#tim');
    });
  }
})();
</script>
@endpush