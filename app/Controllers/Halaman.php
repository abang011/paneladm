<?php
namespace App\Controllers;

use App\Models\StatisModel;

// INI ADALAH CONTROLLER UNTUK FRONTEND
// (Anda harus menyesuaikan pemanggilan view-nya dengan template frontend Anda)

class Halaman extends BaseController 
{
    // Catatan: BaseController frontend mungkin berbeda dari BaseController admin
    // Sesuaikan 'extends' jika perlu

    public function index($slug = null)
    {
        if ($slug == null) {
            // Tampilkan halaman index atau 404
            return "Halaman tidak ditemukan.";
        }

        $model = new StatisModel();
        $halaman = $model->getBySlug($slug);

        if (!$halaman || $halaman['status'] == 'draft') {
            // Tampilkan 404 jika halaman tidak ada atau masih draft
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Data untuk dikirim ke view frontend Anda
        $data = [
            'title' => $halaman['judul'],
            'halaman' => $halaman
        ];

        // PANGGIL VIEW FRONTEND ANDA DI SINI
        // CONTOH:
        // echo view('frontend/header', $data);
        // echo view('frontend/halaman_statis_view', $data);
        // echo view('frontend/footer', $data);

        // Untuk testing, tampilkan saja datanya:
        echo "<h1>" . $halaman['judul'] . "</h1>";
        echo "<div>" . $halaman['konten'] . "</div>";
        if($halaman['foto']) {
             echo '<img src="'.base_url('public/uploads/halaman/' . $halaman['foto']).'" style="max-width: 500px;" />';
        }
    }
}