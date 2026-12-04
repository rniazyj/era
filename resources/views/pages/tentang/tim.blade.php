{{-- resources/views/pages/tentang/tim.blade.php  (halaman "Tim Kepompong" + mentor, route: tentang.tim) --}}
@extends('pages.tentang.layout')

@section('title', 'Tim Kepompong')

{{-- Hero penuh sampai ke atas layar, jadi padding atas main dimatikan --}}
@section('main_class', 'no-pad')

@push('styles')
<style>
  :root {
    --gm-orange: #f97316;
    --gm-orange-d: #ea580c;
    --gm-orange-soft: #fff7ed;
    --gm-ink: #111111;
    --gm-bounce: cubic-bezier(.28, 1.38, .45, 1);
  }

  /* Sembunyikan splash screen / preloader umum bila ada */
  #splash,
  #preloader,
  .splash,
  .splash-screen,
  .preloader,
  [data-splash],
  [data-preloader] {
    display: none !important;
    opacity: 0 !important;
    pointer-events: none !important;
    visibility: hidden !important;
  }

  /* Matikan garis berjalan (scroll progress bar) di atas navbar */
  .scroll-progress,
  .reading-progress,
  .progress-bar-top,
  [data-scroll-progress],
  [class*="scroll-progress"],
  [class*="reading-progress"] {
    display: none !important;
    opacity: 0 !important;
    width: 0 !important;
    height: 0 !important;
  }

  /* =====================================================================
     HERO TIM KEPOMPONG (Putih Bersih, Judul Tengah, Tanpa Kotak Foto)
     ===================================================================== */
  .tk-hero {
    position: relative;
    min-height: min(72svh, 38rem);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 6.5rem 1.5rem 4rem;
    background: #ffffff;
    border-bottom: 2px solid var(--gm-ink);
  }
  .tk-hero-center {
    max-width: 48rem;
    text-align: center;
  }
  .tk-hero-title {
    margin: 0;
    font-size: clamp(2.6rem, 6vw, 4.5rem);
    font-weight: 700;
    line-height: 1.08;
    letter-spacing: -.035em;
    color: var(--gm-ink);
  }
  .tk-hero-title em {
    font-style: normal;
    color: var(--gm-orange);
  }

  /* =====================================================================
     SECTION 1: TIM KEPOMPONG (Latar Oranye Bermotif + Anggota + Foto Bersama)
     ===================================================================== */
  .tk-section-orange {
    position: relative;
    background-color: var(--gm-orange);
    background-image:
      radial-gradient(rgba(255, 255, 255, .24) 1.35px, transparent 1.35px),
      radial-gradient(rgba(17, 17, 17, .09) 1.25px, transparent 1.25px),
      linear-gradient(180deg, #fb923c 0%, var(--gm-orange) 16%, var(--gm-orange-d) 100%);
    background-size: 28px 28px, 28px 28px, 100% 100%;
    background-position: 0 0, 14px 14px, 0 0;
    border-bottom: 2px solid var(--gm-ink);
  }
  .tk-section-orange .ab-kicker {
    color: #ffffff;
    background: var(--gm-ink);
    display: inline-block;
    padding: .25rem .75rem;
    border-radius: 999px;
    border: 1.5px solid var(--gm-ink);
  }
  .tk-section-orange .ab-h2 {
    color: var(--gm-ink);
  }
  .tk-section-orange .ab-h2 em {
    color: #ffffff;
    font-style: normal;
  }
  .tk-section-orange .ab-sec-head p {
    color: #18181b;
  }
  .tk-section-orange .ab-empty {
    background: #ffffff;
    color: var(--gm-ink);
    border: 2px solid var(--gm-ink);
    box-shadow: 4px 4px 0 var(--gm-ink);
  }
  .tk-section-orange .ab-filters button {
    background: #ffffff;
    color: var(--gm-ink);
    border: 2px solid var(--gm-ink);
    box-shadow: 2px 2px 0 var(--gm-ink);
  }
  .tk-section-orange .ab-filters button.on,
  .tk-section-orange .ab-filters button:hover {
    background: var(--gm-ink);
    color: #ffffff;
  }

  .tk-together-wrap {
    margin-top: 3.5rem;
    padding-top: 2.5rem;
    border-top: 2px dashed rgba(17, 17, 17, .28);
  }
  .tk-together-head {
    text-align: center;
    max-width: 36rem;
    margin: 0 auto 1.75rem;
  }
  .tk-together-badge {
    display: inline-block;
    padding: .22rem .7rem;
    border-radius: 999px;
    background: #fff7ed;
    border: 1.5px solid var(--gm-ink);
    font-size: .72rem;
    font-weight: 800;
    letter-spacing: .04em;
    text-transform: uppercase;
    color: var(--gm-ink);
    margin-bottom: .5rem;
  }
  .tk-together-title {
    margin: 0;
    font-size: clamp(1.35rem, 2.4vw, 1.85rem);
    font-weight: 700;
    color: var(--gm-ink);
  }
  .tk-together-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(16rem, 1fr));
    gap: 1.35rem;
  }
  .tk-together-card {
    background: #ffffff;
    border: 2px solid var(--gm-ink);
    border-radius: 1rem;
    box-shadow: 5px 5px 0 var(--gm-ink);
    overflow: hidden;
    cursor: pointer;
    text-align: left;
    padding: 0;
    transition: transform .34s var(--gm-bounce), box-shadow .28s ease;
  }
  .tk-together-card:hover {
    transform: translateY(-6px);
    box-shadow: 8px 8px 0 var(--gm-ink);
  }
  .tk-together-media {
    aspect-ratio: 16 / 10;
    background: #ffedd5;
    border-bottom: 2px solid var(--gm-ink);
    overflow: hidden;
    display: grid;
    place-items: center;
  }
  .tk-together-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .45s var(--gm-bounce);
  }
  .tk-together-card:hover .tk-together-media img {
    transform: scale(1.04);
  }
  .tk-together-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: .35rem;
    color: var(--gm-orange-d);
    font-weight: 800;
    font-size: .85rem;
  }
  .tk-together-cap {
    padding: .85rem 1rem;
  }
  .tk-together-cap h4 {
    margin: 0;
    font-size: .92rem;
    font-weight: 700;
    color: var(--gm-ink);
  }
  .tk-together-cap p {
    margin: .25rem 0 0;
    font-size: .78rem;
    color: #52525b;
    line-height: 1.45;
  }

  /* =====================================================================
     SECTION BERIKUTNYA (Beda Style: Latar Terang Lembut)
     ===================================================================== */
  .tk-section-alt {
    background: #fafaf9;
    border-bottom: 1px solid rgba(17, 17, 17, .08);
  }

  /* =====================================================================
     KARTU ANGGOTA & MENTOR (.gm-pk)
     ===================================================================== */
  .gm-tim-hand {
    position: relative;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 2.2rem 1.8rem;
    padding: 1.2rem 0 1rem;
  }
  .gm-tim-hand::before {
    content: "";
    position: absolute;
    left: 50%;
    top: 50%;
    width: min(46rem, 90%);
    aspect-ratio: 2 / 1;
    transform: translate(-50%, -50%);
    border-radius: 50%;
    background: radial-gradient(closest-side, rgba(255, 255, 255, .24), transparent 75%);
    pointer-events: none;
  }
  .tk-section-alt .gm-tim-hand::before {
    background: radial-gradient(closest-side, rgba(249, 115, 22, .12), transparent 75%);
  }

  .gm-pk {
    --y: 0rem;
    position: relative;
    z-index: 1;
    width: min(14rem, 43vw);
    aspect-ratio: 5 / 7.3;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 2.5rem 1rem 1.3rem;
    border-radius: 1.2rem;
    background: #fff;
    color: var(--gm-ink);
    border: 2px solid var(--gm-ink);
    box-shadow: 5px 5px 0 var(--gm-ink);
    cursor: pointer;
  }
  .gm-pk[hidden] { display: none !important; }
  .gm-pk:focus-visible { outline: 2px solid #ffffff; outline-offset: 3px; }
  .tk-section-alt .gm-pk:focus-visible { outline-color: var(--gm-orange); }
  .gm-pk::before {
    content: "";
    position: absolute;
    inset: .45rem;
    border: 1.5px dashed rgba(249,115,22,.65);
    border-radius: .8rem;
    pointer-events: none;
  }
  .gm-pk::after {
    content: var(--suit, "✦");
    position: absolute;
    inset: 0;
    display: grid;
    place-items: center;
    font-size: 9rem;
    line-height: 1;
    color: rgba(249,115,22,.11);
    pointer-events: none;
    z-index: 0;
  }

  .gm-pk-corner {
    position: absolute;
    z-index: 3;
    display: flex;
    flex-direction: column;
    align-items: center;
    line-height: 1;
    font-weight: 800;
    font-size: 1.05rem;
    color: var(--gm-ink);
  }
  .gm-pk-corner i { font-style: normal; font-size: .95rem; margin-top: .1rem; }
  .gm-pk-corner.tl { top: .75rem; left: .85rem; }
  .gm-pk-corner.br { bottom: .75rem; right: .85rem; transform: rotate(180deg); }
  .gm-pk.red .gm-pk-corner { color: var(--gm-orange-d); }

  .gm-pk-frame {
    position: relative;
    z-index: 1;
    width: 100%;
    flex: 1;
    min-height: 0;
    overflow: hidden;
    border: 2px solid var(--gm-ink);
    border-radius: 999px 999px 1rem 1rem;
    background: #ffedd5;
    box-shadow: 3px 3px 0 var(--gm-orange);
  }
  .gm-pk-frame img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .gm-pk-frame .ini {
    width: 100%;
    height: 100%;
    display: grid;
    place-items: center;
    background: #fde4d0;
    font-size: 3.4rem;
    font-weight: 800;
    color: var(--gm-ink);
  }

  .gm-pk-name {
    position: relative;
    z-index: 2;
    width: calc(100% + .8rem);
    margin-top: -1rem;
    padding: .5rem .6rem;
    text-align: center;
    background: #fff;
    border: 2px solid var(--gm-ink);
    border-radius: .6rem;
    box-shadow: 2px 2px 0 var(--gm-ink);
  }
  .gm-pk-name h4 {
    margin: 0;
    font-size: .92rem;
    font-weight: 700;
    line-height: 1.2;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  .gm-pk-name p {
    margin: .2rem 0 0;
    font-size: .7rem;
    font-weight: 700;
    color: var(--gm-orange-d);
    line-height: 1.25;
  }

  .gm-pk-sp {
    position: absolute;
    z-index: 4;
    top: -.8rem;
    right: -.6rem;
    width: 1.5rem;
    height: 1.5rem;
    color: var(--gm-orange);
  }

  /* =====================================================================
     AREA DI ATAS FOOTER: FOTO ANAK MAGANG PER PROGRAM
     ===================================================================== */
  .tk-above-footer {
    background: #fff7ed;
    border-top: 2px solid var(--gm-ink);
    padding: 3rem 0 1.5rem;
  }
  .tk-prog-block + .tk-prog-block {
    margin-top: 2.25rem;
  }
  .tk-prog-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .75rem;
    margin-bottom: 1rem;
    padding-bottom: .5rem;
    border-bottom: 1.5px dashed rgba(17, 17, 17, .22);
  }
  .tk-prog-bar h3 {
    margin: 0;
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--gm-ink);
  }
  .tk-prog-bar span {
    font-size: .72rem;
    font-weight: 700;
    padding: .2rem .65rem;
    border-radius: 999px;
    background: #ffffff;
    border: 1.5px solid var(--gm-ink);
    color: var(--gm-ink);
  }
  .tk-intern-row {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(11rem, 1fr));
    gap: 1.1rem;
  }
  .tk-intern-tile {
    background: #ffffff;
    border: 2px solid var(--gm-ink);
    border-radius: .9rem;
    box-shadow: 4px 4px 0 var(--gm-ink);
    overflow: hidden;
    text-align: left;
    padding: 0;
    cursor: pointer;
    transition: transform .3s var(--gm-bounce), box-shadow .25s ease;
  }
  .tk-intern-tile:hover {
    transform: translateY(-4px);
    box-shadow: 6px 6px 0 var(--gm-orange);
  }
  .tk-intern-pic {
    aspect-ratio: 4 / 4.2;
    background: #ffedd5;
    border-bottom: 2px solid var(--gm-ink);
    overflow: hidden;
    display: grid;
    place-items: center;
  }
  .tk-intern-pic img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .tk-intern-fallback {
    font-size: 1.65rem;
    font-weight: 800;
    color: var(--gm-ink);
  }
  .tk-intern-info {
    padding: .65rem .75rem;
  }
  .tk-intern-info b {
    display: block;
    font-size: .85rem;
    font-weight: 700;
    color: var(--gm-ink);
    line-height: 1.25;
  }
  .tk-intern-info small {
    display: block;
    margin-top: .2rem;
    font-size: .7rem;
    font-weight: 600;
    color: var(--gm-orange-d);
  }

  @media (max-width: 600px) {
    .tk-hero { min-height: 58svh; padding: 6rem 1rem 3.5rem; }
    .gm-tim-hand { gap: 1.8rem 1rem; }
    .gm-pk { width: 44vw; padding: 2.3rem .7rem 1rem; }
    .gm-pk::after { font-size: 6rem; }
    .gm-pk-name h4 { font-size: .8rem; }
    .tk-intern-row { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .8rem; }
  }
  @media (prefers-reduced-motion: reduce) {
    .tk-together-card, .tk-together-media img, .tk-intern-tile { transition: none !important; }
  }
