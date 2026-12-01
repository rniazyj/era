{{-- resources/views/pages/tentang/tim.blade.php  (halaman "Tim Kepompong" + mentor, route: tentang.tim) --}}
@extends('pages.tentang.layout')

@section('title', 'Tim Kepompong')

{{-- Hero foto penuh sampai ke atas layar, jadi padding atas main dimatikan --}}
@section('main_class', 'no-pad')

@push('styles')
<style>
  /* Program yang dibimbing mentor (chip tautan ke detail program) */
  .ab-mentor-prog { display: flex; flex-wrap: wrap; justify-content: center; gap: .35rem; margin-top: .9rem; }
  .ab-mentor-prog a { display: inline-block; max-width: 100%; padding: .3rem .7rem; border-radius: 99px; background: #fff; border: 1px solid var(--line); font-size: .72rem; font-weight: 600; color: var(--ink-soft); text-decoration: none; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; transition: background .2s, color .2s, border-color .2s; }
  .ab-mentor-prog a:hover { background: var(--orange); border-color: var(--orange); color: var(--ink); }
  .ab-mentor-label { margin-top: .9rem; font-size: .68rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: var(--muted); }
</style>
@endpush

@section('konten')

@php
  // Tombol di bawah hero: "Semua Tim" + tiap divisi (maks. 4) + tombol ke bagian Mentor.
  $tiles = [['Semua Tim', '#tim', 'semua']];
  foreach ($divisi->take(4) as $d) {
    $tiles[] = [$d, '#tim', $d];
  }
  if ($mentor->isNotEmpty()) $tiles[] = ['Mentor', '#mentor'];
@endphp

{{-- ============ HERO FOTO PENUH (judul & foto dari admin) ============ --}}
@include('pages.tentang.partials.hero-foto', [
  'baris1'  => $hero['baris1'],
  'baris2'  => $hero['baris2'],
  'tombol'  => 'Kenali Tim',
  'href'    => '#tim',
  'tiles'   => $tiles,
  'gambar'  => 'tim.jpg',
  'fotoUrl' => $hero['foto'],
])

{{-- ============ LAPISAN PUTIH (naik menimpa foto) ============ --}}
<div class="ab-sheet">

  {{-- ============ TIM KEPOMPONG ============ --}}
  <section id="tim" class="ab-wrap ab-sec">
    <div class="ab-sec-head center">
      <p class="ab-kicker" data-reveal>Tim Kepompong</p>
      <h2 class="ab-h2" data-split>Orang-orang yang menemani <em>proses bertumbuhmu.</em></h2>
      <p data-reveal>Tim yang berdedikasi mengelola program magang dan mendampingi setiap peserta dari awal hingga akhir.</p>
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

      <div class="ab-grid g4" id="timGrid" data-stagger>
        @foreach($tim as $o)
          @php
            $inisial = collect(preg_split('/\s+/', trim((string) $o->nama)))->filter()->take(2)
                ->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('');
            $foto = $o->fotoUrl();   // foto unggahan admin; kosong -> tampil inisial
          @endphp
          <article class="ab-card ab-tim" data-cat="{{ $o->divisi }}">
            <div class="ab-avatar">
              @if($foto)
                <img src="{{ $foto }}" alt="{{ $o->nama }}" loading="lazy">
              @else
                {{ $inisial }}
              @endif
            </div>
            <div class="ab-tim-body">
              @if(filled($o->divisi)) <span class="ab-badge">{{ $o->divisi }}</span> @endif
              <h4 style="margin-top:.7rem">{{ $o->nama }}</h4>
              <div class="jab">{{ $o->jabatan }}</div>

              @if(filled($o->bio))
                <div class="ab-tim-bio"><div><p>{{ $o->bio }}</p></div></div>
              @endif

              @if(filled($o->linkedin_url))
                <a class="ab-li" href="{{ $o->linkedin_url }}" target="_blank" rel="noopener" aria-label="LinkedIn {{ $o->nama }}">
                  <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.4 20.5h-3.6v-5.6c0-1.3 0-3-1.8-3s-2.1 1.4-2.1 2.9v5.7H9.3V9h3.4v1.6c.5-.9 1.6-1.8 3.4-1.8 3.6 0 4.3 2.4 4.3 5.5v6.2ZM5.3 7.4a2.1 2.1 0 1 1 0-4.1 2.1 2.1 0 0 1 0 4.1Zm1.8 13.1H3.6V9h3.5v11.5Z"/></svg>
                </a>
              @endif
            </div>
          </article>
        @endforeach
      </div>
    @endif
  </section>

  {{-- ============ MENTOR (otomatis dari data program magang) ============ --}}
  @if($mentor->isNotEmpty())
    <section id="mentor" class="ab-wrap ab-sec" style="padding-top:1rem">
      <div class="ab-sec-head center">
        <p class="ab-kicker" data-reveal>Mentor · {{ $mentor->count() }} pembimbing</p>
        <h2 class="ab-h2" data-split>Dibimbing langsung oleh <em>para mentor.</em></h2>
        <p data-reveal>Setiap program magang didampingi mentor yang membimbing peserta selama program berlangsung.</p>
      </div>

      <div class="ab-grid g4" id="mentorGrid" data-stagger>
        @foreach($mentor as $m)
          @php
            $inisial = collect(preg_split('/\s+/', trim($m['nama'])))->filter()->take(2)
                ->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('');
          @endphp
          <article class="ab-card ab-tim">
            <div class="ab-avatar">
              @if($m['foto'])
                <img src="{{ $m['foto'] }}" alt="{{ $m['nama'] }}" loading="lazy">
              @else
                {{ $inisial }}
              @endif
            </div>
            <div class="ab-tim-body">
              <span class="ab-badge ok">Mentor</span>
              <h4 style="margin-top:.7rem">{{ $m['nama'] }}</h4>
              @if(filled($m['jabatan'])) <div class="jab">{{ $m['jabatan'] }}</div> @endif
              @if(filled($m['bidang'])) <div class="jab" style="color:var(--muted);font-size:.78rem">{{ $m['bidang'] }}</div> @endif

              @if(filled($m['bio']))
                <div class="ab-tim-bio"><div><p>{{ $m['bio'] }}</p></div></div>
              @endif

              <div class="ab-mentor-label">Membimbing</div>
              <div class="ab-mentor-prog">
                @foreach($m['program'] as $p)
                  <a href="{{ route('internship.show', $p['id']) }}" title="{{ $p['nama'] }}">{{ $p['nama'] }}</a>
                @endforeach
              </div>

              @if(filled($m['tautan']))
                <a class="ab-li" href="{{ $m['tautan'] }}" target="_blank" rel="noopener" aria-label="LinkedIn {{ $m['nama'] }}">
                  <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.4 20.5h-3.6v-5.6c0-1.3 0-3-1.8-3s-2.1 1.4-2.1 2.9v5.7H9.3V9h3.4v1.6c.5-.9 1.6-1.8 3.4-1.8 3.6 0 4.3 2.4 4.3 5.5v6.2ZM5.3 7.4a2.1 2.1 0 1 1 0-4.1 2.1 2.1 0 0 1 0 4.1Zm1.8 13.1H3.6V9h3.5v11.5Z"/></svg>
                </a>
              @endif
            </div>
          </article>
        @endforeach
      </div>
    </section>
  @endif

  @include('pages.tentang.partials.cta')

</div>{{-- /.ab-sheet --}}

@endsection