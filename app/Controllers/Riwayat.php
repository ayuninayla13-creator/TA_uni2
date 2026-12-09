<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\RiwayatModel;

class Riwayat extends BaseController
{
    protected $riwayatModel;

    public function __construct()
    {
        $this->riwayatModel = new RiwayatModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Riwayat Aktivitas',
            'nama_lembaga' => session()->get('nama_lembaga'),
            'riwayat' => $this->riwayatModel
                ->orderBy('tanggal_aktivitas', 'DESC')
                ->paginate(10),
            'pager' => $this->riwayatModel->pager
        ];

        return view('riwayat/index', $data);
    }
}
