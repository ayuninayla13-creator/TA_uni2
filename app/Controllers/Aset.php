<?php

namespace App\Controllers;

use App\Models\AsetModel;
use App\Models\KategoriAsetModel;
use App\Models\LembagaModel;
use App\Models\RiwayatModel;
use App\Models\DetailAsetModel;
use Config\Database;

class Aset extends BaseController
{
    protected $asetModel;
    protected $kategoriModel;
    protected $lembagaModel;
    protected $riwayatModel;
    protected $detailAsetModel;
    protected $db;

    public function __construct()
    {
        $this->asetModel = new AsetModel();
        $this->kategoriModel = new KategoriAsetModel();
        $this->lembagaModel = new LembagaModel();
        $this->riwayatModel = new RiwayatModel();
        $this->detailAsetModel = new DetailAsetModel();
        $this->db = Database::connect();
    }

    // Menampilkan data aset
    public function index()
    {
        $keyword = $this->request->getGet('keyword');

        $builder = $this->asetModel
            ->select('aset.*, kategori_aset.nama_kategori, lembaga.nama_lembaga')
            ->join('kategori_aset', 'kategori_aset.id_kategori = aset.id_kategori')
            ->join('lembaga', 'lembaga.id_lembaga = aset.id_lembaga');

        if (!empty($keyword)) {
            $builder->groupStart()
                ->like('aset.nama_aset', $keyword)
                ->orLike('kategori_aset.nama_kategori', $keyword)
                ->orLike('lembaga.nama_lembaga', $keyword)
                ->orLike('aset.kondisi', $keyword)
                ->groupEnd();
        }

        $aset = $builder
            ->orderBy('aset.id_aset', 'DESC')
            ->paginate(10);

        // Mengambil ID aset pada halaman yang sedang ditampilkan
        $idAset = array_column($aset, 'id_aset');

        // Mengambil nomor inventaris yang masih aktif
        $detailAset = [];

        if (!empty($idAset)) {
            $detailAset = $this->db->table('detail_aset')
                ->whereIn('id_aset', $idAset)
                ->where('status', 'Aktif')
                ->orderBy('id_detail', 'ASC')
                ->get()
                ->getResultArray();
        }

        // Mengelompokkan nomor inventaris berdasarkan aset
        // Mengelompokkan detail nomor inventaris berdasarkan aset
        $nomorInventaris = [];

        foreach ($detailAset as $detail) {
            $nomorInventaris[$detail['id_aset']][] = [
                'id_detail' => $detail['id_detail'],
                'no_inventaris' => $detail['no_inventaris']
            ];
        }

        // Memasukkan detail nomor inventaris ke data aset
        foreach ($aset as &$item) {
            $item['nomor_inventaris'] = $nomorInventaris[$item['id_aset']] ?? [];
        }
        unset($item);

        $data = [
            'title' => 'Data Aset',
            'aset' => $aset,
            'pager' => $this->asetModel->pager,
            'keyword' => $keyword,
            'nama_lembaga' => session()->get('nama_lembaga')
        ];

        return view('aset/index', $data);
    }

