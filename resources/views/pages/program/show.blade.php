@php
    $panah = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M7 17 17 7M8 7h9v9"/></svg>';

    $ceklis = '<svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10"/></svg>';

    $user = auth()->user();

    $isPelamar = $user && $user->isPelamar();
    $isGuest = !$user;

    $formatList = fn ($p) => is_array($p->format_list)
        ? $p->format_list
        : array_values(array_filter(array_map(
            'trim',
            explode(',', (string) ($p->format_file ?? $p->format_list))
        )));

    $inisial = mb_strtoupper(
        mb_substr($program->nama_program, 0, 1)
    );

    $tanggal = fn ($value) => $value
        ? \Carbon\Carbon::parse($value)->translatedFormat('d M Y')
        : '-';
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('pages.lowongan._head', [
        'title' => $program->nama_program . ' · Program Magang'
    ])
    <style>
        body.gm-home-theme {
            background-color: #faf9fc;
            background-image:
                linear-gradient(rgba(17, 17, 17, .035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(17, 17, 17, .035) 1px, transparent 1px);
            background-size: 36px 36px;
            color: #18181b;
        }
        .gm-card {
            background: #fff;
            border: 2px solid #111;
            border-radius: 1.5rem;
            box-shadow: 5px 5px 0 #111;
        }
        .gm-card-soft {
            background: #fff7ed;
            border: 2px solid #111;
            border-radius: 1.5rem;
            box-shadow: 5px 5px 0 #111;
        }
        .gm-btn-orange {
            background: #f97316;
            color: #fff;
            border: 2px solid #111;
            box-shadow: 3px 3px 0 #111;
            transition: transform .2s, box-shadow .2s, background .2s, color .2s;
        }
        .gm-btn-orange:hover {
            background: #111;
            color: #fff;
            transform: translate(-1px, -1px);
            box-shadow: 4px 4px 0 #f97316;
        }
        .gm-btn-light {
            background: #fff;
            color: #111;
            border: 2px solid #111;
            box-shadow: 3px 3px 0 #111;
            transition: transform .2s, box-shadow .2s, background .2s;
        }
        .gm-btn-light:hover {
            background: #ffedd5;
            transform: translate(-1px, -1px);
            box-shadow: 4px 4px 0 #111;
        }
    </style>
</head>

<body class="gm-home-theme overflow-x-hidden font-sans text-zinc-900 antialiased">

@include('partials.navbar')

<main class="relative z-10 pt-28">

    <section class="mx-auto max-w-7xl px-6 pb-24 md:px-10">

        {{-- KEMBALI --}}
        <a
            href="{{ route('internship.index') }}"
            class="inline-flex items-center gap-2 rounded-full border-2 border-zinc-900 bg-white px-4 py-2 text-xs font-bold text-zinc-900 shadow-[3px_3px_0_#111] transition hover:-translate-x-0.5 hover:bg-orange-100"
        >
            <svg
                class="h-4 w-4"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2.4"
                stroke-linecap="round"
                stroke-linejoin="round"
            >
                <path d="m15 18-6-6 6-6"/>
            </svg>

            Semua program magang
        </a>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div
                class="mt-5 rounded-2xl border-2 border-zinc-900 bg-emerald-100 px-5 py-4 text-sm font-semibold text-zinc-900 shadow-[4px_4px_0_#111]"
                role="status"
            >
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div
                class="mt-5 rounded-2xl border-2 border-zinc-900 bg-rose-100 px-5 py-4 text-sm font-semibold text-rose-900 shadow-[4px_4px_0_#111]"
                role="alert"
            >
                {{ session('error') }}
            </div>
        @endif

        {{-- HEADER PROGRAM --}}
        <header class="gm-card mt-6 flex flex-col gap-6 p-6 md:flex-row md:items-center md:p-8">

            <div class="grid h-20 w-20 shrink-0 place-items-center rounded-3xl border-2 border-zinc-900 bg-orange-500 font-head text-4xl font-extrabold text-white shadow-[4px_4px_0_#111]">
                {{ $inisial }}
            </div>

            <div class="min-w-0">

                <div class="flex flex-wrap items-center gap-2">

                    <span class="rounded-full border border-zinc-900 bg-orange-100 px-3 py-0.5 text-[10px] font-bold uppercase tracking-[.16em] text-orange-600">
                        PROGRAM MAGANG
                    </span>

                    @if($program->status === 'dibuka')
                        <span class="rounded-full border border-zinc-900 bg-[#e9f56b] px-2.5 py-0.5 text-[10px] font-bold tracking-wider text-zinc-900">
                            PENDAFTARAN DIBUKA
                        </span>
                    @else
                        <span class="rounded-full border border-zinc-900 bg-zinc-100 px-2.5 py-0.5 text-[10px] font-bold tracking-wider text-zinc-600">
                            {{ strtoupper($program->status) }}
                        </span>
                    @endif

                </div>

                <h1 class="mt-2 break-words font-head text-3xl font-extrabold tracking-tight text-zinc-900 md:text-5xl">
                    {{ $program->nama_program }}
                </h1>

                <div class="mt-4 flex flex-wrap gap-2 text-[12px] font-bold">

                    <span class="rounded-full border-2 border-zinc-900 bg-[#fff7ed] px-3.5 py-1 text-zinc-900">
                        PT Equityworld Futures
                    </span>

                    <span class="rounded-full border-2 border-zinc-900 bg-white px-3.5 py-1 text-zinc-900">
                        Program Magang
                    </span>

                    <span class="rounded-full border-2 border-zinc-900 bg-white px-3.5 py-1 text-zinc-900">
                        {{ ucfirst($program->status) }}
                    </span>

                </div>

            </div>

        </header>

        <div class="mt-10 grid gap-8 lg:grid-cols-[1fr_22rem]">

            {{-- =========================================
                 KONTEN UTAMA
            ========================================== --}}
            <div class="space-y-8">

                {{-- INFORMASI RINGKAS --}}
                <dl class="grid grid-cols-2 gap-4 text-sm md:grid-cols-4">

                    <div class="rounded-2xl border-2 border-zinc-900 bg-white p-4 shadow-[4px_4px_0_#111]">
                        <dt class="text-[11px] font-bold uppercase tracking-wider text-zinc-500">
                            Kuota peserta
                        </dt>

                        <dd class="mt-1.5 font-head text-xl font-extrabold text-orange-500">
                            {{ $program->sisa_kuota ?? 0 }} posisi
                        </dd>
                    </div>

                    <div class="rounded-2xl border-2 border-zinc-900 bg-white p-4 shadow-[4px_4px_0_#111]">
                        <dt class="text-[11px] font-bold uppercase tracking-wider text-zinc-500">
                            Durasi program
                        </dt>

                        <dd class="mt-1.5 font-head text-xl font-extrabold text-zinc-900">
                            {{ $program->durasi_hari
                                ? $program->durasi_hari . ' hari'
                                : 'Fleksibel' }}
                        </dd>
                    </div>

                    <div class="rounded-2xl border-2 border-zinc-900 bg-white p-4 shadow-[4px_4px_0_#111]">
                        <dt class="text-[11px] font-bold uppercase tracking-wider text-zinc-500">
                            Dibuka
                        </dt>

                        <dd class="mt-1.5 font-bold text-zinc-900">
                            {{ $tanggal($program->tgl_buka) }}
                        </dd>
                    </div>

                    <div class="rounded-2xl border-2 border-zinc-900 bg-white p-4 shadow-[4px_4px_0_#111]">
                        <dt class="text-[11px] font-bold uppercase tracking-wider text-zinc-500">
                            Ditutup
                        </dt>

                        <dd class="mt-1.5 font-bold text-zinc-900">
                            {{ $tanggal($program->tgl_tutup) }}
                        </dd>
                    </div>

                </dl>

                {{-- PERIODE MAGANG --}}
                <section class="gm-card p-6 md:p-7">

                    <p class="text-[10px] font-bold uppercase tracking-[.2em] text-orange-500">
                        JADWAL <span class="text-zinc-900">PELAKSANAAN</span>
                    </p>
                    <h2 class="mt-1 font-head text-2xl font-bold tracking-tight text-zinc-900">
                        Periode Pelaksanaan Magang
                    </h2>

                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div class="rounded-2xl border-2 border-zinc-900 bg-[#fff7ed] p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-zinc-500">
                                Tanggal mulai
                            </p>

                            <p class="mt-1 text-base font-bold text-zinc-900">
                                {{ $tanggal($program->tgl_mulai) }}
                            </p>
                        </div>

                        <div class="rounded-2xl border-2 border-zinc-900 bg-[#fff7ed] p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-zinc-500">
                                Tanggal selesai
                            </p>

                            <p class="mt-1 text-base font-bold text-zinc-900">
                                {{ $tanggal($program->tgl_selesai) }}
                            </p>
                        </div>

                    </div>

                </section>

                {{-- MENTOR PROGRAM --}}
                @if($program->nama_mentor)
                    <section class="gm-card p-6 md:p-7">

                        <p class="text-[10px] font-bold uppercase tracking-[.2em] text-orange-500">
                            PENDAMPINGAN <span class="text-zinc-900">MENTOR</span>
                        </p>
                        <h2 class="mt-1 font-head text-2xl font-bold tracking-tight text-zinc-900">
                            Mentor Program
                        </h2>

                        <div class="mt-4 flex items-center gap-4 rounded-2xl border-2 border-zinc-900 bg-[#faf9fc] p-5">

                            <div class="grid h-12 w-12 shrink-0 place-items-center rounded-full border-2 border-zinc-900 bg-orange-100 text-orange-600">
                                <svg
                                    class="h-5 w-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-zinc-500">
                                    Mentor Magang
                                </p>

                                <p class="mt-1 break-words text-base font-bold text-zinc-900">
                                    {{ $program->nama_mentor }}
                                </p>
                            </div>

                        </div>

                    </section>
                @endif

                {{-- DESKRIPSI --}}
                <section class="gm-card p-6 md:p-7">

                    <p class="text-[10px] font-bold uppercase tracking-[.2em] text-orange-500">
                        RINCIAN <span class="text-zinc-900">PROGRAM</span>
                    </p>
                    <h2 class="mt-1 font-head text-2xl font-bold tracking-tight text-zinc-900">
                        Deskripsi &amp; Jobdesk
                    </h2>

                    <div class="mt-4 whitespace-pre-line break-words text-[15px] leading-relaxed text-zinc-700">
                        {{ $program->deskripsi ?: 'Deskripsi program belum tersedia.' }}
                    </div>

                </section>

                {{-- SILABUS --}}
                <section class="gm-card p-6 md:p-7">

                    <p class="text-[10px] font-bold uppercase tracking-[.2em] text-orange-500">
                        KURIKULUM <span class="text-zinc-900">MATERI</span>
                    </p>
                    <h2 class="mt-1 font-head text-2xl font-bold tracking-tight text-zinc-900">
                        Silabus Program
                    </h2>

                    <p class="mt-1 text-sm text-zinc-600">
                        Pelajari materi dan kegiatan yang akan dijalani selama program magang.
                    </p>

                    @if($silabusAda && $silabusUrl)

                        <div class="mt-4 flex flex-col gap-4 rounded-2xl border-2 border-zinc-900 bg-[#fff7ed] p-4 sm:flex-row sm:items-center sm:justify-between">

                            <div class="flex min-w-0 items-center gap-3">

                                <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl border-2 border-zinc-900 bg-white text-xl">
                                    📄
                                </div>

                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-zinc-900">
                                        Silabus Program Magang
                                    </p>

                                    <p class="mt-1 truncate text-xs text-zinc-600">
                                        {{ basename($program->silabus) }}
                                    </p>
                                </div>

                            </div>

                            <a
                                href="{{ $silabusUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="gm-btn-orange inline-flex shrink-0 items-center justify-center gap-2 rounded-full px-5 py-3 text-xs font-bold"
                            >
                                Lihat Silabus
                                {!! $panah !!}
                            </a>

                        </div>

                    @else

                        <div class="mt-4 rounded-2xl border-2 border-dashed border-zinc-900/30 bg-[#faf9fc] p-4">
                            <p class="text-sm text-zinc-500">
                                Silabus program belum tersedia.
                            </p>
                        </div>

                    @endif

                </section>

                {{-- PERSYARATAN BERKAS --}}
                @if($program->persyaratan->isNotEmpty())

                    <section class="gm-card p-6 md:p-7">

                        <p class="text-[10px] font-bold uppercase tracking-[.2em] text-orange-500">
                            DOKUMEN <span class="text-zinc-900">PENDAFTARAN</span>
                        </p>
                        <h2 class="mt-1 font-head text-2xl font-bold tracking-tight text-zinc-900">
                            Berkas yang Perlu Disiapkan
                        </h2>

                        <p class="mt-1 text-sm text-zinc-600">
                            Berkas berikut perlu diunggah saat mengisi formulir pendaftaran.
                        </p>

                        <div class="mt-4 grid gap-3 sm:grid-cols-2">

                            @foreach($program->persyaratan as $p)

                                <div class="rounded-2xl border-2 border-zinc-900 bg-[#faf9fc] p-4">

                                    <div class="flex items-center justify-between gap-3">

                                        <p class="text-sm font-bold text-zinc-900">
                                            {{ $p->nama_berkas }}
                                        </p>

                                        <span class="shrink-0 rounded-full border border-zinc-900 px-2.5 py-0.5 text-[10px] font-bold {{ $p->wajib ? 'bg-[#e9f56b] text-zinc-900' : 'bg-white text-zinc-600' }}">
                                            {{ $p->wajib ? 'WAJIB' : 'OPSIONAL' }}
                                        </span>

                                    </div>

                                    <p class="mt-1.5 text-xs text-zinc-600">
                                        {{ $p->keterangan ?: 'Format ' . strtoupper(implode(', ', $formatList($p))) }}
                                        · maks {{ number_format(($p->maks_kb_attr ?? 5120) / 1024, 1, ',', '.') }} MB
                                    </p>

                                </div>

                            @endforeach

                        </div>

                    </section>

                @endif

                {{-- INFORMASI GRATIS --}}
                <p class="flex items-start gap-3 rounded-[1.5rem] border-2 border-zinc-900 bg-orange-100 p-4 text-xs leading-relaxed text-zinc-800 shadow-[4px_4px_0_#111]">

                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full border-2 border-zinc-900 bg-white text-zinc-900">
                        {!! $ceklis !!}
                    </span>

                    <span>
                        <strong class="font-bold text-zinc-900">Pendaftaran 100% gratis.</strong>
                        PT Equityworld Futures tidak pernah meminta biaya pendaftaran atau biaya apa pun kepada peserta magang.
                    </span>

                </p>

            </div>

            {{-- =========================================
                 SIDEBAR PENDAFTARAN
            ========================================== --}}
            <aside class="lg:sticky lg:top-24 lg:self-start">

                <div class="gm-card-soft p-6">

                    <span class="inline-block rounded-full border border-zinc-900 bg-white px-3 py-0.5 text-[10px] font-bold uppercase tracking-[.14em] text-orange-600">
                        Pendaftaran program
                    </span>

                    <p class="mt-2.5 font-head text-xl font-extrabold text-zinc-900">
                        {{ $program->nama_program }}
                    </p>

                    <p class="mt-1 text-xs font-semibold text-zinc-600">
                        Status: {{ ucfirst($program->status) }}
                    </p>

                    <div class="mt-5">

                        {{-- 1. PROGRAM SUDAH DITUTUP --}}
                        @if($program->status !== 'dibuka')

                            <button
                                type="button"
                                disabled
                                class="w-full cursor-not-allowed rounded-full border-2 border-zinc-400 bg-zinc-200 px-8 py-3.5 text-sm font-bold text-zinc-500"
                            >
                                Pendaftaran ditutup
                            </button>

                        {{-- 2. GUEST --}}
                        @elseif($isGuest)

                            <a
                                href="{{ route('login') }}"
                                class="gm-btn-orange flex items-center justify-center gap-2 rounded-full px-8 py-3.5 text-sm font-bold"
                            >
                                Masuk untuk mendaftar
                                {!! $panah !!}
                            </a>

                            <p class="mt-3 text-xs leading-relaxed text-zinc-600">
                                Untuk mendaftar, kamu wajib memiliki akun pelamar dan melengkapi profil serta berkas persyaratan.
                            </p>

                            <a
                                href="{{ route('register') }}"
                                class="gm-btn-light mt-3 flex items-center justify-center rounded-full px-8 py-3 text-sm font-bold"
                            >
                                Belum punya akun? Daftar
                            </a>

                        {{-- 3. LOGIN TAPI BUKAN PELAMAR --}}
                        @elseif(!$isPelamar)

                            <p class="rounded-2xl border-2 border-zinc-900 bg-white px-4 py-3 text-xs font-semibold text-zinc-700">
                                Akun {{ $user->role->nama_role ?? '' }} tidak dapat mendaftar program magang. Gunakan akun pelamar.
                            </p>

                        {{-- 4. PELAMAR --}}
                        @else

                            <p class="mb-3 text-xs leading-relaxed text-zinc-600">
                                Pastikan profil dan seluruh berkas persyaratan sudah kamu siapkan sebelum mendaftar.
                            </p>

                            <a
                                href="{{ route('pelamar.lamaran.create', [
                                    'id_program' => $program->id_program
                                ]) }}"
                                class="gm-btn-orange flex items-center justify-center gap-2 rounded-full px-8 py-3.5 text-sm font-bold"
                            >
                                Daftar Sekarang
                                {!! $panah !!}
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