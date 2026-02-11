<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'pasien_id',
        'dokter_id',
        'tanggal_daftar',
        'no_antrian',
        'keluhan',
        'status',
    ];

    protected $casts = [
        'tanggal_daftar' => 'date',
    ];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }

    public function dokter()
    {
        return $this->belongsTo(Dokter::class);
    }

    public function rekamMedis()
    {
        return $this->hasOne(RekamMedis::class);
    }

    public static function generateNoAntrian($dokterId, $tanggal)
    {
        $lastAntrian = self::where('dokter_id', $dokterId)
            ->where('tanggal_daftar', $tanggal)
            ->max('no_antrian');
        
        return ($lastAntrian ?? 0) + 1;
    }
}