</style>
@endpush

@section('konten')

@php
  $tim           = $tim ?? collect();
  $divisi        = $divisi ?? collect();
  $mentor        = $mentor ?? collect();
  $fotoBersama   = collect($fotoBersama ?? ($hero['foto_bersama'] ?? ($hero['fotos'] ?? [])));
  $magangPerProg = collect($magangPerProgram ?? ($anakMagang ?? []));

  $kilauan = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 1.5 14.7 9.3 22.5 12 14.7 14.7 12 22.5 9.3 14.7 1.5 12 9.3 9.3 12 1.5Z"/></svg>';
  $lambang = ['♠', '♥', '♣', '♦'];
  $naik    = ['0rem', '.6rem', '.2rem', '.8rem', '0rem', '.4rem'];

  $judulMentah = trim(
      ($hero['baris1'] ?? '') . (filled($hero['baris2'] ?? null) ? ' ' . $hero['baris2'] : '')
  );
  $judulHero = $judulMentah !== '' ? $judulMentah : 'Tim Kepompong';

  $galeriBersama = collect();
  foreach ($fotoBersama as $fb) {
    $isArr = is_array($fb);
    $url   = $isArr ? ($fb['foto'] ?? $fb['url'] ?? null) : (is_string($fb) ? $fb : ($fb->foto ?? null));
    $judul = $isArr ? ($fb['judul'] ?? $fb['nama'] ?? 'Foto Bersama Tim Kepompong') : (is_object($fb) ? ($fb->judul ?? $fb->nama ?? 'Foto Bersama Tim Kepompong') : 'Foto Bersama Tim Kepompong');
    $ket   = $isArr ? ($fb['deskripsi'] ?? $fb['keterangan'] ?? null) : (is_object($fb) ? ($fb->deskripsi ?? $fb->keterangan ?? null) : null);
    if ($url) {
      $galeriBersama->push([
        'judul'     => $judul,
        'deskripsi' => $ket,
        'foto'      => $url,
      ]);
    }
  }
  if ($galeriBersama->isEmpty() && !empty($hero['foto'] ?? null)) {
    $galeriBersama->push([
      'judul'     => 'Kebersamaan Tim Kepompong',
      'deskripsi' => 'Momen kebersamaan tim dalam mendampingi program magang.',
      'foto'      => $hero['foto'],
    ]);
  }

  $groupedPrograms = collect();
  if ($magangPerProg->isNotEmpty()) {
    $isAssoc = array_keys($magangPerProg->all()) !== range(0, count($magangPerProg) - 1);
    if ($isAssoc) {
      foreach ($magangPerProg as $progNama => $pesertaList) {
        $groupedPrograms->put((string) $progNama, collect($pesertaList));
      }
    } else {
      $first = $magangPerProg->first();
      $firstArr = is_array($first) ? $first : (is_object($first) ? (array) $first : []);
      if (isset($firstArr['peserta']) || isset($firstArr['anggota']) || isset($firstArr['anak_magang'])) {
        foreach ($magangPerProg as $row) {
          $r = is_array($row) ? $row : (is_object($row) ? (array) $row : []);
          $pName = $r['program'] ?? $r['nama_program'] ?? $r['judul'] ?? 'Program Magang';
          $list = $r['peserta'] ?? ($r['anggota'] ?? ($r['anak_magang'] ?? []));
          $groupedPrograms->put((string) $pName, collect($list));
        }
      } else {
        foreach ($magangPerProg as $item) {
          $it = is_array($item) ? $item : (is_object($item) ? (array) $item : []);
          $pName = $it['program'] ?? $it['program_nama'] ?? $it['nama_program'] ?? 'Program Magang';
          $curr = $groupedPrograms->get((string) $pName, collect());
          $curr->push($it);
          $groupedPrograms->put((string) $pName, $curr);
        }
      }
    }
  }
