<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ItemModel;

class Barang extends BaseController
{
    protected $itemModel;

    public function __construct()
    {
        $this->itemModel = new ItemModel();
    }

    public function index()
    {
        $data['items'] = $this->itemModel->orderBy('id', 'DESC')->findAll();
        return view('admin/barang/index', $data);
    }

    public function create()
    {
        return view('admin/barang/create');
    }

    public function store()
    {
        $rules = [
            'nama_barang' => 'required|min_length[3]',
            'gambar'      => 'uploaded[gambar]|is_image[gambar]|max_size[gambar,2048]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = $fileGambar->getRandomName();
        $fileGambar->move(ROOTPATH . 'public/uploads', $namaGambar);

        $this->itemModel->save([
            'user_id'     => session()->get('user_id'),
            'nama_barang' => $this->request->getPost('nama_barang'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'gambar'      => $namaGambar,
        ]);

        return redirect()->to('/admin/barang')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['item'] = $this->itemModel->find($id);
        if (!$data['item']) {
            return redirect()->to('/admin/barang')->with('error', 'Data tidak ditemukan.');
        }
        return view('admin/barang/edit', $data);
    }

    public function update($id)
    {
        $item = $this->itemModel->find($id);
        if (!$item) {
            return redirect()->to('/admin/barang')->with('error', 'Data tidak ditemukan.');
        }

        $rules = ['nama_barang' => 'required|min_length[3]'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $namaGambar = $item['gambar'];
        $fileGambar = $this->request->getFile('gambar');

        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            // Hapus gambar lama
            if ($namaGambar && file_exists(ROOTPATH . 'public/uploads/' . $namaGambar)) {
                unlink(ROOTPATH . 'public/uploads/' . $namaGambar);
            }
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move(ROOTPATH . 'public/uploads', $namaGambar);
        }

        $this->itemModel->update($id, [
            'nama_barang' => $this->request->getPost('nama_barang'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'gambar'      => $namaGambar,
        ]);

        return redirect()->to('/admin/barang')->with('success', 'Barang berhasil diperbarui.');
    }

    public function delete($id)
    {
        $item = $this->itemModel->find($id);
        if ($item) {
            if ($item['gambar'] && file_exists(ROOTPATH . 'public/uploads/' . $item['gambar'])) {
                unlink(ROOTPATH . 'public/uploads/' . $item['gambar']);
            }
            $this->itemModel->delete($id);
        }
        return redirect()->to('/admin/barang')->with('success', 'Barang berhasil dihapus.');
    }
}