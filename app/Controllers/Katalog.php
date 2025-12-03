<?php

namespace App\Controllers;

use App\Models\KatalogModel;
use CodeIgniter\Controller;

class Katalog extends Controller
{
    protected $katalogModel;

    public function __construct()
    {
        $this->katalogModel = new KatalogModel();
    }

    // 🔹 Halaman daftar katalog
    public function index()
    {
        $data['katalog'] = $this->katalogModel->findAll();
        return view('katalog/index', $data);
    }

    // 🔹 Form tambah paket
    public function create()
    {
        return view('katalog/create');
    }

    // 🔹 Simpan data baru
    public function store()
    {
        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = null;

        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move(FCPATH . 'uploads', $namaGambar); // pastikan simpan ke public/uploads
        }

        $this->katalogModel->save([
            'nama_paket' => $this->request->getPost('nama_paket'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'harga'      => $this->request->getPost('harga'),
            'gambar'     => $namaGambar
        ]);

        return redirect()->to('/katalog')->with('success', 'Paket berhasil ditambahkan!');
    }

    // 🔹 Form edit paket
    public function edit($id)
    {
        $data['item'] = $this->katalogModel->find($id);

        if (!$data['item']) {
            return redirect()->to('/katalog')->with('error', 'Paket tidak ditemukan!');
        }

        return view('katalog/edit', $data);
    }

    // 🔹 Update data
    public function update($id)
    {
        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = $this->request->getPost('gambar_lama');

        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            // hapus gambar lama jika ada
            if ($namaGambar && file_exists(FCPATH . 'uploads/' . $namaGambar)) {
                unlink(FCPATH . 'uploads/' . $namaGambar);
            }

            // upload file baru
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move(FCPATH . 'uploads', $namaGambar);
        }

        $this->katalogModel->update($id, [
            'nama_paket' => $this->request->getPost('nama_paket'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'harga'      => $this->request->getPost('harga'),
            'gambar'     => $namaGambar
        ]);

        return redirect()->to('/katalog')->with('success', 'Paket berhasil diupdate!');
    }

    // 🔹 Hapus data
    public function delete($id)
    {
        $item = $this->katalogModel->find($id);

        if ($item && $item['gambar'] && file_exists(FCPATH . 'uploads/' . $item['gambar'])) {
            unlink(FCPATH . 'uploads/' . $item['gambar']);
        }

        $this->katalogModel->delete($id);
        return redirect()->to('/katalog')->with('success', 'Paket berhasil dihapus!');
    }
}
