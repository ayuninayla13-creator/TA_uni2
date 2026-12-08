<?php

namespace App\Models;

use CodeIgniter\Model;

class UrutanInventarisModel extends Model
{
    protected $table            = 'urutan_inventaris';
    protected $primaryKey       = 'id_urutan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'id_lembaga',
        'id_kategori',
        'nomor_terakhir'
    ];
}
