{{-- resources/views/admin/konten/index.blade.php --}}
@extends('layouts.dashboard')

@section('title', 'Konten Website - Galeri Magang')

@section('content')
@include('admin.konten._gaya')

@php
  use Illuminate\Support\Str;

  $panelAwal = old('_panel') ?: ($bagianAktif ?? request('bagian', 'lobby'));

  $koleksiHeroFoto = collect($heroFotoLima ?? []);
  $slotHeroLima = collect(range(0, 4))->map(function ($idx) use ($koleksiHeroFoto) {
    $item = $koleksiHeroFoto->get($idx);
    return [
      'index' => $idx + 1,
      'id'    => $item?->getKey(),
      'judul' => $item?->judul ?? ('Foto Hero ' . ($idx + 1)),
      'url'   => $item && method_exists($item, 'fotoUrl') ? $item->fotoUrl() : null,
    ];
  });

  $urlPengertian = ($profil && method_exists($profil, 'fotoUrl') ? $profil->fotoUrl() : null)
    ?: ($tentang['foto'] ?? ($hero['foto'] ?? null));

  $fotoBawahList = collect($galeriBawah ?? []);
@endphp

<div class="kw">
  <div class="kw-head">
    <div>
      <span class="eyebrow">Galeri Magang</span>
      <h1>Konten Website</h1>
      <p>Pilih menu pada dropdown di sebelah kiri untuk mengedit konten Beranda dan Tentang Galeri Magang.</p>
    </div>
  </div>

  @include('admin.konten._pesan')

  <div class="kw-layout">
    {{-- ========== DROPDOWN KIRI ========== --}}
    <aside class="kw-side" aria-label="Pilihan halaman dan bagian konten">
      <button type="button" class="kw-home {{ $panelAwal === 'lobby' ? 'on' : '' }}" data-select-panel="lobby">
        <span>Lobby / Pengantar</span>
        <span aria-hidden="true">⌂</span>
      </button>

      {{-- Dropdown Beranda --}}
      <div class="kw-dd {{ str_starts_with($panelAwal, 'beranda-') ? 'open' : '' }}" data-dd>
        <button type="button" class="kw-dd-btn" data-dd-toggle aria-expanded="{{ str_starts_with($panelAwal, 'beranda-') ? 'true' : 'false' }}">
          <span>Beranda</span>
          <span class="kw-dd-caret" aria-hidden="true">▾</span>
        </button>
        <div class="kw-dd-menu">
          <button type="button" class="kw-dd-item {{ $panelAwal === 'beranda-header' ? 'on' : '' }}" data-select-panel="beranda-header">
            <i>1</i>Foto Hero, Pengertian &amp; Galeri Bawah
          </button>
        </div>
      </div>

      {{-- Dropdown Tentang Galeri Magang --}}
      <div class="kw-dd {{ str_starts_with($panelAwal, 'tentang-') ? 'open' : '' }}" data-dd>
        <button type="button" class="kw-dd-btn" data-dd-toggle aria-expanded="{{ str_starts_with($panelAwal, 'tentang-') ? 'true' : 'false' }}">
          <span>Tentang Galeri Magang</span>
          <span class="kw-dd-caret" aria-hidden="true">▾</span>
        </button>
        <div class="kw-dd-menu">
          <button type="button" class="kw-dd-item {{ $panelAwal === 'tentang-profil' ? 'on' : '' }}" data-select-panel="tentang-profil">
            <i>1</i>Profil Galeri Magang
          </button>
          <button type="button" class="kw-dd-item {{ $panelAwal === 'tentang-visi-misi' ? 'on' : '' }}" data-select-panel="tentang-visi-misi">
            <i>2</i>Visi &amp; Misi
          </button>
          <button type="button" class="kw-dd-item {{ $panelAwal === 'tentang-kegiatan' ? 'on' : '' }}" data-select-panel="tentang-kegiatan">
            <i>3</i>Kegiatan
          </button>
          <button type="button" class="kw-dd-item {{ $panelAwal === 'tentang-funfact' ? 'on' : '' }}" data-select-panel="tentang-funfact">
            <i>4</i>Fun Fact
          </button>
          <button type="button" class="kw-dd-item {{ $panelAwal === 'tentang-tim' ? 'on' : '' }}" data-select-panel="tentang-tim">
            <i>5</i>Tim
          </button>
        </div>
      </div>
    </aside>

    {{-- ========== PANEL KANAN ========== --}}
    <div>
      {{-- 0. LOBBY / PENGANTAR --}}
      <section class="kw-lobby" data-panel="lobby" @if($panelAwal !== 'lobby') hidden @endif>
        <div class="kw-lobby-hero">
          <span class="kw-lobby-tag">Lobby &amp; Pengantar</span>
          <h2>Pengaturan Konten Website</h2>
          <p>
            Halaman ini menjadi pengantar sebelum mengedit konten. Klik menu pada dropdown di sebelah kiri:
            <strong>Beranda</strong> untuk 5 foto hero, deskripsi header, 1 foto pengertian, dan beberapa foto di bawah;
            <strong>Tentang Galeri Magang</strong> untuk profil Galeri Magang (tanpa foto karena memakai logo), visi &amp; misi, kegiatan, fun fact, dan tim.
          </p>
        </div>

        <div class="kw-lobby-grid">
          <div class="kw-lbox">
            <div>
              <h3>Beranda</h3>
              <p>Atur 5 foto hero, deskripsi header, 1 foto pengertian, serta koleksi foto di bagian bawah Beranda.</p>
            </div>
            <div class="kw-lbox-links">
              <button type="button" class="kw-btn sm" data-select-panel="beranda-header">Edit Konten Beranda</button>
              <a class="kw-btn ghost sm" href="{{ route('home') }}" target="_blank" rel="noopener">Lihat Beranda ↗</a>
            </div>
          </div>

          <div class="kw-lbox">
            <div>
              <h3>Tentang Galeri Magang</h3>
              <p>Kelola profil Galeri Magang, visi &amp; misi, kegiatan, fun fact, serta anggota tim.</p>
            </div>
            <div class="kw-lbox-links">
              <button type="button" class="kw-btn sm" data-select-panel="tentang-profil">Profil</button>
              <button type="button" class="kw-btn ghost sm" data-select-panel="tentang-visi-misi">Visi &amp; Misi</button>
              <button type="button" class="kw-btn ghost sm" data-select-panel="tentang-kegiatan">Kegiatan</button>
              <button type="button" class="kw-btn ghost sm" data-select-panel="tentang-funfact">Fun Fact</button>
              <button type="button" class="kw-btn ghost sm" data-select-panel="tentang-tim">Tim</button>
              <a class="kw-btn ghost sm" href="{{ route('tentang') }}" target="_blank" rel="noopener">Lihat Tentang ↗</a>
            </div>
          </div>
        </div>
      </section>

      {{-- 1. BERANDA: 5 FOTO HERO, DESKRIPSI, 1 FOTO PENGERTIAN & FOTO BAWAH --}}
      <div data-panel="beranda-header" @if($panelAwal !== 'beranda-header') hidden @endif>
        <div class="kw-where">
          <span>Bagian ini tampil di <strong>Beranda</strong> (Hero 5 foto, Pengertian 1 foto, dan Galeri Bawah).</span>
          <a class="kw-btn ghost sm" href="{{ route('home') }}" target="_blank" rel="noopener">Lihat di situs ↗</a>
        </div>

        @if($heroBeranda)
          <form class="kw-card" method="POST" action="{{ route('admin.konten.update', ['hero', $heroBeranda->getKey()]) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="_panel" value="beranda-header">

            {{-- 1A. 5 FOTO HERO --}}
            <div class="kw-sec">
              <div class="kw-sec-t">Foto Hero (5 Foto)</div>
              <p style="font-size:.78rem;color:#71717a;margin-bottom:.9rem">
                Kelola 5 foto yang tampil berjejer di bagian Hero Beranda (disarankan gambar transparan / cutout).
              </p>

              <div class="kw-grid" style="grid-template-columns:repeat(auto-fit,minmax(12rem,1fr));gap:.9rem">
                @foreach($slotHeroLima as $slot)
                  @php $num = $slot['index']; @endphp
                  <div style="border:1px solid #e4e4e7;border-radius:1rem;padding:.75rem;background:#fafafa;display:flex;flex-direction:column;gap:.55rem">
                    <div style="aspect-ratio:4/3;border-radius:.75rem;overflow:hidden;background:#fff;border:1px solid #f4f4f5;display:flex;align-items:center;justify-content:center">
                      @if($slot['url'])
                        <img src="{{ $slot['url'] }}" alt="Foto Hero {{ $num }}" style="width:100%;height:100%;object-fit:contain">
                      @else
                        <span style="font-size:.72rem;color:#a1a1aa">Slot Hero {{ $num }}</span>
                      @endif
                    </div>

                    <div class="kw-field {{ $errors->has("hero_foto_judul.$num") ? 'bad' : '' }}" style="margin:0">
                      <label for="f-hero-judul-{{ $num }}" style="font-size:.72rem">Caption Hero {{ $num }}</label>
                      <input id="f-hero-judul-{{ $num }}" type="text" name="hero_foto_judul[{{ $num }}]" value="{{ old("hero_foto_judul.$num", $slot['judul']) }}" placeholder="Nama / keterangan singkat">
                    </div>

                    <label class="kw-btn ghost sm" for="f-hero-foto-{{ $num }}" style="justify-content:center;cursor:pointer">
                      Pilih Foto {{ $num }}…
                    </label>
                    <input id="f-hero-foto-{{ $num }}" type="file" name="hero_foto[{{ $num }}]" accept="image/jpeg,image/png,image/webp" hidden>
                    @error("hero_foto.$num")<span class="kw-err">{{ $message }}</span>@enderror
                  </div>
                @endforeach
              </div>
            </div>

            {{-- 1B. DESKRIPSI HEADER --}}
            <div class="kw-sec">
              <div class="kw-sec-t">Deskripsi Header</div>
              <div class="kw-grid">
                <div class="kw-field {{ $errors->has('judul') ? 'bad' : '' }}">
                  <label for="f-beranda-judul">Judul baris 1 <b>*</b></label>
                  <input id="f-beranda-judul" type="text" name="judul" value="{{ old('judul', $heroBeranda->judul) }}" required>
                  @error('judul')<span class="kw-err">{{ $message }}</span>@enderror
                </div>

                <div class="kw-field {{ $errors->has('label') ? 'bad' : '' }}">
                  <label for="f-beranda-label">Judul baris 2 / Deskripsi singkat <b>*</b></label>
                  <input id="f-beranda-label" type="text" name="label" value="{{ old('label', $heroBeranda->label) }}" required>
                  <div class="kw-hint"><span>Gunakan *tanda bintang* agar menjadi italic / miring.</span></div>
                  @error('label')<span class="kw-err">{{ $message }}</span>@enderror
                </div>
              </div>
            </div>

            {{-- 1C. FOTO PENGERTIAN (1 FOTO) --}}
            <div class="kw-sec">
              <div class="kw-sec-t">Foto Bagian Pengertian (1 Foto)</div>
              <div class="kw-foto">
                <div class="kw-foto-prev">
                  @if($urlPengertian)
                    <img src="{{ $urlPengertian }}" alt="Foto Pengertian Beranda">
                  @else
                    <span>Belum ada foto pengertian</span>
                  @endif
                </div>
                <div class="kw-foto-ctl">
                  <label class="kw-btn ghost sm" for="f-pengertian-foto">Pilih / ganti 1 foto pengertian…</label>
                  <input id="f-pengertian-foto" type="file" name="foto_pengertian" accept="image/jpeg,image/png,image/webp" hidden>
                  <small style="max-width:24rem;font-size:.75rem;color:#71717a">
                    Ditampilkan di sebelah teks pengertian pada bagian <strong>Tentang Singkat</strong> di Beranda (disarankan rasio 4:5).
                  </small>
                  @error('foto_pengertian')<span class="kw-err">{{ $message }}</span>@enderror
                </div>
              </div>
            </div>

            {{-- 1D. BEBERAPA FOTO DI BAGIAN BAWAH BERANDA --}}
            <div class="kw-sec">
              <div class="kw-sec-t">Beberapa Foto di Bagian Bawah Beranda</div>
              <p style="font-size:.78rem;color:#71717a;margin-bottom:.9rem">
                Tambahkan beberapa foto sekaligus untuk ditampilkan pada bagian galeri bawah halaman Beranda.
              </p>

              <div class="kw-grid">
                <div class="kw-field {{ $errors->has('foto_bawah_judul') ? 'bad' : '' }}">
                  <label for="f-bawah-judul">Judul / Keterangan Foto Baru</label>
                  <input id="f-bawah-judul" type="text" name="foto_bawah_judul" value="{{ old('foto_bawah_judul') }}" placeholder="Contoh: Suasana Diskusi & Mentoring">
                  @error('foto_bawah_judul')<span class="kw-err">{{ $message }}</span>@enderror
                </div>

                <div class="kw-field {{ $errors->has('foto_bawah') || $errors->has('foto_bawah.*') ? 'bad' : '' }}">
                  <label for="f-bawah-files">Upload Beberapa Foto</label>
                  <label class="kw-btn ghost sm" for="f-bawah-files" style="justify-content:center;cursor:pointer;width:fit-content">
                    Pilih 1 atau beberapa foto…
                  </label>
                  <input id="f-bawah-files" type="file" name="foto_bawah[]" accept="image/jpeg,image/png,image/webp" multiple hidden>
                  <div class="kw-hint"><span>Bisa pilih banyak file sekaligus (JPG, PNG, WEBP).</span></div>
                  @error('foto_bawah')<span class="kw-err">{{ $message }}</span>@enderror
                  @error('foto_bawah.*')<span class="kw-err">{{ $message }}</span>@enderror
                </div>
              </div>

              @if($fotoBawahList->isNotEmpty())
                <div style="margin-top:1.1rem;display:grid;grid-template-columns:repeat(auto-fill,minmax(9.5rem,1fr));gap:.75rem">
                  @foreach($fotoBawahList as $fb)
                    @php $fbUrl = method_exists($fb, 'fotoUrl') ? $fb->fotoUrl() : null; @endphp
                    <div style="border:1px solid #e4e4e7;border-radius:.9rem;padding:.5rem;background:#fff;display:flex;flex-direction:column;gap:.4rem">
                      @if($fbUrl)
                        <img src="{{ $fbUrl }}" alt="{{ $fb->judul ?? 'Foto Bawah' }}" style="width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:.6rem" loading="lazy">
                      @endif
                      <span style="font-size:.72rem;font-weight:600;color:#27272a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                        {{ $fb->judul ?: 'Foto #' . $fb->getKey() }}
                      </span>
                      <button type="submit"
                              name="hapus_foto_bawah_id"
                              value="{{ $fb->getKey() }}"
                              onclick="return confirm('Hapus foto bawah ini?')"
                              class="kw-btn danger sm"
                              style="width:100%;justify-content:center">
                        Hapus
                      </button>
                    </div>
                  @endforeach
                </div>
              @endif
            </div>

            <div class="kw-savebar">
              <span class="info">Semua perubahan hero, pengertian, dan foto bawah langsung tampil di Beranda setelah disimpan.</span>
              <div class="tombol">
                <button type="submit" class="kw-btn dark">Simpan konten beranda</button>
              </div>
            </div>
          </form>
        @endif
      </div>

      {{-- 2A. TENTANG GALERI MAGANG: PROFIL GALERI MAGANG --}}
      <div data-panel="tentang-profil" @if($panelAwal !== 'tentang-profil') hidden @endif>
        <div class="kw-where">
          <span>Bagian ini tampil di <strong>Tentang Galeri Magang · Profil</strong> (menggunakan logo situs).</span>
          <a class="kw-btn ghost sm" href="{{ route('tentang') }}#profil" target="_blank" rel="noopener">Lihat di situs ↗</a>
        </div>

        <form class="kw-card" method="POST" action="{{ route('admin.konten.update', ['profil', $profil->getKey()]) }}">
          @csrf
          @method('PUT')
          <input type="hidden" name="_panel" value="tentang-profil">

          <div class="kw-sec">
            <div class="kw-sec-t">Profil Galeri Magang</div>
            <div class="kw-grid">
              <div class="kw-field full {{ $errors->has('deskripsi') ? 'bad' : '' }}">
                <label for="f-profil-deskripsi">Teks Profil Galeri Magang <b>*</b></label>
                <textarea id="f-profil-deskripsi" name="deskripsi" rows="6" required>{{ old('deskripsi', $profil->deskripsi) }}</textarea>
                <div class="kw-hint"><span>Boleh beberapa paragraf. Tanpa unggah foto terpisah karena sudah menggunakan logo situs.</span></div>
                @error('deskripsi')<span class="kw-err">{{ $message }}</span>@enderror
              </div>
            </div>
          </div>

          <div class="kw-savebar">
            <span class="info">Perubahan langsung tampil pada bagian profil Galeri Magang.</span>
            <div class="tombol">
              <button type="submit" class="kw-btn dark">Simpan profil</button>
            </div>
          </div>
        </form>
      </div>

      {{-- 2B. TENTANG GALERI MAGANG: VISI & MISI --}}
      <div data-panel="tentang-visi-misi" @if($panelAwal !== 'tentang-visi-misi') hidden @endif>
        <div class="kw-where">
          <span>Bagian ini tampil di <strong>Tentang Galeri Magang · Visi &amp; Misi</strong>.</span>
          <a class="kw-btn ghost sm" href="{{ route('tentang') }}#fondasi" target="_blank" rel="noopener">Lihat di situs ↗</a>
        </div>

        <div class="kw-card">
          <div class="kw-card-head">
            <div>
              <h2>Visi &amp; Misi</h2>
              <p>Kelola visi dan misi Galeri Magang secara terpisah.</p>
            </div>
          </div>

          <div class="kw-sec">
            <form method="POST" action="{{ route('admin.konten.update', ['visi', $visi->getKey()]) }}">
              @csrf
              @method('PUT')
              <input type="hidden" name="_panel" value="tentang-visi-misi">

              <div class="kw-field full {{ $errors->has('deskripsi') ? 'bad' : '' }}">
                <label for="f-visi-deskripsi">Visi Galeri Magang <b>*</b></label>
                <textarea id="f-visi-deskripsi" name="deskripsi" rows="3" required>{{ old('deskripsi', $visi->deskripsi) }}</textarea>
                @error('deskripsi')<span class="kw-err">{{ $message }}</span>@enderror
              </div>

              <div style="margin-top:.9rem;display:flex;justify-content:flex-end">
                <button type="submit" class="kw-btn dark">Simpan visi</button>
              </div>
            </form>
          </div>

          <div class="kw-sec">
            <form method="POST" action="{{ route('admin.konten.update', ['misi', $misi->getKey()]) }}">
              @csrf
              @method('PUT')
              <input type="hidden" name="_panel" value="tentang-visi-misi">

              <div class="kw-field full {{ $errors->has('deskripsi') ? 'bad' : '' }}">
                <label for="f-misi-deskripsi">Misi Galeri Magang <b>*</b></label>
                <textarea id="f-misi-deskripsi" name="deskripsi" rows="6" required>{{ old('deskripsi', $misi->deskripsi) }}</textarea>
                <div class="kw-hint"><span>Tulis satu poin misi per baris.</span></div>
                @error('deskripsi')<span class="kw-err">{{ $message }}</span>@enderror
              </div>

              <div style="margin-top:.9rem;display:flex;justify-content:flex-end">
                <button type="submit" class="kw-btn dark">Simpan misi</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      {{-- 2C. TENTANG GALERI MAGANG: KEGIATAN --}}
      <div data-panel="tentang-kegiatan" @if($panelAwal !== 'tentang-kegiatan') hidden @endif>
        <div class="kw-where">
          <span>Bagian ini tampil di <strong>Tentang Galeri Magang · Kegiatan</strong>.</span>
          <a class="kw-btn ghost sm" href="{{ route('tentang') }}#kegiatan" target="_blank" rel="noopener">Lihat di situs ↗</a>
        </div>

        <div class="kw-card">
          <div class="kw-card-head">
            <div>
              <h2>Kegiatan <span class="kw-badge ok">{{ $kegiatan->count() }}</span></h2>
              <p>Daftar kegiatan yang berlangsung selama program magang.</p>
            </div>
            <a class="kw-btn" href="{{ route('admin.konten.create', 'kegiatan') }}">+ Tambah kegiatan</a>
          </div>

          @if($kegiatan->isEmpty())
            <div class="kw-empty">
              <strong>Belum ada kegiatan</strong>
              Klik tombol "+ Tambah kegiatan" untuk mengisi data.
            </div>
          @else
            <div class="kw-table-wrap">
              <table class="kw-table">
                <thead>
                  <tr>
                    <th style="width:5.5rem">Foto</th>
                    <th>Kegiatan</th>
                    <th style="width:5.5rem">Urutan</th>
                    <th style="width:8.5rem">Status</th>
                    <th style="width:11rem"></th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($kegiatan as $keg)
                    <tr>
                      <td>
                        @if($keg->fotoUrl())
                          <img class="kw-thumb" src="{{ $keg->fotoUrl() }}" alt="" loading="lazy">
                        @else
                          <span class="kw-thumb">{{ Str::upper(Str::substr((string) $keg->judul, 0, 2)) }}</span>
                        @endif
                      </td>
                      <td>
                        <span class="utama">{{ $keg->judul ?: '(belum diisi)' }}</span>
                        @if(filled($keg->label))
                          <span class="sub">{{ $keg->label }}</span>
                        @endif
                      </td>
                      <td>{{ $keg->urutan }}</td>
                      <td><span class="kw-badge {{ $keg->aktif ? 'ok' : 'off' }}">{{ $keg->aktif ? 'Tayang' : 'Disembunyikan' }}</span></td>
                      <td>
                        <div class="kw-aksi">
                          <a class="kw-btn ghost sm" href="{{ route('admin.konten.edit', ['kegiatan', $keg->getKey()]) }}">Edit</a>
                          <form method="POST" action="{{ route('admin.konten.destroy', ['kegiatan', $keg->getKey()]) }}" onsubmit="return confirm('Hapus kegiatan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="kw-btn danger sm">Hapus</button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>

      {{-- 2D. TENTANG GALERI MAGANG: FUN FACT --}}
      <div data-panel="tentang-funfact" @if($panelAwal !== 'tentang-funfact') hidden @endif>
        <div class="kw-where">
          <span>Bagian ini tampil di <strong>Tentang Galeri Magang · Fun Fact</strong>.</span>
          <a class="kw-btn ghost sm" href="{{ route('tentang') }}#funfact" target="_blank" rel="noopener">Lihat di situs ↗</a>
        </div>

        <div class="kw-card">
          <div class="kw-card-head">
            <div>
              <h2>Fun Fact <span class="kw-badge ok">{{ $fakta->count() }}</span></h2>
              <p>Kalimat singkat menarik yang ditampilkan sebagai Fun Fact di halaman Tentang.</p>
            </div>
            <a class="kw-btn" href="{{ route('admin.konten.create', 'fakta') }}">+ Tambah fun fact</a>
          </div>

          @if($fakta->isEmpty())
            <div class="kw-empty">
              <strong>Belum ada fun fact</strong>
              Klik tombol "+ Tambah fun fact" untuk mengisi data.
            </div>
          @else
            <div class="kw-table-wrap">
              <table class="kw-table">
                <thead>
                  <tr>
                    <th>Fun Fact</th>
                    <th style="width:5.5rem">Urutan</th>
                    <th style="width:8.5rem">Status</th>
                    <th style="width:11rem"></th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($fakta as $ff)
                    <tr>
                      <td>
                        <span class="utama">{{ $ff->deskripsi ?: '(belum diisi)' }}</span>
                      </td>
                      <td>{{ $ff->urutan }}</td>
                      <td><span class="kw-badge {{ $ff->aktif ? 'ok' : 'off' }}">{{ $ff->aktif ? 'Tayang' : 'Disembunyikan' }}</span></td>
                      <td>
                        <div class="kw-aksi">
                          <a class="kw-btn ghost sm" href="{{ route('admin.konten.edit', ['fakta', $ff->getKey()]) }}">Edit</a>
                          <form method="POST" action="{{ route('admin.konten.destroy', ['fakta', $ff->getKey()]) }}" onsubmit="return confirm('Hapus fun fact ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="kw-btn danger sm">Hapus</button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>

      {{-- 2E. TENTANG GALERI MAGANG: TIM --}}
      <div data-panel="tentang-tim" @if($panelAwal !== 'tentang-tim') hidden @endif>
        <div class="kw-where">
          <span>Bagian ini tampil di <strong>Tentang Galeri Magang · Tim</strong>.</span>
          <a class="kw-btn ghost sm" href="{{ route('tentang.tim') }}" target="_blank" rel="noopener">Lihat di situs ↗</a>
        </div>

        <div class="kw-card">
          <div class="kw-card-head">
            <div>
              <h2>Tim <span class="kw-badge ok">{{ $tim->count() }}</span></h2>
              <p>Kelola anggota tim yang tampil pada halaman Tentang Galeri Magang.</p>
            </div>
            <a class="kw-btn" href="{{ route('admin.konten.create', 'tim') }}">+ Tambah anggota tim</a>
          </div>

          @if($tim->isEmpty())
            <div class="kw-empty">
              <strong>Belum ada anggota tim</strong>
              Klik tombol "+ Tambah anggota tim" untuk menambahkan data tim.
            </div>
          @else
            <div class="kw-table-wrap">
              <table class="kw-table">
                <thead>
                  <tr>
                    <th style="width:4.5rem">Foto</th>
                    <th>Nama &amp; Jabatan</th>
                    <th style="width:5.5rem">Urutan</th>
                    <th style="width:8.5rem">Status</th>
                    <th style="width:11rem"></th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($tim as $anggota)
                    <tr>
                      <td>
                        @if($anggota->fotoUrl())
                          <img class="kw-thumb avatar" src="{{ $anggota->fotoUrl() }}" alt="" loading="lazy">
                        @else
                          <span class="kw-thumb avatar">{{ Str::upper(Str::substr(trim((string) $anggota->judul), 0, 1)) }}</span>
                        @endif
                      </td>
                      <td>
                        <span class="utama">{{ $anggota->judul ?: '(belum diisi)' }}</span>
                        @if(filled($anggota->label) || filled($anggota->kategori))
                          <span class="sub">{{ collect([$anggota->label, $anggota->kategori])->filter()->implode(' · ') }}</span>
                        @endif
                      </td>
                      <td>{{ $anggota->urutan }}</td>
                      <td><span class="kw-badge {{ $anggota->aktif ? 'ok' : 'off' }}">{{ $anggota->aktif ? 'Tayang' : 'Disembunyikan' }}</span></td>
                      <td>
                        <div class="kw-aksi">
                          <a class="kw-btn ghost sm" href="{{ route('admin.konten.edit', ['tim', $anggota->getKey()]) }}">Edit</a>
                          <form method="POST" action="{{ route('admin.konten.destroy', ['tim', $anggota->getKey()]) }}" onsubmit="return confirm('Hapus anggota tim ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="kw-btn danger sm">Hapus</button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  const kwRoot = document.querySelector('.kw');
  if (!kwRoot) return;

  kwRoot.querySelectorAll('[data-dd-toggle]').forEach(btn => {
    btn.addEventListener('click', () => {
      const dd = btn.closest('[data-dd]');
      if (!dd) return;
      const isOpen = dd.classList.toggle('open');
      btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
  });

  const panels = kwRoot.querySelectorAll('[data-panel]');
  const items  = kwRoot.querySelectorAll('[data-select-panel]');

  function bukaPanel(name) {
    panels.forEach(p => {
      p.hidden = p.dataset.panel !== name;
    });

    items.forEach(el => {
      const match = el.dataset.selectPanel === name;
      if (el.classList.contains('kw-dd-item') || el.classList.contains('kw-home')) {
        el.classList.toggle('on', match);
      }
    });

    const activeDdItem = kwRoot.querySelector('.kw-dd-item.on');
    if (activeDdItem) {
      const dd = activeDdItem.closest('[data-dd]');
      if (dd) {
        dd.classList.add('open');
        const tgl = dd.querySelector('[data-dd-toggle]');
        if (tgl) tgl.setAttribute('aria-expanded', 'true');
      }
    }
  }

  items.forEach(el => {
    el.addEventListener('click', () => bukaPanel(el.dataset.selectPanel));
  });

  kwRoot.querySelectorAll('input[type="file"]').forEach(input => {
    input.addEventListener('change', () => {
      const file = input.files && input.files[0];
      if (!file) return;
      const cardBox = input.closest('[style*="border-radius:1rem"]') || input.closest('.kw-foto');
      if (!cardBox) return;
      let img = cardBox.querySelector('img');
      if (!img) {
        const placeholder = cardBox.querySelector('.kw-foto-prev span, [style*="aspect-ratio:4/3"] span');
        img = document.createElement('img');
        img.style.cssText = 'width:100%;height:100%;object-fit:contain';
        if (placeholder) {
          placeholder.replaceWith(img);
        } else {
          const prevBox = cardBox.querySelector('.kw-foto-prev');
          if (prevBox) {
            prevBox.innerHTML = '';
            prevBox.appendChild(img);
          }
        }
      }
      if (img) img.src = URL.createObjectURL(file);
    });
  });
})();
</script>
@endsection