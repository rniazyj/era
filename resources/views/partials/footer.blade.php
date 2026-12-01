@php
    $has = fn ($name) => \Illuminate\Support\Facades\Route::has($name);
    $link = fn ($name) => $has($name) ? route($name) : '#';

    $columns = [
        'Navigasi Cepat' => [
            ['Beranda', $link('home')],
            ['Tentang Perusahaan', $link('tentang')],
            ['Tentang Tim', $link('tentang.tim')],
        ],
        'Karir' => [
            ['Lowongan Kerja', $link('lowongan.index')],
            ['Program Magang', $link('program.index')],
        ],
        'Hubungi Kami' => [
            ['Pusat Bantuan', $link('bantuan')],
        ],
    ];

    $socials = [
        'instagram' => 'https://www.instagram.com/galerimagang.id?utm_source=ig_web_button_share_sheet&fqnt=ZDNlZDc0MzIxNw==',
        'tiktok'   => 'https://www.tiktok.com/@galeriamagang.id?is_from_webapp=1&sender_device=pc',
        'whatsapp' => 'https://wa.me/6289673014646',
        'maps'     => 'https://maps.app.goo.gl/dJNzho3ys9WZhe577',
    ];
@endphp

<footer id="footer" class="w-full bg-black text-white">

<<<<<<< HEAD
    <div class="w-full bg-black">

        <div class="mx-auto max-w-7xl px-6 py-10 sm:px-10 sm:py-12">

            {{-- BAGIAN ATAS --}}
            <div class="grid gap-12 md:grid-cols-[1fr_1.5fr] md:gap-16">

                {{-- BRAND --}}
                <div class="max-w-sm">

                    <a href="{{ $link('home') }}"
                       class="inline-flex items-center gap-1.5 text-lg font-bold tracking-tight text-white">
                        Galeri Magang
                        <i class="h-1.5 w-1.5 rounded-full bg-orange-500"></i>
                    </a>

                    <p class="mt-4 max-w-xs text-xs leading-6 text-zinc-400">
                        Ruang untuk menemukan peluang, mengembangkan potensi,
                        dan memulai perjalanan karier bersama PT Equityworld Futures.
                    </p>

                </div>

                {{-- NAVIGASI --}}
                <div class="grid grid-cols-2 gap-x-8 gap-y-9 sm:grid-cols-3 sm:gap-10">

                    @foreach($columns as $title => $items)
                        <div>
                            <p class="mb-5 text-[10px] font-bold uppercase tracking-[.18em] text-white">
                                {{ $title }}
                            </p>

                            <ul class="space-y-3">
                                @foreach($items as [$label, $href])
                                    <li>
                                        <a href="{{ $href }}"
                                           class="inline-block text-xs text-zinc-400
                                                  transition duration-200
                                                  hover:translate-x-1 hover:text-orange-500">
                                            {{ $label }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach

                </div>

            </div>

            {{-- BAGIAN BAWAH: TAGLINE & SOSMED --}}
            <div class="flex flex-col gap-6 py-7
                        md:flex-row md:items-center md:justify-between">

                {{-- Tagline kiri --}}
                <p class="max-w-xl text-sm font-semibold tracking-tight text-orange-500">
                    Temukan Potensi.
                    <span class="text-zinc-400">
                        Kembangkan Diri. Raih Masa Depan.
                    </span>
                </p>

                {{-- Sosial Media kanan --}}
                <div class="flex flex-wrap items-center gap-4">

                    <span class="text-[10px] font-bold uppercase tracking-[.18em] text-white">
                        Ikuti Kami
                    </span>

                    <div class="flex items-center gap-2">

                        {{-- Instagram --}}
                        <a href="{{ $socials['instagram'] }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Instagram"
                           title="Instagram"
                           class="flex h-9 w-9 items-center justify-center rounded-full
                                  border border-white/20 text-white
                                  transition duration-300 hover:-translate-y-1
                                  hover:border-orange-500 hover:bg-orange-500 hover:text-white">

                            <svg viewBox="0 0 24 24"
                                 class="h-[17px] w-[17px]"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.7">
                                <rect x="3" y="3" width="18" height="18" rx="5"/>
                                <circle cx="12" cy="12" r="4"/>
                                <circle cx="17.5" cy="6.5" r="1"
                                        fill="currentColor" stroke="none"/>
                            </svg>
                        </a>

                        {{-- TikTok --}}
                        <a href="{{ $socials['tiktok'] }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="TikTok"
                           title="TikTok"
                           class="flex h-9 w-9 items-center justify-center rounded-full
                                  border border-white/20 text-white
                                  transition duration-300 hover:-translate-y-1
                                  hover:border-orange-500 hover:bg-orange-500 hover:text-white">

                            <svg viewBox="0 0 24 24"
                                 class="h-[17px] w-[17px]"
                                 fill="currentColor">
                                <path d="M19.6 7.1a5.8 5.8 0 0 1-4-3.7V3h-3.4v12.2a2.7 2.7 0 1 1-2.7-2.7c.3 0 .6 0 .9.1V9.2a6.1 6.1 0 0 0-.9-.1 6.1 6.1 0 1 0 6.1 6.1V9.1a9 9 0 0 0 4 1.1V7.1z"/>
                            </svg>
                        </a>

                        {{-- WhatsApp --}}
                        <a href="{{ $socials['whatsapp'] }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="WhatsApp"
                           title="WhatsApp"
                           class="flex h-9 w-9 items-center justify-center rounded-full
                                  border border-white/20 text-zinc-400
                                  transition duration-300 hover:-translate-y-1
                                  hover:border-orange-500 hover:bg-orange-500 hover:text-white">

                            <svg fill="#FFFFFF" width="17px" height="17px" viewBox="0 0 32 32" version="1.1" xmlns="http://www.w3.org/2000/svg">
<title>whatsapp</title>
<path d="M26.576 5.363c-2.69-2.69-6.406-4.354-10.511-4.354-8.209 0-14.865 6.655-14.865 14.865 0 2.732 0.737 5.291 2.022 7.491l-0.038-0.070-2.109 7.702 7.879-2.067c2.051 1.139 4.498 1.809 7.102 1.809h0.006c8.209-0.003 14.862-6.659 14.862-14.868 0-4.103-1.662-7.817-4.349-10.507l0 0zM16.062 28.228h-0.005c-0 0-0.001 0-0.001 0-2.319 0-4.489-0.64-6.342-1.753l0.056 0.031-0.451-0.267-4.675 1.227 1.247-4.559-0.294-0.467c-1.185-1.862-1.889-4.131-1.889-6.565 0-6.822 5.531-12.353 12.353-12.353s12.353 5.531 12.353 12.353c0 6.822-5.53 12.353-12.353 12.353h-0zM22.838 18.977c-0.371-0.186-2.197-1.083-2.537-1.208-0.341-0.124-0.589-0.185-0.837 0.187-0.246 0.371-0.958 1.207-1.175 1.455-0.216 0.249-0.434 0.279-0.805 0.094-1.15-0.466-2.138-1.087-2.997-1.852l0.010 0.009c-0.799-0.74-1.484-1.587-2.037-2.521l-0.028-0.052c-0.216-0.371-0.023-0.572 0.162-0.757 0.167-0.166 0.372-0.434 0.557-0.65 0.146-0.179 0.271-0.384 0.366-0.604l0.006-0.017c0.043-0.087 0.068-0.188 0.068-0.296 0-0.131-0.037-0.253-0.101-0.357l0.002 0.003c-0.094-0.186-0.836-2.014-1.145-2.758-0.302-0.724-0.609-0.625-0.836-0.637-0.216-0.010-0.464-0.012-0.712-0.012-0.395 0.010-0.746 0.188-0.988 0.463l-0.001 0.002c-0.802 0.761-1.3 1.834-1.3 3.023 0 0.026 0 0.053 0.001 0.079l-0-0.004c0.131 1.467 0.681 2.784 1.527 3.857l-0.012-0.015c1.604 2.379 3.742 4.282 6.251 5.564l0.094 0.043c0.548 0.248 1.25 0.513 1.968 0.74l0.149 0.041c0.442 0.14 0.951 0.221 1.479 0.221 0.303 0 0.601-0.027 0.889-0.078l-0.031 0.004c1.069-0.223 1.956-0.868 2.497-1.749l0.009-0.017c0.165-0.366 0.261-0.793 0.261-1.242 0-0.185-0.016-0.366-0.047-0.542l0.003 0.019c-0.092-0.155-0.34-0.247-0.712-0.434z"></path>
</svg>
                        </a>

                        {{-- Google Maps --}}
                        <a href="{{ $socials['maps'] }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Google Maps"
                           title="Google Maps"
                           class="flex h-9 w-9 items-center justify-center rounded-full
                                  border border-white/20 text-white
                                  transition duration-300 hover:-translate-y-1
                                  hover:border-orange-500 hover:bg-orange-500 hover:text-white">

                            <svg viewBox="0 0 24 24" class="h-[17px] w-[17px]"
                                             fill="none" stroke="currentColor" stroke-width="1.7"
                                             stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 22s8-7.6 8-12a8 8 0 1 0-16 0c0 4.4 8 12 8 12z"/>
                                            <circle cx="12" cy="10" r="2.5"/>
                                        </svg>
                        </a>

                    </div>
                </div>

            </div>

            {{-- COPYRIGHT --}}
            <div class="border-t border-white/10 pt-4">

                <div class="flex flex-wrap items-center justify-between gap-3">

                    <p class="text-[10px] leading-relaxed text-zinc-500">
                        &copy; {{ date('Y') }} PT Equityworld Futures.
                        Seluruh hak cipta dilindungi.
                    </p>

                    <a href="#top"
                       onclick="window.scrollTo({top:0,behavior:'smooth'});return false;"
                       class="text-[10px] font-medium text-zinc-400
                              transition hover:text-orange-500">
                        Kembali ke atas ↑
                    </a>

                </div>

            </div>
=======
    <!-- Brand -->
    <div class="flex flex-col justify-between gap-6">
      <div>
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-xl font-semibold tracking-tight">
          <img src="{{ \App\Models\ProfilPerusahaan::logoUrl() }}" alt="Logo Galeri Magang" class="w-8 h-8 object-contain">
          <span>Galeri Magang</span>
        </a>
        <p class="mt-3 text-xs text-white/45 leading-relaxed max-w-xs">Portal karir korporat resmi dan inkubasi talenta magang nasional. Menghubungkan potensi terbaik Indonesia dengan peluang industri terpercaya.</p>
      </div>
      <p class="text-sm font-semibold leading-snug tracking-tight">Pilih. Kirim. Seleksi. <span class="text-white/45">Berkarya.</span></p>
    </div>
>>>>>>> vina

        </div>

    </div>
</footer>