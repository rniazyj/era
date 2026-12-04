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
        'tiktok'    => 'https://www.tiktok.com/@galeriamagang.id?is_from_webapp=1&sender_device=pc',
        'whatsapp'  => 'https://wa.me/6289673014646',
        'maps'      => 'https://maps.app.goo.gl/dJNzho3ys9WZhe577',
    ];
@endphp

<footer id="footer" class="w-full bg-black text-white">

    <div class="w-full bg-black">

        <div class="mx-auto max-w-7xl px-6 py-7 sm:px-10 sm:py-8">

            {{-- BAGIAN ATAS --}}
            <div class="grid gap-7 md:grid-cols-[1.05fr_1.45fr] md:gap-10">

                {{-- BRAND --}}
                <div class="max-w-xs">

                    <a href="{{ $link('home') }}"
                       class="group inline-flex items-center gap-2.5 text-lg font-extrabold tracking-tight text-white">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border-2 border-white bg-white p-1 shadow-[2px_2px_0_#f97316] transition duration-300 group-hover:-rotate-6 group-hover:scale-105">
                            <img src="{{ \App\Models\ProfilPerusahaan::logoUrl() }}"
                                 alt="Logo Galeri Magang"
                                 class="h-full w-full scale-125 object-contain">
                        </span>
                        <span>Galeri Magang</span>
                    </a>

                    <p class="mt-2.5 text-xs leading-5 text-zinc-400">
                        Ruang seru buat nemuin peluang, nge-gas potensi, dan mulai langkah karier bareng PT Equityworld Futures.
                    </p>

                </div>

                {{-- NAVIGASI --}}
                <div class="grid grid-cols-2 gap-x-6 gap-y-5 sm:grid-cols-3 sm:gap-6">

                    @foreach($columns as $title => $items)
                        <div>
                            <p class="mb-2.5 flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[.14em] text-orange-400">
                                <span>{{ $title }}</span>
                                <span class="text-xs leading-none text-orange-500">✦</span>
                            </p>

                            <ul class="space-y-1.5">
                                @foreach($items as [$label, $href])
                                    <li>
                                        <a href="{{ $href }}"
                                           class="inline-block text-xs text-zinc-300
                                                  transition duration-200
                                                  hover:translate-x-1 hover:text-orange-400">
                                            {{ $label }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach

                </div>

            </div>

            {{-- BAGIAN TENGAH: TAGLINE & SOSMED --}}
            <div class="mt-6 flex flex-col gap-4 border-t border-dashed border-white/15 py-4
                        md:flex-row md:items-center md:justify-between">

                {{-- Tagline kiri --}}
                <p class="text-xs font-bold tracking-tight text-orange-400 sm:text-sm">
                    Temukan Potensi.
                    <span class="font-medium text-zinc-300">
                        Kembangkan Diri. Raih Masa Depan.
                    </span>
                </p>

                {{-- Sosial Media kanan --}}
                <div class="flex flex-wrap items-center gap-2.5">

                    <span class="text-[10px] font-bold uppercase tracking-[.15em] text-zinc-400">
                        Ikuti Kami
                    </span>

                    <div class="flex items-center gap-2">

                        {{-- Instagram --}}
                        <a href="{{ $socials['instagram'] }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Instagram"
                           title="Instagram"
                           class="flex h-8 w-8 items-center justify-center rounded-xl
                                  border border-white/15 bg-white/[0.04] text-white
                                  transition duration-200 hover:-translate-y-0.5 hover:-rotate-3
                                  hover:border-orange-500 hover:bg-orange-500 hover:text-white">

                            <svg viewBox="0 0 24 24"
                                 class="h-4 w-4"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8">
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
                           class="flex h-8 w-8 items-center justify-center rounded-xl
                                  border border-white/15 bg-white/[0.04] text-white
                                  transition duration-200 hover:-translate-y-0.5 hover:rotate-3
                                  hover:border-orange-500 hover:bg-orange-500 hover:text-white">

                            <svg viewBox="0 0 24 24"
                                 class="h-4 w-4"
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
                           class="flex h-8 w-8 items-center justify-center rounded-xl
                                  border border-white/15 bg-white/[0.04] text-white
                                  transition duration-200 hover:-translate-y-0.5 hover:-rotate-3
                                  hover:border-orange-500 hover:bg-orange-500 hover:text-white">

                            <svg fill="currentColor" class="h-4 w-4" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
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
                           class="flex h-8 w-8 items-center justify-center rounded-xl
                                  border border-white/15 bg-white/[0.04] text-white
                                  transition duration-200 hover:-translate-y-0.5 hover:rotate-3
                                  hover:border-orange-500 hover:bg-orange-500 hover:text-white">

                            <svg viewBox="0 0 24 24" class="h-4 w-4"
                                 fill="none" stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-7.6 8-12a8 8 0 1 0-16 0c0 4.4 8 12 8 12z"/>
                                <circle cx="12" cy="10" r="2.5"/>
                            </svg>
                        </a>

                    </div>
                </div>

            </div>

            {{-- COPYRIGHT --}}
            <div class="border-t border-white/10 pt-3">

                <div class="flex flex-wrap items-center justify-between gap-2">

                    <p class="text-[10px] text-zinc-500">
                        &copy; {{ date('Y') }} PT Equityworld Futures. Seluruh hak cipta dilindungi.
                    </p>

                    <a href="#top"
                       onclick="window.scrollTo({top:0,behavior:'smooth'});return false;"
                       class="inline-flex items-center gap-1 rounded-full border border-white/15 bg-white/[0.04] px-3 py-1 text-[10px] font-semibold text-zinc-300
                              transition hover:-translate-y-0.5 hover:border-orange-500 hover:bg-orange-500 hover:text-white">
                        <span>Ke atas</span>
                        <span>↑</span>
                    </a>

                </div>

            </div>

        </div>

    </div>
</footer>