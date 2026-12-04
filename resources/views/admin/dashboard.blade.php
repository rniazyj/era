<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Galeri Magang</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: {
      fontFamily: { sans: ['Plus Jakarta Sans','system-ui','sans-serif'] },
      colors: { paper:'#faf9fc', ewforange:'#f97316' } } } };
  </script>
  <style>
    .soft-card { background:#fff; border:1px solid rgba(24,24,27,.06); box-shadow:0 8px 28px rgba(24,24,27,.05); }
    .lift { transition: transform .25s ease, box-shadow .25s ease; }
    .lift:hover { transform: translateY(-3px); box-shadow: 0 14px 32px rgba(24,24,27,.10); }
    .trend-bar { width:100%; border-radius:999px 999px 8px 8px; background:linear-gradient(180deg,#fb923c,#f97316); transition:height .5s ease; }
    .progress-fill { transition: width .8s ease; }
    .float-a { animation: floatA 8s ease-in-out infinite alternate; }
    .float-b { animation: floatB 10s ease-in-out infinite alternate; }
    @keyframes floatA { from { transform: translate(0,0); } to { transform: translate(-14px,10px); } }
    @keyframes floatB { from { transform: translate(0,0); } to { transform: translate(10px,-12px); } }
    @media (prefers-reduced-motion: reduce) { .float-a, .float-b { animation:none; } .lift { transition:none; } }
  </style>
</head>

<body class="bg-paper text-zinc-900 font-sans antialiased overflow-x-hidden">
  <div class="flex min-h-screen flex-col lg:flex-row">

    @include('partials.sidebar')

    <main class="min-w-0 w-full flex-1 px-4 sm:px-6 md:px-8 lg:px-10 pt-20 sm:pt-6 lg:pt-7 pb-16">
      @php
        $totalStatus   = max(1, collect($ringkasanStatus)->sum());
        $diajukan      = (int) ($ringkasanStatus['diajukan'] ?? 0);
        $diproses      = (int) ($ringkasanStatus['diproses'] ?? $pelamarDiproses);
        $diterima      = (int) ($ringkasanStatus['diterima'] ?? $pelamarDiterima);
        $pDiajukan     = (int) round(($diajukan / $totalStatus) * 100);
        $pDiproses     = (int) round(($diproses / $totalStatus) * 100);
        $pDiterima     = (int) round(($diterima / $totalStatus) * 100);
        $nilaiMaxTrend = max(1, collect($trenLamaran)->max('jumlah'));
        $namaDepan     = \Illuminate\Support\Str::of(trim(auth()->user()->name ?? 'Admin'))->before(' ');
        $belumLengkap  = isset($userBelumLengkapList) ? $userBelumLengkapList->count() : 0;
      @endphp

      <div class="mx-auto w-full max-w-7xl space-y-6">

        {{-- JUDUL DASHBOARD UTAMA --}}
        <div class="flex min-h-[2.75rem] items-center justify-between gap-3">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-orange-600">Galeri Magang</p>
            <h1 class="text-xl sm:text-2xl font-extrabold leading-tight tracking-tight text-zinc-900">Dashboard Utama</h1>
          </div>
        </div>

        <div class="grid w-full grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_21rem]">

          {{-- ================= KOLOM KIRI ================= --}}
          <div class="min-w-0 space-y-6">

            {{-- HERO --}}
            <section class="relative overflow-hidden rounded-[1.75rem] border border-orange-200/70 bg-gradient-to-br from-orange-100 via-orange-50 to-amber-50 p-6 sm:p-8">
              <div class="float-a absolute -right-6 -top-10 h-44 w-44 rounded-full bg-orange-300/40"></div>
              <div class="float-b absolute bottom-[-2.5rem] right-24 h-32 w-32 rounded-full bg-amber-300/45"></div>
              <div class="float-a absolute right-40 top-8 h-5 w-5 rotate-45 rounded-md bg-orange-400/35"></div>
              <div class="float-b absolute right-12 bottom-10 h-4 w-4 rounded-full bg-orange-500/30"></div>
              <div class="relative max-w-[26rem]">
                <h2 class="mt-1 text-2xl font-extrabold leading-tight tracking-tight sm:text-3xl">Halo, {{ $namaDepan }}! Ada {{ $totalPelamarBaru }} lamaran baru menunggu tinjauan.</h2>
                <p class="mt-2 text-xs text-zinc-600">Ringkasan aktivitas rekrutmen dan tindakan yang perlu diperhatikan hari ini.</p>
                <div class="mt-5 flex flex-wrap gap-2">
                  <a href="{{ route('admin.pelamar.index') }}" class="inline-flex h-10 items-center rounded-full bg-zinc-900 px-5 text-xs font-bold text-white transition hover:bg-orange-600">Tinjau Pelamar</a>
                  <a href="{{ route('admin.lowongan.index') }}" class="inline-flex h-10 items-center rounded-full border border-orange-200 bg-white/85 px-5 text-xs font-bold text-zinc-700 transition hover:border-orange-400 hover:text-orange-600">Kelola Lowongan</a>
                </div>
              </div>
            </section>

            {{-- PROGRES --}}
            <section>
              <div class="mb-3 flex items-end justify-between">
                <h2 class="text-base font-extrabold">Progres Lamaran</h2>
                <span class="rounded-full bg-orange-50 px-3 py-1 text-[10px] font-bold text-orange-700">{{ $totalStatus }} total lamaran</span>
              </div>
              <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="lift rounded-3xl border border-orange-200/70 bg-amber-100/80 p-5">
                  <div class="flex items-center justify-between"><span class="grid h-9 w-9 place-items-center rounded-xl bg-white/80 text-amber-700"><svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></span><span class="text-2xl font-extrabold text-zinc-900">{{ $diajukan }}</span></div>
                  <p class="mt-4 text-sm font-bold text-zinc-900">Lamaran Diajukan</p>
                  <div class="mt-3 flex items-center justify-between text-[10px] font-semibold text-zinc-600"><span>Progres</span><span>{{ $pDiajukan }}%</span></div>
                  <div class="mt-1.5 h-1.5 rounded-full bg-white/70"><div class="progress-fill h-full rounded-full bg-zinc-900" style="width: {{ $pDiajukan }}%"></div></div>
                </div>
                <div class="lift rounded-3xl border border-orange-300/70 bg-orange-200/85 p-5">
                  <div class="flex items-center justify-between"><span class="grid h-9 w-9 place-items-center rounded-xl bg-white/80 text-orange-600"><svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></span><span class="text-2xl font-extrabold text-zinc-900">{{ $diproses }}</span></div>
                  <p class="mt-4 text-sm font-bold text-zinc-900">Sedang Diproses</p>
                  <div class="mt-3 flex items-center justify-between text-[10px] font-semibold text-zinc-700"><span>Progres</span><span>{{ $pDiproses }}%</span></div>
                  <div class="mt-1.5 h-1.5 rounded-full bg-white/70"><div class="progress-fill h-full rounded-full bg-orange-600" style="width: {{ $pDiproses }}%"></div></div>
                </div>
                <div class="lift rounded-3xl border border-orange-200/80 bg-orange-100/90 p-5">
                  <div class="flex items-center justify-between"><span class="grid h-9 w-9 place-items-center rounded-xl bg-white/80 text-orange-700"><svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></span><span class="text-2xl font-extrabold text-zinc-900">{{ $diterima }}</span></div>
                  <p class="mt-4 text-sm font-bold text-zinc-900">Diterima</p>
                  <div class="mt-3 flex items-center justify-between text-[10px] font-semibold text-zinc-700"><span>Progres</span><span>{{ $pDiterima }}%</span></div>
                  <div class="mt-1.5 h-1.5 rounded-full bg-white/70"><div class="progress-fill h-full rounded-full bg-zinc-900" style="width: {{ $pDiterima }}%"></div></div>
                </div>
              </div>
            </section>

            {{-- KARTU STATISTIK --}}
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
              <a href="{{ route('admin.pelamar.index') }}" class="soft-card lift rounded-3xl p-4">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-orange-50 text-orange-600"><svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m7-10a4 4 0 100-8 4 4 0 000 8zm10 1v6m3-3h-6"/></svg></span>
                <p class="mt-3 text-3xl font-extrabold tracking-tight">{{ $totalPelamarBaru }}</p>
                <p class="text-[11px] font-semibold text-zinc-400">Lamaran Baru</p>
              </a>
              <a href="{{ route('admin.jadwal.index') }}" class="soft-card lift rounded-3xl p-4">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-amber-50 text-amber-600"><svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></span>
                <p class="mt-3 text-3xl font-extrabold tracking-tight">{{ $jadwalHariIni }}</p>
                <p class="text-[11px] font-semibold text-zinc-400">Interview Hari Ini</p>
              </a>
              <a href="{{ route('admin.lowongan.index') }}" class="soft-card lift rounded-3xl p-4">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-orange-50 text-orange-600"><svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2M3 12h18"/></svg></span>
                <p class="mt-3 text-3xl font-extrabold tracking-tight">{{ $lowonganAktif }}</p>
                <p class="text-[11px] font-semibold text-zinc-400">Lowongan & Program Aktif</p>
              </a>
              <a href="{{ route('admin.jadwal.index') }}" class="soft-card lift rounded-3xl p-4">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-amber-50 text-amber-700"><svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg></span>
                <p class="mt-3 text-3xl font-extrabold tracking-tight">{{ $jadwalPerluTindakLanjut }}</p>
                <p class="text-[11px] font-semibold text-zinc-400">Jadwal Terlewat</p>
              </a>
            </div>

            {{-- TREN --}}
            <section class="soft-card rounded-[1.75rem] p-5 sm:p-6">
              <div class="flex items-start justify-between gap-3">
                <div><p class="text-sm font-extrabold">Lamaran 7 Hari Terakhir</p><p class="mt-1 text-[11px] text-zinc-400">Jumlah pengajuan pelamar per hari</p></div>
                <span class="rounded-full bg-orange-50 px-3 py-1 text-[10px] font-bold text-orange-600">{{ collect($trenLamaran)->sum('jumlah') }} lamaran</span>
              </div>
              <div class="mt-6 flex h-40 items-end gap-2 sm:gap-4">
                @foreach($trenLamaran as $item)
                  @php $tinggi = $item['jumlah'] > 0 ? max(18, round(($item['jumlah'] / $nilaiMaxTrend) * 100)) : 8; @endphp
                  <div class="flex h-full flex-1 flex-col justify-end gap-2 text-center">
                    <span class="text-[10px] font-bold text-zinc-500">{{ $item['jumlah'] }}</span>
                    <div class="flex h-[110px] items-end rounded-t-2xl bg-orange-50/60 px-1">
                      <div class="trend-bar" style="height: {{ $tinggi }}%"></div>
                    </div>
                    <span class="text-[10px] font-semibold text-zinc-400">{{ $item['label'] }}</span>
                  </div>
                @endforeach
              </div>
            </section>

            {{-- PELAMAR BARU --}}
            <section class="soft-card rounded-[1.75rem] p-5 sm:p-6">
              <div class="flex items-center justify-between gap-3">
                <div><p class="text-sm font-extrabold">Pelamar Baru</p><p class="mt-1 text-[11px] text-zinc-400">Lamaran terbaru yang masih menunggu tinjauan</p></div>
                <a href="{{ route('admin.pelamar.index') }}" class="text-[11px] font-bold text-orange-600 hover:text-orange-700">Buka daftar</a>
              </div>
              <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-xs">
                  <thead>
                    <tr class="border-b border-zinc-100 text-[10px] uppercase tracking-wide text-zinc-400">
                      <th class="pb-3">Pelamar</th><th class="pb-3">Posisi</th><th class="pb-3">Kategori</th><th class="pb-3">Tanggal</th><th class="pb-3 text-right">Aksi</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-zinc-100">
                    @forelse($pelamarBaruList as $lamaran)
                      @php
                        $namaPosisi = $lamaran->id_program ? ($lamaran->program->nama_program ?? '-') : ($lamaran->lowongan->judul ?? '-');
                        $jenis = $lamaran->id_program ? 'Magang' : 'Kerja';
                        $namaPelamar = $lamaran->pelamar->name ?? 'Nama tidak ditemukan';
                      @endphp
                      <tr>
                        <td class="py-3">
                          <div class="flex items-center gap-3">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-zinc-900 text-[11px] font-bold text-white">{{ mb_strtoupper(mb_substr(trim($namaPelamar), 0, 1)) }}</span>
                            <span class="font-bold text-zinc-800">{{ $namaPelamar }}</span>
                          </div>
                        </td>
                        <td class="py-3 text-zinc-600">{{ $namaPosisi }}</td>
                        <td class="py-3"><span class="rounded-full {{ $jenis === 'Magang' ? 'bg-orange-50 text-orange-600' : 'bg-amber-50 text-amber-700' }} px-2.5 py-1 text-[10px] font-bold">{{ $jenis }}</span></td>
                        <td class="py-3 text-zinc-400">{{ $lamaran->tgl_pengajuan ? $lamaran->tgl_pengajuan->format('d M Y') : '-' }}</td>
                        <td class="py-3 text-right"><a href="{{ route('admin.pelamar.show', $lamaran->id_lamaran) }}" class="rounded-full bg-zinc-900 px-3 py-1.5 text-[10px] font-bold text-white hover:bg-orange-600">Lihat</a></td>
                      </tr>
                    @empty
                      <tr><td colspan="5" class="py-10 text-center text-zinc-400">Belum ada pelamar baru.</td></tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </section>
          </div>

          {{-- ================= KOLOM KANAN ================= --}}
          <div class="min-w-0 space-y-6">

            {{-- KALENDER --}}
            <section class="soft-card rounded-[1.75rem] p-5">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-extrabold">{{ $awalBulan->locale('id')->translatedFormat('F Y') }}</p>
                  <p class="mt-0.5 text-[11px] text-zinc-400">Jadwal interview bulan ini</p>
                </div>
                <span class="rounded-full bg-orange-50 px-3 py-1 text-[10px] font-bold text-orange-600">{{ $jadwalBulanDatar->count() }} jadwal</span>
              </div>
              <div class="mt-4 grid grid-cols-7 gap-1 text-center text-[10px] font-bold uppercase text-zinc-400">
                @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $hari)<div class="py-1.5">{{ $hari }}</div>@endforeach
              </div>
              <div class="grid grid-cols-7 gap-1">
                @for($i = 0; $i < $offsetHari; $i++)<div class="aspect-square"></div>@endfor
                @for($tgl = 1; $tgl <= $jumlahHari; $tgl++)
                  @php
                    $tanggal = $awalBulan->copy()->day($tgl);
                    $kunci = $tanggal->format('Y-m-d');
                    $jadwalHari = $jadwalBulanIni->get($kunci, collect());
                    $hariIni = $tanggal->isToday();
                  @endphp
                  <div class="relative grid aspect-square place-items-center rounded-xl text-[11px] font-bold
                    {{ $hariIni ? 'bg-orange-500 text-white shadow-md shadow-orange-500/30' : ($jadwalHari->isNotEmpty() ? 'bg-orange-50 text-orange-700' : 'text-zinc-600') }}"
                    @if($jadwalHari->isNotEmpty()) title="{{ $jadwalHari->count() }} interview, mulai {{ $jadwalHari->first()->jam }}" @endif>
                    {{ $tgl }}
                    @if($jadwalHari->isNotEmpty())
                      <span class="absolute bottom-1 h-1 w-1 rounded-full {{ $hariIni ? 'bg-white' : $jadwalHari->first()->titik_kelas }}"></span>
                    @endif
                  </div>
                @endfor
              </div>
            </section>

            {{-- JADWAL MENDATANG --}}
            <section class="soft-card rounded-[1.75rem] p-5">
              <div class="flex items-center justify-between gap-3">
                <div>
                  <p class="text-sm font-extrabold">Jadwal Mendatang</p>
                  <p class="mt-0.5 text-[11px] text-zinc-400">{{ $jadwalPekanIni }} interview dalam 7 hari ke depan</p>
                </div>
                <a href="{{ route('admin.jadwal.index') }}" class="text-[11px] font-bold text-orange-600 hover:text-orange-700">Lihat semua</a>
              </div>
              <div class="mt-4 space-y-2">
                @forelse($jadwalTerbaru as $jadwal)
                  @php
                    $pelamar = $jadwal->lamaran->pelamar ?? null;
                    $posisi = $jadwal->lamaran?->id_program
                        ? ($jadwal->lamaran->program->nama_program ?? '-')
                        : ($jadwal->lamaran->lowongan->judul ?? '-');
                  @endphp
                  <a href="{{ route('admin.jadwal.index') }}" class="flex items-center gap-3 rounded-2xl border border-zinc-100 p-3 transition hover:border-orange-200 hover:bg-orange-50/40">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-zinc-900 text-xs font-extrabold text-white">{{ mb_strtoupper(mb_substr(trim($pelamar->name ?? 'P'), 0, 1)) }}</span>
                    <span class="min-w-0 flex-1">
                      <span class="block truncate text-xs font-bold text-zinc-800">{{ $pelamar->name ?? 'Pelamar' }}</span>
                      <span class="block truncate text-[10px] text-zinc-400">{{ $posisi }}</span>
                    </span>
                    <span class="text-right">
                      <span class="block text-xs font-bold text-orange-600">{{ $jadwal->jam }}</span>
                      <span class="block text-[10px] text-zinc-400">{{ $jadwal->tgl_interview->locale('id')->translatedFormat('d M') }}</span>
                    </span>
                  </a>
                @empty
                  <div class="py-8 text-center text-xs text-zinc-400">Belum ada jadwal mendatang.</div>
                @endforelse
              </div>
            </section>

            {{-- AKSI CEPAT --}}
            <section class="soft-card rounded-[1.75rem] p-5">
              <p class="text-sm font-extrabold">Aksi Cepat</p>
              <p class="mt-0.5 text-[11px] text-zinc-400">Menu yang sering membutuhkan tindakan</p>
              <div class="mt-4 space-y-2">
                <a href="{{ route('admin.pelamar.index') }}" class="flex items-center gap-3 rounded-2xl border border-zinc-100 px-3 py-3 transition hover:-translate-y-0.5 hover:border-orange-200 hover:bg-orange-50/40">
                  <span class="grid h-9 w-9 place-items-center rounded-xl bg-orange-50 text-orange-600"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zm10 1v6m3-3h-6"/></svg></span>
                  <span class="flex-1 text-xs font-bold text-zinc-700">Tinjau Pelamar Baru</span>
                  <span class="rounded-full bg-orange-500 px-2 py-0.5 text-[10px] font-bold text-white">{{ $totalPelamarBaru }}</span>
                </a>
                <a href="{{ route('admin.jadwal.index') }}" class="flex items-center gap-3 rounded-2xl border border-zinc-100 px-3 py-3 transition hover:-translate-y-0.5 hover:border-orange-200 hover:bg-orange-50/40">
                  <span class="grid h-9 w-9 place-items-center rounded-xl bg-amber-50 text-amber-600"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></span>
                  <span class="flex-1 text-xs font-bold text-zinc-700">Atur Jadwal</span>
                  <svg class="h-4 w-4 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('admin.lowongan.index') }}" class="flex items-center gap-3 rounded-2xl border border-zinc-100 px-3 py-3 transition hover:-translate-y-0.5 hover:border-orange-200 hover:bg-orange-50/40">
                  <span class="grid h-9 w-9 place-items-center rounded-xl bg-orange-50 text-orange-600"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2"/></svg></span>
                  <span class="flex-1 text-xs font-bold text-zinc-700">Kelola Lowongan</span>
                  <svg class="h-4 w-4 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('admin.konten.index') }}" class="flex items-center gap-3 rounded-2xl border border-zinc-100 px-3 py-3 transition hover:-translate-y-0.5 hover:border-orange-200 hover:bg-orange-50/40">
                  <span class="grid h-9 w-9 place-items-center rounded-xl bg-amber-50 text-amber-700"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4z"/></svg></span>
                  <span class="flex-1 text-xs font-bold text-zinc-700">Perbarui Konten Website</span>
                  <svg class="h-4 w-4 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
              </div>
            </section>

            {{-- PROFIL PELAMAR BELUM LENGKAP --}}
            <section class="rounded-[1.75rem] border border-orange-200/80 bg-gradient-to-br from-orange-100 via-amber-50 to-orange-50 p-5">
              <p class="text-sm font-extrabold text-zinc-800">Profil Pelamar Belum Lengkap</p>
              <p class="mt-0.5 text-[11px] text-zinc-500">Akun pelamar yang profil atau CV-nya belum 100%</p>
              <p class="mt-3 text-3xl font-extrabold tracking-tight text-orange-600">{{ $belumLengkap }}</p>
            </section>
          </div>

        </div>
      </div>
    </main>
  </div>
</body>
</html>