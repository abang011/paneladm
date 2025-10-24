<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PtspModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Ptsp extends BaseController
{
    protected $ptspModel;

    public function __construct()
    {
        $this->ptspModel = new PtspModel();
    }

    public function index()
    {
        $data = [
            'title'   => 'Daftar PTSP Online',
            'ptsp'    => $this->ptspModel->orderBy('urutan','ASC')->findAll(),
            'message' => session()->getFlashdata('message')
        ];
        return view('themes/modern/ptsp-result', $data);
    }

    public function create()
    {
        $data = [
            'title'   => 'Tambah PTSP',
            'ptsp'    => null,
            'message' => session()->getFlashdata('message')
        ];
        return view('themes/modern/ptsp-form', $data);
    }

    public function store()
    {
        $post = $this->request->getPost();
        $iconName = null;

        $file = $this->request->getFile('icon');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $iconName = $file->getRandomName();
            // pastikan folder public/uploads/ptsp ada dan writable
            $file->move(FCPATH . 'uploads/ptsp', $iconName);
        }

        $this->ptspModel->insert([
            'nama_meja' => $post['nama_meja'],
            'whatsapp'  => $post['whatsapp'],
            'icon'      => $iconName,
            'status'    => $post['status'] ?? 'aktif'
        ]);

        session()->setFlashdata('message', 'Data berhasil disimpan');
        return redirect()->to(base_url('admin/ptsp'));
    }

    public function edit($id = null)
    {
        if (!$id) return redirect()->to(base_url('ptsp'));
        $row = $this->ptspModel->find($id);
        if (!$row) throw PageNotFoundException::forPageNotFound('Data PTSP tidak ditemukan');

        $data = [
            'title'   => 'Edit PTSP',
            'ptsp'    => $row,
            'message' => session()->getFlashdata('message')
        ];
        return view('themes/modern/ptsp-form', $data);
    }

    public function update($id = null)
    {
        if (!$id) return redirect()->to(base_url('ptsp'));
        $post = $this->request->getPost();
        $data = [
            'nama_meja' => $post['nama_meja'],
            'whatsapp'  => $post['whatsapp'],
            'status'    => $post['status'] ?? 'aktif'
        ];

        $file = $this->request->getFile('icon');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $iconName = $file->getRandomName();
            $file->move(FCPATH . 'images/ptsp', $iconName);
            $data['icon'] = $iconName;

            // hapus file lama jika perlu
            $old = $this->ptspModel->find($id);
            if (!empty($old['icon']) && file_exists(FCPATH . 'uploads/ptsp/'.$old['icon'])) {
                @unlink(FCPATH . 'uploads/ptsp/'.$old['icon']);
            }
        }

        $this->ptspModel->update($id, $data);
        session()->setFlashdata('message', 'Data berhasil diupdate');
        return redirect()->to(base_url('ptsp'));
    }

    public function delete($id = null)
    {
        if ($id) {
            $row = $this->ptspModel->find($id);
            if ($row && !empty($row['icon']) && file_exists(FCPATH . 'uploads/ptsp/'.$row['icon'])) {
                @unlink(FCPATH . 'images/ptsp/'.$row['icon']);
            }
            $this->ptspModel->delete($id);
            session()->setFlashdata('message', 'Data berhasil dihapus');
        }
        return redirect()->to(base_url('ptsp'));
    }
}