@endphp

{{-- ============ HERO TIM KEPOMPONG (PUTIH BERSIH, JUDUL TENGAH) ============ --}}
<header class="tk-hero" id="atas">
  <div class="tk-hero-center">
    <h1 class="tk-hero-title">
      {!! str_replace(['&lt;em&gt;', '&lt;/em&gt;'], ['<em>', '</em>'], e($judulHero)) !!}
    </h1>
  </div>
</header>

{{-- ============ SECTION 1: TIM KEPOMPONG (ORANYE BERMOTIF + ANGGOTA + FOTO BERSAMA) ============ --}}
<section id="tim" class="tk-section-orange">
  <div class="ab-wrap ab-sec">
    <div class="ab-sec-head center">
      <h2 class="ab-h2" data-split>Orang-orang yang menemani <em>proses bertumbuhmu.</em></h2>
      <p data-reveal>Tim yang berdedikasi mengelola program magang dan mendampingi setiap peserta dari awal hingga akhir. Klik kartu untuk melihat detail.</p>
    </div>

    @if($tim->isEmpty())
      <div class="ab-empty" data-reveal>Profil tim akan segera hadir.</div>
    @else
      @if($divisi->count() > 1)
        <div class="ab-filters" data-reveal data-filter-group="#timGrid">
          <button type="button" class="on" data-filter="semua">Semua</button>
          @foreach($divisi as $d)
            <button type="button" data-filter="{{ $d }}">{{ $d }}</button>
          @endforeach
        </div>
      @endif

      <div class="gm-tim-hand" id="timGrid" data-pk-hand>
        @foreach($tim as $o)
          @php
            $inisial = collect(preg_split('/\s+/', trim((string) $o->nama)))->filter()->take(2)
                ->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('');
            $huruf   = mb_strtoupper(mb_substr(trim((string) $o->nama), 0, 1)) ?: '✦';
            $foto    = method_exists($o, 'fotoUrl') ? $o->fotoUrl() : ($o->foto ?? null);
            $lb      = $lambang[$loop->index % count($lambang)];
            $merah   = in_array($lb, ['♥', '♦']);
            $nk      = $naik[$loop->index % count($naik)];

            $timPayload = [
              'nama'    => $o->nama ?? 'Anggota Tim',
              'jabatan' => $o->jabatan ?? null,
              'bidang'  => $o->divisi ?? null,
              'peran'   => 'Tim Kepompong',
              'bio'     => $o->bio ?? null,
              'foto'    => $foto,
              'tautan'  => $o->linkedin_url ?? ($o->tautan ?? null),
              'huruf'   => $inisial ?: $huruf,
              'program' => [],
            ];
          @endphp
          <article
            class="gm-pk {{ $merah ? 'red' : '' }}"
            style="--y:{{ $nk }};--i:{{ $loop->index }};--suit:'{{ $lb }}'"
            data-cat="{{ $o->divisi }}"
            role="button"
            tabindex="0"
            aria-label="Buka detail {{ $o->nama }}"
            data-team-card
            data-team='@json($timPayload)'
          >
            @if($loop->odd) <span class="gm-pk-sp" aria-hidden="true">{!! $kilauan !!}</span> @endif

            <div class="gm-pk-corner tl" aria-hidden="true"><b>{{ $huruf }}</b><i>{{ $lb }}</i></div>

            <div class="gm-pk-frame">
              @if($foto)
                <img src="{{ $foto }}" alt="{{ $o->nama }}" loading="lazy">
              @else
                <div class="ini" aria-hidden="true">{{ $inisial ?: $huruf }}</div>
              @endif
            </div>

            <div class="gm-pk-name">
              <h4>{{ $o->nama }}</h4>
              @if(filled($o->jabatan ?? null))
                <p>{{ $o->jabatan }}</p>
              @elseif(filled($o->divisi ?? null))
                <p>{{ $o->divisi }}</p>
              @endif
            </div>

            <div class="gm-pk-corner br" aria-hidden="true"><b>{{ $huruf }}</b><i>{{ $lb }}</i></div>
          </article>
        @endforeach
      </div>
    @endif

    {{-- Foto Bersama di bawah daftar anggota dalam section yang sama --}}
    <div class="tk-together-wrap" id="foto-bersama">
      <div class="tk-together-head">
        <span class="tk-together-badge">Foto Bersama</span>
        <h3 class="tk-together-title">Momen Kebersamaan Tim Kepompong</h3>
      </div>

      @if($galeriBersama->isNotEmpty())
        <div class="tk-together-grid">
          @foreach($galeriBersama as $gb)
            @php
              $gbPayload = [
                'nama'    => $gb['judul'],
                'jabatan' => 'Foto Bersama',
                'bidang'  => 'Tim Kepompong',
                'peran'   => 'Tim Kepompong',
                'bio'     => $gb['deskripsi'] ?: 'Dokumentasi kebersamaan Tim Kepompong.',
                'foto'    => $gb['foto'],
                'tautan'  => null,
                'huruf'   => 'TK',
                'program' => [],
              ];
            @endphp
            <button
              type="button"
              class="tk-together-card"
              data-team-card
              data-team='@json($gbPayload)'
            >
              <div class="tk-together-media">
                <img src="{{ $gb['foto'] }}" alt="{{ $gb['judul'] }}" loading="lazy">
              </div>
              <div class="tk-together-cap">
                <h4>{{ $gb['judul'] }}</h4>
                @if(filled($gb['deskripsi']))
                  <p>{{ $gb['deskripsi'] }}</p>
                @endif
              </div>
            </button>
          @endforeach
        </div>
      @else
        <div class="tk-together-grid">
          <div class="tk-together-card" style="cursor:default">
            <div class="tk-together-media">
              <div class="tk-together-placeholder">
                <span>✦</span>
                <span>Foto Bersama Tim Kepompong</span>
              </div>
            </div>
            <div class="tk-together-cap">
              <h4>Dokumentasi Foto Bersama</h4>
              <p>Siap ditampilkan otomatis saat data foto bersama dikirimkan.</p>
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>
</section>

