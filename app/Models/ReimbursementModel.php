<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReimbursementModel extends Model
{
    protected $table = 'layanan_reimbursement';

    protected $fillable = [
        'id_user',
        'nama_karyawan',
        'nip',
        'jenis_reimbursement',
        'nilai_reimbursement',
        'keterangan',
        'bukti_reimbursement',
        'status',
    ];
}