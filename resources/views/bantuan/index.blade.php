<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pusat Bantuan - Galeri Magang</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root{
      --paper:#faf9fc;
      --ink:#111;
      --sub:#18181b;
      --orange:#f97316;
      --orange-d:#ea580c;
      --orange-soft:#fff1e4;
      --orange-pill:#ffedd5;
      --line:rgba(0,0,0,.12);
    }
    *, *::before, *::after{ box-sizing:border-box; }
    body{
      margin:0;
      min-height:100vh;
      background-color:var(--paper);
      background-image:
        linear-gradient(to right, rgba(17,17,17,.035) 1px, transparent 1px),
        linear-gradient(to bottom, rgba(17,17,17,.035) 1px, transparent 1px);
      background-size:28px 28px;
      color:var(--sub);
      font-family:'Inter',system-ui,sans-serif;
      font-size:14px;
      line-height:1.65;
      -webkit-font-smoothing:antialiased;
    }
    ::selection{ background:var(--orange); color:#fff; }

    .wrap{ max-width:68rem; margin:0 auto; padding:7.5rem 1.5rem 5.5rem; }

    .hero-card{
      background:#fff;
      border:2px solid var(--ink);
      border-radius:1.25rem;
      padding:2rem 2.25rem;
      box-shadow:5px 5px 0 var(--ink);
    }
    @media(min-width:640px){ .hero-card{ padding:2.5rem 3rem; } }

    .eyebrow{
      margin:0;
      display:inline-flex;
      align-items:center;
      gap:.4rem;
      padding:.3rem .8rem;
      border-radius:9999px;
      background:var(--orange-soft);
      border:1.5px solid var(--ink);
      font-size:10px;
      font-weight:700;
      letter-spacing:.16em;
      text-transform:uppercase;
      color:var(--ink);
    }
    .eyebrow .o{ color:var(--orange-d); }

    h1{
      margin:1rem 0 0;
      font-size:clamp(1.95rem,4vw,2.85rem);
      font-weight:800;
      letter-spacing:-.035em;
      line-height:1.15;
      color:var(--ink);
    }
    h1 .dim{
      display:block;
      margin-top:.2rem;
      color:rgba(17,17,17,.35);
      font-weight:700;
    }

    .lead{
      margin:.9rem 0 0;
      font-size:.92rem;
      line-height:1.65;
      color:rgba(24,24,27,.7);
      max-width:42rem;
    }

    .search{
      display:flex;
      flex-wrap:wrap;
      gap:.7rem;
      margin-top:1.75rem;
    }
    .search input{
      flex:1 1 18rem;
      min-width:0;
      height:3.25rem;
      padding:0 1.15rem;
      border:2px solid var(--ink);
      border-radius:9999px;
      background:var(--paper);
      font:inherit;
      font-size:.875rem;
      color:var(--ink);
      outline:none;
      transition:border-color .2s,box-shadow .2s,background .2s;
    }
    .search input::placeholder{ color:rgba(24,24,27,.45); }
    .search input:hover{ background:#fff; }
    .search input:focus{
      background:#fff;
      border-color:var(--ink);
      box-shadow:0 0 0 3px rgba(249,115,22,.22);
    }
    .search button{
      height:3.25rem;
      padding:0 1.75rem;
      border:2px solid var(--ink);
      border-radius:9999px;
      background:var(--orange);
      color:#fff;
      font:inherit;
      font-size:.875rem;
      font-weight:700;
      cursor:pointer;
      box-shadow:2px 2px 0 var(--ink);
      transition:background .2s,transform .2s,box-shadow .2s;
    }
    .search button:hover{
      background:var(--ink);
      color:#fff;
      transform:translate(-1px,-1px);
      box-shadow:3px 3px 0 var(--orange);
    }

    .info{
      margin:1.1rem 0 0;
      display:inline-flex;
      flex-wrap:wrap;
      align-items:center;
      gap:.45rem;
      padding:.5rem .9rem;
      border-radius:.75rem;
      background:var(--orange-soft);
      border:1.5px solid rgba(17,17,17,.18);
      font-size:.8rem;
      color:rgba(24,24,27,.78);
    }
    .info a{
      color:var(--orange-d);
      font-weight:700;
      text-decoration:none;
      border-bottom:1.5px solid var(--orange-d);
    }
    .info a:hover{ color:var(--ink); border-color:var(--ink); }

    .grp{ margin-top:2.5rem; }
    .grp-head{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:.75rem;
      margin-bottom:.95rem;
    }
    .grp h2{
      margin:0;
      display:inline-flex;
      align-items:center;
      gap:.5rem;
      padding:.35rem .85rem;
      border-radius:9999px;
      background:var(--ink);
      color:#fff;
      font-size:10px;
      font-weight:700;
      letter-spacing:.16em;
      text-transform:uppercase;
    }
    .grp h2::before{
      content:'';
      width:.45rem;
      height:.45rem;
      border-radius:9999px;
      background:var(--orange);
    }

    .faq-list{ display:flex; flex-direction:column; gap:.75rem; }

    details{
      background:#fff;
      border:2px solid var(--ink);
      border-radius:1rem;
      box-shadow:3px 3px 0 var(--ink);
      transition:transform .2s,box-shadow .2s,background .2s;
    }
    details:hover{
      transform:translate(-1px,-1px);
      box-shadow:4px 4px 0 var(--orange);
    }
    details[open]{
      background:#fff;
      box-shadow:4px 4px 0 var(--orange);
    }

    summary{
      list-style:none;
      cursor:pointer;
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:1rem;
      padding:1.1rem 1.35rem;
      font-size:.94rem;
      font-weight:700;
      line-height:1.45;
      color:var(--ink);
      transition:color .2s,background .2s;
      border-radius:.85rem;
    }
    summary::-webkit-details-marker{ display:none; }
    summary:hover{ color:var(--orange-d); }
    details[open] summary{
      background:var(--orange-soft);
      border-bottom:1.5px dashed rgba(17,17,17,.16);
      border-radius:.85rem .85rem 0 0;
      color:var(--ink);
    }

    .chev{
      flex:none;
      width:1.8rem;
      height:1.8rem;
      border-radius:9999px;
      border:1.5px solid var(--ink);
      background:var(--orange-pill);
      color:var(--ink);
      display:grid;
      place-items:center;
      transition:transform .25s,background .2s;
    }
    .chev svg{ width:14px; height:14px; }
    details[open] .chev{
      transform:rotate(180deg);
      background:var(--orange);
      color:#fff;
    }

    .ans{
      padding:1.05rem 1.4rem 1.25rem;
      color:rgba(24,24,27,.78);
      font-size:.88rem;
      line-height:1.7;
    }

    .empty{
      margin-top:2.5rem;
      padding:2.5rem 1.5rem;
      text-align:center;
      background:#fff;
      border:2px dashed var(--ink);
      border-radius:1.25rem;
      color:rgba(24,24,27,.68);
      font-weight:500;
    }

    .contact{
      margin-top:3.25rem;
      padding:1.75rem 2rem;
      display:flex;
      flex-wrap:wrap;
      align-items:center;
      justify-content:space-between;
      gap:1.15rem;
      background:var(--orange-soft);
      border:2px solid var(--ink);
      border-radius:1.25rem;
      box-shadow:4px 4px 0 var(--ink);
    }
    .contact b{
      display:block;
      font-size:1.02rem;
      font-weight:800;
      color:var(--ink);
      letter-spacing:-.015em;
    }
    .contact span{
      display:block;
      margin-top:.25rem;
      font-size:.83rem;
      color:rgba(24,24,27,.7);
    }
    .contact a{
      display:inline-flex;
      align-items:center;
      gap:.45rem;
      padding:.7rem 1.4rem;
      border-radius:9999px;
      border:2px solid var(--ink);
      background:var(--orange);
      color:#fff;
      font-size:.82rem;
      font-weight:700;
      text-decoration:none;
      box-shadow:2px 2px 0 var(--ink);
      transition:background .2s,transform .2s,box-shadow .2s;
    }
    .contact a:hover{
      background:var(--ink);
      color:#fff;
      transform:translate(-1px,-1px);
      box-shadow:3px 3px 0 var(--orange);
    }
  </style>
</head>
<body>

@include('partials.navbar')

<main class="wrap">
  <div class="hero-card">
    <p class="eyebrow">PUSAT <span class="o">BANTUAN</span></p>
    <h1>Ada yang bisa kami bantu?<span class="dim">Cari jawabannya di sini.</span></h1>
    <p class="lead">Pertanyaan yang paling sering diajukan seputar akun, lamaran, dan program magang di Galeri Magang.</p>

    <form class="search" action="{{ route('bantuan') }}" method="GET" role="search">
      <input type="search" name="q" value="{{ $q }}" placeholder="Cari pertanyaan, misalnya: lupa password" aria-label="Cari bantuan">
      <button type="submit"><span>Cari</span></button>
    </form>

    @if($q !== '')
      <p class="info">
        Hasil untuk <b>“{{ $q }}”</b> ({{ $grup->flatten()->count() }} ditemukan).
        <a href="{{ route('bantuan') }}">Hapus pencarian</a>
      </p>
    @endif
  </div>

  @forelse($grup as $kategori => $items)
    <section class="grp">
      <div class="grp-head">
        <h2>{{ $kategori }}</h2>
      </div>
      <div class="faq-list">
        @foreach($items as $item)
          <details>
            <summary>
              <span>{{ $item->pertanyaan }}</span>
              <span class="chev" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 9l7 7 7-7"/></svg>
              </span>
            </summary>
            <div class="ans">{!! nl2br(e($item->jawaban)) !!}</div>
          </details>
        @endforeach
      </div>
    </section>
  @empty
    <div class="empty">
      @if($q !== '')
        Tidak ada hasil untuk “{{ $q }}”. Coba kata kunci lain.
      @else
        Belum ada pertanyaan yang ditampilkan.
      @endif
    </div>
  @endforelse

  @if($email)
    <div class="contact">
      <div>
        <b>Belum menemukan jawabannya?</b>
        <span>Tim kami siap membantu lewat e-mail.</span>
      </div>
      <a href="mailto:{{ $email }}">Hubungi kami</a>
    </div>
  @endif
</main>

@include('partials.footer')
</body>
</html>