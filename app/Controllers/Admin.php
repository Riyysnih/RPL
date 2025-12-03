<?php

namespace App\Controllers;

use App\Models\KatalogModel;

class Admin extends BaseController
{
    protected $katalogModel;

    public function __construct()
    {
        $this->katalogModel = new KatalogModel();
    }

    public function index()
    {
        $data['katalog'] = $this->katalogModel->findAll();
        return view('admin/index', $data);
    }

    public function create()
    {
        return view('admin/create');
    }

    public function store()
    {
        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = null;

        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads', $namaGambar);
        }

        $this->katalogModel->save([
            'nama_paket' => $this->request->getPost('nama_paket'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'harga'      => $this->request->getPost('harga'),
            'gambar'     => $namaGambar
        ]);

        return redirect()->to('/admin')->with('success', 'Paket berhasil ditambahkan!');
    }

    // 🔹 Form edit paket
    public function edit($id)
    {
        $item = $this->katalogModel->find($id);

        if (!$item) {
            return redirect()->to('/admin')->with('error', 'Paket tidak ditemukan!');
        }

        return view('admin/edit', ['item' => $item]);
    }

    // 🔹 Update paket
    public function update($id)
    {
        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = $this->request->getPost('gambar_lama'); // gambar lama

        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            // hapus file lama kalau ada
            if ($namaGambar && file_exists(FCPATH . 'uploads/' . $namaGambar)) {
                unlink(FCPATH . 'uploads/' . $namaGambar);
            }

            // upload file baru
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads', $namaGambar);
        }

        $this->katalogModel->update($id, [
            'nama_paket' => $this->request->getPost('nama_paket'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'harga'      => $this->request->getPost('harga'),
            'gambar'     => $namaGambar
        ]);

        return redirect()->to('/admin')->with('success', 'Paket berhasil diupdate!');
    }
    public function delete($id)
    {
    $item = $this->katalogModel->find($id);

    if (!$item) {
        return redirect()->to('/admin')->with('error', 'Paket tidak ditemukan!');
    }

    // hapus file gambar kalau ada
    if ($item['gambar'] && file_exists(FCPATH . 'uploads/' . $item['gambar'])) {
        unlink(FCPATH . 'uploads/' . $item['gambar']);
    }

    // hapus dari database
    $this->katalogModel->delete($id);

    return redirect()->to('/admin')->with('success', 'Paket berhasil dihapus!');
    }
}
