<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TimPerusahaan extends Model
{
    protected $table = 'tim_perusahaan';
    protected $primaryKey = 'id_tim';

    protected $fillable = [
        'id_profil',
        'nama',
        'jabatan',
        'divisi',
        'foto',
        'bio',
        'linkedin_url',
        'urutan',
        'aktif',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'aktif'  => 'boolean',
    ];

    public function scopeAktif(Builder $q): Builder
    {
        return $q->where('aktif', true)->orderBy('urutan')->orderBy('id_tim');
    }

    public function fotoUrl(): ?string
    {
        if (blank($this->foto)) {
            return null;
        }

        if (Str::startsWith($this->foto, ['http://', 'https://'])) {
            return $this->foto;
        }

        $path = ltrim($this->foto, '/');

        if (Str::startsWith($path, 'storage/')) {
            return asset($path);
        }

        if (Str::startsWith($path, 'public/')) {
            $path = Str::after($path, 'public/');
        }

        return Storage::disk('public')->exists($path)
            ? Storage::url($path)
            : asset('storage/' . $path);
    }

    public function inisial(): string
    {
        $kata = preg_split('/\s+/u', trim((string) $this->nama)) ?: [];
        $huruf = '';

        foreach (array_slice($kata, 0, 2) as $k) {
            if ($k !== '') {
                $huruf .= mb_substr($k, 0, 1);
            }
        }

        return mb_strtoupper($huruf) ?: '✦';
    }
}