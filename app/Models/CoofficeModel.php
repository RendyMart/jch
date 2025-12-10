<?php

namespace App\Models;

use CodeIgniter\Model;

class CoofficeModel extends Model
{

    protected $table      = 'co-office';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama_co',
        'bidang_co',
        'ruangan_co',
        'pj',
        'tgl_berdiri',
        'nomor',
        'email',
        'domisili',
        'ktp',
        'proposal',
        'bp'
    ];
}
