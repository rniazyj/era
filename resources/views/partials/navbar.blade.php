{{--
  Navbar ERA (dipakai bersama oleh semua halaman publik)
  Pakai di semua halaman:  @include('partials.navbar')
  Letakkan di resources/views/partials/navbar.blade.php

  Catatan: id "nav" / "nav-logo" dan class "nav-i" sengaja dipertahankan.
--}}
@php
  use Illuminate\Support\Facades\Schema;
  use Illuminate\Support\Facades\Storage;
  use Illuminate\Support\Str;

  $user = auth()->user();
  $dashboardUrl = null;
  $profilUrl = null;
  $nama = null;
  $inisial = null;
  $fotoUserUrl = null;
  $notifItems = collect();
  $notifCount = 0;

  $logoutIconPath = $icons['logout'] ?? 'M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1';

  if ($user) {
    if ($user->isAdmin()) {
      $dashboardUrl = route('admin.dashboard');
    } elseif ($user->isPimpinan()) {
      $dashboardUrl = route('pimpinan.dashboard');
    }
    if (!$user->isAdmin() && !$user->isPimpinan()) {
      $profilUrl = route('pelamar.profil');
    }
    $nama = $user->name;
    $inisial = mb_strtoupper(mb_substr($nama, 0, 1));

    $kandidatFoto = collect([
      $user->foto ?? null,
      $user->avatar ?? null,
      $user->foto_profil ?? null,
      $profil->foto ?? null,
      optional($user->pelamar ?? null)->foto ?? null,
      optional($user->profil ?? null)->foto ?? null,
    ])->first(fn ($v) => filled($v));

    if (filled($kandidatFoto)) {
      if (Str::startsWith($kandidatFoto, ['http://', 'https://'])) {
        $fotoUserUrl = $kandidatFoto;
      } else {
        $bersih = ltrim(preg_replace('#^(storage/|public/)#', '', (string) $kandidatFoto), '/');
        if (Storage::disk('public')->exists($bersih)) {
          $fotoUserUrl = Storage::disk('public')->url($bersih);
        } elseif (file_exists(public_path($kandidatFoto))) {
          $fotoUserUrl = asset($kandidatFoto);
        }
      }
    }

    $rawNotif = $notifikasi ?? (method_exists($user, 'unreadNotifications') ? $user->unreadNotifications->take(8) : collect());
    $rawCollection = collect($rawNotif);

    if ($rawCollection->isNotEmpty()) {
      $notifItems = $rawCollection->take(8)->map(function ($n) {
        $data = is_array($n->data ?? null) ? $n->data : [];
        return [
          'judul' => $n->judul ?? $n->title ?? ($data['judul'] ?? $data['title'] ?? 'Notifikasi'),
          'pesan' => $n->pesan ?? $n->body ?? $n->message ?? ($data['pesan'] ?? $data['body'] ?? $data['message'] ?? ''),
          'waktu' => $n->waktu ?? (isset($n->created_at) ? optional($n->created_at)->diffForHumans() : ''),
          'url'   => $n->url ?? ($data['url'] ?? '#'),
        ];
      });
      $notifCount = $notifUnreadCount ?? $notifItems->count();
    } elseif ($user->isAdmin() && class_exists(\App\Models\Lamaran::class) && Schema::hasTable('lamaran')) {
      $notifItems = \App\Models\Lamaran::query()->latest()->take(6)->get()->map(function ($l) {
        $pelamarNama = $l->nama_pelamar ?? $l->nama ?? optional($l->user)->name ?? 'Pelamar baru';
        $posisi = $l->posisi ?? optional($l->lowongan)->judul ?? optional($l->program)->nama_program ?? 'Lamaran masuk';
        return [
          'judul' => $pelamarNama,
          'pesan' => 'Mengirim lamaran untuk ' . $posisi,
          'waktu' => isset($l->created_at) ? optional($l->created_at)->diffForHumans() : '',
          'url'   => route('admin.dashboard'),
        ];
      });
      $notifCount = Schema::hasColumn('lamaran', 'status_lamaran')
        ? \App\Models\Lamaran::where('status_lamaran', 'diproses')->count()
        : $notifItems->count();
    }
  }

  // Format item: [judul, keterangan, url, aktif?]
  $tentangItems = [
    ['Galeri Magang', 'Profil program, visi & misi', route('tentang'),          request()->routeIs('tentang')],
    ['Tim Kepompong', 'Tim & mentor pembimbing',     route('tentang.tim'),      request()->routeIs('tentang.tim')],
    ['Kegiatan',      'Kegiatan selama magang',      route('tentang.kegiatan'), request()->routeIs('tentang.kegiatan')],
  ];

  $karierItems = [
    ['Lowongan Kerja', 'Posisi full-time & fresh graduate', route('lowongan.index'), request()->routeIs('lowongan.*')],
    ['Program Magang', 'Magang konversi & non-konversi',    route('program.index'),  request()->routeIs('program.*', 'internship.*')],
  ];

  // 'url' null = pemicu saja (tidak membuka halaman).
  $menus = [
    ['label' => 'Tentang', 'url' => route('tentang'), 'items' => $tentangItems],
    ['label' => 'Karier',  'url' => null,             'items' => $karierItems],
  ];
