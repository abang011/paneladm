<?php

namespace App\Controllers;

use App\Models\StatisModel;

class KelolaHalaman extends BaseController
{
    protected $statisModel;


    public function __construct()
    {
        parent::__construct();
        $this->statisModel = new StatisModel();
        // Memuat library utama TinyMCE
        $this->addJs($this->config->baseURL . 'public/vendors/tinymce/tinymce.js');
        // Memuat file konfigurasi kita
        $this->addJs($this->config->baseURL . 'public/themes/modern/js/halamanstatis.js?r=' . time());
    }
    public function index($slug = null)
    {
        if (empty($slug)) {
            return redirect()->to(base_url('halamanstatis'));
        }

        $halaman = $this->statisModel->getBySlug($slug);

        if (!$halaman) {
            $judul_halaman = ucwords(str_replace('-', ' ', $slug));
            $this->statisModel->save([
                'judul' => $judul_halaman,
                'slug' => $slug,
                'konten' => 'Silakan isi konten ' . $judul_halaman . ' di sini.',
                'status' => 'aktif'
            ]);
            $halaman = $this->statisModel->getBySlug($slug);
        }

        $this->data['title'] = 'Edit Konten: ' . $halaman['judul'];
        $this->data['halaman'] = $halaman;
        $this->data['is_shortcut'] = true;

        if (session()->getFlashdata('message')) {
            $this->data['message'] = session()->getFlashdata('message');
        }
        
        return $this->view('halamanstatis/halamanstatis-form', $this->data);
    }

    public function update($slug = null)
    {
        if (empty($slug)) {
            return redirect()->to(base_url('halamanstatis'));
        }

        $halaman = $this->statisModel->getBySlug($slug);

        if ($halaman) {
            $this->statisModel->update($halaman['id'], [
                'konten' => $this->request->getPost('konten'),
            ]);
        }
        
        return redirect()->to(base_url('kelola-halaman/' . $slug))->with('message', ['status' => 'ok', 'message' => 'Konten berhasil diperbarui']);
    }
    
    // PENAMBAHAN METHOD "PETUGAS PENERIMA" GAMBAR
    public function upload_image()
    {
        $validationRule = [
            'file' => [
                'label' => 'Image File',
                'rules' => 'uploaded[file]|is_image[file]|mime_in[file,image/jpg,image/jpeg,image/gif,image/png,image/webp]|max_size[file,2048]',
            ],
        ];

        if (!$this->validate($validationRule)) {
            $this->response->setStatusCode(400);
            return $this->response->setJSON(['error' => $this->validator->getErrors()]);
        }

        $img = $this->request->getFile('file');

        if (!$img->isValid() || $img->hasMoved()) {
            $this->response->setStatusCode(500);
            return $this->response->setJSON(['error' => 'File upload error: ' . $img->getErrorString()]);
        }

        $upload_path = FCPATH . 'public/uploads/halaman-statis/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        $newName = $img->getRandomName();
        $img->move($upload_path, $newName);
        
        $location = base_url('public/uploads/halaman-statis/' . $newName);

        return $this->response->setJSON(['location' => $location]);
    }
}