{{-- ============ SECTION 2: MENTOR (Beda Style: Latar Terang Lembut) ============ --}}
@if($mentor->isNotEmpty())
  <section id="mentor" class="tk-section-alt">
    <div class="ab-wrap ab-sec">
      <div class="ab-sec-head center">
        <p class="ab-kicker" data-reveal>Mentor · {{ $mentor->count() }} pembimbing</p>
        <h2 class="ab-h2" data-split>Dibimbing langsung oleh <em>para mentor.</em></h2>
        <p data-reveal>Setiap program magang didampingi mentor yang membimbing peserta selama program berlangsung. Klik kartu untuk melihat detail.</p>
      </div>

      <div class="gm-tim-hand" id="mentorGrid" data-pk-hand>
        @foreach($mentor as $m)
          @php
            $inisial = collect(preg_split('/\s+/', trim((string) ($m['nama'] ?? ''))))->filter()->take(2)
                ->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('');
            $huruf   = mb_strtoupper(mb_substr(trim((string) ($m['nama'] ?? '')), 0, 1)) ?: '✦';
            $lb      = $lambang[$loop->index % count($lambang)];
            $merah   = in_array($lb, ['♥', '♦']);
            $nk      = $naik[$loop->index % count($naik)];

            $progList = collect($m['program'] ?? [])->map(function ($p) {
              $id   = is_array($p) ? ($p['id'] ?? null) : ($p->id ?? null);
              $nama = is_array($p) ? ($p['nama'] ?? '') : ($p->nama ?? '');
              return [
                'id'   => $id,
                'nama' => $nama,
                'url'  => $id && \Illuminate\Support\Facades\Route::has('internship.show')
                          ? route('internship.show', $id)
                          : null,
              ];
            })->values();

            $payload = [
              'nama'    => $m['nama'] ?? 'Mentor',
              'jabatan' => $m['jabatan'] ?? null,
              'bidang'  => $m['bidang'] ?? null,
              'peran'   => 'Mentor',
              'bio'     => $m['bio'] ?? null,
              'foto'    => $m['foto'] ?? null,
              'tautan'  => $m['tautan'] ?? null,
              'huruf'   => $inisial ?: $huruf,
              'program' => $progList,
            ];
          @endphp
          <article
            class="gm-pk {{ $merah ? 'red' : '' }}"
            style="--y:{{ $nk }};--i:{{ $loop->index }};--suit:'{{ $lb }}'"
            role="button"
            tabindex="0"
            aria-label="Buka detail mentor {{ $m['nama'] ?? 'Mentor' }}"
            data-team-card
            data-team='@json($payload)'
          >
            @if($loop->odd) <span class="gm-pk-sp" aria-hidden="true">{!! $kilauan !!}</span> @endif

            <div class="gm-pk-corner tl" aria-hidden="true"><b>{{ $huruf }}</b><i>{{ $lb }}</i></div>

            <div class="gm-pk-frame">
              @if(!empty($m['foto']))
                <img src="{{ $m['foto'] }}" alt="{{ $m['nama'] ?? 'Mentor' }}" loading="lazy">
              @else
                <div class="ini" aria-hidden="true">{{ $inisial ?: $huruf }}</div>
              @endif
            </div>

            <div class="gm-pk-name">
              <h4>{{ $m['nama'] ?? 'Mentor' }}</h4>
              @if(filled($m['jabatan'] ?? null))
                <p>{{ $m['jabatan'] }}</p>
              @elseif(filled($m['bidang'] ?? null))
                <p>{{ $m['bidang'] }}</p>
              @endif
            </div>

            <div class="gm-pk-corner br" aria-hidden="true"><b>{{ $huruf }}</b><i>{{ $lb }}</i></div>
          </article>
        @endforeach
      </div>
    </div>
  </section>