@endphp

<style>
  /* ===== Navbar: putih solid, sedikit playful ===== */
  .nv{ position:fixed; z-index:50; top:0; left:0; right:0; background:#fff; color:#18181b; font-size:.875rem; line-height:1.5; border-bottom:2px solid #111; box-shadow:0 4px 0 #f97316; }
  .nv *{ box-sizing:border-box; }
  .nv-in{ max-width:80rem; margin:0 auto; padding:0 1.5rem; height:4rem; display:grid; grid-template-columns:1fr auto 1fr; align-items:center; }

  /* Logo: transparan, tanpa lingkaran, ukuran lebih besar */
  .nv-logo{ display:flex; align-items:center; gap:.65rem; justify-self:start; font-size:1.125rem; font-weight:600; letter-spacing:-.025em; text-decoration:none; color:inherit; }
  .nv-logo img{ width:auto; height:3.1rem; max-width:4.5rem; flex-shrink:0; object-fit:contain; background:transparent; border:0; border-radius:0; box-shadow:none; padding:0; transition:transform .3s; }
  .nv-logo:hover img{ transform:rotate(-5deg) scale(1.06); }
  .nv-logo-text{ display:flex; flex-direction:column; align-items:flex-start; line-height:.88; }
  .nv-logo-text small{ font-size:.88em; font-weight:700; color:#18181b; }
  .nv-logo-text strong{ font-size:.88em; font-weight:700; color:#f97316; }

  .nv-links{ display:none; align-items:center; list-style:none; gap:.35rem; margin:0; padding:0; }
  @media(min-width:768px){ .nv-links{ display:flex; } }

  /* Tautan menu: pill saat hover / aktif */
  .nv-links > li > a,.nv-dd-btn{ display:inline-flex; align-items:center; gap:.25rem; padding:.4rem .95rem; border-radius:9999px; border:2px solid transparent; background:none; font:inherit; color:inherit; text-decoration:none; cursor:pointer; transition:background .2s,border-color .2s,transform .2s; }
  .nv-links > li > a:hover,.nv-dd-btn:hover,.nv-dd:hover .nv-dd-btn,.nv-dd:focus-within .nv-dd-btn{ background:#ffedd5; transform:translateY(-1px); }
  .nv-links > li > a.on,.nv-dd-btn.on{ background:#fff1e4; border-color:#111; font-weight:600; }
  .nv-text{ text-decoration:none; color:inherit; padding:.35rem .15rem; border-radius:9999px; transition:color .2s; }
  .nv-text:hover{ color:#f97316; }

  /* Dropdown (Tentang & Karier) */
  .nv-dd{ position:relative; }
  .nv-dd-btn span{ font-size:10px; display:inline-block; transition:transform .25s; }
  .nv-dd:hover .nv-dd-btn span,.nv-dd:focus-within .nv-dd-btn span{ transform:rotate(180deg); }
  .nv-dd-menu{
    position:absolute; left:50%; top:100%; min-width:15rem; padding-top:.75rem;
    opacity:0; visibility:hidden; transform:translate(-50%,6px);
    transition:opacity .2s,transform .2s,visibility 0s .2s;
  }
  .nv-dd:hover .nv-dd-menu,.nv-dd:focus-within .nv-dd-menu{ opacity:1; visibility:visible; transform:translate(-50%,0); transition:opacity .2s,transform .2s; }
  .nv-dd-box{ background:#fff; border-radius:1rem; border:2px solid #111; box-shadow:4px 4px 0 #111; padding:.35rem; }
  .nv-links .nv-dd-box a{ display:flex; flex-direction:column; gap:.1rem; padding:.6rem .8rem; border-radius:.7rem; font-size:.82rem; font-weight:600; color:#18181b; line-height:1.35; text-decoration:none; transition:background .2s,transform .2s; }
  .nv-links .nv-dd-box a small{ font-size:.7rem; font-weight:500; color:rgba(0,0,0,.5); }
  .nv-links .nv-dd-box a:hover{ background:#ffedd5; transform:translateX(3px); }
  .nv-links .nv-dd-box a.on{ background:#fff1e4; }

  .nv-r{ grid-column:3; justify-self:end; display:flex; align-items:center; gap:.85rem; }
  @media(max-width:639px){ .nv-help{ display:none; } }

  /* Tombol pill bergaya stiker */
  .nv-pill{
    display:inline-flex; align-items:center; gap:.5rem; padding:.4rem 1.25rem; border-radius:9999px; border:2px solid #111;
    background:#fff; color:#111; font:inherit; font-weight:600; text-decoration:none; cursor:pointer; box-shadow:2px 2px 0 #111;
    transition:background .25s,color .25s,transform .2s,box-shadow .2s;
  }
  .nv-pill:hover{ transform:translate(-1px,-1px); box-shadow:3px 3px 0 #f97316; }
  .nv-cta{ background:#f97316; color:#fff; }
  .nv-cta:hover{ background:#111; color:#fff; box-shadow:3px 3px 0 #f97316; }

  /* Lonceng notifikasi polos + titik kecil di kanan atas */
  .nv-notif{ position:relative; display:inline-flex; align-items:center; }
  .nv-bell{
    position:relative; padding:.15rem; border:0; background:transparent; color:#18181b;
    display:inline-flex; align-items:center; justify-content:center; cursor:pointer;
    transition:color .2s,transform .2s;
  }
  .nv-bell:hover{ color:#f97316; transform:translateY(-1px); }
  .nv-bell-dot{
    position:absolute; top:.1rem; right:.06rem; width:.42rem; height:.42rem;
    border-radius:9999px; background:#ef4444; box-shadow:0 0 0 1.5px #fff;
  }
  .nv-bell-menu{
    position:absolute; right:0; top:calc(100% + .7rem); width:19rem; max-width:90vw;
    background:#fff; border:2px solid #111; border-radius:1rem; box-shadow:4px 4px 0 #111; overflow:hidden;
    opacity:0; visibility:hidden; transform:translateY(-6px); transition:opacity .2s,transform .2s,visibility 0s .2s;
  }
  .nv-notif.open .nv-bell-menu{ opacity:1; visibility:visible; transform:none; transition:opacity .2s,transform .2s; }
  .nv-bell-h{ padding:.6rem .85rem; border-bottom:2px dashed rgba(0,0,0,.12); font-size:.78rem; font-weight:700; display:flex; justify-content:space-between; align-items:center; }
  .nv-bell-list{ max-height:16rem; overflow-y:auto; }
  .nv-bell-item{ display:block; padding:.6rem .85rem; text-decoration:none; color:#18181b; border-bottom:1px solid rgba(0,0,0,.06); transition:background .15s; }
  .nv-bell-item:last-child{ border-bottom:0; }
  .nv-bell-item:hover{ background:#ffedd5; }
  .nv-bell-item b{ display:block; font-size:.78rem; font-weight:600; }
  .nv-bell-item p{ margin:.1rem 0 0; font-size:.72rem; color:rgba(0,0,0,.6); line-height:1.35; }
  .nv-bell-item span{ display:block; margin-top:.2rem; font-size:.66rem; color:#ea580c; }
  .nv-bell-empty{ padding:1rem .85rem; text-align:center; font-size:.75rem; color:rgba(0,0,0,.5); }

  /* Profil (setelah masuk) */
  .nv-user{ position:relative; }
  .nv-prof{ padding:.25rem .875rem .25rem .25rem; }
  .nv-av{ width:1.75rem; height:1.75rem; border-radius:50%; background:#f97316; color:#fff; display:grid; place-items:center; font-size:.78rem; font-weight:600; flex:none; object-fit:cover; }
  .nv-name{ max-width:9rem; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
  .nv-caret{ width:12px; height:12px; flex:none; transition:transform .3s; }
  .nv-user.open .nv-caret{ transform:rotate(180deg); }
  @media(max-width:520px){ .nv-name{ display:none; } .nv-prof{ padding-right:.5rem; } }

  .nv-menu{
    position:absolute; right:0; top:calc(100% + .7rem); min-width:13rem; padding:.4rem;
    background:#fff; border:2px solid #111; border-radius:1rem; box-shadow:4px 4px 0 #111;
    opacity:0; visibility:hidden; transform:translateY(-6px); transition:opacity .2s,transform .2s,visibility 0s .2s;
  }
  .nv-user.open .nv-menu{ opacity:1; visibility:visible; transform:none; transition:opacity .2s,transform .2s; }
  .nv-menu-h{ padding:.55rem .7rem .65rem; border-bottom:2px dashed rgba(0,0,0,.12); margin-bottom:.35rem; }
  .nv-menu-h b{ display:block; font-size:.82rem; font-weight:600; }
  .nv-menu-h span{ display:block; font-size:.72rem; color:rgba(0,0,0,.5); overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:12rem; }
  .nv-item{
    display:block; width:100%; padding:.55rem .7rem; border:0; border-radius:.6rem; background:transparent; color:#111;
    font:inherit; font-size:.82rem; text-align:left; text-decoration:none; cursor:pointer; transition:background .2s,color .2s;
  }
  .nv-item:hover{ background:#ffedd5; }
</style>

<header id="nav" class="nv">
  <nav class="nv-in" aria-label="Navigasi utama">
    <a href="{{ route('home') }}" id="nav-logo" class="nv-logo">
      <img src="{{ \App\Models\ProfilPerusahaan::logoUrl() }}" alt="Logo Galeri Magang">
      <span class="nv-logo-text"><small>Galeri</small><strong>Magang</strong></span>
    </a>

    <ul class="nv-links nav-i">
      <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}">Beranda</a></li>

      @foreach($menus as $menu)
        @php $menuAktif = collect($menu['items'])->contains(fn ($it) => $it[3]); @endphp
        <li class="nv-dd">
          @if($menu['url'])
            <a href="{{ $menu['url'] }}" class="nv-dd-btn {{ $menuAktif ? 'on' : '' }}" aria-haspopup="true">{{ $menu['label'] }} <span>▾</span></a>
          @else
            <button type="button" class="nv-dd-btn {{ $menuAktif ? 'on' : '' }}" aria-haspopup="true">{{ $menu['label'] }} <span>▾</span></button>
          @endif
          <div class="nv-dd-menu">
            <div class="nv-dd-box">
              @foreach($menu['items'] as [$label, $ket, $url, $aktif])
                <a href="{{ $url }}" class="{{ $aktif ? 'on' : '' }}">
                  {{ $label }}
                  <small>{{ $ket }}</small>
                </a>
              @endforeach
            </div>
          </div>
        </li>
      @endforeach
    </ul>

    <div class="nv-r nav-i">
      <a href="{{ route('bantuan') }}" class="nv-text nv-help">FAQ</a>

      @auth
        <div class="nv-notif" id="nvNotif">
          <button type="button" class="nv-bell" id="nvBellBtn" aria-haspopup="true" aria-expanded="false" aria-controls="nvBellMenu" aria-label="Notifikasi">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>
              <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
            </svg>
            @if($notifCount > 0)
              <span class="nv-bell-dot" aria-hidden="true"></span>
            @endif
          </button>

          <div class="nv-bell-menu" id="nvBellMenu" role="menu">
            <div class="nv-bell-h">
              <span>Notifikasi</span>
              @if($notifCount > 0)<span>{{ $notifCount }}</span>@endif
            </div>
            <div class="nv-bell-list">
              @forelse($notifItems as $item)
                <a href="{{ $item['url'] }}" class="nv-bell-item" role="menuitem">
                  <b>{{ $item['judul'] }}</b>
                  @if(filled($item['pesan']))<p>{{ $item['pesan'] }}</p>@endif
                  @if(filled($item['waktu']))<span>{{ $item['waktu'] }}</span>@endif
                </a>
              @empty
                <div class="nv-bell-empty">Tidak ada notifikasi baru</div>
              @endforelse
            </div>
          </div>
        </div>

        <div class="nv-user" id="nvUser">
          <button type="button" class="nv-pill nv-prof" id="nvBtn" aria-haspopup="true" aria-expanded="false" aria-controls="nvMenu">
            @if($fotoUserUrl)
              <img src="{{ $fotoUserUrl }}" class="nv-av" alt="Foto profil {{ $nama }}">
            @else
              <span class="nv-av" aria-hidden="true">{{ $inisial }}</span>
            @endif

            <span class="nv-name">{{ $nama }}</span>

            <svg class="nv-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M5 9l7 7 7-7"/>
            </svg>
          </button>

          <div class="nv-menu" id="nvMenu" role="menu">
            <div class="nv-menu-h">
              <b>{{ $nama }}</b>
              <span>{{ $user->email }}</span>
            </div>
            @if($profilUrl)
              <a href="{{ $profilUrl }}" class="nv-item" role="menuitem">Lihat Profil</a>
            @endif
            @if($dashboardUrl)
              <a href="{{ $dashboardUrl }}" class="nv-item" role="menuitem">Halaman Admin</a>
            @endif
            <form action="{{ route('logout') }}" method="POST" style="margin-top:.25rem">
              @csrf
              <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50" role="menuitem">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $logoutIconPath }}"/></svg>
                Keluar
              </button>
            </form>
          </div>
        </div>
      @else
        <a href="{{ route('login') }}" class="nv-pill nv-cta">Mulai Sekarang</a>
      @endauth
    </div>
  </nav>
</header>

@auth
<script>
  (() => {
    const setupDropdown = (boxId, btnId) => {
      const box = document.getElementById(boxId);
      const btn = document.getElementById(btnId);
      if (!box || !btn) return null;
      const set = open => { box.classList.toggle('open', open); btn.setAttribute('aria-expanded', String(open)); };
      btn.addEventListener('click', e => { e.stopPropagation(); set(!box.classList.contains('open')); });
      return { box, set };
    };

    const userDd = setupDropdown('nvUser', 'nvBtn');
    const bellDd = setupDropdown('nvNotif', 'nvBellBtn');

    document.getElementById('nvBtn')?.addEventListener('click', () => bellDd?.set(false));
    document.getElementById('nvBellBtn')?.addEventListener('click', () => userDd?.set(false));

    document.addEventListener('click', e => {
      if (userDd && !userDd.box.contains(e.target)) userDd.set(false);
      if (bellDd && !bellDd.box.contains(e.target)) bellDd.set(false);
    });
    addEventListener('keydown', e => {
      if (e.key === 'Escape') {
        userDd?.set(false);
        bellDd?.set(false);
      }
    });
  })();
</script>
@endauth