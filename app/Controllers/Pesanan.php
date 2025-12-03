<?php

namespace App\Controllers;

use App\Models\PesananModel;
use App\Models\KatalogModel;

class Pesanan extends BaseController
{
    protected $pesananModel;
    protected $katalogModel;

    public function __construct()
    {
        $this->pesananModel = new PesananModel();
        $this->katalogModel = new KatalogModel();
    }

    public function index()
    {
        $pesanan = $this->pesananModel
                        ->select('pesanan.*, katalog.nama_paket, katalog.harga')
                        ->join('katalog', 'katalog.id = pesanan.id_katalog')
                        ->orderBy('pesanan.created_at', 'DESC')
                        ->findAll();

        $data['pesanan'] = $pesanan;
        return view('admin/pesanan', $data);
    }
}
