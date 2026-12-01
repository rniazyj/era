{{--
  resources/views/admin/konten/index.blade.php
  Halaman depan Konten Website: 3 halaman situs + bagian-bagiannya.
  Memakai @extends('layouts.dashboard') dengan @section('title') dan @section('content'); sesuaikan bila layoutmu beda.
--}}
@extends('layouts.dashboard')

@section('title', 'Konten Website')

@section('content')
@include('admin.konten._gaya')

<div class="kw">
  <div class="kw-head">
    <div>
      <h1>Konten Website</h1>
      <p>Ubah tulisan dan foto di halaman Tentang. Pilih halaman, pilih bagiannya, lalu edit. Perubahan langsung tampil di situs setelah disimpan.</p>
    </div>
  </div>

  @include('admin.konten._pesan')

  <div class="kw-steps">
    <div class="kw-step"><b>1</b><div><strong>Pilih halaman</strong><span>Perusahaan, Tim, atau Produk.</span></div></div>
    <div class="kw-step"><b>2</b><div><strong>Pilih bagian</strong><span>Nomor mengikuti urutan tampil di halaman.</span></div></div>
    <div class="kw-step"><b>3</b><div><strong>Edit &amp; simpan</strong><span>Tombol "Lihat di situs" untuk mengecek hasilnya.</span></div></div>
  </div>

  <div class="kw-pages">
    @foreach($halaman as $kode => $h)
      <section class="kw-pcard">
        <header class="kw-pcard-head">
          <div>
            <h2>{{ $h['nama'] }}</h2>
            <p>{{ $h['ringkas'] }}</p>
            <code>{{ $h['path'] }}</code>
          </div>
          <a class="kw-btn ghost sm" href="{{ $h['url'] }}" target="_blank" rel="noopener">Lihat halaman ↗</a>
        </header>

        <ol class="kw-list">
          @foreach($h['bagian'] as $b)
            <li>
              <a class="kw-item" href="{{ $b['url'] }}">
                <span class="kw-no">{{ $b['nomor'] }}</span>
                <span class="kw-item-t">
                  <strong>{{ $b['nama'] }}</strong>
                  <small>{{ $b['bantuan'] }}</small>
                </span>
                <span class="kw-badge {{ $b['ok'] ? 'ok' : 'off' }}">{{ $b['status'] }}</span>
                <span class="kw-edit">Edit →</span>
              </a>
            </li>
          @endforeach
        </ol>
      </section>
    @endforeach
  </div>

  <section style="display:grid;grid-template-columns:auto 1fr;align-items:center;gap:1.25rem;margin:1.25rem 0;padding:1.25rem;border:1px solid #e5e5e5;border-radius:1rem;background:#fff">
    <img src="{{ $logoUrl }}" alt="Logo website saat ini" style="width:5rem;height:5rem;object-fit:contain;border-radius:.75rem;border:1px solid #eee;padding:.5rem">
    <div>
      <h2 style="margin:0 0 .25rem;font-size:1rem">Logo utama website</h2>
      <p style="margin:0 0 .75rem;color:#71717a;font-size:.875rem">Logo ini digunakan pada navbar, sidebar, dan bagian identitas lainnya. PNG, JPG, WebP, atau SVG, maksimal 2 MB.</p>
      <form action="{{ route('admin.konten.logo.update') }}" method="POST" enctype="multipart/form-data" style="display:flex;align-items:center;flex-wrap:wrap;gap:.5rem">
        @csrf
        <input type="file" name="logo" accept="image/png,image/jpeg,image/webp,image/svg+xml" required>
        <button class="kw-btn" type="submit">Simpan logo</button>
        @if($logo)
          <button class="kw-btn ghost" type="button" onclick="if(confirm('Kembalikan logo bawaan?')) document.getElementById('hapus-logo').submit()">Hapus logo</button>
        @endif
      </form>
      @if($logo)
        <form id="hapus-logo" action="{{ route('admin.konten.logo.destroy') }}" method="POST" hidden>
          @csrf
          @method('DELETE')
        </form>
      @endif
    </div>
  </section>
</div>
@endsection