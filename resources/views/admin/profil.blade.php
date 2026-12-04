@php
    $user = auth()->user();
    $nama = $user->name ?? 'Admin';
    $inisial = mb_strtoupper(mb_substr(trim($nama), 0, 1));
    $namaDepan = \Illuminate\Support\Str::of(trim($nama))->before(' ');
    $role = optional($user->role)->nama_role ?? 'Admin HR';
    $statusAkun = ucfirst($user->status_akun ?? 'aktif');
    $bergabung = $user->created_at ? $user->created_at->locale('id')->translatedFormat('M Y') : '-';
    $terverifikasi = !is_null($user->email_verified_at ?? null);

    $fotoUrl = null;
    if (!empty($user->foto)) {
        $fotoUrl = \Illuminate\Support\Str::startsWith($user->foto, ['http://', 'https://'])
            ? $user->foto
            : asset('storage/' . ltrim($user->foto, '/'));
    }

    $tabAwal = ($errors->has('password_lama') || $errors->has('password_baru') || session('success_password')) ? 'password' : 'akun';
    $inp = 'w-full rounded-2xl border-[1.5px] border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium text-zinc-900 outline-none transition placeholder:font-normal placeholder:text-zinc-400 focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-500/15 disabled:cursor-not-allowed disabled:bg-zinc-100 disabled:text-zinc-400';
    $lbl = 'text-xs font-bold text-zinc-600';
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profil Admin - Galeri Magang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: {
            fontFamily: { sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'] },
            colors: { paper: '#faf9fc', ewforange: '#f97316' }
        } } };
    </script>
    <style>
        [x-cloak] { display: none !important; }
        .soft-card { background: #fff; border: 1px solid rgba(24,24,27,.06); box-shadow: 0 8px 28px rgba(24,24,27,.05); }
        .hero-float { animation: floaty 7s ease-in-out infinite alternate; }
        @keyframes floaty { from { transform: translateY(0); } to { transform: translateY(-10px); } }
        @media (prefers-reduced-motion: reduce) { .hero-float { animation: none; } }
    </style>
</head>

<body class="bg-paper text-zinc-900 font-sans antialiased overflow-x-hidden">
<div class="min-h-screen w-full"
     x-data="{
         tab: '{{ $tabAwal }}',
         logOpen: false,
         existingFoto: @js($fotoUrl),
         previewFoto: @js($fotoUrl),
         hapusFoto: {{ old('hapus_foto') ? 'true' : 'false' }},
         inisial: @js($inisial),
         onFotoChange(event) {
             const file = event.target.files?.[0];
             if (!file) return;
             const reader = new FileReader();
             reader.onload = (e) => {
                 this.previewFoto = e.target.result;
                 this.hapusFoto = false;
             };
             reader.readAsDataURL(file);
         },
         toggleHapusFoto() {
             this.hapusFoto = !this.hapusFoto;
             if (this.hapusFoto) {
                 this.previewFoto = null;
                 if (this.$refs.fotoInput) this.$refs.fotoInput.value = '';
             } else {
                 this.previewFoto = this.existingFoto;
             }
         },
         resetFormAkun() {
             this.hapusFoto = {{ old('hapus_foto') ? 'true' : 'false' }};
             this.previewFoto = this.hapusFoto ? null : this.existingFoto;
             if (this.$refs.fotoInput) this.$refs.fotoInput.value = '';
         }
     }">

    <main class="min-w-0 w-full px-4 pb-16 pt-6 sm:px-6 md:px-8 lg:px-10">

        <div class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_21rem] xl:gap-10">

            {{-- ============ KOLOM KIRI ============ --}}
            <div class="min-w-0 space-y-5">

                <div>
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-full bg-orange-50 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[.18em] text-ewforange transition hover:-translate-x-0.5 hover:bg-orange-100" aria-label="Kembali ke halaman utama admin">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/></svg>
                        Kembali ke halaman utama admin
                    </a>
                    <h1 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">Profil Saya</h1>
                </div>

                {{-- Hero + kartu status --}}
                <div class="grid grid-cols-1 gap-4 lg:grid-cols-[1.3fr_1fr]">
                    <section class="relative overflow-hidden rounded-[1.75rem] bg-gradient-to-br from-orange-400 to-orange-500 p-6 text-white">
                        <div class="absolute -right-10 -top-12 h-44 w-44 rounded-full bg-white/20"></div>
                        <div class="absolute -bottom-14 right-16 h-32 w-32 rounded-full bg-amber-200/30"></div>
                        <div class="hero-float grid h-16 w-16 place-items-center overflow-hidden rounded-2xl bg-white/25 text-3xl font-extrabold backdrop-blur absolute bottom-5 right-6">
                            <template x-if="previewFoto">
                                <img :src="previewFoto" alt="Foto {{ $nama }}" class="h-full w-full object-cover">
                            </template>
                            <template x-if="!previewFoto">
                                <span x-text="inisial"></span>
                            </template>
                        </div>
                        <div class="relative max-w-[70%]">
                            <p class="text-xl font-extrabold leading-tight">Halo kembali, {{ $namaDepan }}!</p>
                            <p class="mt-2 text-xs leading-relaxed text-white/85">Kelola informasi akun, foto profil, dan keamanan akun administrator kamu.</p>
                        </div>
                    </section>

                    <section class="rounded-[1.75rem] bg-gradient-to-br from-sky-100 to-indigo-100 p-6">
                        <p class="text-base font-extrabold text-zinc-800">Status Akun</p>
                        <p class="mt-1 text-[11px] text-zinc-500">Ringkasan keamanan akun</p>
                        <ul class="mt-4 space-y-2.5 text-xs font-semibold text-zinc-700">
                            <li class="flex items-center justify-between"><span>Status</span><span class="rounded-full bg-white/80 px-2.5 py-0.5 text-[10px] font-bold {{ $statusAkun === 'Aktif' ? 'text-emerald-600' : 'text-red-600' }}">{{ $statusAkun }}</span></li>
                            <li class="flex items-center justify-between"><span>Email</span><span class="rounded-full bg-white/80 px-2.5 py-0.5 text-[10px] font-bold {{ $terverifikasi ? 'text-emerald-600' : 'text-amber-600' }}">{{ $terverifikasi ? 'Terverifikasi' : 'Belum verifikasi' }}</span></li>
                            <li class="flex items-center justify-between"><span>Role</span><span class="rounded-full bg-white/80 px-2.5 py-0.5 text-[10px] font-bold text-orange-600">{{ $role }}</span></li>
                        </ul>
                    </section>
                </div>

                {{-- Kartu pintasan (juga berfungsi sebagai tab) --}}
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <button type="button" @click="tab = 'akun'"
                            :class="tab === 'akun' ? 'ring-2 ring-orange-400' : 'ring-1 ring-zinc-100'"
                            class="soft-card flex items-center gap-3 rounded-2xl p-4 text-left ring-inset transition hover:-translate-y-0.5">
                        <span class="grid h-11 w-11 place-items-center rounded-xl bg-orange-50 text-orange-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                        </span>
                        <span><span class="block text-sm font-extrabold">Akun Saya</span><span class="block text-[10px] text-zinc-400">Foto, data diri & kontak</span></span>
                    </button>

                    <button type="button" @click="tab = 'password'"
                            :class="tab === 'password' ? 'ring-2 ring-orange-400' : 'ring-1 ring-zinc-100'"
                            class="soft-card flex items-center gap-3 rounded-2xl p-4 text-left ring-inset transition hover:-translate-y-0.5">
                        <span class="grid h-11 w-11 place-items-center rounded-xl bg-sky-50 text-sky-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <span><span class="block text-sm font-extrabold">Keamanan</span><span class="block text-[10px] text-zinc-400">Ganti password</span></span>
                    </button>

                    <button type="button" @click="logOpen = true"
                            class="soft-card flex items-center gap-3 rounded-2xl p-4 text-left ring-1 ring-inset ring-zinc-100 transition hover:-translate-y-0.5">
                        <span class="grid h-11 w-11 place-items-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
                        </span>
                        <span><span class="block text-sm font-extrabold">Log Aktivitas</span><span class="block text-[10px] text-zinc-400">Riwayat akun ini</span></span>
                    </button>
                </div>

                {{-- Alert --}}
                @if(session('success'))
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">✓ {{ session('success') }}</div>
                @endif
                @if(session('success_password'))
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">✓ {{ session('success_password') }}</div>
                @endif
                @if($errors->any())
                    <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
                        Ada {{ $errors->count() }} kesalahan yang perlu diperbaiki. Silakan periksa kembali isian formulir.
                    </div>
                @endif

                {{-- ============ FORM AKUN ============ --}}
                <section x-show="tab === 'akun'" x-transition.opacity class="soft-card rounded-[1.75rem] p-6 sm:p-7" id="akun">
                    <div class="mb-6">
                        <h3 class="text-base font-extrabold">Akun Saya</h3>
                        <p class="text-xs text-zinc-400">Informasi akun dan foto profil admin yang terdaftar</p>
                    </div>

                    <form method="POST" action="{{ route('admin.profil.update') }}" enctype="multipart/form-data" @reset="resetFormAkun()">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="hapus_foto" :value="hapusFoto ? '1' : '0'">

                        {{-- Upload & Preview Foto Profil --}}
                        <div class="mb-5 flex flex-col gap-4 rounded-2xl border border-zinc-100 bg-zinc-50/80 p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="grid h-16 w-16 shrink-0 place-items-center overflow-hidden rounded-2xl bg-orange-500 text-2xl font-extrabold text-white shadow-sm">
                                    <template x-if="previewFoto">
                                        <img :src="previewFoto" alt="Preview Foto {{ $nama }}" class="h-full w-full object-cover">
                                    </template>
                                    <template x-if="!previewFoto">
                                        <span x-text="inisial"></span>
                                    </template>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-extrabold text-zinc-800">Foto Profil Admin</p>
                                    <p class="mt-0.5 text-[11px] text-zinc-500">JPG, JPEG, PNG, atau WEBP • Maksimal 2 MB</p>
                                    <p x-show="hapusFoto" x-cloak class="mt-1 text-[11px] font-bold text-red-600">
                                        Foto akan dihapus saat menyimpan perubahan.
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <label for="foto" class="cursor-pointer rounded-full bg-orange-500 px-4 py-2 text-xs font-bold text-white transition hover:bg-orange-600">
                                    {{ $fotoUrl ? 'Ganti Foto' : 'Upload Foto' }}
                                </label>
                                <input type="file"
                                       id="foto"
                                       name="foto"
                                       x-ref="fotoInput"
                                       @change="onFotoChange($event)"
                                       accept="image/png,image/jpeg,image/webp"
                                       class="sr-only">

                                <button type="button"
                                        x-show="existingFoto || previewFoto"
                                        x-cloak
                                        @click="toggleHapusFoto()"
                                        class="rounded-full border border-red-200 bg-white px-3.5 py-2 text-xs font-bold text-red-600 transition hover:bg-red-50">
                                    <span x-text="hapusFoto ? 'Batal Hapus' : 'Hapus Foto'"></span>
                                </button>
                            </div>
                        </div>
                        @error('foto')<div class="mb-4 text-xs font-semibold text-red-600">{{ $message }}</div>@enderror

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="flex flex-col gap-1.5">
                                <label for="name" class="{{ $lbl }}">Nama Lengkap</label>
                                <input type="text" id="name" name="name" class="{{ $inp }}" value="{{ old('name', $user->name) }}" placeholder="Masukkan nama lengkap" required>
                                @error('name')<span class="text-xs font-semibold text-red-600">{{ $message }}</span>@enderror
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="email" class="{{ $lbl }}">Email</label>
                                <input type="email" id="email" name="email" class="{{ $inp }}" value="{{ old('email', $user->email) }}" placeholder="Masukkan email" required>
                                @error('email')<span class="text-xs font-semibold text-red-600">{{ $message }}</span>@enderror
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="no_telepon" class="{{ $lbl }}">Nomor Telepon</label>
                                <input type="text" id="no_telepon" name="no_telepon" class="{{ $inp }}" value="{{ old('no_telepon', $user->no_telepon) }}" placeholder="Masukkan nomor telepon">
                                @error('no_telepon')<span class="text-xs font-semibold text-red-600">{{ $message }}</span>@enderror
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="role" class="{{ $lbl }}">Role</label>
                                <input type="text" id="role" class="{{ $inp }}" value="{{ $role }}" disabled>
                                <span class="text-[11px] text-zinc-400">Role akun ditentukan oleh sistem.</span>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-col-reverse justify-end gap-3 border-t border-zinc-100 pt-5 sm:flex-row">
                            <button type="reset" class="rounded-full bg-zinc-100 px-5 py-2.5 text-xs font-bold text-zinc-600 transition hover:bg-zinc-200">Reset</button>
                            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-orange-500 px-5 py-2.5 text-xs font-bold text-white transition hover:-translate-y-0.5 hover:bg-orange-600">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </section>

                {{-- ============ FORM PASSWORD ============ --}}
                <section x-show="tab === 'password'" x-transition.opacity style="display:none" class="soft-card rounded-[1.75rem] p-6 sm:p-7" id="password">
                    <div class="mb-6">
                        <h3 class="text-base font-extrabold">Ganti Password</h3>
                        <p class="text-xs text-zinc-400">Perbarui password untuk menjaga keamanan akun</p>
                    </div>

                    <form method="POST" action="{{ route('admin.profil.password') }}">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="flex flex-col gap-1.5 sm:col-span-2">
                                <label for="password_lama" class="{{ $lbl }}">Password Saat Ini</label>
                                <div class="relative">
                                    <input type="password" id="password_lama" name="password_lama" class="{{ $inp }} pr-24" placeholder="Masukkan password saat ini" required>
                                    <button type="button" class="toggle-password absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-zinc-400 hover:text-orange-600" data-target="password_lama">Lihat</button>
                                </div>
                                @error('password_lama')<span class="text-xs font-semibold text-red-600">{{ $message }}</span>@enderror
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="password_baru" class="{{ $lbl }}">Password Baru</label>
                                <div class="relative">
                                    <input type="password" id="password_baru" name="password_baru" class="{{ $inp }} pr-24" placeholder="Minimal 8 karakter" required>
                                    <button type="button" class="toggle-password absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-zinc-400 hover:text-orange-600" data-target="password_baru">Lihat</button>
                                </div>
                                @error('password_baru')<span class="text-xs font-semibold text-red-600">{{ $message }}</span>@enderror
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="password_baru_confirmation" class="{{ $lbl }}">Konfirmasi Password Baru</label>
                                <div class="relative">
                                    <input type="password" id="password_baru_confirmation" name="password_baru_confirmation" class="{{ $inp }} pr-24" placeholder="Ulangi password baru" required>
                                    <button type="button" class="toggle-password absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-zinc-400 hover:text-orange-600" data-target="password_baru_confirmation">Lihat</button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-col-reverse justify-end gap-3 border-t border-zinc-100 pt-5 sm:flex-row">
                            <button type="reset" class="rounded-full bg-zinc-100 px-5 py-2.5 text-xs font-bold text-zinc-600 transition hover:bg-zinc-200">Reset</button>
                            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-orange-500 px-5 py-2.5 text-xs font-bold text-white transition hover:-translate-y-0.5 hover:bg-orange-600">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                Perbarui Password
                            </button>
                        </div>
                    </form>
                </section>

                {{-- Popup log aktivitas akun ini saja --}}
                <div x-show="logOpen"
                     x-transition.opacity
                     @keydown.escape.window="logOpen = false"
                     class="fixed inset-0 z-[90] bg-zinc-950/25 backdrop-blur-sm"
                     @click="logOpen = false"
                     style="display:none">
                    <section @click.stop
                             class="absolute bottom-5 right-5 top-5 w-[min(28rem,calc(100vw-2.5rem))] overflow-hidden rounded-[1.75rem] border border-white/70 bg-white shadow-2xl"
                             role="dialog" aria-modal="true" aria-label="Log aktivitas akun">
                        <header class="flex items-center justify-between border-b border-zinc-100 px-5 py-4">
                            <div>
                                <p class="text-sm font-extrabold text-zinc-900">Log Aktivitas Akun</p>
                                <p class="mt-0.5 text-[11px] text-zinc-400">Riwayat aktivitas {{ $nama }}</p>
                            </div>
                            <button type="button" @click="logOpen = false" class="grid h-9 w-9 place-items-center rounded-full bg-zinc-100 text-zinc-500 transition hover:bg-zinc-200" aria-label="Tutup log aktivitas">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
                            </button>
                        </header>
                        <div class="max-h-[calc(100%-4.5rem)] overflow-y-auto p-4">
                            @forelse($logAkun ?? collect() as $log)
                                <article class="mb-2 rounded-2xl border border-zinc-100 p-4">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <p class="text-xs font-extrabold text-zinc-800">{{ $log->aktivitas }}</p>
                                            <p class="mt-1 text-[11px] text-zinc-400">{{ $log->modul }}</p>
                                        </div>
                                        <span class="shrink-0 rounded-full px-2 py-1 text-[9px] font-bold {{ $log->status_aksi === 'berhasil' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">{{ ucfirst($log->status_aksi) }}</span>
                                    </div>
                                    <div class="mt-3 flex items-center justify-between text-[10px] text-zinc-400">
                                        <time>{{ $log->waktu ? $log->waktu->locale('id')->translatedFormat('d M Y • H:i') : '-' }}</time>
                                        <span>{{ $log->alamat_ip ?: '-' }}</span>
                                    </div>
                                </article>
                            @empty
                                <div class="py-16 text-center">
                                    <p class="text-sm font-bold text-zinc-700">Belum ada aktivitas</p>
                                    <p class="mt-1 text-xs text-zinc-400">Aktivitas akun ini akan tampil di sini.</p>
                                </div>
                            @endforelse
                        </div>
                    </section>
                </div>
            </div>

            {{-- ============ PANEL PROFIL KANAN ============ --}}
            <aside class="relative min-w-0 xl:sticky xl:top-24 xl:self-start">

                {{-- Tab vertikal di tepi panel (desktop) --}}
                <div class="absolute -left-7 top-24 hidden flex-col gap-1 xl:flex">
                    <button type="button" @click="tab = 'akun'"
                            :class="tab === 'akun' ? 'bg-orange-500 text-white' : 'bg-orange-200 text-orange-800'"
                            class="rounded-l-xl px-1.5 py-4 text-[10px] font-bold tracking-wider transition [writing-mode:vertical-rl] rotate-180">Akun</button>
                    <button type="button" @click="tab = 'password'"
                            :class="tab === 'password' ? 'bg-sky-500 text-white' : 'bg-sky-200 text-sky-800'"
                            class="rounded-l-xl px-1.5 py-4 text-[10px] font-bold tracking-wider transition [writing-mode:vertical-rl] rotate-180">Keamanan</button>
                </div>

                <div class="soft-card rounded-[1.75rem] p-6">
                    <div class="flex flex-col items-center text-center">
                        <div class="grid h-24 w-24 place-items-center rounded-full bg-orange-100 ring-4 ring-orange-50">
                            <div class="grid h-[4.5rem] w-[4.5rem] place-items-center overflow-hidden rounded-full bg-orange-500 text-3xl font-extrabold text-white shadow-lg shadow-orange-500/30">
                                <template x-if="previewFoto">
                                    <img :src="previewFoto" alt="{{ $nama }}" class="h-full w-full object-cover">
                                </template>
                                <template x-if="!previewFoto">
                                    <span x-text="inisial"></span>
                                </template>
                            </div>
                        </div>
                        <p class="mt-3 text-base font-extrabold">{{ $nama }}</p>
                        <p class="max-w-full truncate text-xs text-zinc-400">{{ $user->email }}</p>
                    </div>

                    <div class="mt-5 grid grid-cols-3 gap-2 rounded-2xl bg-zinc-50 p-3 text-center">
                        <div><p class="text-[9px] font-bold uppercase tracking-wide text-zinc-400">Role</p><p class="mt-1 truncate text-xs font-extrabold text-orange-600">{{ $role }}</p></div>
                        <div><p class="text-[9px] font-bold uppercase tracking-wide text-zinc-400">Status</p><p class="mt-1 text-xs font-extrabold {{ $statusAkun === 'Aktif' ? 'text-emerald-600' : 'text-red-600' }}">{{ $statusAkun }}</p></div>
                        <div><p class="text-[9px] font-bold uppercase tracking-wide text-zinc-400">Sejak</p><p class="mt-1 text-xs font-extrabold text-zinc-700">{{ $bergabung }}</p></div>
                    </div>

                    <div class="mt-4 rounded-2xl bg-zinc-50 p-4">
                        <p class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">Detail Akun</p>
                        <dl class="mt-3 space-y-2.5 text-xs">
                            <div class="flex justify-between gap-3"><dt class="text-zinc-400">Telepon</dt><dd class="truncate font-bold text-zinc-700">{{ $user->no_telepon ?: '-' }}</dd></div>
                            <div class="flex justify-between gap-3"><dt class="text-zinc-400">Email</dt><dd class="font-bold {{ $terverifikasi ? 'text-emerald-600' : 'text-amber-600' }}">{{ $terverifikasi ? 'Terverifikasi' : 'Belum verifikasi' }}</dd></div>
                            <div class="flex justify-between gap-3"><dt class="text-zinc-400">Diperbarui</dt><dd class="font-bold text-zinc-700">{{ $user->updated_at ? $user->updated_at->locale('id')->translatedFormat('d M Y') : '-' }}</dd></div>
                        </dl>
                    </div>

                    <div class="mt-4">
                        <p class="text-[10px] font-bold uppercase tracking-wide text-zinc-400">Pengingat</p>
                        <ul class="mt-3 space-y-2">
                            <li class="flex items-start gap-3 rounded-2xl bg-orange-50/70 p-3">
                                <span class="mt-0.5 grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-white text-orange-600"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
                                <span class="text-[11px] leading-relaxed text-zinc-600">Ganti password secara berkala dan jangan bagikan ke siapa pun.</span>
                            </li>
                            <li class="flex items-start gap-3 rounded-2xl bg-sky-50/70 p-3">
                                <span class="mt-0.5 grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-white text-sky-600"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg></span>
                                <span class="text-[11px] leading-relaxed text-zinc-600">Pastikan email aktif agar notifikasi rekrutmen sampai.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </aside>
        </div>
    </main>
</div>

<script>
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function () {
            const target = document.getElementById(this.dataset.target);
            if (!target) return;
            if (target.type === 'password') { target.type = 'text'; this.textContent = 'Sembunyikan'; }
            else { target.type = 'password'; this.textContent = 'Lihat'; }
        });
    });
</script>
</body>
</html>