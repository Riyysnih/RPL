<?php

namespace App\Controllers;

use App\Models\KatalogModel;
use App\Models\PesananModel;

class Customer extends BaseController
{
    protected $katalogModel;
    protected $pesananModel;

    public function __construct()
    {
        $this->katalogModel = new KatalogModel();
        $this->pesananModel = new PesananModel();
    }

    // 🔹 Halaman utama customer (lihat katalog)
    public function index()
    {
        $data['katalog'] = $this->katalogModel->findAll();
        return view('customer/index', $data);
    }

    // 🔹 Form pesan paket tertentu
    public function pesan($id)
    {
        $item = $this->katalogModel->find($id);

        if (!$item) {
            // jika paket tidak ditemukan → kembali ke beranda
            return redirect()->to('/')->with('error', 'Paket tidak ditemukan!');
        }

        $data['item'] = $item;
        return view('customer/pesan', $data);
    }

    // 🔹 Simpan pesanan customer
    public function storePesanan()
    {
        $id_katalog = $this->request->getPost('id_katalog');
        $nama       = $this->request->getPost('nama');
        $nohp       = $this->request->getPost('nohp');

        // validasi sederhana
        if (empty($id_katalog) || empty($nama) || empty($nohp)) {
            return redirect()->back()->with('error', 'Semua field wajib diisi!');
        }

        // simpan ke database
        $this->pesananModel->save([
            'id_katalog'    => $id_katalog,
            'nama_customer' => $nama,
            'nohp'          => $nohp,
        ]);

        return redirect()->to('/')->with('success', 'Pesanan berhasil dibuat!');
    }
}
