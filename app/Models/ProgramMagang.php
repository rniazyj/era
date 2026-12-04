<?php

namespace App\Models;

use App\Models\PersyaratanBerkas;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProgramMagang extends Model
{
    protected $table = 'program_magang';
    protected $primaryKey = 'id_program';

    protected $fillable = [
        'id_admin',
        'nama_program',
        'nama_mentor',
        'deskripsi',
        'silabus',
        'tgl_buka',
        'tgl_tutup',
        'tgl_mulai',
        'tgl_selesai',
        'durasi_hari',
        'kuota',
        'status',
        'foto_magang',
        'luaran_project',
        'peserta_magang',
    ];

    protected $casts = [
        'peserta_magang' => 'array',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'id_admin', 'id');
    }

    public function persyaratan(): HasMany
    {
        return $this->hasMany(
            PersyaratanBerkas::class,
            'id_program',
            'id_program'
        );
    }

    public function lamaran()
    {
        return $this->hasMany(Lamaran::class, 'id_program', 'id_program');
    }

    // Program yang punya mentor/pembimbing (dipakai halaman Tim Kepompong untuk daftar mentor)
    public function scopeAdaMentor(Builder $q): Builder
    {
        return $q->whereNotNull('nama_mentor')->where('nama_mentor', '!=', '');
    }

    public function fotoMagangUrl(): ?string
    {
        if (blank($this->foto_magang)) {
            return null;
        }

        if (Str::startsWith($this->foto_magang, ['http://', 'https://'])) {
            return $this->foto_magang;
        }

        $path = ltrim($this->foto_magang, '/');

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
}