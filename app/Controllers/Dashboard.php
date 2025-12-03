<?php
namespace App\Controllers;

use App\Models\KatalogModel;

class Dashboard extends BaseController
{
    protected $katalog;

    public function __construct()
    {
        $this->katalog = new KatalogModel();
    }

    // Halaman utama customer
    public function index()
    {
        $data['katalog'] = $this->katalog->findAll();
        return view('customer/index', $data); // 👉 view khusus customer
    }

    // Halaman pesan paket
    public function pesan($id)
    {
        $item = $this->katalog->find($id);

        if (!$item) {
            return redirect()->to('/')->with('error', 'Paket tidak ditemukan');
        }

        return view('customer/pesan', ['item' => $item]);
    }
}
