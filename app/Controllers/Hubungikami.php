<?php

namespace App\Controllers;

class Hubungikami extends BaseController
{
    /**
     * Constructor.
     */
    public function __construct()
    {
        parent::__construct();
    }

    //--------------------------------------------------------------------
    // FOLDER: hubungikami
    //--------------------------------------------------------------------

    public function alamatPengadilan()
    {
        $this->data['current_module']['judul_module'] = 'Alamat Pengadilan';
        $this->view('hubungikami/alamatpengadilan.php', $this->data);
    }

    public function sosialMedia()
    {
        $this->data['current_module']['judul_module'] = 'Sosial Media';
        $this->view('hubungikami/sosialmedia.php', $this->data);
    }
}