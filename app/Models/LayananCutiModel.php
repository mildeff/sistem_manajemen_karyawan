<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananCutiModel extends Model
{
    protected $table = 'layanan_cuti';

    protected $fillable = [
        'id_user',
        'nama_karyawan',
        'nip',
        'tanggal_mulai',
        'tanggal_selesai',
        'alasan',
        'status',
    ];
}