@endif

{{-- ============ AREA DI ATAS FOOTER: FOTO ANAK MAGANG PER PROGRAM ============ --}}
<section id="anak-magang" class="tk-above-footer">
  <div class="ab-wrap">
    <div class="ab-sec-head center" style="margin-bottom:2rem">
      <p class="ab-kicker" data-reveal>Anak Magang per Program</p>
      <h2 class="ab-h2" data-split>Peserta Magang <em>tiap Program.</em></h2>
    </div>

    @if($groupedPrograms->isNotEmpty())
      @foreach($groupedPrograms as $progName => $members)
        <div class="tk-prog-block">
          <div class="tk-prog-bar">
            <h3>{{ $progName }}</h3>
            <span>{{ count($members) }} Anak Magang</span>
          </div>

          <div class="tk-intern-row">
            @foreach($members as $p)
              @php
                $arr = is_array($p) ? $p : (is_object($p) ? (array) $p : []);
                $namaPeserta = $arr['nama'] ?? ($arr['name'] ?? 'Peserta Magang');
                $fotoPeserta = $arr['foto'] ?? ($arr['foto_url'] ?? ($arr['avatar'] ?? null));
                $periodePeserta = $arr['periode'] ?? ($arr['batch'] ?? ($arr['angkatan'] ?? $progName));
                $iniPeserta = collect(preg_split('/\s+/', trim((string) $namaPeserta)))->filter()->take(2)
                    ->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('') ?: 'AM';

                $internPayload = [
                  'nama'    => $namaPeserta,
                  'jabatan' => $progName,
                  'bidang'  => $periodePeserta,
                  'peran'   => 'Anak Magang',
                  'bio'     => $arr['bio'] ?? "Anak magang program {$progName}.",
                  'foto'    => $fotoPeserta,
                  'tautan'  => $arr['tautan'] ?? ($arr['linkedin_url'] ?? null),
                  'huruf'   => $iniPeserta,
                  'program' => [$progName],
                ];
              @endphp
              <button
                type="button"
                class="tk-intern-tile"
                data-team-card
                data-team='@json($internPayload)'
              >
                <div class="tk-intern-pic">
                  @if(!empty($fotoPeserta))
                    <img src="{{ $fotoPeserta }}" alt="{{ $namaPeserta }}" loading="lazy">
                  @else
                    <span class="tk-intern-fallback">{{ $iniPeserta }}</span>
                  @endif
                </div>
                <div class="tk-intern-info">
                  <b>{{ $namaPeserta }}</b>
                  <small>{{ $periodePeserta }}</small>
                </div>
              </button>
            @endforeach
          </div>
        </div>
      @endforeach
    @else
      <div class="ab-empty" data-reveal>
        Foto anak magang per program akan muncul di sini saat data <code>$magangPerProgram</code> dikirim dari controller.
      </div>
    @endif
  </div>
</section>

@include('pages.tentang.partials.team-flip-card')

@endsection