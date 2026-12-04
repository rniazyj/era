@php
  $resolveFoto = function ($model) {
      $raw = $model->foto ?? null;
      if (! $raw) {
          return null;
      }
      if (\Illuminate\Support\Str::startsWith($raw, ['http://', 'https://'])) {
          return $raw;
      }
      return asset('storage/' . ltrim($raw, '/'));
  };

  $eligibleList = collect($eligibleUsers ?? [])->map(function ($u) use ($resolveFoto) {
      $name = (string) ($u->name ?? '');
      $email = (string) ($u->email ?? '');
      $initial = mb_strtoupper(mb_substr(trim($name ?: $email), 0, 1)) ?: 'U';

      return [
          'id'       => $u->id,
          'name'     => $name,
          'email'    => $email,
          'phone'    => (string) ($u->no_telepon ?? ''),
          'foto_url' => $resolveFoto($u),
          'initial'  => $initial,
          'search'   => mb_strtolower(trim($name . ' ' . $email . ' ' . ($u->no_telepon ?? ''))),
      ];
  })->values();

  $adminDetailList = collect($admins->items() ?? $admins)->map(function ($a) use ($resolveFoto) {
      $name = (string) ($a->name ?? '');
      $email = (string) ($a->email ?? '');
      $initial = mb_strtoupper(mb_substr(trim($name ?: $email), 0, 1)) ?: 'A';
      $statusRaw = (string) ($a->status_akun ?? 'aktif');

      return [
          'id'         => $a->id,
          'name'       => $name,
          'email'      => $email,
          'phone'      => (string) ($a->no_telepon ?: '-'),
          'foto_url'   => $resolveFoto($a),
          'role'       => optional($a->role)->nama_role ?? 'admin_hr',
          'status'     => ucfirst($statusRaw),
          'is_aktif'   => mb_strtolower($statusRaw) === 'aktif',
          'is_self'    => (int) $a->id === (int) auth()->id(),
          'initial'    => $initial,
          'created_at' => $a->created_at ? \Carbon\Carbon::parse($a->created_at)->locale('id')->translatedFormat('d M Y') : '-',
          'updated_at' => $a->updated_at ? \Carbon\Carbon::parse($a->updated_at)->locale('id')->translatedFormat('d M Y • H:i') : '-',
      ];
  })->keyBy('id');

  $initialMode = old('mode') === 'new' ? 'new' : 'existing';
  $initialSelectedId = old('user_id') ?? '';
  $initialSelectedUser = $eligibleList->firstWhere('id', (int) $initialSelectedId) ?? $eligibleList->firstWhere('id', $initialSelectedId);

  $currentUserId = auth()->id();

  $inp = 'w-full rounded-2xl border-[1.5px] border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium text-zinc-900 outline-none transition placeholder:font-normal placeholder:text-zinc-400 focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/15';
  $lbl = 'text-xs font-bold text-zinc-600';
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Admin - Galeri Magang</title>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'] },
          colors: { paper: '#faf9fc', ewforange: '#f97316' }
        }
      }
    };
  </script>
  <style>
    [x-cloak] { display: none !important; }
    .soft-card {
      background: #fff;
      border: 1px solid rgba(24, 24, 27, .06);
      box-shadow: 0 8px 28px rgba(24, 24, 27, .05);
    }
    .custom-scroll::-webkit-scrollbar { width: 6px; height: 6px; }
    .custom-scroll::-webkit-scrollbar-track { background: transparent; }
    .custom-scroll::-webkit-scrollbar-thumb { background: #e4e4e7; border-radius: 9999px; }
    .custom-scroll::-webkit-scrollbar-thumb:hover { background: #d4d4d8; }
  </style>
</head>
<body class="bg-paper text-zinc-900 font-sans antialiased overflow-x-hidden">
<div class="flex min-h-screen flex-col lg:flex-row"
     x-data="kelolaAdminApp({
       tambahAwal: {{ session('open_create_admin') || $errors->any() ? 'true' : 'false' }},
       modeAwal: '{{ $initialMode }}',
       users: @js($eligibleList),
       adminsMap: @js($adminDetailList),
       selectedIdAwal: @js($initialSelectedId),
       selectedLabelAwal: @js($initialSelectedUser ? ($initialSelectedUser['name'] . ' (' . $initialSelectedUser['email'] . ')') : '')
     })"
     @keydown.escape.window="closeAllModals()">

  @include('partials.sidebar')

  <main class="min-w-0 w-full flex-1 px-4 sm:px-6 lg:px-10 pt-20 sm:pt-24 lg:pt-10 pb-20 space-y-5">
    <div class="w-full max-w-6xl mx-auto space-y-5">

      <!-- HEADER -->
      <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
          <span class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 px-3 py-1 text-[10px] font-extrabold uppercase tracking-[.18em] text-ewforange">
            Panel Administrator
          </span>
          <h1 class="mt-1.5 text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-900">Kelola Admin</h1>
          <p class="mt-0.5 text-xs sm:text-sm text-zinc-500">Tambah dan cabut akses administrator.</p>
        </div>
      </div>

      <!-- ALERTS -->
      @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-emerald-700">
          ✓ {{ session('success') }}
        </div>
      @endif
      @if(session('error'))
        <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-2.5 text-xs sm:text-sm font-bold text-red-700">
          {{ session('error') }}
        </div>
      @endif
      @if($errors->any())
        <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs sm:text-sm text-red-700">
          <p class="font-extrabold mb-1">Periksa kembali data yang diinput:</p>
          <ul class="list-disc pl-5 space-y-0.5 font-medium">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- TOOLBAR PENCARIAN & TOMBOL TAMBAH -->
      <div class="soft-card rounded-[1.75rem] p-3">
        <form method="GET" action="{{ route('admin.admin.index') }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
          <div class="relative flex-1">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 110-15 7.5 7.5 0 010 15z"/>
            </svg>
            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   placeholder="Cari nama, email, atau nomor telepon admin..."
                   class="w-full rounded-2xl border-[1.5px] border-zinc-200 bg-zinc-50 py-2 pl-10 pr-4 text-sm font-medium text-zinc-900 outline-none transition placeholder:font-normal placeholder:text-zinc-400 focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/15">
          </div>

          <div class="flex items-center gap-2 justify-end">
            @if(request('q'))
              <a href="{{ route('admin.admin.index') }}"
                 class="rounded-2xl border border-zinc-200 bg-white px-3.5 py-2 text-xs font-bold text-zinc-600 transition hover:bg-zinc-50">
                Reset
              </a>
            @endif

            <button type="submit"
                    class="rounded-2xl bg-zinc-900 px-4 py-2 text-xs sm:text-sm font-bold text-white transition hover:bg-zinc-800">
              Cari
            </button>

            <button type="button"
                    @click="openTambah()"
                    class="shrink-0 inline-flex items-center justify-center gap-1.5 rounded-2xl bg-orange-500 px-4 py-2 text-xs sm:text-sm font-bold text-white shadow-lg shadow-orange-500/25 transition hover:-translate-y-0.5 hover:bg-orange-600">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
              </svg>
              Tambah Admin
            </button>
          </div>
        </form>
      </div>

      <!-- DAFTAR ADMIN (GAYA KARTU LIST & KOTAK TETAP) -->
      <section class="soft-card flex h-[25rem] flex-col justify-between overflow-hidden rounded-[1.75rem] p-4 sm:p-5">
        <div class="flex shrink-0 items-center justify-between gap-2 border-b border-zinc-100 pb-3 mb-3">
          <div>
            <h2 class="text-sm font-extrabold uppercase tracking-wide text-zinc-900">Daftar Akun Admin</h2>
            <p class="text-[11px] text-zinc-400">Klik <b>Detail</b> untuk melihat info akun, atau <b>Cabut Hak</b> untuk mencabut akses admin.</p>
          </div>
          <span class="rounded-full bg-orange-50 px-3 py-1 text-xs font-extrabold text-ewforange">
            {{ method_exists($admins, 'total') ? $admins->total() : $admins->count() }} Admin
          </span>
        </div>

        <div class="flex-1 overflow-y-auto custom-scroll space-y-2.5 pr-0.5">
          @forelse($admins as $admin)
            @php
              $inisial = mb_strtoupper(mb_substr(trim($admin->name), 0, 1));
              $fotoUrl = $resolveFoto($admin);
              $aktif = mb_strtolower($admin->status_akun ?? 'aktif') === 'aktif';
              $isSelf = (int) $admin->id === (int) $currentUserId;
              $roleLabel = optional($admin->role)->nama_role ?? 'admin_hr';
            @endphp

            <article class="rounded-2xl border p-3.5 transition-colors {{ $isSelf ? 'border-orange-300 bg-orange-50/60' : ($aktif ? 'border-orange-200/70 bg-white hover:bg-orange-50/25' : 'border-zinc-200/80 bg-white hover:bg-zinc-50/70') }}">
              <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">

                <!-- Kiri: Foto Profil / Avatar, Badge & Identitas -->
                <div class="flex items-center gap-3 min-w-0">
                  <div class="grid h-10 w-10 shrink-0 place-items-center overflow-hidden rounded-xl {{ $isSelf ? 'bg-orange-600 ring-2 ring-orange-200' : 'bg-orange-500' }} text-sm font-extrabold text-white shadow-xs">
                    @if($fotoUrl)
                      <img src="{{ $fotoUrl }}" alt="Foto {{ $admin->name }}" class="h-full w-full object-cover">
                    @else
                      {{ $inisial }}
                    @endif
                  </div>

                  <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-1.5">
                      <span class="inline-flex items-center rounded-full bg-orange-100 px-2.5 py-0.5 text-[10px] font-extrabold text-orange-700">
                        🛡️ {{ $roleLabel }}
                      </span>

                      @if($isSelf)
                        <span class="inline-flex items-center gap-1 rounded-full bg-zinc-900 px-2.5 py-0.5 text-[10px] font-extrabold text-white">
                          ✦ Akun Anda
                        </span>
                      @endif

                      <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                        <i class="h-1.5 w-1.5 rounded-full {{ $aktif ? 'bg-emerald-500' : 'bg-red-500' }}"></i>
                        {{ ucfirst($admin->status_akun ?? 'aktif') }}
                      </span>
                    </div>

                    <div class="mt-1 flex items-center gap-2 flex-wrap">
                      <button type="button"
                              @click="openDetail({{ $admin->id }})"
                              class="truncate text-left text-sm font-extrabold text-zinc-900 hover:text-orange-600 transition">
                        {{ $admin->name }}
                      </button>
                      @if($isSelf)
                        <span class="text-[11px] font-semibold text-orange-700">
                          • Akun yang sedang aktif login
                        </span>
                      @endif
                    </div>
                  </div>
                </div>

                <!-- Tengah: Info Kontak Ringkas -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 md:w-[23rem] shrink-0">
                  <div class="rounded-xl bg-zinc-50 px-3 py-2 border border-zinc-100 min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">Email</p>
                    <p class="truncate text-xs font-bold text-zinc-800">{{ $admin->email }}</p>
                  </div>
                  <div class="rounded-xl bg-zinc-50 px-3 py-2 border border-zinc-100 min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">Telepon</p>
                    <p class="truncate text-xs font-bold text-zinc-700">{{ $admin->no_telepon ?: '-' }}</p>
                  </div>
                </div>

                <!-- Kanan: Tombol Detail & Cabut Hak -->
                <div class="flex items-center justify-end gap-2 shrink-0">
                  <button type="button"
                          @click="openDetail({{ $admin->id }})"
                          class="inline-flex items-center gap-1.5 rounded-full bg-zinc-900 px-3.5 py-2 text-[11px] font-bold text-white shadow-xs transition hover:bg-ewforange">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                      <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Detail
                  </button>

                  @unless($isSelf)
                    <form method="POST"
                          action="{{ route('admin.admin.destroy', $admin) }}"
                          onsubmit="return confirm('Cabut hak admin {{ addslashes($admin->name) }}? Akun tetap ada dan menjadi akun pelamar.')">
                      @csrf
                      @method('DELETE')
                      <button type="submit"
                              class="rounded-full border border-red-200 bg-white px-3.5 py-2 text-[11px] font-bold text-red-600 transition hover:bg-red-50">
                        Cabut Hak
                      </button>
                    </form>
                  @endunless
                </div>

              </div>
            </article>
          @empty
            <div class="flex h-full flex-col items-center justify-center rounded-2xl border border-dashed border-zinc-200 text-center text-zinc-400 text-sm px-4">
              <p class="text-2xl mb-1.5">👤</p>
              Belum ada akun admin yang ditemukan.
            </div>
          @endforelse
        </div>

        @if(method_exists($admins, 'hasPages') && $admins->hasPages())
          <div class="shrink-0 border-t border-zinc-100 pt-3 mt-3">
            {{ $admins->links() }}
          </div>
        @endif
      </section>
    </div>
  </main>

  <!-- POP-UP DETAIL ADMIN -->
  <div x-show="detailAdmin !== null"
       x-cloak
       class="fixed inset-0 z-[90] flex items-center justify-center bg-zinc-950/45 p-4"
       @click.self="closeDetail()">
    <div x-if="detailAdmin !== null"
         class="w-full max-w-md overflow-hidden rounded-[1.75rem] bg-white shadow-2xl border border-zinc-100">

      <div class="relative overflow-hidden bg-gradient-to-br from-orange-500 to-amber-500 px-6 py-5 text-white">
        <div class="pointer-events-none absolute -right-8 -top-10 h-32 w-32 rounded-full bg-white/20"></div>
        <div class="relative flex items-start justify-between gap-3">
          <div class="flex items-center gap-3.5 min-w-0">
            <div class="grid h-12 w-12 shrink-0 place-items-center overflow-hidden rounded-2xl bg-white/20 text-lg font-extrabold text-white">
              <template x-if="detailAdmin?.foto_url">
                <img :src="detailAdmin.foto_url" :alt="detailAdmin?.name || 'Foto Admin'" class="h-full w-full object-cover">
              </template>
              <template x-if="!detailAdmin?.foto_url">
                <span x-text="detailAdmin?.initial"></span>
              </template>
            </div>
            <div class="min-w-0">
              <div class="flex items-center gap-2 flex-wrap">
                <span class="rounded-full bg-white/20 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider">
                  Detail Admin
                </span>
                <span x-show="detailAdmin?.is_self"
                      class="rounded-full bg-zinc-900/85 px-2.5 py-0.5 text-[10px] font-extrabold text-amber-200">
                  Akun Anda
                </span>
              </div>
              <h2 class="mt-1 truncate text-lg font-extrabold leading-tight" x-text="detailAdmin?.name"></h2>
            </div>
          </div>

          <button type="button"
                  @click="closeDetail()"
                  aria-label="Tutup detail admin"
                  class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-white/15 text-white transition hover:bg-white/25">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
              <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/>
            </svg>
          </button>
        </div>
      </div>

      <div class="p-6 space-y-4">
        <div x-show="detailAdmin?.is_self"
             class="rounded-2xl border border-orange-200 bg-orange-50/80 px-4 py-3 text-xs text-orange-800">
          <p class="font-extrabold">Catatan: Ini Akun Anda Sendiri</p>
          <p class="mt-0.5 leading-relaxed text-orange-700">
            Anda sedang login memakai akun ini. Hak akses admin pada akun sendiri tidak dapat dicabut di sini.
          </p>
        </div>

        <dl class="space-y-2.5 rounded-2xl bg-zinc-50 p-4 border border-zinc-100 text-xs">
          <div class="flex items-center justify-between gap-3">
            <dt class="font-semibold text-zinc-400">Role</dt>
            <dd class="font-extrabold text-orange-600" x-text="detailAdmin?.role"></dd>
          </div>
          <div class="flex items-center justify-between gap-3">
            <dt class="font-semibold text-zinc-400">Email</dt>
            <dd class="truncate font-bold text-zinc-800" x-text="detailAdmin?.email"></dd>
          </div>
          <div class="flex items-center justify-between gap-3">
            <dt class="font-semibold text-zinc-400">No. Telepon</dt>
            <dd class="font-bold text-zinc-800" x-text="detailAdmin?.phone"></dd>
          </div>
          <div class="flex items-center justify-between gap-3">
            <dt class="font-semibold text-zinc-400">Status Akun</dt>
            <dd>
              <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[10px] font-extrabold"
                    :class="detailAdmin?.is_aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700'">
                <i class="h-1.5 w-1.5 rounded-full"
                   :class="detailAdmin?.is_aktif ? 'bg-emerald-500' : 'bg-red-500'"></i>
                <span x-text="detailAdmin?.status"></span>
              </span>
            </dd>
          </div>
          <div class="flex items-center justify-between gap-3 border-t border-zinc-200/70 pt-2.5">
            <dt class="font-semibold text-zinc-400">Terdaftar</dt>
            <dd class="font-bold text-zinc-700" x-text="detailAdmin?.created_at"></dd>
          </div>
          <div class="flex items-center justify-between gap-3">
            <dt class="font-semibold text-zinc-400">Terakhir Diubah</dt>
            <dd class="font-bold text-zinc-700" x-text="detailAdmin?.updated_at"></dd>
          </div>
        </dl>

        <div class="flex justify-end pt-1">
          <button type="button"
                  @click="closeDetail()"
                  class="rounded-full bg-zinc-900 px-5 py-2 text-xs font-bold text-white transition hover:bg-zinc-800">
            Tutup
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- MODAL TAMBAH ADMIN (UKURAN KOTAK KONSISTEN + SEARCH USER) -->
  <div x-show="tambah"
       x-cloak
       class="fixed inset-0 z-[80] flex items-center justify-center bg-zinc-950/45 p-4"
       @click.self="tambah = false">
    <div class="flex h-[39rem] max-h-[88vh] w-full max-w-xl flex-col overflow-hidden rounded-[1.75rem] bg-white shadow-2xl border border-zinc-100">

      <!-- Header Modal Oranye Lembut -->
      <div class="relative shrink-0 overflow-hidden bg-gradient-to-br from-orange-500 to-amber-500 px-6 py-5 text-white">
        <div class="pointer-events-none absolute -right-8 -top-10 h-32 w-32 rounded-full bg-white/20"></div>
        <div class="pointer-events-none absolute -bottom-10 right-16 h-24 w-24 rounded-full bg-amber-200/25"></div>

        <div class="relative flex items-start justify-between gap-4">
          <div class="flex items-center gap-3.5">
            <div class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-white/20">
              <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
              </svg>
            </div>
            <div>
              <h2 class="text-lg font-extrabold leading-tight">Tambahkan Hak Admin</h2>
              <p class="mt-0.5 text-xs text-white/85">Promosikan akun user terdaftar atau buat akun administrator baru.</p>
            </div>
          </div>

          <button type="button"
                  @click="tambah = false"
                  aria-label="Tutup modal"
                  class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-white/15 text-white transition hover:bg-white/25">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
              <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/>
            </svg>
          </button>
        </div>
      </div>

      <div class="flex flex-1 flex-col overflow-y-auto custom-scroll p-6">
        <!-- Segmented Switcher -->
        <div class="grid shrink-0 grid-cols-2 gap-1.5 rounded-2xl bg-zinc-100 p-1.5">
          <button type="button"
                  @click="mode = 'existing'"
                  :class="mode === 'existing' ? 'bg-white text-zinc-900 shadow-xs' : 'text-zinc-500 hover:text-zinc-800'"
                  class="flex items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-xs font-extrabold transition">
            <span>🔍</span>
            <span>Akun Terdaftar</span>
          </button>
          <button type="button"
                  @click="mode = 'new'"
                  :class="mode === 'new' ? 'bg-white text-zinc-900 shadow-xs' : 'text-zinc-500 hover:text-zinc-800'"
                  class="flex items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-xs font-extrabold transition">
            <span>✨</span>
            <span>Akun Baru</span>
          </button>
        </div>

        <!-- MODE 1: AKUN TERDAFTAR + LIVE SEARCH USER -->
        <form x-show="mode === 'existing'"
              method="POST"
              action="{{ route('admin.admin.store') }}"
              class="mt-5 flex flex-1 flex-col justify-between gap-4">
          @csrf
          <input type="hidden" name="mode" value="existing">
          <input type="hidden" name="user_id" :value="selectedUserId" required>

          <div class="space-y-3.5">
            <div class="flex flex-col gap-1.5 relative" @click.outside="dropdownOpen = false">
              <div class="flex items-center justify-between">
                <label for="userSearchInput" class="{{ $lbl }}">Cari &amp; Pilih Akun User</label>
                <span class="text-[11px] font-semibold text-zinc-400" x-text="filteredUsers.length + ' user tersedia'"></span>
              </div>

              <div class="relative">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 110-15 7.5 7.5 0 010 15z"/>
                </svg>

                <input type="text"
                       id="userSearchInput"
                       x-model="userQuery"
                       @focus="dropdownOpen = true"
                       @input="dropdownOpen = true; if (!userQuery.trim()) selectedUserId = ''"
                       placeholder="Ketik nama atau email user..."
                       autocomplete="off"
                       class="{{ $inp }} pl-10 pr-16">

                <button type="button"
                        x-show="userQuery.length > 0"
                        @click="clearUserSelection()"
                        class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg px-2 py-1 text-[11px] font-bold text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700">
                  Hapus
                </button>
              </div>

              @error('user_id')
                <span class="text-xs font-semibold text-red-600">{{ $message }}</span>
              @enderror

              <!-- Kotak Hasil Pencarian User (Tinggi Tetap h-48) -->
              <div x-show="dropdownOpen"
                   x-cloak
                   class="mt-1 h-48 overflow-y-auto custom-scroll rounded-2xl border border-zinc-200 bg-white p-1.5 shadow-xl">
                <template x-for="u in filteredUsers" :key="u.id">
                  <button type="button"
                          @click="selectUser(u)"
                          :class="String(selectedUserId) === String(u.id) ? 'bg-orange-50 border-orange-200' : 'hover:bg-zinc-50 border-transparent'"
                          class="flex w-full items-center justify-between gap-3 rounded-xl border px-3 py-2 text-left transition">
                    <div class="flex items-center gap-3 min-w-0">
                      <div class="grid h-8 w-8 shrink-0 place-items-center overflow-hidden rounded-xl bg-orange-100 text-xs font-extrabold text-orange-700">
                        <template x-if="u.foto_url">
                          <img :src="u.foto_url" :alt="u.name || 'Foto User'" class="h-full w-full object-cover">
                        </template>
                        <template x-if="!u.foto_url">
                          <span x-text="u.initial"></span>
                        </template>
                      </div>
                      <div class="min-w-0">
                        <p class="truncate text-xs font-extrabold text-zinc-900" x-text="u.name || 'Tanpa Nama'"></p>
                        <p class="truncate text-[11px] text-zinc-500" x-text="u.email"></p>
                      </div>
                    </div>
                    <span x-show="String(selectedUserId) === String(u.id)"
                          class="shrink-0 rounded-full bg-orange-500 px-2.5 py-0.5 text-[10px] font-bold text-white">
                      Dipilih
                    </span>
                  </button>
                </template>

                <div x-show="filteredUsers.length === 0" class="flex h-full flex-col items-center justify-center text-center px-4">
                  <p class="text-xs font-bold text-zinc-600">Tidak ada user yang cocok</p>
                  <p class="mt-0.5 text-[11px] text-zinc-400">Coba kata kunci lain atau buat akun baru di tab sebelah.</p>
                </div>
              </div>
            </div>

            <!-- Slot Preview Akun Terpilih (Tinggi Tetap h-16) -->
            <div class="h-16">
              <template x-if="selectedUser">
                <div class="flex h-full items-center justify-between gap-3 rounded-2xl border border-orange-200/80 bg-orange-50/60 px-3.5 py-2">
                  <div class="flex items-center gap-3 min-w-0">
                    <div class="grid h-9 w-9 shrink-0 place-items-center overflow-hidden rounded-xl bg-orange-500 text-xs font-extrabold text-white">
                      <template x-if="selectedUser.foto_url">
                        <img :src="selectedUser.foto_url" :alt="selectedUser.name || 'Foto User'" class="h-full w-full object-cover">
                      </template>
                      <template x-if="!selectedUser.foto_url">
                        <span x-text="selectedUser.initial"></span>
                      </template>
                    </div>
                    <div class="min-w-0">
                      <p class="text-[10px] font-extrabold uppercase tracking-wider text-orange-600">Akun Terpilih</p>
                      <p class="truncate text-xs font-extrabold text-zinc-900" x-text="selectedUser.name + ' • ' + selectedUser.email"></p>
                    </div>
                  </div>
                  <button type="button"
                          @click="clearUserSelection()"
                          class="rounded-xl bg-white px-2.5 py-1 text-[11px] font-bold text-zinc-600 shadow-2xs hover:text-red-600">
                    Ganti
                  </button>
                </div>
              </template>
            </div>
          </div>

          <div class="flex shrink-0 justify-end gap-2.5 border-t border-zinc-100 pt-4">
            <button type="button"
                    @click="tambah = false"
                    class="rounded-full bg-zinc-100 px-5 py-2.5 text-xs font-bold text-zinc-600 transition hover:bg-zinc-200">
              Batal
            </button>
            <button type="submit"
                    :disabled="!selectedUserId"
                    :class="!selectedUserId ? 'opacity-50 cursor-not-allowed' : 'hover:-translate-y-0.5 hover:bg-orange-600 shadow-lg shadow-orange-500/25'"
                    class="rounded-full bg-orange-500 px-5 py-2.5 text-xs font-bold text-white transition">
              Jadikan Admin
            </button>
          </div>
        </form>

        <!-- MODE 2: BUAT AKUN ADMIN BARU -->
        <form x-show="mode === 'new'"
              x-cloak
              method="POST"
              action="{{ route('admin.admin.store') }}"
              enctype="multipart/form-data"
              class="mt-5 flex flex-1 flex-col justify-between gap-4">
          @csrf
          <input type="hidden" name="mode" value="new">

          <div class="space-y-3.5">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div class="flex flex-col gap-1.5">
                <label class="{{ $lbl }}">Nama Lengkap</label>
                <input name="name" value="{{ old('name') }}" placeholder="Contoh: Rina Wijaya" required class="{{ $inp }}">
              </div>

              <div class="flex flex-col gap-1.5">
                <label class="{{ $lbl }}">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@perusahaan.com" required class="{{ $inp }}">
              </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div class="flex flex-col gap-1.5">
                <label class="{{ $lbl }}">No. Telepon <span class="font-normal text-zinc-400">(Opsional)</span></label>
                <input name="no_telepon" value="{{ old('no_telepon') }}" placeholder="081234567890" class="{{ $inp }}">
              </div>

              <div class="flex flex-col gap-1.5">
                <label class="{{ $lbl }}">Foto Profil <span class="font-normal text-zinc-400">(Opsional)</span></label>
                <input type="file"
                       name="foto"
                       accept="image/png,image/jpeg,image/webp"
                       class="w-full rounded-2xl border-[1.5px] border-zinc-200 bg-zinc-50 px-3 py-2 text-xs font-medium text-zinc-700 file:mr-3 file:rounded-xl file:border-0 file:bg-orange-100 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-orange-700 hover:file:bg-orange-200">
              </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div class="flex flex-col gap-1.5">
                <label class="{{ $lbl }}">Password</label>
                <input type="password" name="password" placeholder="Minimal 8 karakter" required minlength="8" class="{{ $inp }}">
              </div>

              <div class="flex flex-col gap-1.5">
                <label class="{{ $lbl }}">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" placeholder="Ulangi password" required minlength="8" class="{{ $inp }}">
              </div>
            </div>
          </div>

          <div class="flex shrink-0 justify-end gap-2.5 border-t border-zinc-100 pt-4">
            <button type="button"
                    @click="tambah = false"
                    class="rounded-full bg-zinc-100 px-5 py-2.5 text-xs font-bold text-zinc-600 transition hover:bg-zinc-200">
              Batal
            </button>
            <button type="submit"
                    class="rounded-full bg-orange-500 px-5 py-2.5 text-xs font-bold text-white shadow-lg shadow-orange-500/25 transition hover:-translate-y-0.5 hover:bg-orange-600">
              Tambah Admin
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('alpine:init', () => {
    Alpine.data('kelolaAdminApp', ({ tambahAwal, modeAwal, users, adminsMap, selectedIdAwal, selectedLabelAwal }) => ({
      tambah: Boolean(tambahAwal),
      mode: modeAwal || 'existing',
      users: Array.isArray(users) ? users : [],
      adminsMap: adminsMap || {},
      detailAdmin: null,
      userQuery: selectedLabelAwal || '',
      selectedUserId: selectedIdAwal || '',
      dropdownOpen: false,

      openDetail(id) {
        this.detailAdmin = this.adminsMap[String(id)] || this.adminsMap[id] || null;
      },

      closeDetail() {
        this.detailAdmin = null;
      },

      closeAllModals() {
        this.detailAdmin = null;
        this.tambah = false;
      },

      get filteredUsers() {
        const q = this.userQuery.toLowerCase().trim();
        if (!q) return this.users;
        return this.users.filter((u) => (u.search || '').includes(q));
      },

      get selectedUser() {
        if (!this.selectedUserId) return null;
        return this.users.find((u) => String(u.id) === String(this.selectedUserId)) || null;
      },

      openTambah() {
        this.tambah = true;
        if (this.mode === 'existing' && !this.selectedUserId) {
          this.$nextTick(() => {
            this.dropdownOpen = true;
            document.getElementById('userSearchInput')?.focus();
          });
        }
      },

      selectUser(u) {
        this.selectedUserId = u.id;
        this.userQuery = `${u.name} (${u.email})`;
        this.dropdownOpen = false;
      },

      clearUserSelection() {
        this.selectedUserId = '';
        this.userQuery = '';
        this.dropdownOpen = true;
        this.$nextTick(() => document.getElementById('userSearchInput')?.focus());
      },
    }));
  });
</script>
</body>
</html>