    // Menampilkan detail nomor inventaris
    public function detail($idDetail)
    {
        $detail = $this->db->table('detail_aset')
            ->select('
                detail_aset.*,
                aset.nama_aset,
                aset.kondisi,
                kategori_aset.nama_kategori,
                lembaga.nama_lembaga
            ')
            ->join('aset', 'aset.id_aset = detail_aset.id_aset', 'left')
            ->join('kategori_aset', 'kategori_aset.id_kategori = detail_aset.id_kategori', 'left')
            ->join('lembaga', 'lembaga.id_lembaga = detail_aset.id_lembaga', 'left')
            ->where('detail_aset.id_detail', $idDetail)
            ->get()
            ->getRowArray();

        if (!$detail) {
            return redirect()->to(site_url('aset'))
                ->with('error', 'Nomor inventaris tidak ditemukan.');
        }

        $data = [
            'title' => 'Detail Aset',
            'detail' => $detail,
            'nama_lembaga' => session()->get('nama_lembaga')
        ];

        return view('aset/detail', $data);
    }

    // Menampilkan form tambah aset
    public function tambah()
    {
        $data = [
            'title' => 'Tambah Aset',
            'kategori' => $this->kategoriModel->findAll(),
            'lembaga' => $this->lembagaModel->findAll(),
            'nama_lembaga' => session()->get('nama_lembaga')
        ];

        return view('aset/tambah', $data);
    }

    // Menyimpan data aset dan membuat nomor inventaris
    public function simpan()
    {
        $jumlah = (int) $this->request->getPost('jumlah');

        if ($jumlah < 1) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Jumlah aset minimal 1.');
        }

        $dataAset = [
            'nama_aset' => $this->request->getPost('nama_aset'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'id_lembaga' => $this->request->getPost('id_lembaga'),
            'jumlah' => $jumlah,
            'kondisi' => $this->request->getPost('kondisi')
        ];

        $this->db->transBegin();

        // Simpan data aset induk
        if (!$this->asetModel->insert($dataAset)) {
            $this->db->transRollback();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Data aset gagal disimpan.');
        }

        $idAset = $this->asetModel->getInsertID();

        // Buat nomor inventaris untuk setiap barang
        for ($i = 0; $i < $jumlah; $i++) {
            $nomor = $this->buatNomorInventaris(
                $dataAset['id_lembaga'],
                $dataAset['id_kategori']
            );

            if ($nomor === false) {
                $this->db->transRollback();

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Kode kategori belum tersedia atau nomor inventaris gagal dibuat.');
            }

            $berhasil = $this->detailAsetModel->insert([
                'id_aset' => $idAset,
                'id_lembaga' => $dataAset['id_lembaga'],
                'id_kategori' => $dataAset['id_kategori'],
                'no_inventaris' => $nomor,
                'status' => 'Aktif'
            ]);

            if (!$berhasil) {
                $this->db->transRollback();

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Detail nomor inventaris gagal disimpan.');
            }
        }

        if (!$this->db->transStatus()) {
            $this->db->transRollback();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Transaksi penyimpanan aset gagal.');
        }

        $this->db->transCommit();

        $this->riwayatModel->insert([
            'aktivitas' => 'Tambah',
            'nama_tabel' => 'Aset',
            'keterangan' => 'Menambahkan aset ' . $dataAset['nama_aset'],
            'nama_admin' => session()->get('nama_lembaga') ?? 'Admin'
        ]);

        return redirect()->to(site_url('aset'))
            ->with('success', 'Data aset dan nomor inventaris berhasil ditambahkan.');
    }

    // Menampilkan form edit aset
    public function edit($id)
    {
        $aset = $this->asetModel->find($id);

        if (!$aset) {
            return redirect()->to(site_url('aset'))
                ->with('error', 'Data aset tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Aset',
            'aset' => $aset,
            'kategori' => $this->kategoriModel->findAll(),
            'lembaga' => $this->lembagaModel->findAll(),
            'nama_lembaga' => session()->get('nama_lembaga')
        ];

        return view('aset/edit', $data);
    }

    // Memperbarui data aset dan menyesuaikan jumlah nomor
    public function update($id)
    {
        $aset = $this->asetModel->find($id);

        if (!$aset) {
            return redirect()->to(site_url('aset'))
                ->with('error', 'Data aset tidak ditemukan.');
        }

        $jumlahBaru = (int) $this->request->getPost('jumlah');

        if ($jumlahBaru < 1) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Jumlah aset minimal 1.');
        }

        $dataAset = [
            'nama_aset' => $this->request->getPost('nama_aset'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'id_lembaga' => $this->request->getPost('id_lembaga'),
            'jumlah' => $jumlahBaru,
            'kondisi' => $this->request->getPost('kondisi')
        ];

        $this->db->transBegin();

        // Ambil semua nomor yang masih aktif
        $detailAktif = $this->db->table('detail_aset')
            ->where('id_aset', $id)
            ->where('status', 'Aktif')
            ->orderBy('id_detail', 'DESC')
            ->get()
            ->getResultArray();

        $jumlahLama = count($detailAktif);

        if (!$this->asetModel->update($id, $dataAset)) {
            $this->db->transRollback();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Data aset gagal diperbarui.');
        }

        // Jika jumlah berkurang, nonaktifkan nomor terbaru
        if ($jumlahBaru < $jumlahLama) {
            $selisih = $jumlahLama - $jumlahBaru;

            for ($i = 0; $i < $selisih; $i++) {
                $this->detailAsetModel->update(
                    $detailAktif[$i]['id_detail'],
                    ['status' => 'Tidak Aktif']
                );
            }
        }

        // Jika jumlah bertambah, buat nomor baru
        if ($jumlahBaru > $jumlahLama) {
            $selisih = $jumlahBaru - $jumlahLama;

            for ($i = 0; $i < $selisih; $i++) {
                $nomor = $this->buatNomorInventaris(
                    $dataAset['id_lembaga'],
                    $dataAset['id_kategori']
                );

                if ($nomor === false) {
                    $this->db->transRollback();

                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Kode kategori belum tersedia atau nomor inventaris gagal dibuat.');
                }

                $berhasil = $this->detailAsetModel->insert([
                    'id_aset' => $id,
                    'id_lembaga' => $dataAset['id_lembaga'],
                    'id_kategori' => $dataAset['id_kategori'],
                    'no_inventaris' => $nomor,
                    'status' => 'Aktif'
                ]);

                if (!$berhasil) {
                    $this->db->transRollback();

                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Nomor inventaris baru gagal disimpan.');
                }
            }
        }

        if (!$this->db->transStatus()) {
            $this->db->transRollback();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Transaksi perubahan aset gagal.');
        }

        $this->db->transCommit();

        $this->riwayatModel->insert([
            'aktivitas' => 'Edit',
            'nama_tabel' => 'Aset',
            'keterangan' => 'Memperbarui data aset ' . $dataAset['nama_aset'],
            'nama_admin' => session()->get('nama_lembaga') ?? 'Admin'
        ]);

        return redirect()->to(site_url('aset'))
            ->with('success', 'Data aset berhasil diperbarui.');
    }

    // Menghapus aset tanpa menghapus riwayat nomor inventaris
    public function hapus($id)
    {
        $aset = $this->asetModel->find($id);

        if (!$aset) {
            return redirect()->to(site_url('aset'))
                ->with('error', 'Data aset tidak ditemukan.');
        }

        $this->db->transBegin();

        // Nonaktifkan seluruh nomor inventaris milik aset
        $this->db->table('detail_aset')
            ->where('id_aset', $id)
            ->where('status', 'Aktif')
            ->update(['status' => 'Tidak Aktif']);

        // Hapus data induk, riwayat detail tetap tersimpan
        if (!$this->asetModel->delete($id)) {
            $this->db->transRollback();

            return redirect()->to(site_url('aset'))
                ->with('error', 'Data aset gagal dihapus.');
        }

        if (!$this->db->transStatus()) {
            $this->db->transRollback();

            return redirect()->to(site_url('aset'))
                ->with('error', 'Proses penghapusan aset gagal.');
        }

        $this->db->transCommit();

        $this->riwayatModel->insert([
            'aktivitas' => 'Hapus',
            'nama_tabel' => 'Aset',
            'keterangan' => 'Menghapus aset ' . $aset['nama_aset'],
            'nama_admin' => session()->get('nama_lembaga') ?? 'Admin'
        ]);

        return redirect()->to(site_url('aset'))
            ->with('success', 'Data aset berhasil dihapus. Riwayat nomor inventaris tetap tersimpan.');
    }

    // Membuat nomor inventaris berdasarkan lembaga dan kategori
    private function buatNomorInventaris($idLembaga, $idKategori)
    {
        // Ambil kode kategori
        $kategori = $this->db->table('kategori_aset')
            ->select('kode_kategori')
            ->where('id_kategori', $idKategori)
            ->get()
            ->getRowArray();

        if (!$kategori || empty($kategori['kode_kategori'])) {
            return false;
        }

        $kode = strtoupper(trim($kategori['kode_kategori']));

        // Pastikan baris penghitung tersedia
        $this->db->query(
            'INSERT IGNORE INTO urutan_inventaris
            (id_lembaga, id_kategori, nomor_terakhir)
            VALUES (?, ?, 0)',
            [$idLembaga, $idKategori]
        );

        // Kunci baris agar nomor tidak bentrok
        $urutan = $this->db->query(
            'SELECT nomor_terakhir
             FROM urutan_inventaris
             WHERE id_lembaga = ?
             AND id_kategori = ?
             FOR UPDATE',
            [$idLembaga, $idKategori]
        )->getRowArray();

        if (!$urutan) {
            return false;
        }

        $nomorBaru = (int) $urutan['nomor_terakhir'] + 1;

        // Simpan nomor terakhir
        $this->db->table('urutan_inventaris')
            ->where('id_lembaga', $idLembaga)
            ->where('id_kategori', $idKategori)
            ->update([
                'nomor_terakhir' => $nomorBaru
            ]);

        return 'INV-' . $kode . '-' . sprintf('%04d', $nomorBaru);
    }
}
