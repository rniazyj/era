<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Models\PersyaratanBerkas;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramMagang extends Model
{
    protected $table = 'program_magang';
    protected $primaryKey = 'id_program';

    protected $fillable = [
        'id_admin', 'nama_program', 'nama_mentor', 'deskripsi', 'silabus', 'tgl_buka', 'tgl_tutup', 'tgl_mulai', 'tgl_selesai', 'durasi_hari', 'kuota', 'status',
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
}