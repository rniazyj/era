<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\AktivitasNotifikasi;

class NotifikasiService
{
    public function untukAdmin(string $title, string $message, string $kind, ?string $url = null): void
    {
        $penerima = User::query()
            ->whereHas('role', fn ($q) => $q->whereIn('nama_role', ['admin_hr', 'pimpinan']))
            ->get();

        foreach ($penerima as $user) {
            $user->notify(new AktivitasNotifikasi($title, $message, $kind, $url));
        }
    }

    public function untukPelamar(User $pelamar, string $title, string $message, string $kind, ?string $url = null): void
    {
        $pelamar->notify(new AktivitasNotifikasi($title, $message, $kind, $url));
    }

    public function untukSemuaPelamar(string $title, string $message, string $kind, ?string $url = null): void
    {
        $pelamar = User::query()
            ->whereHas('role', fn ($q) => $q->where('nama_role', 'pelamar'))
            ->whereNotNull('email_verified_at')
            ->get();

        foreach ($pelamar as $user) {
            $user->notify(new AktivitasNotifikasi($title, $message, $kind, $url));
        }
    }
}

