@php
  $user = auth()->user();
  $role = $user->role ?? null;
  $has  = fn ($name) => \Illuminate\Support\Facades\Route::has($name);
  $href = fn ($name) => $has($name) ? route($name) : '#';

  // Cek peran: pimpinan memakai menu sendiri, selain itu memakai menu admin
  $isPimpinan = $user && method_exists($user, 'isPimpinan') && $user->isPimpinan();
  $daftarNotifikasi = $user ? $user->notifications()->latest()->limit(20)->get() : collect();
  $jumlahNotifikasiBelumDibaca = $user ? $user->unreadNotifications()->count() : 0;
  $labelPeran = $isPimpinan ? 'Pimpinan' : 'Administrator';

  $fotoUserUrl = null;
  if ($user && !empty($user->foto)) {
      $fotoUserUrl = \Illuminate\Support\Str::startsWith($user->foto, ['http://', 'https://'])
          ? $user->foto
          : asset('storage/' . ltrim($user->foto, '/'));
  }

  // Daftar Ikon (path heroicons outline)
  $icons = [
    'home'      => 'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10',
    'briefcase' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
    'users'     => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z',
    'document'  => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
    'calendar'  => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
    'globe'     => 'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9',
    'clock'     => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
    'profile'   => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0',
    'shield'    => 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10zm0-10l3-3m-6 0l3 3',
    'chart'     => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
    'calculator' => 'M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z',
    'logout'    => 'M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1',
  ];

  // Path bintang (dipakai sebagai bullet sub-menu)
  $starPath = 'M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z';

  /*
   | Struktur Menu
   | - type 'link'  : tombol tunggal
   | - type 'group' : 1 tombol + dropdown ke bawah berisi sub-menu
   */
  if ($isPimpinan) {
    $menu = [
      ['type' => 'link', 'label' => 'Dashboard', 'route' => 'pimpinan.dashboard',      'match' => 'pimpinan.dashboard*', 'icon' => 'home'],
      ['type' => 'link', 'label' => 'Analisis',  'route' => 'pimpinan.analisis.index', 'match' => 'pimpinan.analisis*',  'icon' => 'chart'],
      ['type' => 'link', 'label' => 'Profil',    'route' => 'pimpinan.profil',         'match' => 'pimpinan.profil*',    'icon' => 'profile'],
    ];
  } else {
    $menu = [
      ['type' => 'link', 'label' => 'Home', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard*', 'icon' => 'home'],

      ['type' => 'group', 'key' => 'rekrutmen', 'label' => 'Rekrutmen', 'icon' => 'briefcase', 'items' => [
        ['label' => 'Kelola Lowongan',         'route' => 'admin.lowongan.index', 'match' => 'admin.lowongan*'],
        ['label' => 'Kelola Lamaran',          'route' => 'admin.pelamar.index',  'match' => 'admin.pelamar*'],
        ['label' => 'Kelola Jadwal Interview', 'route' => 'admin.jadwal.index',   'match' => 'admin.jadwal*'],
      ]],

      // CATATAN: sesuaikan nama route laporan dengan route di project kamu
      ['type' => 'link', 'label' => 'Laporan', 'route' => 'admin.laporan.index', 'match' => 'admin.laporan*', 'icon' => 'document'],

      ['type' => 'link', 'label' => 'Kelola Isi Website', 'route' => 'admin.konten.index', 'match' => 'admin.konten*', 'icon' => 'globe'],

      ['type' => 'group', 'key' => 'manajemen-admin', 'label' => 'Manajemen Admin', 'icon' => 'shield', 'items' => [
        ['label' => 'Kelola Admin',  'route' => 'admin.admin.index', 'match' => 'admin.admin*'],
        ['label' => 'Log Aktivitas', 'route' => 'admin.log',         'match' => 'admin.log*'],
      ]],
    ];
  }

  // Grup yang berisi halaman aktif akan terbuka otomatis
  $activeGroup = '';
  foreach ($menu as $m) {
    if ($m['type'] === 'group') {
      foreach ($m['items'] as $sub) {
        if (request()->routeIs($sub['match'])) { $activeGroup = $m['key']; break 2; }
      }
    }
  }
@endphp

<style>
  /* Sembunyikan sidebar sampai Alpine siap (layout tetap, jadi tidak ada lompatan) */
  #sidebar[x-cloak] { visibility: hidden; }

  /* Lebar desktop dikontrol lewat atribut di <html> supaya posisi sama persis saat pindah halaman */
  @media (min-width: 1024px) {
    #sidebar { width: 5rem; }
    html[data-sidebar="open"] #sidebar { width: 16rem; }
  }

  /* Drawer mobile */
  @media (max-width: 1023.98px) {
    #sidebar { transform: translateX(-120%); }
    #sidebar.sb-mobile-open { transform: none; }
  }

  /* Matikan animasi saat halaman pertama kali dimuat */
  #sidebar.sb-no-anim,
  #sidebar.sb-no-anim * { transition: none !important; }
</style>

<script>
  // Dijalankan sebelum sidebar digambar: baca status terakhir (terbuka / dilipat)
  (function () {
    var s = 'closed';
    try { if (localStorage.getItem('sidebarOpen') === '1') s = 'open'; } catch (e) {}
    document.documentElement.setAttribute('data-sidebar', s);
  })();

  function sidebarState(activeGroup) {
    var read  = function (k) { try { return localStorage.getItem(k); } catch (e) { return null; } };
    var write = function (k, v) { try { localStorage.setItem(k, v); } catch (e) {} };

    return {
      open: read('sidebarOpen') === '1',
      mobileOpen: false,
      group: activeGroup || read('sidebarGroup') || '',
      isDesktop: window.matchMedia('(min-width: 1024px)').matches,

      // Label tampil: di desktop ikut 'open', di mobile selalu tampil
      get expanded() { return this.isDesktop ? this.open : true; },

      init: function () {
        var self = this;
        var mq = window.matchMedia('(min-width: 1024px)');
        mq.addEventListener('change', function (e) {
          self.isDesktop = e.matches;
          if (e.matches) self.mobileOpen = false;
        });

        // Simpan status supaya tetap sama setelah pindah halaman
        this.$watch('open', function (v) {
          write('sidebarOpen', v ? '1' : '0');
          document.documentElement.setAttribute('data-sidebar', v ? 'open' : 'closed');
        });
        this.$watch('group', function (v) { write('sidebarGroup', v); });
        if (activeGroup) write('sidebarGroup', activeGroup);

        // Kunci scroll body saat drawer mobile terbuka
        this.$watch('mobileOpen', function (v) {
          document.body.classList.toggle('overflow-hidden', v && !self.isDesktop);
        });

        // Aktifkan kembali animasi setelah render pertama selesai
        this.$nextTick(function () {
          requestAnimationFrame(function () {
            requestAnimationFrame(function () {
              var el = document.getElementById('sidebar');
              if (el) el.classList.remove('sb-no-anim');
            });
          });
        });
      },

      toggleLogo: function () {
        if (this.isDesktop) { this.open = !this.open; }
        else { this.mobileOpen = false; }
      },

      // Klik tombol grup: kalau sidebar masih dilipat, lebarkan dulu lalu buka dropdown
      toggleGroup: function (key) {
        if (this.isDesktop && !this.open) {
          this.open = true;
          this.group = key;
          return;
        }
        this.group = (this.group === key) ? '' : key;
      },

      // Klik link biasa: tutup drawer di mobile
      onNavClick: function () {
        if (!this.isDesktop) { this.mobileOpen = false; }
      }
    };
  }
</script>

{{-- Wrapper "contents" supaya tidak merusak layout flex/sticky di parent --}}
<div
  class="contents"
  x-data="sidebarState('{{ $activeGroup }}')"
  @keydown.escape.window="mobileOpen = false">

  @if(!$isPimpinan)
    @php
      $namaAdmin = $user->name ?? 'Admin';
      $inisialAdmin = mb_strtoupper(mb_substr(trim($namaAdmin), 0, 1));
    @endphp
    <div class="fixed top-4 right-4 z-[60] flex items-center gap-2 lg:top-6"
         x-data="{ notificationOpen: false, profileOpen: false }"
         @click.outside="notificationOpen = false; profileOpen = false"
         @keydown.escape.window="notificationOpen = false; profileOpen = false">

      {{-- Notifikasi admin --}}
      <div class="relative">
        <button type="button"
                @click="notificationOpen = !notificationOpen; profileOpen = false"
                class="relative grid h-11 w-11 place-items-center rounded-full border border-black/10 bg-white/90 text-zinc-700 shadow-sm backdrop-blur-xl transition hover:border-orange-200 hover:bg-white hover:text-orange-600"
                aria-label="Buka notifikasi"
                :aria-expanded="notificationOpen">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9a6 6 0 10-12 0v.75a8.967 8.967 0 01-2.311 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
          </svg>
          <span class="absolute -right-0.5 -top-0.5 grid h-4 min-w-4 place-items-center rounded-full border-2 border-white bg-orange-500 px-1 text-[8px] font-bold leading-none text-white">{{ $jumlahNotifikasiBelumDibaca }}</span>
        </button>

        <div x-show="notificationOpen"
             x-transition
             class="absolute right-0 mt-2 w-[27rem] max-w-[calc(100vw-2rem)] rounded-2xl border border-black/10 bg-white p-1.5 shadow-xl shadow-black/10"
             style="display:none">
          <div class="flex items-center justify-between px-3 py-2.5">
            <div>
              <p class="text-sm font-bold text-zinc-900">Notifikasi</p>
              <p class="text-[11px] text-zinc-400">Aktivitas terbaru</p>
            </div>
            @if($has('admin.log'))
              <a href="{{ route('admin.log') }}" class="text-[11px] font-bold text-orange-600 hover:text-orange-700">Lihat log</a>
            @endif
          </div>
          <div class="max-h-[32rem] space-y-1 overflow-y-auto border-t border-zinc-100 pt-1.5">
            @forelse($daftarNotifikasi as $notif)
              @php
                $dataNotif = is_array($notif->data) ? $notif->data : [];
                $urlNotif = $dataNotif['url'] ?? '#';
                $dibaca = !is_null($notif->read_at);
              @endphp
              <a href="{{ $urlNotif === '#' ? 'javascript:void(0)' : $urlNotif }}"
                 @if(!$dibaca) data-mark-notification="{{ $notif->id }}" @endif
                 class="flex gap-3 rounded-xl px-3 py-3 transition {{ $dibaca ? 'bg-white hover:bg-zinc-50' : 'bg-orange-50/80 hover:bg-orange-100/70' }}">
                <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full {{ $dibaca ? 'bg-zinc-300' : 'bg-orange-500 ring-4 ring-orange-100' }}"></span>
                <span class="min-w-0 flex-1">
                  <span class="block text-sm font-bold text-zinc-800">{{ $dataNotif['title'] ?? 'Notifikasi' }}</span>
                  <span class="mt-1 block text-xs leading-relaxed text-zinc-500">{{ $dataNotif['message'] ?? '' }}</span>
                  <span class="mt-2 flex items-center justify-between gap-2 text-[10px] text-zinc-400">
                    <time datetime="{{ $notif->created_at->toIso8601String() }}">{{ $notif->created_at->translatedFormat('d M Y • H:i') }}</time>
                    <b class="font-bold {{ $dibaca ? 'text-zinc-400' : 'text-orange-600' }}">{{ $dibaca ? 'Sudah dibaca' : 'Belum dibaca' }}</b>
                  </span>
                </span>
              </a>
            @empty
              <div class="px-3 py-10 text-center">
                <p class="text-sm font-bold text-zinc-700">Belum ada notifikasi</p>
                <p class="mt-1 text-xs text-zinc-400">Aktivitas terbaru akan tampil di sini.</p>
              </div>
            @endforelse
          </div>
        </div>
      </div>

      {{-- Profil admin --}}
      <div class="relative">
        <button type="button"
                @click="profileOpen = !profileOpen; notificationOpen = false"
                class="inline-flex h-11 items-center gap-2 rounded-full border border-black/10 bg-white/90 py-1 pl-1 pr-3 text-zinc-900 shadow-sm backdrop-blur-xl transition hover:bg-white"
                aria-label="Menu profil admin"
                :aria-expanded="profileOpen">
          @if($fotoUserUrl)
            <img src="{{ $fotoUserUrl }}" alt="Foto {{ $namaAdmin }}" class="h-9 w-9 shrink-0 rounded-full object-cover shadow-sm">
          @else
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-orange-500 text-sm font-extrabold text-white shadow-sm">{{ $inisialAdmin }}</span>
          @endif
          <span class="hidden max-w-32 truncate text-sm font-semibold sm:block">{{ $namaAdmin }}</span>
          <svg class="h-3 w-3 transition-transform" :class="profileOpen && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 9l7 7 7-7"/></svg>
        </button>

        <div x-show="profileOpen"
             x-transition
             class="absolute right-0 mt-2 w-60 rounded-2xl border border-black/10 bg-white p-1.5 shadow-lg shadow-black/10"
             style="display:none">
          <div class="mb-1 border-b border-zinc-100 px-3 py-2.5">
            <p class="truncate text-sm font-bold text-zinc-900">{{ $namaAdmin }}</p>
            <p class="truncate text-xs text-zinc-500">{{ $user->email ?? '' }}</p>
          </div>
          @if($has('admin.profil'))
            <a href="{{ route('admin.profil') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-zinc-700 transition hover:bg-orange-50 hover:text-orange-600">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['profile'] }}"/></svg>
              Profil Saya
            </a>
          @endif
          @if($has('logout'))
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['logout'] }}"/></svg>
                Keluar
              </button>
            </form>
          @endif
        </div>
      </div>
    </div>
  @endif

  {{-- Profil Pimpinan --}}
  @if($isPimpinan)
    @php
      $namaPimpinan = $user->name ?? 'Pimpinan';
      $inisialPimpinan = mb_strtoupper(
          mb_substr(trim($namaPimpinan), 0, 1)
      );
    @endphp

    <div
      class="fixed top-4 right-4 z-[60] lg:top-6"
      x-data="{ profileOpen: false }"
      @click.outside="profileOpen = false"
      @keydown.escape.window="profileOpen = false">

      <div class="relative">
        <button
          type="button"
          @click="profileOpen = !profileOpen"
          class="inline-flex h-11 items-center gap-2 rounded-full border border-black/10 bg-white/90 py-1 pl-1 pr-3 text-zinc-900 shadow-sm backdrop-blur-xl transition hover:bg-white"
          aria-label="Menu profil pimpinan"
          :aria-expanded="profileOpen">

          @if($fotoUserUrl)
            <img src="{{ $fotoUserUrl }}" alt="Foto {{ $namaPimpinan }}" class="h-9 w-9 shrink-0 rounded-full object-cover shadow-sm">
          @else
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-orange-500 text-sm font-extrabold text-white shadow-sm">
              {{ $inisialPimpinan }}
            </span>
          @endif

          <span class="hidden max-w-32 truncate text-sm font-semibold sm:block">
            {{ $namaPimpinan }}
          </span>

          <svg
            class="h-3 w-3 transition-transform"
            :class="profileOpen && 'rotate-180'"
            fill="none"
            stroke="currentColor"
            stroke-width="2.4"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 9l7 7 7-7"/>
          </svg>
        </button>

        {{-- Dropdown Profil --}}
        <div
          x-show="profileOpen"
          x-transition
          class="absolute right-0 mt-2 w-60 rounded-2xl border border-black/10 bg-white p-1.5 shadow-lg shadow-black/10"
          style="display:none">

          {{-- Identitas --}}
          <div class="mb-1 border-b border-zinc-100 px-3 py-2.5">
            <p class="truncate text-sm font-bold text-zinc-900">
              {{ $namaPimpinan }}
            </p>
            <p class="truncate text-xs text-zinc-500">
              {{ $user->email ?? '' }}
            </p>
          </div>

          {{-- Profil Saya --}}
          @if($has('pimpinan.profil'))
            <a
              href="{{ route('pimpinan.profil') }}"
              class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-zinc-700 transition hover:bg-orange-50 hover:text-orange-600">

              <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['profile'] }}"/>
              </svg>

              Profil Saya
            </a>
          @endif

          {{-- Keluar --}}
          @if($has('logout'))
            <form method="POST" action="{{ route('logout') }}">
              @csrf

              <button
                type="submit"
                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">

                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['logout'] }}"/>
                </svg>

                Keluar
              </button>
            </form>
          @endif

        </div>
      </div>
    </div>
  @endif

  <!-- Overlay Mobile -->
  <div
    x-show="mobileOpen"
    x-transition.opacity
    @click="mobileOpen = false"
    class="fixed inset-0 z-40 bg-black/40 backdrop-blur-sm lg:hidden"
    style="display: none;">
  </div>

  <!-- Tombol Hamburger Mobile (hilang saat drawer terbuka) -->
  <button
    type="button"
    x-show="!mobileOpen"
    x-transition.opacity
    @click="mobileOpen = true"
    aria-label="Buka menu"
    class="fixed top-4 left-4 z-[60] lg:hidden
           w-12 h-12 rounded-2xl
           flex items-center justify-center
           text-zinc-900 bg-white
           border border-zinc-200 shadow-lg">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
    </svg>
  </button>

  <aside
    id="sidebar"
    x-cloak
    :class="mobileOpen ? 'sb-mobile-open' : ''"
    class="sb-no-anim fixed top-0 left-0 z-50 flex flex-col justify-between
           m-4 py-3 h-[calc(100vh-32px)] h-[calc(100dvh-32px)]
           w-64 max-w-[calc(100vw-32px)]
           text-zinc-900 rounded-3xl
           bg-white
           border border-zinc-200
           shadow-[0_8px_30px_rgba(0,0,0,0.08)]
           transition-all duration-500 ease-in-out

           lg:sticky lg:top-4 lg:left-auto lg:ml-4 lg:mr-0
           lg:shrink-0">

    <!-- TOP SECTION: Logo & Toggle -->
    <div class="shrink-0 px-3">
      <div class="flex items-center gap-3 px-2 pb-2 cursor-pointer group"
           :class="expanded ? 'justify-between' : 'justify-center'"
           @click="toggleLogo()">

        <div class="flex items-center gap-3 min-w-0">
          <img src="{{ \App\Models\ProfilPerusahaan::logoUrl() }}"
               alt="Logo"
               class="h-10 w-auto max-w-[44px] shrink-0 object-contain">

          <div x-show="expanded"
               x-transition:enter="transition ease-out duration-500"
               x-transition:enter-start="opacity-0 -translate-x-2"
               x-transition:enter-end="opacity-100 translate-x-0"
               x-transition:leave="transition ease-in duration-100"
               x-transition:leave-start="opacity-100 translate-x-0"
               x-transition:leave-end="opacity-0 -translate-x-2"
               class="min-w-0 leading-tight">
            <p class="font-bold tracking-tight text-sm whitespace-nowrap text-zinc-900">Galeri <span class="text-orange-500">Magang</span></p>
            <p class="text-[11px] font-normal whitespace-nowrap text-zinc-400">{{ $labelPeran }}</p>
          </div>
        </div>

        <button x-show="expanded"
                x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 -translate-x-1"
                x-transition:enter-end="opacity-100 translate-x-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 translate-x-0"
                x-transition:leave-end="opacity-0 -translate-x-1"
                type="button"
                aria-label="Tutup menu"
                class="text-zinc-300 group-hover:text-zinc-900 transition focus:outline-none">
          <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 16 16">
            <path d="M11.5 15l-7-7 7-7v14z"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Menu Navigasi
