{{--
  Detail Lowongan (route: lowongan.show) -> resources/views/pages/lowongan/show.blade.php
  Bisa dibuka siapa saja (guest maupun login). Tombol lamar menyesuaikan status pengguna.
  Variabel dari controller: $lowongan, $kelayakan (null jika bukan pelamar login), $linkProfil
--}}
@php
  $panah = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M7 17 17 7M8 7h9v9"/></svg>';
  $ceklis = '<svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10"/></svg>';
  $silang = '<svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>';
  $user = auth()->user();

  // Daftar ekstensi berkas; menerima format_list berupa array maupun teks "pdf,doc"
  $formatList = fn ($p) => is_array($p->format_list)
      ? $p->format_list
      : array_values(array_filter(array_map('trim', explode(',', (string) $p->format_list))));
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  @include('pages.lowongan._head', ['title' => $lowongan->judul . ' · Lowongan'])
  <style>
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

    .sticker-pill {
      display: inline-flex;
      align-items: center;
      gap: .35rem;
      padding: .3rem .8rem;
      border-radius: 9999px;
      background: #fff;
      color: #111;
      border: 2px solid #111;
      box-shadow: 2px 2px 0 #111;
      font-size: 10px;
      font-weight: 800;
      letter-spacing: .14em;
      text-transform: uppercase;
    }

    .gm-card {
      background: #fff;
      border: 2px solid #111;
      border-radius: 1.75rem;
      box-shadow: 5px 5px 0 #111;
    }

    .gm-card-warm {
      background: linear-gradient(155deg, #fff7ed 0%, #ffffff 55%, #ffedd5 135%);
      border: 2px solid #111;
      border-radius: 1.75rem;
      box-shadow: 6px 6px 0 #111;
    }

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
  </style>
</head>
<body class="gm-lowongan-theme overflow-x-hidden font-sans text-zinc-900 antialiased">

@include('partials.navbar')

<main class="relative z-10 pt-28">
  <section class="mx-auto max-w-7xl px-6 pb-24 md:px-10">

    <a href="{{ route('lowongan.index') }}" class="press inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-extrabold text-zinc-900 hover:bg-orange-100">
      <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
      Semua lowongan
    </a>

    @if(session('success'))
      <div class="mt-5 rounded-2xl border-2 border-zinc-900 bg-[#e9f56b] px-5 py-4 text-sm font-bold text-zinc-900 shadow-[4px_4px_0_#111]" role="status">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="mt-5 rounded-2xl border-2 border-zinc-900 bg-rose-100 px-5 py-4 text-sm font-bold text-rose-900 shadow-[4px_4px_0_#111]" role="alert">{{ session('error') }}</div>
    @endif

    {{-- Header --}}
    <header class="gm-card-warm relative mt-6 overflow-hidden p-6 md:p-8">
      <div class="pattern-dots pointer-events-none absolute inset-0 opacity-60" aria-hidden="true"></div>
      <div class="relative flex flex-col gap-6 md:flex-row md:items-center">
        <div class="grid h-20 w-20 shrink-0 place-items-center rounded-3xl border-2 border-zinc-900 font-head text-4xl font-extrabold shadow-[4px_4px_0_#111] {{ $lowongan->is_mendesak ? 'bg-orange-500 text-white' : 'bg-zinc-900 text-white' }}" style="rotate:-2deg">
          {{ $lowongan->huruf }}
        </div>
        <div class="min-w-0">
          <div class="flex flex-wrap items-center gap-2">
            <span class="sticker-pill">
              <span class="h-2 w-2 rounded-full bg-orange-500"></span>
              Lowongan Kerja · PT Equityworld Futures
            </span>
            @if($lowongan->is_mendesak && $lowongan->sedang_buka)
              <span class="rounded-full border-2 border-zinc-900 bg-[#e9f56b] px-3 py-0.5 text-[10px] font-extrabold tracking-wider text-zinc-900 shadow-[2px_2px_0_#111]" style="rotate:2deg">URGENT</span>
            @endif
          </div>
          <h1 class="mt-3 break-words font-head text-3xl font-extrabold leading-[1.2] tracking-tight text-zinc-900 md:text-5xl">{{ $lowongan->judul }}</h1>
          <div class="mt-4 flex flex-wrap gap-2 text-[12px] font-bold">
            <span class="rounded-full border-2 border-zinc-900 bg-white px-3.5 py-1 text-zinc-900 shadow-[2px_2px_0_#111]">Surabaya · On-Site</span>
            <span class="rounded-full border-2 border-zinc-900 bg-[#ffedd5] px-3.5 py-1 text-zinc-900 shadow-[2px_2px_0_#111]">Full-Time</span>
            <span class="rounded-full border-2 border-zinc-900 bg-[#e9f56b] px-3.5 py-1 text-zinc-900 shadow-[2px_2px_0_#111]">{{ $lowongan->status_label }}</span>
          </div>
        </div>
      </div>
    </header>

    <div class="mt-10 grid gap-8 lg:grid-cols-[1fr_22rem]">

      {{-- ====== Konten ====== --}}
      <div class="space-y-8">
        <dl class="grid grid-cols-2 gap-4 text-sm md:grid-cols-4">
          <div class="rounded-2xl border-2 border-zinc-900 bg-white p-4 shadow-[4px_4px_0_#111]" style="background:linear-gradient(155deg,#ffffff 0%,#fff7ed 135%)">
            <dt class="text-[11px] font-bold uppercase tracking-wider text-zinc-500">Gaji</dt>
            <dd class="mt-1.5 font-head text-lg font-extrabold text-orange-600">{{ $lowongan->gaji_label }}</dd>
          </div>
          <div class="rounded-2xl border-2 border-zinc-900 bg-white p-4 shadow-[4px_4px_0_#111]" style="background:linear-gradient(155deg,#ffffff 0%,#ffedd5 135%)">
            <dt class="text-[11px] font-bold uppercase tracking-wider text-zinc-500">Posisi tersedia</dt>
            <dd class="mt-1.5 font-head text-lg font-extrabold text-zinc-900">{{ $lowongan->sisa_kuota ?? 0 }} posisi</dd>
          </div>
          <div class="rounded-2xl border-2 border-zinc-900 bg-white p-4 shadow-[4px_4px_0_#111]">
            <dt class="text-[11px] font-bold uppercase tracking-wider text-zinc-500">Dibuka</dt>
            <dd class="mt-1.5 font-bold text-zinc-900">{{ optional($lowongan->tgl_buka)->translatedFormat('d M Y') ?? '-' }}</dd>
          </div>
          <div class="rounded-2xl border-2 border-zinc-900 bg-white p-4 shadow-[4px_4px_0_#111]">
            <dt class="text-[11px] font-bold uppercase tracking-wider text-zinc-500">Ditutup</dt>
            <dd class="mt-1.5 font-bold text-zinc-900">{{ optional($lowongan->tgl_tutup)->translatedFormat('d M Y') ?? 'Hingga terisi' }}</dd>
          </div>
        </dl>

        <section class="gm-card p-6 md:p-7">
          <span class="sticker-pill" style="rotate:-1deg">Rincian Peran</span>
          <h2 class="mt-3 font-head text-2xl font-bold tracking-tight text-zinc-900">Deskripsi pekerjaan</h2>
          @if(count($lowongan->deskripsi_list) > 1)
            <ul class="mt-4 space-y-3 text-[15px] leading-relaxed text-zinc-700">
              @foreach($lowongan->deskripsi_list as $baris)
                <li class="flex gap-3">
                  <span class="mt-2 h-2 w-2 shrink-0 rounded-full border border-zinc-900 bg-orange-500"></span>
                  <span>{{ $baris }}</span>
                </li>
              @endforeach
            </ul>
          @else
            <p class="mt-4 text-[15px] leading-relaxed text-zinc-700">{{ $lowongan->deskripsi }}</p>
          @endif
        </section>

        @if(count($lowongan->kualifikasi_list))
          <section class="gm-card p-6 md:p-7" style="background:linear-gradient(160deg,#ffffff 0%,#fff7ed 140%)">
            <span class="sticker-pill" style="rotate:1deg">Kriteria Kandidat</span>
            <h2 class="mt-3 font-head text-2xl font-bold tracking-tight text-zinc-900">Kualifikasi</h2>
            <ul class="mt-4 space-y-3 text-[15px] leading-relaxed text-zinc-700">
              @foreach($lowongan->kualifikasi_list as $baris)
                <li class="flex gap-3">
                  <span class="mt-2 h-2 w-2 shrink-0 rounded-full border border-zinc-900 bg-[#e9f56b]"></span>
                  <span>{{ $baris }}</span>
                </li>
              @endforeach
            </ul>
          </section>
        @endif

        @if($lowongan->persyaratan->isNotEmpty())
          <section class="gm-card p-6 md:p-7">
            <span class="sticker-pill" style="rotate:-1deg">Dokumen Lamaran</span>
            <h2 class="mt-3 font-head text-2xl font-bold tracking-tight text-zinc-900">Berkas yang perlu disiapkan</h2>
            <p class="mt-1 text-sm text-zinc-600">Berkas ini diunggah saat mengisi formulir pendaftaran.</p>
            <div class="mt-4 grid gap-3.5 sm:grid-cols-2">
              @foreach($lowongan->persyaratan as $p)
                <div class="rounded-2xl border-2 border-zinc-900 bg-[#fff7ed] p-4 shadow-[3px_3px_0_#111]">
                  <div class="flex items-center justify-between gap-3">
                    <p class="text-sm font-bold text-zinc-900">{{ $p->nama_berkas }}</p>
                    <span class="shrink-0 rounded-full border border-zinc-900 px-2.5 py-0.5 text-[10px] font-extrabold {{ $p->wajib ? 'bg-[#e9f56b] text-zinc-900' : 'bg-white text-zinc-600' }}">{{ $p->wajib ? 'WAJIB' : 'OPSIONAL' }}</span>
                  </div>
                  <p class="mt-1.5 text-xs text-zinc-600">
                    {{ $p->keterangan ?: 'Format ' . strtoupper(implode(', ', $formatList($p))) }} · maks 5,0 MB
                  </p>
                </div>
              @endforeach
            </div>
          </section>
        @endif

        <p class="pattern-dots flex items-start gap-3 rounded-[1.5rem] border-2 border-zinc-900 bg-[#fed7aa] p-4 text-xs font-medium leading-relaxed text-zinc-900 shadow-[4px_4px_0_#111]">
          <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full border-2 border-zinc-900 bg-orange-500 text-white">{!! $ceklis !!}</span>
          <span><strong class="font-extrabold text-zinc-900">Rekrutmen 100% gratis.</strong> Kami tidak pernah meminta biaya akomodasi, transportasi, atau biaya apa pun kepada kandidat.</span>
        </p>
      </div>

      {{-- ====== Sidebar lamar ====== --}}
      <aside class="lg:sticky lg:top-24 lg:self-start">
        <div class="rounded-[1.75rem] border-2 border-zinc-900 bg-white p-6 shadow-[6px_6px_0_#111]" style="background:linear-gradient(160deg,#fff7ed 0%,#ffffff 65%,#ffedd5 140%)">
          <span class="sticker-pill" style="rotate:-2deg">Lamar posisi ini</span>
          <p class="mt-3 font-head text-xl font-extrabold text-zinc-900">{{ $lowongan->judul }}</p>
          <p class="mt-1 inline-block rounded-full border border-zinc-900 bg-[#e9f56b] px-3 py-0.5 text-[11px] font-bold text-zinc-900">{{ $lowongan->status_label }}</p>

          <div class="mt-5">
            {{-- 1. Lowongan sudah tutup --}}
            @if(! $lowongan->sedang_buka)
              <button type="button" disabled class="w-full cursor-not-allowed rounded-full border-2 border-zinc-400 bg-zinc-200 px-8 py-3.5 text-sm font-bold text-zinc-500">Pendaftaran ditutup</button>

            {{-- 2. Guest --}}
            @elseif(! $user)
              <a href="{{ route('login', ['redirect' => route('lowongan.apply', $lowongan->id_lowongan)]) }}" class="press flex items-center justify-center gap-2 rounded-full bg-orange-500 px-8 py-3.5 text-sm font-bold text-white hover:bg-zinc-900">
                Masuk untuk melamar {!! $panah !!}
              </a>
              <p class="mt-3 text-xs leading-relaxed text-zinc-600">Untuk melamar kamu wajib punya akun dan melengkapi profil serta berkas persyaratan.</p>
              <a href="{{ route('register') }}" class="press dk mt-3 flex items-center justify-center rounded-full bg-white px-8 py-3 text-sm font-bold text-zinc-900 hover:bg-[#e9f56b]">Belum punya akun? Daftar</a>

            {{-- 3. Login tapi bukan pelamar --}}
            @elseif(! $user->isPelamar())
              <p class="rounded-2xl border-2 border-zinc-900 bg-white px-4 py-3 text-xs font-bold text-zinc-700">Akun {{ $user->role->nama_role ?? '' }} tidak dapat melamar. Gunakan akun pelamar.</p>

            {{-- 4. Sudah melamar --}}
            @elseif($kelayakan['sudah_melamar'])
              <p class="flex items-center gap-2 rounded-2xl border-2 border-zinc-900 bg-[#e9f56b] px-4 py-3 text-sm font-bold text-zinc-900 shadow-[3px_3px_0_#111]">
                <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full border border-zinc-900 bg-white text-zinc-900">{!! $ceklis !!}</span>
                Kamu sudah melamar lowongan ini
              </p>

            {{-- 5. Profil belum lengkap --}}
            @elseif(! $kelayakan['profil_lengkap'])
              <div class="rounded-2xl border-2 border-zinc-900 bg-white p-4 shadow-[3px_3px_0_#111]">
                <p class="text-sm font-extrabold text-zinc-900">Lengkapi profil dulu</p>
                <p class="mt-1 text-xs text-zinc-600">Data berikut belum terisi:</p>
                <ul class="mt-3 space-y-1.5">
                  @foreach($kelayakan['profil_kurang'] as $k)
                    <li class="flex items-center gap-2 text-xs font-bold text-rose-600">
                      <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full border border-zinc-900 bg-rose-100 text-rose-700">{!! $silang !!}</span>
                      {{ $k }}
                    </li>
                  @endforeach
                </ul>
              </div>
              <a href="{{ $linkProfil }}" class="press dk mt-3 flex items-center justify-center rounded-full bg-zinc-900 px-8 py-3.5 text-sm font-bold text-white hover:bg-orange-500">Lengkapi profil</a>

            {{-- 6. Siap melamar --}}
            @else
              <p class="mb-3 flex items-center gap-2 text-xs font-bold text-zinc-900">
                <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full border border-zinc-900 bg-[#e9f56b] text-zinc-900">{!! $ceklis !!}</span>
                Profilmu sudah lengkap
              </p>
              <a href="{{ route('lowongan.apply', $lowongan->id_lowongan) }}" class="press flex items-center justify-center gap-2 rounded-full bg-orange-500 px-8 py-3.5 text-sm font-bold text-white hover:bg-zinc-900">
                Lamar sekarang {!! $panah !!}
              </a>
            @endif
          </div>
        </div>
      </aside>
    </div>
  </section>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<div class="relative z-30 bg-white">
  @include('partials.footer')
</div>
</body>
</html>