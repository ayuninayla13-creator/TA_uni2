<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailAsetModel extends Model
{
    protected $table            = 'detail_aset';
    protected $primaryKey       = 'id_detail';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'id_aset',
        'id_lembaga',
        'id_kategori',
        'no_inventaris',
        'status'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
