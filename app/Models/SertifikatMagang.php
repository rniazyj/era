<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SertifikatMagang extends Model
{
    protected $table = 'sertifikat_magang';

    protected $primaryKey = 'id_sertifikat';

    protected $fillable = [
        'id_lamaran',
        'id_anggota',
        'nomor_sertifikat',
        'tgl_terbit',
        'file_sertifikat',
    ];

    protected $casts = [
        'tgl_terbit' => 'date',
    ];

    public function lamaran()
    {
        return $this->belongsTo(
            Lamaran::class,
            'id_lamaran',
            'id_lamaran'
        );
    }

    public function anggota()
    {
        return $this->belongsTo(
            AnggotaTimLamaran::class,
            'id_anggota',
            'id_anggota'
        );
    }
}