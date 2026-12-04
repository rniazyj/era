<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan SQL - Galeri Magang</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif']
                    },
                    colors: {
                        paper: '#faf9fc',
                        ewforange: '#f97316'
                    }
                }
            }
        };
    </script>

    <style>
        .soft-card {
            background: #fff;
            border: 1px solid rgba(24,24,27,.06);
            box-shadow: 0 8px 28px rgba(24,24,27,.05);
        }

        .lift {
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .lift:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 32px rgba(24,24,27,.10);
        }

        details summary {
            cursor: pointer;
            list-style: none;
        }

        details summary::-webkit-details-marker {
            display: none;
        }

        .sql-code {
            white-space: pre;
            overflow-x: auto;
            tab-size: 4;
        }

        @media (prefers-reduced-motion: reduce) {
            .lift { transition: none; }
        }
    </style>
</head>

<body class="bg-paper text-zinc-900 font-sans antialiased overflow-x-hidden">
<div class="flex min-h-screen flex-col lg:flex-row">

    @include('partials.sidebar')

    <main class="min-w-0 w-full flex-1 px-4 sm:px-6 md:px-8 lg:px-10 pt-20 sm:pt-6 lg:pt-7 pb-16">

        <div class="mx-auto w-full max-w-7xl space-y-6">

            
{{-- HEADER --}}
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <p class="text-[11px] font-bold uppercase tracking-wider text-orange-600">
            Galeri Magang
        </p>
        <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-zinc-900">
            Laporan SQL
        </h1>
        <p class="mt-1 text-xs text-zinc-500">
            Laporan data rekrutmen berdasarkan penerapan teknik query SQL.
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-2">

        {{-- Export Excel --}}
        <a href="{{ route('admin.laporan.export.excel') }}"
           class="inline-flex translate-y-8 items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-700 hover:shadow-md">
            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                 stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M4 4h10l6 6v10H4z"/>
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M14 4v6h6M8 14l4 5m0-5l-4 5"/>
            </svg>
            Export Excel
        </a>

        {{-- Export PDF --}}
        <a href="{{ route('admin.laporan.export.pdf') }}"
           class="inline-flex translate-y-8 items-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-red-700 hover:shadow-md">
            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                 stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M6 2h9l5 5v15H6z"/>
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M14 2v6h6M8 15h2a1.5 1.5 0 010 3H8zm6 3v-3h1a1.5 1.5 0 010 3h-1z"/>
            </svg>
            Export PDF
        </a>

        {{-- Status Database --}}
        <span class="inline-flex translate-y-8 items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-4 py-2 text-[10px] font-bold text-orange-700">
            <span class="h-2 w-2 rounded-full bg-orange-500"></span>
            Data Database
        </span>

    </div>