- tetap berada di tengah vertikal dan berjarak dari logo
- scroll hanya aktif saat sidebar terbuka (agar tooltip saat dilipat tidak terpotong) -->
    <nav class="min-h-0 max-h-full my-auto px-3 relative"
         :class="expanded ? 'overflow-y-auto' : ''">

      <ul class="space-y-3">

        @foreach($menu as $m)

          {{-- ================= TOMBOL TUNGGAL ================= --}}
          @if($m['type'] === 'link')
            @php $active = request()->routeIs($m['match']); @endphp

            <li class="relative group/menu">
              <a href="{{ $href($m['route']) }}"
                 @click="onNavClick()"
                 :class="[
                   expanded ? 'w-full px-1.5 py-1.5 rounded-2xl' : 'w-11 mx-auto rounded-full',
                   expanded && {{ $active ? 'true' : 'false' }} ? 'bg-zinc-100' : ''
                 ]"
                 class="flex items-center gap-3 transition-colors
                        {{ $active ? 'text-zinc-900' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900' }}">

                <span class="shrink-0 flex items-center justify-center w-11 h-11 rounded-full transition-all duration-300
                             {{ $active ? 'bg-zinc-900 text-white shadow-md' : '' }}">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$m['icon']] ?? $icons['home'] }}"/>
                  </svg>
                </span>

                <span x-show="expanded"
                      x-transition:enter="transition ease-out duration-500"
                      x-transition:enter-start="opacity-0 -translate-x-2"
                      x-transition:enter-end="opacity-100 translate-x-0"
                      x-transition:leave="transition ease-in duration-100"
                      x-transition:leave-start="opacity-100 translate-x-0"
                      x-transition:leave-end="opacity-0 -translate-x-2"
                      class="text-sm font-bold whitespace-nowrap">
                  {{ $m['label'] }}
                </span>
              </a>

              <!-- Tooltip (hanya desktop saat sidebar dilipat) -->
              <div x-show="!expanded"
                   class="absolute left-full ml-4 top-1/2 -translate-y-1/2 bg-orange-500 text-white text-xs font-semibold px-4 py-2.5 rounded-full opacity-0 -translate-x-2.5 group-hover/menu:opacity-100 group-hover/menu:translate-x-0 transition-all duration-300 pointer-events-none whitespace-nowrap z-[999] shadow-xl">
                {{ $m['label'] }}
              </div>
            </li>

          {{-- ================= 1 TOMBOL + DROPDOWN ================= --}}
          @else
            @php
              $groupActive = false;
              foreach ($m['items'] as $sub) {
                if (request()->routeIs($sub['match'])) { $groupActive = true; break; }
              }
            @endphp

            <li class="relative group/menu">
              <button type="button"
                      @click="toggleGroup('{{ $m['key'] }}')"
                      :aria-expanded="expanded && group === '{{ $m['key'] }}'"
                      :class="[
                        expanded ? 'w-full px-1.5 py-1.5 rounded-2xl' : 'w-11 mx-auto rounded-full',
                        expanded && group === '{{ $m['key'] }}' ? 'bg-zinc-100' : ''
                      ]"
                      class="flex items-center gap-3 text-left transition-colors
                             {{ $groupActive ? 'text-zinc-900' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900' }}">

                <span class="shrink-0 flex items-center justify-center w-11 h-11 rounded-full transition-all duration-300
                             {{ $groupActive ? 'bg-zinc-900 text-white shadow-md' : '' }}">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$m['icon']] ?? $icons['home'] }}"/>
                  </svg>
                </span>

                <span x-show="expanded"
                      x-transition:enter="transition ease-out duration-500"
                      x-transition:enter-start="opacity-0 -translate-x-2"
                      x-transition:enter-end="opacity-100 translate-x-0"
                      x-transition:leave="transition ease-in duration-100"
                      x-transition:leave-start="opacity-100 translate-x-0"
                      x-transition:leave-end="opacity-0 -translate-x-2"
                      class="flex-1 min-w-0 text-sm font-bold whitespace-nowrap truncate">
                  {{ $m['label'] }}
                </span>

                <svg x-show="expanded"
                     x-transition:leave="transition ease-in duration-100"
                     class="w-3.5 h-3.5 mr-2 shrink-0 text-zinc-400 transition-transform duration-300"
                     :class="group === '{{ $m['key'] }}' ? 'rotate-180 text-zinc-900' : ''"
                     fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 9l7 7 7-7"/>
                </svg>
              </button>

              <!-- Dropdown sub-menu: teks sejajar lurus dengan label bab di atasnya -->
              <ul x-show="expanded && group === '{{ $m['key'] }}'"
                  x-transition:enter="transition ease-out duration-300"
                  x-transition:enter-start="opacity-0 -translate-y-2"
                  x-transition:enter-end="opacity-100 translate-y-0"
                  x-transition:leave="transition ease-in duration-150"
                  x-transition:leave-start="opacity-100 translate-y-0"
                  x-transition:leave-end="opacity-0 -translate-y-2"
                  class="mt-1 mb-1 space-y-0.5"
                  style="display:none">
                @foreach($m['items'] as $sub)
                  @php $subActive = request()->routeIs($sub['match']); @endphp
                  <li class="group/sub">
                    <a href="{{ $href($sub['route']) }}"
                       @click="onNavClick()"
                       class="flex items-center gap-3 rounded-xl px-1.5 py-2 text-[13px] whitespace-nowrap transition-colors
                              {{ $subActive ? 'text-orange-600 bg-orange-50' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-100' }}">
                      <span class="shrink-0 flex w-11 justify-center">
                        <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover/sub:rotate-[72deg] group-hover/sub:scale-125
                                    {{ $subActive ? 'text-orange-500' : 'text-zinc-300 group-hover/sub:text-orange-400' }}"
                             fill="currentColor" viewBox="0 0 24 24">
                          <path d="{{ $starPath }}"/>
                        </svg>
                      </span>
                      {{ $sub['label'] }}
                    </a>
                  </li>
                @endforeach
              </ul>

              <!-- Tooltip (hanya desktop saat sidebar dilipat) -->
              <div x-show="!expanded"
                   class="absolute left-full ml-4 top-[22px] -translate-y-1/2 bg-orange-500 text-white text-xs font-semibold px-4 py-2.5 rounded-full opacity-0 -translate-x-2.5 group-hover/menu:opacity-100 group-hover/menu:translate-x-0 transition-all duration-300 pointer-events-none whitespace-nowrap z-[999] shadow-xl">
                {{ $m['label'] }}
              </div>
            </li>
          @endif

        @endforeach

      </ul>

    </nav>

<!-- BOTTOM SECTION: Website Utama (terpisah di bagian bawah sidebar, tanpa garis atas, ikon oranye transparan) -->
    @if($has('home'))
      <div class="shrink-0 px-3 pt-2">
        <div class="relative group/menu">
          <a href="{{ route('home') }}"
             @click="onNavClick()"
             :class="expanded ? 'w-full px-1.5 py-1.5 rounded-2xl' : 'w-11 mx-auto rounded-full'"
             class="flex items-center gap-3 text-zinc-700 transition-colors hover:bg-orange-50/70 hover:text-zinc-900">
            <span class="shrink-0 flex items-center justify-center w-11 h-11 rounded-full text-orange-500 transition-all duration-300">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10"/>
              </svg>
            </span>
            <span x-show="expanded"
                  x-transition:enter="transition ease-out duration-500"
                  x-transition:enter-start="opacity-0 -translate-x-2"
                  x-transition:enter-end="opacity-100 translate-x-0"
                  x-transition:leave="transition ease-in duration-100"
                  x-transition:leave-start="opacity-100 translate-x-0"
                  x-transition:leave-end="opacity-0 -translate-x-2"
                  class="text-sm font-bold whitespace-nowrap">
              Website Utama
            </span>
          </a>

          <!-- Tooltip (hanya desktop saat sidebar dilipat) -->
          <div x-show="!expanded"
               class="absolute left-full ml-4 top-1/2 -translate-y-1/2 bg-orange-500 text-white text-xs font-semibold px-4 py-2.5 rounded-full opacity-0 -translate-x-2.5 group-hover/menu:opacity-100 group-hover/menu:translate-x-0 transition-all duration-300 pointer-events-none whitespace-nowrap z-[999] shadow-xl">
            Website Utama
          </div>
        </div>
      </div>
    @endif

  </aside>
</div>

<script>
document.querySelectorAll('[data-mark-notification]').forEach(function(item){
  item.addEventListener('click', function(){
    fetch('/notifikasi/' + item.dataset.markNotification + '/dibaca', {
      method:'PATCH',
      headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'}
    });
  });
});
</script>