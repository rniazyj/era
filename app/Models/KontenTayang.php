<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * Satu model untuk semua konten halaman Galeri Magang.
 * Jenis: galeri, kegiatan, mitra, fakta, obrolan, review (lihat migrasi untuk arti tiap kolom).
 */
class KontenTentang extends Model
{
    protected $table = 'konten_tentang';

    protected $fillable = [
        'jenis', 'judul', 'isi', 'foto', 'tautan', 'tanggal',
        'peserta_id', 'rating', 'urutan', 'tampil',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'rating'  => 'integer',
        'tampil'  => 'boolean',
    ];

    public function scopeTampil(Builder $q): Builder
    {
        return $q->where('tampil', true);
    }

    public function scopeJenis(Builder $q, string $jenis): Builder
    {
        return $q->where('jenis', $jenis);
    }

    /** Hanya dipakai jenis "review". */
    public function peserta(): BelongsTo
    {
        return $this->belongsTo(Peserta::class);
    }

    /** URL foto/logo dari disk "public"; null kalau belum diunggah. */
    public function fotoUrl(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }
}