</div>


            {{-- INFORMASI --}}
            <section class="relative overflow-hidden rounded-[1.75rem] border border-orange-200/70 bg-gradient-to-br from-orange-100 via-orange-50 to-amber-50 p-5 sm:p-7">
                <div class="pointer-events-none absolute -right-8 -top-10 h-40 w-40 rounded-full bg-orange-300/30"></div>
                <div class="relative max-w-3xl">
                    <p class="text-xs font-bold uppercase tracking-wider text-orange-700">
                        Analisis Data Rekrutmen
                    </p>
                    <h2 class="mt-2 text-xl sm:text-2xl font-extrabold tracking-tight">
                        Eksplorasi Data Menggunakan Query SQL
                    </h2>
                    <p class="mt-2 text-xs leading-relaxed text-zinc-600">
                        Halaman ini menyajikan hasil pengolahan data lamaran, pelamar,
                        lowongan kerja, dan program magang menggunakan JOIN, Subquery,
                        Agregasi, serta Common Table Expression (CTE).
                    </p>
                </div>
            </section>

            {{-- RINGKASAN --}}
            <section class="grid grid-cols-2 gap-4 xl:grid-cols-4">
                <div class="soft-card lift rounded-3xl p-4">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-orange-50 text-orange-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                        </svg>
                    </span>
                    <p class="mt-3 text-2xl font-extrabold">{{ count($laporanJoin) }}</p>
                    <p class="text-[11px] font-semibold text-zinc-400">Data Lamaran (JOIN)</p>
                </div>

                <div class="soft-card lift rounded-3xl p-4">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-50 text-amber-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m7-10a4 4 0 100-8 4 4 0 000 8zm10 1v6m3-3h-6"/>
                        </svg>
                    </span>
                    <p class="mt-3 text-2xl font-extrabold">{{ count($laporanSubquery) }}</p>
                    <p class="text-[11px] font-semibold text-zinc-400">Pelamar di Atas Rata-rata</p>
                </div>

                <div class="soft-card lift rounded-3xl p-4">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-orange-50 text-orange-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M18 17V9m-5 8V5m-5 12v-5"/>
                        </svg>
                    </span>
                    <p class="mt-3 text-2xl font-extrabold">{{ count($laporanAgregasi) }}</p>
                    <p class="text-[11px] font-semibold text-zinc-400">Kelompok Data Agregasi</p>
                </div>

                <div class="soft-card lift rounded-3xl p-4">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-50 text-amber-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16M8 3v18m8-18v18"/>
                        </svg>
                    </span>
                    <p class="mt-3 text-2xl font-extrabold">{{ count($laporanCte) }}</p>
                    <p class="text-[11px] font-semibold text-zinc-400">Posisi dalam CTE</p>
                </div>
            </section>

            {{-- 1. JOIN --}}
            <section id="laporan-join" class="soft-card overflow-hidden rounded-[1.75rem]">
                <div class="border-b border-zinc-100 p-5 sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-blue-50 text-blue-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8m-8 5h8m-8 5h8M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/>
                                </svg>
                            </span>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-base font-extrabold">Laporan JOIN</h2>
                                    <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[9px] font-bold text-blue-700">INNER JOIN & LEFT JOIN</span>
                                </div>
                                <p class="mt-1 text-[11px] text-zinc-400">
                                    Menggabungkan data pelamar dengan informasi lamaran dan posisi yang dipilih.
                                </p>
                            </div>
                        </div>
                        <span class="rounded-full bg-zinc-100 px-3 py-1.5 text-[10px] font-bold text-zinc-600">
                            {{ count($laporanJoin) }} data
                        </span>
                    </div>
                </div>

                <div class="p-5 sm:p-6">
                    <div class="mb-4 overflow-x-auto">
                        <table class="w-full min-w-[760px] text-left text-xs">
                            <thead>
                                <tr class="border-b border-zinc-100 text-[10px] uppercase tracking-wide text-zinc-400">
                                    <th class="pb-3 pr-4">Pelamar</th>
                                    <th class="pb-3 pr-4">Posisi</th>
                                    <th class="pb-3 pr-4">Jenis</th>
                                    <th class="pb-3 pr-4">Tanggal Pengajuan</th>
                                    <th class="pb-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100">
                                @forelse($laporanJoin as $item)
                                    <tr>
                                        <td class="py-3 pr-4">
                                            <p class="font-bold text-zinc-800">{{ $item->nama_pelamar }}</p>
                                            <p class="mt-0.5 text-[10px] text-zinc-400">{{ $item->email }}</p>
                                        </td>
                                        <td class="py-3 pr-4 font-semibold text-zinc-700">{{ $item->posisi }}</td>
                                        <td class="py-3 pr-4">
                                            <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $item->jenis === 'Magang' ? 'bg-orange-50 text-orange-700' : 'bg-blue-50 text-blue-700' }}">
                                                {{ $item->jenis }}
                                            </span>
                                        </td>
                                        <td class="py-3 pr-4 text-zinc-500">
                                            {{ \Carbon\Carbon::parse($item->tgl_pengajuan)->format('d M Y') }}
                                        </td>
                                        <td class="py-3">
                                            <span class="rounded-full bg-zinc-100 px-2.5 py-1 text-[10px] font-bold text-zinc-600">
                                                {{ ucfirst($item->status_lamaran) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-10 text-center text-zinc-400">
                                            Belum ada data lamaran.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <details class="group rounded-2xl border border-zinc-200 bg-zinc-50">
                        <summary class="flex items-center justify-between gap-3 p-4 text-xs font-bold text-zinc-700">
                            <span class="flex items-center gap-2">
                                <span class="grid h-7 w-7 place-items-center rounded-lg bg-blue-100 text-blue-700">SQL</span>
                                Lihat Query JOIN
                            </span>
                            <svg class="h-4 w-4 text-zinc-400 transition group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
                            </svg>
                        </summary>
                        <div class="border-t border-zinc-200 p-4">
                            <pre class="sql-code rounded-xl bg-zinc-900 p-4 text-[11px] leading-relaxed text-emerald-300"><code>{{ $sqlJoin }}</code></pre>
                        </div>
                    </details>
                </div>
            </section>

            {{-- 2. SUBQUERY --}}
            <section id="laporan-subquery" class="soft-card overflow-hidden rounded-[1.75rem]">
                <div class="border-b border-zinc-100 p-5 sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-emerald-50 text-emerald-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <circle cx="11" cy="11" r="7"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 20l-4-4m-5-8v6m-3-3h6"/>
                                </svg>
                            </span>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-base font-extrabold">Laporan Subquery</h2>
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[9px] font-bold text-emerald-700">Nested Query</span>
                                </div>
                                <p class="mt-1 text-[11px] text-zinc-400">
                                    Menampilkan pelamar yang jumlah lamarannya melebihi rata-rata jumlah lamaran per pelamar.
                                </p>
                            </div>
                        </div>
                        <span class="rounded-full bg-zinc-100 px-3 py-1.5 text-[10px] font-bold text-zinc-600">
                            {{ count($laporanSubquery) }} pelamar
                        </span>
                    </div>
                </div>

                <div class="p-5 sm:p-6">
                    <div class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="rounded-2xl bg-emerald-50/70 p-4">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-emerald-700">Rata-rata Lamaran per Pelamar</p>
                            <p class="mt-1 text-2xl font-extrabold text-zinc-900">
                                {{ number_format((float) ($rataRataLamaran ?? 0), 2, ',', '.') }}
                            </p>
                        </div>
                        <div class="rounded-2xl bg-zinc-50 p-4">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-zinc-500">Pelamar di Atas Rata-rata</p>
                            <p class="mt-1 text-2xl font-extrabold text-zinc-900">{{ count($laporanSubquery) }}</p>
                        </div>
                    </div>

                    <div class="mb-4 overflow-x-auto">
                        <table class="w-full min-w-[520px] text-left text-xs">
                            <thead>
                                <tr class="border-b border-zinc-100 text-[10px] uppercase tracking-wide text-zinc-400">
                                    <th class="pb-3 pr-4">Nama Pelamar</th>
                                    <th class="pb-3 pr-4">Email</th>
                                    <th class="pb-3 text-right">Jumlah Lamaran</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100">
                                @forelse($laporanSubquery as $item)
                                    <tr>
                                        <td class="py-3 pr-4 font-bold text-zinc-800">{{ $item->nama_pelamar }}</td>
                                        <td class="py-3 pr-4 text-zinc-500">{{ $item->email }}</td>
                                        <td class="py-3 text-right">
                                            <span class="rounded-full bg-emerald-50 px-3 py-1 font-bold text-emerald-700">
                                                {{ $item->jumlah_lamaran }} lamaran
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-10 text-center text-zinc-400">
                                            Belum ada pelamar dengan jumlah lamaran di atas rata-rata.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <details class="group rounded-2xl border border-zinc-200 bg-zinc-50">
                        <summary class="flex items-center justify-between gap-3 p-4 text-xs font-bold text-zinc-700">
                            <span class="flex items-center gap-2">
                                <span class="grid h-7 w-7 place-items-center rounded-lg bg-emerald-100 text-emerald-700">SQL</span>
                                Lihat Query Subquery
                            </span>
                            <svg class="h-4 w-4 text-zinc-400 transition group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
                            </svg>
                        </summary>
                        <div class="border-t border-zinc-200 p-4">
                            <pre class="sql-code rounded-xl bg-zinc-900 p-4 text-[11px] leading-relaxed text-emerald-300"><code>{{ $sqlSubquery }}</code></pre>
                        </div>
                    </details>
                </div>
            </section>

            {{-- 3. AGREGASI --}}
            <section id="laporan-agregasi" class="soft-card overflow-hidden rounded-[1.75rem]">
                <div class="border-b border-zinc-100 p-5 sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-amber-50 text-amber-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M18 17V9m-5 8V5m-5 12v-5"/>
                                </svg>
                            </span>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-base font-extrabold">Laporan Agregasi</h2>
                                    <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[9px] font-bold text-amber-700">COUNT & GROUP BY</span>
                                </div>
                                <p class="mt-1 text-[11px] text-zinc-400">
                                    Merangkum jumlah lamaran dan pelamar berdasarkan jenis posisi serta status lamaran.
                                </p>
                            </div>
                        </div>
                        <span class="rounded-full bg-zinc-100 px-3 py-1.5 text-[10px] font-bold text-zinc-600">
                            {{ count($laporanAgregasi) }} kelompok
                        </span>
                    </div>
                </div>

                <div class="p-5 sm:p-6">
                    <div class="mb-4 overflow-x-auto">
                        <table class="w-full min-w-[580px] text-left text-xs">
                            <thead>
                                <tr class="border-b border-zinc-100 text-[10px] uppercase tracking-wide text-zinc-400">
                                    <th class="pb-3 pr-4">Jenis Posisi</th>
                                    <th class="pb-3 pr-4">Status Lamaran</th>
                                    <th class="pb-3 pr-4 text-right">Jumlah Lamaran</th>
                                    <th class="pb-3 text-right">Jumlah Pelamar</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100">
                                @forelse($laporanAgregasi as $item)
                                    <tr>
                                        <td class="py-3 pr-4 font-bold text-zinc-700">{{ $item->jenis }}</td>
                                        <td class="py-3 pr-4">
                                            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-bold text-amber-700">
                                                {{ ucfirst($item->status_lamaran) }}
                                            </span>
                                        </td>
                                        <td class="py-3 pr-4 text-right font-bold text-zinc-800">{{ $item->jumlah_lamaran }}</td>
                                        <td class="py-3 text-right font-bold text-zinc-800">{{ $item->jumlah_pelamar }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-10 text-center text-zinc-400">
                                            Belum ada data untuk dirangkum.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <details class="group rounded-2xl border border-zinc-200 bg-zinc-50">
                        <summary class="flex items-center justify-between gap-3 p-4 text-xs font-bold text-zinc-700">
                            <span class="flex items-center gap-2">
                                <span class="grid h-7 w-7 place-items-center rounded-lg bg-amber-100 text-amber-700">SQL</span>
                                Lihat Query Agregasi
                            </span>
                            <svg class="h-4 w-4 text-zinc-400 transition group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
                            </svg>
                        </summary>
                        <div class="border-t border-zinc-200 p-4">
                            <pre class="sql-code rounded-xl bg-zinc-900 p-4 text-[11px] leading-relaxed text-emerald-300"><code>{{ $sqlAgregasi }}</code></pre>
                        </div>
                    </details>
                </div>
            </section>

            {{-- 4. CTE --}}
            <section id="laporan-cte" class="soft-card overflow-hidden rounded-[1.75rem]">
                <div class="border-b border-zinc-100 p-5 sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-violet-50 text-violet-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 8h8M8 12h8M8 16h5"/>
                                </svg>
                            </span>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-base font-extrabold">Laporan CTE</h2>
                                    <span class="rounded-full bg-violet-50 px-2.5 py-1 text-[9px] font-bold text-violet-700">COMMON TABLE EXPRESSION</span>
                                </div>
                                <p class="mt-1 text-[11px] text-zinc-400">
                                    Menggabungkan rekap pendaftar dan kuota lowongan kerja serta program magang.
                                </p>
                            </div>
                        </div>
                        <span class="rounded-full bg-zinc-100 px-3 py-1.5 text-[10px] font-bold text-zinc-600">
                            {{ count($laporanCte) }} posisi
                        </span>
                    </div>
                </div>

                <div class="p-5 sm:p-6">
                    <div class="mb-4 overflow-x-auto">
                        <table class="w-full min-w-[620px] text-left text-xs">
                            <thead>
                                <tr class="border-b border-zinc-100 text-[10px] uppercase tracking-wide text-zinc-400">
                                    <th class="pb-3 pr-4">Nama Posisi</th>
                                    <th class="pb-3 pr-4">Jenis</th>
                                    <th class="pb-3 pr-4 text-right">Kuota</th>
                                    <th class="pb-3 pr-4 text-right">Pendaftar</th>
                                    <th class="pb-3 text-right">Sisa Kuota</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100">
                                @forelse($laporanCte as $item)
                                    <tr>
                                        <td class="py-3 pr-4 font-bold text-zinc-800">{{ $item->nama_posisi }}</td>
                                        <td class="py-3 pr-4">
                                            <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $item->jenis === 'Magang' ? 'bg-orange-50 text-orange-700' : 'bg-blue-50 text-blue-700' }}">
                                                {{ $item->jenis }}
                                            </span>
                                        </td>
                                        <td class="py-3 pr-4 text-right text-zinc-600">{{ $item->kuota }}</td>
                                        <td class="py-3 pr-4 text-right font-bold text-zinc-800">{{ $item->jumlah_pendaftar }}</td>
                                        <td class="py-3 text-right">
                                            <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $item->sisa_kuota > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' }}">
                                                {{ $item->sisa_kuota }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-10 text-center text-zinc-400">
                                            Belum ada data lowongan atau program magang.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <details class="group rounded-2xl border border-zinc-200 bg-zinc-50">
                        <summary class="flex items-center justify-between gap-3 p-4 text-xs font-bold text-zinc-700">
                            <span class="flex items-center gap-2">
                                <span class="grid h-7 w-7 place-items-center rounded-lg bg-violet-100 text-violet-700">SQL</span>
                                Lihat Query CTE
                            </span>
                            <svg class="h-4 w-4 text-zinc-400 transition group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
                            </svg>
                        </summary>
                        <div class="border-t border-zinc-200 p-4">
                            <pre class="sql-code rounded-xl bg-zinc-900 p-4 text-[11px] leading-relaxed text-emerald-300"><code>{{ $sqlCte }}</code></pre>
                        </div>
                    </details>
                </div>
            </section>

            <p class="text-center text-[10px] text-zinc-400">
                Laporan diperbarui secara langsung berdasarkan data yang tersimpan di database ERA.
            </p>

        </div>
    </main>
</div>
</body>
</html>
