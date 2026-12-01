{{-- resources/views/pages/tentang/perusahaan.blade.php  (halaman "Galeri Magang", route: tentang) --}}
@extends('pages.tentang.layout')

@section('title', 'Galeri Magang')

{{-- Hero foto penuh sampai ke atas layar, jadi padding atas main dimatikan --}}
@section('main_class', 'no-pad')

@push('styles')
<style>
  /* =====================================================================
     HERO  (hitam, aksen oranye, putih)
     ===================================================================== */
  :root { --gm-orange: #f97316; --gm-orange-d: #ea580c; --gm-ink: #111111; }

  .gm-hero {
    position: relative; isolation: isolate;
    min-height: min(100svh, 46rem); display: flex; align-items: center;
    padding: 8rem 0 9.5rem;
    color: #fff; overflow: hidden; background: #0d0d0d;
  }
  .gm-hero-bg { position: absolute; inset: 0; z-index: -2; }
  .gm-hero-bg img { width: 100%; height: 100%; object-fit: cover; }
  .gm-hero::before { /* lapisan hitam + cahaya oranye tipis */
    content: ""; position: absolute; inset: 0; z-index: -1;
    background:
      radial-gradient(60rem 28rem at 85% 110%, rgba(249,115,22,.30), transparent 70%),
      linear-gradient(90deg, rgba(10,10,10,.82) 0%, rgba(10,10,10,.55) 55%, rgba(10,10,10,.35) 100%);
  }
  .gm-hero-inner { width: min(1200px, 100% - 3rem); margin-inline: auto; }
  .gm-hero-copy { max-width: 34rem; }

  .gm-pill {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .4rem .9rem; border-radius: 999px;
    font-size: .76rem; letter-spacing: .01em;
    background: rgba(255,255,255,.08); border: 1px solid rgba(249,115,22,.7);
    backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
  }
  .gm-pill::before { content: ""; width: .45rem; height: .45rem; border-radius: 50%; background: var(--gm-orange); }
  .gm-hero h1 {
    margin: 1.2rem 0 1rem; font-weight: 600;
    font-size: clamp(2rem, 4.2vw, 3.3rem); line-height: 1.1; letter-spacing: -.03em;
  }
  .gm-hero h1 em { font-style: normal; color: var(--gm-orange); }
  .gm-hero p.lead { margin: 0 0 1.6rem; max-width: 27rem; font-size: clamp(.85rem, 1.1vw, .95rem); line-height: 1.6; color: rgba(255,255,255,.8); }

  .gm-cta {
    display: inline-flex; align-items: center; gap: .9rem;
    padding: .4rem .4rem .4rem 1.2rem; border-radius: 999px;
    background: #fff; color: var(--gm-ink); font-weight: 600; font-size: .88rem; text-decoration: none;
    transition: transform .25s, box-shadow .25s;
  }
  .gm-cta i {
    display: grid; place-items: center; width: 2.1rem; height: 2.1rem; border-radius: 50%;
    background: var(--gm-orange); color: #fff; transition: transform .25s, background .25s;
  }
  .gm-cta i svg { width: .95rem; height: .95rem; }
  .gm-cta:hover { transform: translateY(-2px); box-shadow: 0 14px 30px rgba(0,0,0,.35); }
  .gm-cta:hover i { transform: translateX(3px); background: var(--gm-orange-d); }
  .gm-cta:focus-visible, .gm-count:focus-visible { outline: 2px solid var(--gm-orange); outline-offset: 3px; }

  /* Kartu jumlah peserta (klik -> bagian Tim) */
  .gm-count {
    position: absolute; right: clamp(1rem, 4vw, 3.5rem); bottom: 2.2rem;
    display: flex; align-items: center; gap: 1rem;
    width: min(24rem, calc(100% - 2rem));
    padding: .6rem 1.1rem .6rem .6rem; border-radius: 18px;
    background: #fff; color: var(--gm-ink); text-decoration: none;
    box-shadow: 0 24px 60px rgba(0,0,0,.45);
    transition: transform .3s, box-shadow .3s;
  }
  .gm-count:hover { transform: translateY(-4px); box-shadow: 0 30px 70px rgba(0,0,0,.55); }
  .gm-count-img { flex: none; width: 6.2rem; height: 5.2rem; border-radius: 13px; overflow: hidden; background: linear-gradient(135deg, #1a1a1a, #3a2a1c); }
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
    background: #f3f3f3; color: var(--gm-ink); transition: background .25s, color .25s, transform .25s;
  }
  .gm-count-go svg { width: .85rem; height: .85rem; }
  .gm-count:hover .gm-count-go { background: var(--gm-orange); color: #fff; transform: rotate(45deg); }

  /* Pembatas putih setelah hero: lurus, tidak rounded, tidak menimpa hero */
  .ab-sheet { border-radius: 0 !important; margin-top: 0 !important; }

  /* Aksen oranye untuk judul/kicker bagian bawah */
  .ab-kicker { color: var(--gm-orange-d); }
  .ab-h2 em { color: var(--gm-orange); font-style: normal; }

  @media (max-width: 720px) {
    .gm-hero { align-items: flex-start; padding-bottom: 11rem; }
    .gm-count { left: 1rem; right: 1rem; width: auto; bottom: 1.5rem; }
  }
  @media (prefers-reduced-motion: reduce) {
    .gm-cta, .gm-cta i, .gm-count, .gm-count-img img, .gm-count-go { transition: none; }
  }

  /* =====================================================================
     BAGIAN TIM
     ===================================================================== */
  .gm-tim-tabs { display: flex; flex-wrap: wrap; justify-content: center; gap: .6rem; margin: 0 0 2.4rem; }
  .gm-tim-tabs button {
    padding: .6rem 1.2rem; border-radius: 999px; cursor: pointer;
    font: inherit; font-size: .9rem; font-weight: 600;
    background: transparent; color: inherit; border: 1px solid var(--line);
    transition: background .2s, color .2s, border-color .2s;
  }
  .gm-tim-tabs button small { opacity: .65; margin-left: .35rem; font-weight: 500; }
  .gm-tim-tabs button.on { background: #111111; color: #fff; border-color: #111111; }
  .gm-tim-tabs button:focus-visible { outline: 2px solid #f97316; outline-offset: 2px; }

  .gm-tim-grid { display: grid; gap: 1.2rem; grid-template-columns: repeat(auto-fill, minmax(15rem, 1fr)); }
  .gm-person {
    border: 1px solid var(--line); border-radius: 20px; overflow: hidden; background: #fff;
    transition: transform .3s, box-shadow .3s;
  }
  .gm-person:hover { transform: translateY(-4px); box-shadow: 0 18px 40px rgba(0,0,0,.12); }
  .gm-person-foto { position: relative; aspect-ratio: 4 / 4.2; background: var(--card-dark, #e9eef5); overflow: hidden; }
  .gm-person-foto img { width: 100%; height: 100%; object-fit: cover; }
  .gm-person-foto .ini {
    width: 100%; height: 100%; display: grid; place-items: center;
    font-size: 3rem; font-weight: 700; color: #111111; background: #fde4d0;
  }
  .gm-status {
    position: absolute; left: .8rem; top: .8rem;
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .3rem .7rem; border-radius: 999px; font-size: .72rem; font-weight: 600;
    background: rgba(255,255,255,.95); color: #111111;
  }
  .gm-status::before { content: ""; width: .5rem; height: .5rem; border-radius: 50%; background: #94a3b8; }
  .gm-status.aktif::before { background: #22c55e; }
  .gm-person-body { padding: 1rem 1.1rem 1.2rem; }
  .gm-person-body h4 { margin: 0; font-size: 1.02rem; }
  .gm-person-body .peran { margin: .25rem 0 0; font-size: .85rem; color: #555; }
  .gm-person-body .periode { margin: .7rem 0 0; font-size: .78rem; color: #888; }
  .gm-tim-kosong { text-align: center; color: #555; padding: 2rem 0; }

  /* ===== Kegiatan (di dalam profil) ===== */
  .gm-kegiatan { margin-top: 2rem; padding-top: 1.4rem; border-top: 1px solid var(--line); }
  .gm-kegiatan-judul { margin: 0 0 1rem; font-weight: 600; font-size: .95rem; }
  .gm-kegiatan ul { list-style: none; margin: 0; padding: 0; display: grid; gap: .9rem 1.6rem; grid-template-columns: repeat(auto-fit, minmax(13rem, 1fr)); }
  .gm-kegiatan li { position: relative; padding-left: 1.1rem; font-size: .88rem; line-height: 1.5; }
  .gm-kegiatan li::before { content: ""; position: absolute; left: 0; top: .5rem; width: .45rem; height: .45rem; border-radius: 50%; background: var(--gm-orange); }
  .gm-kegiatan strong { display: block; }
  .gm-kegiatan span { color: #555; }

  /* ===== Basa-basi: fun fact & obrolan ===== */
  .gm-talk { display: grid; gap: 1.2rem; grid-template-columns: repeat(auto-fit, minmax(18rem, 1fr)); }
  .gm-talk-card {
    display: flex; flex-direction: column; gap: 1.4rem; min-height: 16rem;
    padding: 1.6rem; border-radius: 4px; background: #fff; color: #111; border: 1px solid var(--line);
  }
  .gm-talk-card.dark { background: #111; color: #fff; border-color: #111; }
  .gm-talk-tag { align-self: flex-start; padding: .3rem .8rem; border-radius: 999px; font-size: .75rem; font-weight: 600; background: var(--gm-orange); color: #fff; }
  .gm-talk-stage { display: grid; flex: 1; align-items: center; }
  .gm-talk-item {
    grid-area: 1 / 1; margin: 0; font-size: clamp(1.1rem, 2vw, 1.4rem); line-height: 1.4; font-weight: 500; letter-spacing: -.01em;
    opacity: 0; visibility: hidden; transform: translateY(8px); transition: opacity .35s, transform .35s, visibility .35s;
  }
  .gm-talk-item.on { opacity: 1; visibility: visible; transform: none; }
  .gm-talk-foot { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
  .gm-talk-count { font-size: .8rem; opacity: .7; }
  .gm-talk-count b { font-weight: 700; }
  .gm-talk-next {
    padding: .55rem 1.1rem; border-radius: 999px; cursor: pointer; font: inherit; font-size: .85rem; font-weight: 600;
    background: transparent; color: inherit; border: 1px solid currentColor; transition: background .2s, color .2s, border-color .2s;
  }
  .gm-talk-next:hover { background: var(--gm-orange); border-color: var(--gm-orange); color: #fff; }
  .gm-talk-next:focus-visible { outline: 2px solid var(--gm-orange); outline-offset: 2px; }

  /* ===== Mentor (kalem, di bawah) ===== */
  .gm-mentor { padding-top: 1rem; padding-bottom: 3rem; }
  .gm-mentor-judul { margin: 0 0 .9rem; font-size: .8rem; color: #888; }
  .gm-mentor ul { list-style: none; margin: 0; padding: 1rem 0 0; border-top: 1px solid var(--line); display: flex; flex-wrap: wrap; gap: .8rem 2rem; }
  .gm-mentor li { display: flex; align-items: center; gap: .6rem; font-size: .85rem; }
  .gm-mentor li img, .gm-mentor li b { width: 2rem; height: 2rem; border-radius: 50%; object-fit: cover; display: grid; place-items: center; background: #f1f1f1; font-size: .75rem; color: #111; }
  .gm-mentor strong { display: block; font-weight: 600; line-height: 1.2; }
  .gm-mentor small { color: #888; font-size: .75rem; }

  @media (prefers-reduced-motion: reduce) { .gm-talk-item { transition: none; transform: none; } }

  /* ===== Frame polaroid ===== */
  .gm-polaroid {
    position: relative; display: block; margin: 0; padding: .7rem .7rem 2.7rem; border: 0; cursor: default;
    background: #fff; color: #111; text-align: center;
    box-shadow: 0 12px 32px rgba(0,0,0,.22); transform: rotate(var(--r, 0deg));
    transition: transform .3s, box-shadow .3s;
  }
  .gm-polaroid.plain { padding-bottom: .7rem; }
  .gm-polaroid img { display: block; width: 100%; aspect-ratio: 1 / 1; object-fit: cover; background: #eee; }
  .gm-polaroid .cap {
    position: absolute; left: .8rem; right: .8rem; bottom: .75rem; font-size: .78rem; line-height: 1.2;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
  }
  button.gm-polaroid { cursor: zoom-in; font: inherit; }
  .gm-polaroid:hover { transform: rotate(0) scale(1.03); z-index: 2; box-shadow: 0 20px 44px rgba(0,0,0,.3); }
  button.gm-polaroid:focus-visible { outline: 3px solid var(--gm-orange); outline-offset: 3px; }

  .gm-collage { display: flex; justify-content: center; align-items: center; margin: 3rem 0 .5rem; padding: 0 1rem; }
  .gm-collage .gm-polaroid { width: min(17rem, 30vw); }
  .gm-collage .gm-polaroid:nth-child(1) { --r: -6deg; margin-right: -1.4rem; }
  .gm-collage .gm-polaroid:nth-child(2) { --r: 2deg; z-index: 1; margin-top: -1.4rem; }
  .gm-collage .gm-polaroid:nth-child(3) { --r: 7deg; margin-left: -1.4rem; }
  @media (max-width: 640px) { .gm-collage .gm-polaroid { width: 32vw; padding: .4rem .4rem 1.8rem; } .gm-collage .cap { font-size: .62rem; bottom: .45rem; } }

  /* ===== Galeri (pita hitam) ===== */
  .gm-band { background: #111; color: #fff; padding: 5rem 0 5.5rem; margin: 1rem 0; }
  .gm-band .ab-h2 { color: #fff; }
  .gm-band .ab-kicker { color: var(--gm-orange); }
  .gm-wall { column-width: 14rem; column-gap: 1.6rem; margin-top: 2rem; }
  .gm-wall .gm-polaroid { width: 100%; margin: 0 0 1.8rem; break-inside: avoid; }
  .gm-wall .gm-polaroid:nth-child(4n+1) { --r: -2.5deg; }
  .gm-wall .gm-polaroid:nth-child(4n+2) { --r: 2deg; }
  .gm-wall .gm-polaroid:nth-child(4n+3) { --r: -1deg; }
  .gm-wall .gm-polaroid:nth-child(4n)   { --r: 3deg; }
  .gm-wall .gm-polaroid:nth-child(3n+1) img { aspect-ratio: 4 / 5; }
  .gm-wall .gm-polaroid:nth-child(3n+2) img { aspect-ratio: 1 / 1; }
  .gm-wall .gm-polaroid:nth-child(3n)   img { aspect-ratio: 5 / 4; }

  .gm-lb { border: 0; padding: 1rem; background: transparent; max-width: min(92vw, 56rem); color: #fff; text-align: center; }
  .gm-lb::backdrop { background: rgba(0,0,0,.86); }
  .gm-lb img { max-width: 100%; max-height: 78vh; border: 8px solid #fff; background: #fff; }
  .gm-lb p { margin: .8rem 0 0; font-size: .9rem; }
  .gm-lb-x { margin-top: .8rem; padding: .5rem 1.2rem; border-radius: 999px; border: 1px solid #fff; background: transparent; color: #fff; cursor: pointer; font: inherit; }
  .gm-lb-x:hover { background: var(--gm-orange); border-color: var(--gm-orange); }

  /* ===== Kegiatan ===== */
  .gm-kg-grid { display: grid; gap: 2.4rem 1.8rem; grid-template-columns: repeat(auto-fill, minmax(16rem, 1fr)); padding-top: .6rem; }
  .gm-kg .gm-polaroid { margin-bottom: 1.1rem; }
  .gm-kg:nth-child(3n+1) .gm-polaroid { --r: -2deg; }
  .gm-kg:nth-child(3n+2) .gm-polaroid { --r: 1.5deg; }
  .gm-kg:nth-child(3n)   .gm-polaroid { --r: -1deg; }
  .gm-kg time { display: inline-block; margin-bottom: .35rem; font-size: .75rem; font-weight: 600; color: var(--gm-orange-d); }
  .gm-kg h4 { margin: 0; font-size: 1.05rem; }
  .gm-kg p { margin: .4rem 0 0; font-size: .88rem; line-height: 1.55; color: #555; }

  /* ===== Review alumni ===== */
  .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
  .gm-rv { display: grid; gap: 1.6rem; grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr); align-items: start; }
  .gm-rv-list { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(16rem, 1fr)); }
  .gm-rv-card { padding: 1.4rem; border: 1px solid var(--line); border-radius: 4px; background: #fff; display: flex; flex-direction: column; gap: 1rem; }
  .gm-rv-stars { color: var(--gm-orange); letter-spacing: .1em; font-size: 1rem; }
  .gm-rv-stars span { color: #ddd; }
  .gm-rv-card > p { margin: 0; font-size: .95rem; line-height: 1.6; }
  .gm-rv-who { display: flex; align-items: center; gap: .7rem; margin-top: auto; }
  .gm-rv-who img, .gm-rv-who b { width: 2.4rem; height: 2.4rem; border-radius: 50%; object-fit: cover; display: grid; place-items: center; background: #fde4d0; font-size: .85rem; }
  .gm-rv-who strong { display: block; font-size: .9rem; }
  .gm-rv-who small { color: #888; font-size: .75rem; }
  .gm-rv-form { position: sticky; top: 6rem; padding: 1.6rem; border-radius: 4px; background: #111; color: #fff; }
  .gm-rv-form h3 { margin: 0 0 .4rem; font-size: 1.15rem; }
  .gm-rv-note { margin: 0 0 1.2rem; font-size: .85rem; line-height: 1.5; color: rgba(255,255,255,.72); }
  .gm-rv-ok { margin: 0 0 1rem; padding: .7rem .9rem; border-radius: 6px; background: rgba(34,197,94,.16); font-size: .85rem; }
  .gm-rv-err { margin: 0 0 1rem; padding: .7rem 1rem .7rem 1.6rem; border-radius: 6px; background: rgba(249,115,22,.18); font-size: .82rem; }
  .gm-stars-wrap { border: 0; margin: 0 0 1rem; padding: 0; }
  .gm-stars-wrap legend, .gm-rv-label { display: block; margin-bottom: .4rem; font-size: .8rem; color: rgba(255,255,255,.72); padding: 0; }
  .gm-stars { display: inline-flex; flex-direction: row-reverse; gap: .1rem; position: relative; }
  .gm-stars input { position: absolute; opacity: 0; pointer-events: none; }
  .gm-stars label { font-size: 1.8rem; line-height: 1; color: #555; cursor: pointer; }
  .gm-stars input:checked ~ label, .gm-stars label:hover, .gm-stars label:hover ~ label { color: var(--gm-orange); }
  .gm-stars input:focus-visible + label { outline: 2px solid #fff; outline-offset: 2px; }
  .gm-rv-form textarea { width: 100%; margin-bottom: 1rem; padding: .8rem .9rem; border-radius: 8px; border: 1px solid #444; background: #1c1c1c; color: #fff; font: inherit; font-size: .9rem; resize: vertical; }
  .gm-rv-form textarea:focus-visible { outline: 2px solid var(--gm-orange); }
  .gm-rv-form .gm-cta { border: 0; cursor: pointer; font: inherit; font-weight: 600; font-size: .88rem; }
  @media (max-width: 860px) { .gm-rv { grid-template-columns: 1fr; } .gm-rv-form { position: static; } }

  /* ===== Mitra ===== */
  .gm-mitra { list-style: none; margin: 0; padding: 0; display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(10rem, 1fr)); }
  .gm-mitra li a, .gm-mitra li > span {
    display: grid; place-items: center; height: 5.4rem; padding: 1rem 1.2rem; border: 1px solid var(--line); border-radius: 4px; background: #fff; text-decoration: none; color: #111;
    transition: border-color .25s, transform .25s;
  }
  .gm-mitra li a:hover { border-color: var(--gm-orange); transform: translateY(-3px); }
  .gm-mitra li a:focus-visible { outline: 2px solid var(--gm-orange); outline-offset: 2px; }
  .gm-mitra img { max-width: 100%; max-height: 100%; object-fit: contain; filter: grayscale(1); opacity: .8; transition: filter .25s, opacity .25s; }
  .gm-mitra li a:hover img { filter: none; opacity: 1; }
  .gm-mitra b { font-size: .9rem; text-align: center; }

  .ab-profil-foto { margin: 2.4rem 0 0; height: clamp(14rem, 32vw, 24rem); border-radius: 22px; overflow: hidden; background: var(--card-dark); }
  .ab-profil-foto img { width: 100%; height: 100%; object-fit: cover; transition: transform .8s; }
  .ab-profil-foto:hover img { transform: scale(1.04); }

  /* Logo instansi di kartu legalitas */
  .ab-legal-ico.logo { width: 3.6rem; height: 3.6rem; padding: .4rem; background: #fff; border: 1px solid var(--line); }
  .ab-legal-ico.logo img { width: 100%; height: 100%; object-fit: contain; }

  .ab-cabang-foto { margin: -1.5rem -1.5rem 1.2rem; height: 9rem; overflow: hidden; background: var(--card-dark); }
  .ab-cabang-foto img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s; }
  .ab-card:hover .ab-cabang-foto img { transform: scale(1.06); }

  .ab-city { position: relative; overflow: hidden; }
  .ab-city img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
  .ab-city::after { content: ""; position: absolute; inset: 0; background: linear-gradient(0deg, rgba(8,8,9,.45), rgba(8,8,9,.05) 60%); }
  .ab-city span { position: relative; z-index: 1; color: #fff; text-shadow: 0 2px 24px rgba(0,0,0,.35); }
</style>
@endpush

@section('konten')

@php
  // Ikon panah ↗ dipakai berulang
  $panah = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg>';

  // ---------- Data peserta magang ----------
  // $peserta  : koleksi model (nama, peran/divisi, foto, status 'aktif'|'alumni', mulai, selesai)
  // $jumlahAktif: jumlah yang sedang magang (opsional, otomatis dihitung bila tidak dikirim)
  $peserta     = $peserta ?? collect();
  $aktif       = $peserta->where('status', 'aktif');
  $alumni      = $peserta->where('status', 'alumni');
  $jumlahAktif = $jumlahAktif ?? $aktif->count();
  $avatarStack = $aktif->take(3);
  $sisa        = max($jumlahAktif - $avatarStack->count(), 0);

  // Foto kartu kecil di hero (admin bisa isi; kalau kosong pakai foto hero)
  $fotoKartu = $hero['foto_kartu'] ?? $hero['foto'] ?? null;

  // Judul hero: tag <em> dari admin tetap dirender, tag lain di-escape (aman)
  $judul = fn ($t) => str_replace(['&lt;em&gt;', '&lt;/em&gt;'], ['<em>', '</em>'], e((string) $t));

  // Helper inisial & URL foto
  $inisial = fn ($nama) => mb_strtoupper(mb_substr(trim((string) $nama), 0, 1));
  $fotoOrang = fn ($p) => method_exists($p, 'fotoUrl') ? $p->fotoUrl() : ($p->foto ?? null);

  // ---------- Semua data ini dikirim dari backend (lihat App\Support\DataTentangTambahan) ----------
  $galeri     = $galeri     ?? collect();   // foto-foto untuk frame polaroid
  $kegiatan   = $kegiatan   ?? collect();
  $mitra      = $mitra      ?? collect();
  $funfact    = $funfact    ?? collect();   // jenis: fakta
  $obrolan    = $obrolan    ?? collect();   // jenis: obrolan
  $reviews    = $reviews    ?? collect();   // review alumni yang tampil
  $alumniSaya = $alumniSaya ?? null;        // data peserta alumni milik akun yang login
  $reviewSaya = $reviewSaya ?? null;        // review milik akun itu (kalau sudah pernah mengisi)
  $mentor     = $mentor     ?? collect();
@endphp

{{-- ============ HERO (foto penuh + kartu jumlah peserta) ============ --}}
<header class="gm-hero" id="atas">
  <div class="gm-hero-bg">
    @if(!empty($hero['foto']))
      <img src="{{ $hero['foto'] }}" alt="" fetchpriority="high">
    @endif
  </div>

  <div class="gm-hero-inner">
    <div class="gm-hero-copy">
      @if(filled($hero['label'] ?? null))<span class="gm-pill">{{ $hero['label'] }}</span>@endif

      <h1>
        {!! $judul($hero['baris1'] ?? '') !!}
        {!! $judul($hero['baris2'] ?? '') !!}
      </h1>

      @if(filled($hero['deskripsi'] ?? null))
        <p class="lead">{{ $hero['deskripsi'] }}</p>
      @endif

      <a href="#profil" class="gm-cta">
        {{ $hero['tombol'] ?? 'Kenali Kami' }}
        <i aria-hidden="true">{!! $panah !!}</i>
      </a>
    </div>
  </div>

  @if($jumlahAktif > 0)
  {{-- Kartu kanan bawah: klik untuk lihat daftar tim --}}
  <a href="#tim" class="gm-count" data-goto-tim aria-label="Lihat {{ $jumlahAktif }} peserta yang sedang magang">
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

{{-- ============ LAPISAN PUTIH (naik menimpa foto) ============ --}}
<div class="ab-sheet">
  {{-- ============ PROFIL GALERI MAGANG ============ --}}
  <section id="profil" class="ab-wrap ab-sec" style="padding-bottom:2rem">
    <div class="ab-profil">
      <div>
        <p class="ab-kicker" data-reveal>Tentang Galeri Magang</p>
        <h2 class="ab-h2" data-split>Mengenal lebih dekat <em>Galeri Magang.</em></h2>
      </div>
      <div>
        @if(filled($profil ?? null))
          <p class="ab-profil-text" data-reveal>{{ $profil }}</p>
        @endif
        <div class="ab-chips" data-stagger>
          <span class="ab-chip"><span class="dot"></span> Program Magang Aktif</span>
          <span class="ab-chip"><b>✓</b> Dibimbing Mentor</span>
          <span class="ab-chip"><b>★</b> Bersertifikat</span>
        </div>
      </div>
    </div>

    @if($galeri->isNotEmpty())
      <div class="gm-collage" data-reveal>
        @foreach($galeri->take(3) as $g)
          <figure class="gm-polaroid">
            <img src="{{ $g->fotoUrl() }}" alt="{{ $g->judul }}" loading="lazy">
            @if(filled($g->judul)) <figcaption class="cap">{{ $g->judul }}</figcaption> @endif
          </figure>
        @endforeach
      </div>
    @elseif($profilFoto)
      <figure class="ab-profil-foto" data-reveal>
        <img src="{{ $profilFoto }}" alt="Galeri Magang" loading="lazy">
      </figure>
    @endif
  </section>

  {{-- ============ VISI & MISI ============ --}}
  <section id="fondasi" class="ab-wrap ab-sec">
    <div class="ab-sec-head">
      <p class="ab-kicker" data-reveal>Fondasi</p>
      <h2 class="ab-h2" data-split>Arah dan tujuan <em>Galeri Magang.</em></h2>
    </div>

    <div class="ab-grid g2" data-stagger>
      <article class="ab-visi">
        <div class="ab-cardtop" style="margin:0">
          <span class="ab-tag">Visi kami</span>
          <span class="ab-arrow" aria-hidden="true">{!! $panah !!}</span>
        </div>
        <h3>{{ $visi ?? 'Visi belum diisi.' }}</h3>
      </article>

      <article class="ab-misi">
        <div class="ab-cardtop">
          <span class="ab-tag">Misi kami</span>
        </div>
        @if(count($misi))
          <ul>
            @foreach($misi as $m)
              <li>{{ $m }}</li>
            @endforeach
          </ul>
        @else
          <p>Misi belum diisi.</p>
        @endif
      </article>
    </div>
  </section>

  {{-- ============ KEGIATAN (bagian dari Tentang) ============ --}}
  @if($kegiatan->isNotEmpty())
    <section id="kegiatan" class="ab-wrap ab-sec" style="padding-top:1rem">
      <div class="ab-sec-head">
        <p class="ab-kicker" data-reveal>Kegiatan</p>
        <h2 class="ab-h2" data-split>Yang kami kerjakan <em>bersama.</em></h2>
      </div>

      <div class="gm-kg-grid">
        @foreach($kegiatan as $k)
          <article class="gm-kg" data-reveal>
            @if($k->fotoUrl())
              <figure class="gm-polaroid plain"><img src="{{ $k->fotoUrl() }}" alt="{{ $k->judul }}" loading="lazy"></figure>
            @endif
            <div class="gm-kg-body">
              @if(filled($k->label)) <time>{{ $k->label }}</time> @endif
              <h4>{{ $k->judul }}</h4>
              @if(filled($k->deskripsi)) <p>{{ $k->deskripsi }}</p> @endif
            </div>
          </article>
        @endforeach
      </div>
    </section>
  @endif

  {{-- ============ GALERI FOTO (frame polaroid) ============ --}}
  @if($galeri->count() > 3)
    <section id="galeri" class="gm-band">
      <div class="ab-wrap">
        <div class="ab-sec-head center">
          <p class="ab-kicker" data-reveal>Galeri</p>
          <h2 class="ab-h2" data-split>Potret hari-hari <em>di Galeri Magang.</em></h2>
        </div>

        <div class="gm-wall">
          @foreach($galeri->slice(3) as $g)
            <button type="button" class="gm-polaroid" data-lb="{{ $g->fotoUrl() }}" data-cap="{{ $g->judul }}" aria-label="Perbesar foto{{ filled($g->judul) ? ': ' . $g->judul : '' }}">
              <img src="{{ $g->fotoUrl() }}" alt="{{ $g->judul }}" loading="lazy">
              @if(filled($g->judul)) <span class="cap">{{ $g->judul }}</span> @endif
            </button>
          @endforeach
        </div>
      </div>
    </section>

    <dialog id="gmLightbox" class="gm-lb" aria-label="Foto diperbesar">
      <img src="" alt="">
      <p></p>
      <form method="dialog"><button class="gm-lb-x">Tutup</button></form>
    </dialog>
  @endif

  {{-- ============ MARQUEE LEGALITAS ============ --}}
  @if($legalitas->isNotEmpty())
    <div class="ab-marquee" aria-hidden="true">
      <div class="ab-marquee-track">
        @for($n = 0; $n < 8; $n++)
          @foreach($legalitas as $l)
            <span>{{ $l->singkatan }} · {{ $l->lembaga }}</span>
          @endforeach
        @endfor
      </div>
    </div>
  @endif

  {{-- ============ STATISTIK ============ --}}
  @if($stat->isNotEmpty())
    <div class="ab-wrap">
      <div class="ab-stats" data-stagger>
        @foreach($stat as $s)
          <div class="ab-stat">
            <strong><span data-count="{{ $s['angka'] }}">{{ $s['angka'] }}</span>{{ $s['akhiran'] }}</strong>
            <span>{{ $s['label'] }}</span>
          </div>
        @endforeach
      </div>
    </div>
  @endif

  {{-- ============ TIM (sedang magang & alumni) ============ --}}
  <section id="tim" class="ab-wrap ab-sec">
    <div class="ab-sec-head center">
      <p class="ab-kicker" data-reveal>Tim</p>
      <h2 class="ab-h2" data-split>Mereka yang belajar dan <em>berkarya bersama kami.</em></h2>
      <p data-reveal>Kenali peserta yang sedang magang dan alumni yang sudah menyelesaikan programnya.</p>
    </div>

    @if($peserta->isNotEmpty())
      <div class="gm-tim-tabs" role="tablist" aria-label="Filter tim">
        <button type="button" role="tab" class="on" data-tim="semua" aria-selected="true">Semua<small>{{ $peserta->count() }}</small></button>
        <button type="button" role="tab" data-tim="aktif" aria-selected="false">Sedang magang<small>{{ $aktif->count() }}</small></button>
        <button type="button" role="tab" data-tim="alumni" aria-selected="false">Alumni<small>{{ $alumni->count() }}</small></button>
      </div>

      <div class="gm-tim-grid" id="timGrid">
        @foreach($peserta as $p)
          @php
            $isAktif = $p->status === 'aktif';
            $mulai   = !empty($p->mulai)   ? \Carbon\Carbon::parse($p->mulai)->translatedFormat('M Y')   : null;
            $selesai = !empty($p->selesai) ? \Carbon\Carbon::parse($p->selesai)->translatedFormat('M Y') : null;
          @endphp
          <article class="gm-person" data-status="{{ $isAktif ? 'aktif' : 'alumni' }}">
            <div class="gm-person-foto">
              @if($fotoOrang($p))
                <img src="{{ $fotoOrang($p) }}" alt="{{ $p->nama }}" loading="lazy">
              @else
                <div class="ini" aria-hidden="true">{{ $inisial($p->nama) }}</div>
              @endif
              <span class="gm-status {{ $isAktif ? 'aktif' : '' }}">{{ $isAktif ? 'Sedang magang' : 'Alumni' }}</span>
            </div>
            <div class="gm-person-body">
              <h4>{{ $p->nama }}</h4>
              @if(filled($p->peran ?? null))
                <p class="peran">{{ $p->peran }}@if(filled($p->asal ?? null)) · {{ $p->asal }}@endif</p>
              @endif
              @if($mulai)
                <p class="periode">{{ $mulai }} – {{ $isAktif ? 'sekarang' : ($selesai ?? 'selesai') }}</p>
              @endif
            </div>
          </article>
        @endforeach
      </div>
      <p class="gm-tim-kosong" id="timKosong" hidden>Belum ada peserta di kategori ini.</p>
    @else
      <p class="gm-tim-kosong">Daftar peserta belum tersedia.</p>
    @endif
  </section>

  {{-- ============ REVIEW ALUMNI (hanya bisa diisi akun alumni) ============ --}}
  <section id="review" class="ab-wrap ab-sec">
    <div class="ab-sec-head center">
      <p class="ab-kicker" data-reveal>Cerita alumni</p>
      <h2 class="ab-h2" data-split>Kata mereka yang <em>sudah menjalaninya.</em></h2>
    </div>

    <div class="gm-rv">
      <div class="gm-rv-list">
        @forelse($reviews as $r)
          <article class="gm-rv-card">
            <div class="gm-rv-stars" role="img" aria-label="Nilai {{ $r->rating }} dari 5">{{ str_repeat('★', $r->rating) }}<span>{{ str_repeat('★', 5 - $r->rating) }}</span></div>
            <p>{{ $r->isi }}</p>
            <div class="gm-rv-who">
              <b aria-hidden="true">{{ $inisial($r->judul ?? '?') }}</b>
              <span>
                <strong>{{ $r->judul ?? 'Alumni' }}</strong>
                <small>{{ filled($r->sub) ? 'Alumni · ' . $r->sub : 'Alumni' }}</small>
              </span>
            </div>
          </article>
        @empty
          <p class="gm-tim-kosong">Belum ada review dari alumni.</p>
        @endforelse
      </div>

      <aside class="gm-rv-form" aria-label="Tulis review">
        @if (session('review_ok'))
          <p class="gm-rv-ok" role="status">{{ session('review_ok') }}</p>
        @endif

        @if($alumniSaya)
          <h3>{{ $reviewSaya ? 'Perbarui review kamu' : 'Tulis review kamu' }}</h3>
          <p class="gm-rv-note">Kamu masuk sebagai alumni ({{ $alumniSaya->nama }}). Review tampil dengan namamu.</p>

          @if($errors->any())
            <ul class="gm-rv-err" role="alert">
              @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
          @endif

          <form method="POST" action="{{ route('tentang.review.store') }}">
            @csrf
            <fieldset class="gm-stars-wrap">
              <legend>Nilai</legend>
              <div class="gm-stars">
                @for($n = 5; $n >= 1; $n--)
                  <input type="radio" name="rating" id="star{{ $n }}" value="{{ $n }}" @checked((int) old('rating', $reviewSaya->rating ?? 0) === $n) required>
                  <label for="star{{ $n }}" title="{{ $n }} bintang">★<span class="sr-only"> {{ $n }} bintang</span></label>
                @endfor
              </div>
            </fieldset>

            <label class="gm-rv-label" for="isiReview">Ceritakan pengalamanmu</label>
            <textarea id="isiReview" name="isi" rows="5" minlength="20" maxlength="600" required>{{ old('isi', $reviewSaya->isi ?? '') }}</textarea>

            <button type="submit" class="gm-cta"><span>{{ $reviewSaya ? 'Perbarui review' : 'Kirim review' }}</span><i aria-hidden="true">{!! $panah !!}</i></button>
          </form>
        @elseif(auth()->check())
          <h3>Review khusus alumni</h3>
          <p class="gm-rv-note">Akun ini belum terdaftar sebagai alumni, jadi belum bisa menulis review.</p>
        @else
          <h3>Pernah magang di sini?</h3>
          <p class="gm-rv-note">Review hanya bisa ditulis dari akun alumni.</p>
          @if(\Illuminate\Support\Facades\Route::has('login'))
            <a class="gm-cta" href="{{ route('login') }}"><span>Masuk sebagai alumni</span><i aria-hidden="true">{!! $panah !!}</i></a>
          @endif
        @endif
      </aside>
    </div>
  </section>

  {{-- ============ MITRA ============ --}}
  @if($mitra->isNotEmpty())
    <section id="mitra" class="ab-wrap ab-sec" style="padding-top:1rem">
      <div class="ab-sec-head center">
        <p class="ab-kicker" data-reveal>Mitra</p>
        <h2 class="ab-h2" data-split>Berjalan bersama <em>mitra kami.</em></h2>
      </div>

      <ul class="gm-mitra" data-stagger>
        @foreach($mitra as $m)
          <li>
            @if(filled($m->tautan)) <a href="{{ $m->tautan }}" target="_blank" rel="noopener" title="{{ $m->judul }}"> @else <span title="{{ $m->judul }}"> @endif
              @if($m->fotoUrl())
                <img src="{{ $m->fotoUrl() }}" alt="{{ $m->judul }}" loading="lazy">
              @else
                <b>{{ $m->judul }}</b>
              @endif
            @if(filled($m->tautan)) </a> @else </span> @endif
          </li>
        @endforeach
      </ul>
    </section>
  @endif

  {{-- ============ BASA-BASI: FUN FACT & OBROLAN SANTAI (dari database) ============ --}}
  @if($funfact->isNotEmpty() || $obrolan->isNotEmpty())
    <section id="funfact" class="ab-wrap ab-sec" style="padding-top:1rem">
      <div class="ab-sec-head center">
        <p class="ab-kicker" data-reveal>Fun Fact</p>
        <h2 class="ab-h2" data-split>Hal menarik tentang <em>Galeri Magang.</em></h2>
      </div>

      <div class="gm-talk">
        @if($funfact->isNotEmpty())
          <article class="gm-talk-card dark" data-rotator>
            <span class="gm-talk-tag">Tahukah kamu?</span>
            <div class="gm-talk-stage" aria-live="polite">
              @foreach($funfact as $i => $f)
                <p class="gm-talk-item {{ $i === 0 ? 'on' : '' }}">{{ $f->deskripsi }}</p>
              @endforeach
            </div>
            <div class="gm-talk-foot">
              <span class="gm-talk-count"><b data-now>1</b> / {{ $funfact->count() }}</span>
              <button type="button" class="gm-talk-next" data-next>Fakta lain</button>
            </div>
          </article>
        @endif

        @if($obrolan->isNotEmpty())
          <article class="gm-talk-card" data-rotator>
            <span class="gm-talk-tag">Obrolan santai</span>
            <div class="gm-talk-stage" aria-live="polite">
              @foreach($obrolan as $i => $q)
                <p class="gm-talk-item {{ $i === 0 ? 'on' : '' }}">{{ $q->isi }}</p>
              @endforeach
            </div>
            <div class="gm-talk-foot">
              <span class="gm-talk-count"><b data-now>1</b> / {{ $obrolan->count() }}</span>
              <button type="button" class="gm-talk-next" data-next>Pertanyaan lain</button>
            </div>
          </article>
        @endif
      </div>
    </section>
  @endif

  {{-- ============ NILAI ============ --}}
  @if($nilai->isNotEmpty())
    <section id="nilai" class="ab-wrap" style="padding-bottom:4.5rem">
      <div class="ab-sec-head">
        <p class="ab-kicker" data-reveal>Nilai inti</p>
        <h2 class="ab-h2" data-split>Cara kami <em>bekerja.</em></h2>
      </div>

      <div class="ab-grid g4" data-stagger>
        @foreach($nilai as $n)
          <article class="ab-card">
            <div class="ab-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
            <h4>{{ $n->judul }}</h4>
            <p>{{ $n->deskripsi }}</p>
          </article>
        @endforeach
      </div>
    </section>
  @endif

  {{-- ============ SEJARAH ============ --}}
  @if($tonggak->isNotEmpty())
    <section id="sejarah" class="ab-wrap ab-sec" style="padding-top:1rem">
      <div class="ab-sec-head center">
        <p class="ab-kicker" data-reveal>Perjalanan</p>
        <h2 class="ab-h2" data-split>Tonggak <em>sejarah.</em></h2>
      </div>

      <div class="ab-tl">
        <span class="ab-tl-fill"></span>
        @foreach($tonggak as $t)
          <div class="ab-tl-item" data-reveal>
            <span class="node"></span>
            <div class="yr">{{ $t->tahun }}</div>
            <h4>{{ $t->judul }}</h4>
            @if(filled($t->deskripsi)) <p>{{ $t->deskripsi }}</p> @endif
          </div>
        @endforeach
      </div>
    </section>
  @endif

  {{-- ============ LEGALITAS ============ --}}
  @if($legalitas->isNotEmpty())
    <section id="legalitas" class="ab-wrap ab-sec">
      <div class="ab-sec-head center">
        <p class="ab-kicker" data-reveal>Legalitas &amp; Kemitraan</p>
        <h2 class="ab-h2" data-split>Resmi, tepercaya, dan <em>terverifikasi.</em></h2>
        <p data-reveal>Izin dan kemitraan resmi yang mendukung penyelenggaraan program magang kami.</p>
      </div>

      <div class="ab-grid g3" data-stagger>
        @foreach($legalitas as $l)
          <article class="ab-card">
            <div class="ab-legal-top">
              @if($l->fotoUrl())
                <div class="ab-legal-ico logo"><img src="{{ $l->fotoUrl() }}" alt="Logo {{ $l->lembaga }}" loading="lazy"></div>
              @else
                <div class="ab-legal-ico">{{ \Illuminate\Support\Str::limit($l->singkatan, 4, '') }}</div>
              @endif
              <span class="ab-badge ok">✓ Terverifikasi</span>
            </div>
            <h4>{{ $l->lembaga }}</h4>
            @if(filled($l->deskripsi)) <p>{{ $l->deskripsi }}</p> @endif

            <div class="ab-nomor">
              <span>{{ $l->nomor_izin }}</span>
              <button type="button" class="ab-copy" data-copy="{{ $l->nomor_izin }}">Salin</button>
            </div>
          </article>
        @endforeach
      </div>
    </section>
  @endif

  {{-- ============ LOKASI ============ --}}
  @if($cabang->isNotEmpty())
    <section id="cabang" class="ab-wrap ab-sec" style="padding-top:1rem">
      <div class="ab-sec-head center">
        <p class="ab-kicker" data-reveal>Lokasi · {{ $cabang->count() }} tempat</p>
        <h2 class="ab-h2" data-split>Temukan kami di <em>lokasi terdekat.</em></h2>
        <p data-reveal>Kunjungi kantor kami atau hubungi lokasi terdekat untuk informasi lebih lanjut.</p>
      </div>

      @if($kota->count() > 1)
        <div class="ab-filters" data-reveal data-filter-group="#cabangGrid">
          <button type="button" class="on" data-filter="semua">Semua Lokasi</button>
          @foreach($kota as $k)
            <button type="button" data-filter="{{ $k }}">{{ $k }}</button>
          @endforeach
        </div>
      @endif

      <div class="ab-grid g3" id="cabangGrid" data-stagger>
        @foreach($cabang as $c)
          @php $fotoKantor = $c->fotoUrl('kantor-' . $c->getKey(), 900, 700); @endphp

          @if($c->is_pusat)
            <article class="ab-card ab-cabang pusat" data-cat="{{ $c->kota }}">
              <div>
                <span class="ab-badge dark">Kantor Pusat</span>
                <h4 style="margin-top:1rem">{{ $c->nama_kantor }}</h4>
                <p style="margin-top:.5rem">{{ $c->alamat }}</p>
                <div class="ab-meta">
                  @if(filled($c->telepon)) <span>☎ {{ $c->telepon }}</span> @endif
                </div>
                <div class="ab-row">
                  <a class="ab-btn sm" href="{{ $c->link_peta }}" target="_blank" rel="noopener">Buka Google Maps</a>
                  <button type="button" class="ab-btn sm ghost" data-copy="{{ $c->nama_kantor }}, {{ $c->alamat }}">Salin alamat</button>
                </div>
              </div>
              <div class="ab-city" aria-hidden="true">
                <img src="{{ $fotoKantor }}" alt="" loading="lazy">
                <span>{{ mb_strtoupper(mb_substr((string) $c->kota, 0, 3)) }}</span>
              </div>
            </article>
          @else
            <article class="ab-card ab-cabang" data-cat="{{ $c->kota }}">
              <div class="ab-cabang-foto">
                <img src="{{ $fotoKantor }}" alt="{{ $c->nama_kantor }}" loading="lazy">
              </div>
              <div class="ab-cardtop">
                <span class="ab-badge">{{ $c->kota }}</span>
                <a class="ab-arrow" href="{{ $c->link_peta }}" target="_blank" rel="noopener" aria-label="Buka peta {{ $c->nama_kantor }}">{!! $panah !!}</a>
              </div>
              <h4>{{ $c->nama_kantor }}</h4>
              <p>{{ $c->alamat }}</p>
              <div class="ab-meta">
                @if(filled($c->telepon)) <span>☎ {{ $c->telepon }}</span> @endif
              </div>
              <div class="ab-row">
                <a class="ab-btn sm" href="{{ $c->link_peta }}" target="_blank" rel="noopener">Maps</a>
                <button type="button" class="ab-btn sm ghost" data-copy="{{ $c->nama_kantor }}, {{ $c->alamat }}">Salin alamat</button>
              </div>
            </article>
          @endif
        @endforeach
      </div>
    </section>
  @endif

  {{-- ============ MENTOR (sengaja kecil & di bawah) ============ --}}
  @if($mentor->isNotEmpty())
    <section id="mentor" class="ab-wrap gm-mentor" aria-label="Mentor">
      <p class="gm-mentor-judul">Dibimbing oleh</p>
      <ul>
        @foreach($mentor as $m)
          <li>
            @if($fotoOrang($m))
              <img src="{{ $fotoOrang($m) }}" alt="" loading="lazy">
            @else
              <b aria-hidden="true">{{ $inisial($m->judul) }}</b>
            @endif
            <span>
              <strong>{{ $m->judul }}</strong>
              @if(filled($m->sub)) <small>{{ $m->sub }}</small> @endif
            </span>
          </li>
        @endforeach
      </ul>
    </section>
  @endif

  @include('pages.tentang.partials.cta')

</div>{{-- /.ab-sheet --}}

@endsection

@push('scripts')
<script>
(function () {
  // ---------- Lightbox foto galeri ----------
  const lb = document.getElementById('gmLightbox');
  if (lb) {
    document.querySelectorAll('[data-lb]').forEach(b => b.addEventListener('click', () => {
      lb.querySelector('img').src = b.dataset.lb;
      lb.querySelector('img').alt = b.dataset.cap || '';
      lb.querySelector('p').textContent = b.dataset.cap || '';
      lb.showModal();
    }));
    lb.addEventListener('click', e => { if (e.target === lb) lb.close(); });
  }

  // ---------- Fun fact & obrolan: ganti item satu per satu ----------
  document.querySelectorAll('[data-rotator]').forEach(box => {
    const items = box.querySelectorAll('.gm-talk-item');
    const now = box.querySelector('[data-now]');
    const btn = box.querySelector('[data-next]');
    if (items.length < 2) { if (btn) btn.hidden = true; return; }
    let i = 0;
    btn.addEventListener('click', () => {
      items[i].classList.remove('on');
      i = (i + 1) % items.length;
      items[i].classList.add('on');
      if (now) now.textContent = i + 1;
    });
  });

  // ---------- Filter Tim (Semua / Sedang magang / Alumni) ----------
  const tabs  = document.querySelectorAll('[data-tim]');
  const cards = document.querySelectorAll('#timGrid .gm-person');
  const kosong = document.getElementById('timKosong');

  function terapkan(filter) {
    let tampil = 0;
    cards.forEach(c => {
      const ok = filter === 'semua' || c.dataset.status === filter;
      c.hidden = !ok;
      if (ok) tampil++;
    });
    tabs.forEach(t => {
      const on = t.dataset.tim === filter;
      t.classList.toggle('on', on);
      t.setAttribute('aria-selected', on ? 'true' : 'false');
    });
    if (kosong) kosong.hidden = tampil !== 0;
  }
  tabs.forEach(t => t.addEventListener('click', () => terapkan(t.dataset.tim)));

  // Klik kartu hero -> scroll ke Tim dan langsung tampilkan "Sedang magang"
  const goto = document.querySelector('[data-goto-tim]');
  const tim  = document.getElementById('tim');
  if (goto && tim) {
    goto.addEventListener('click', e => {
      e.preventDefault();
      terapkan('aktif');
      tim.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' });
      history.replaceState(null, '', '#tim');
    });
  }

  // ---------- Garis sejarah terisi mengikuti scroll ----------
  if (!window.gsap || !document.documentElement.classList.contains('js')) return;
  const tl = document.querySelector('.ab-tl');
  if (tl) {
    gsap.fromTo(tl.querySelector('.ab-tl-fill'), { scaleY: 0 }, {
      scaleY: 1, ease: 'none',
      scrollTrigger: { trigger: tl, start: 'top 65%', end: 'bottom 65%', scrub: .4 }
    });
    tl.querySelectorAll('.ab-tl-item').forEach(it => ScrollTrigger.create({
      trigger: it, start: 'top 65%',
      onEnter: () => it.classList.add('on'),
      onLeaveBack: () => it.classList.remove('on')
    }));
  }
})();
</script>
@endpush