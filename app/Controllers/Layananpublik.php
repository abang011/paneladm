<?php

namespace App\Controllers;

class Layananpublik extends BaseController
{
    /**
     * Constructor.
     */
    public function __construct()
    {
        parent::__construct();
    }

    //--------------------------------------------------------------------
    // HALAMAN UTAMA LAYANAN PUBLIK
    //--------------------------------------------------------------------
    public function index()
    {
        $this->data['current_module']['judul_module'] = 'Layanan Publik';
        $this->view('layananpublik/layananpublik.php', $this->data);
    }
    
    //--------------------------------------------------------------------
    // FOLDER: jamkerja
    //--------------------------------------------------------------------
    public function jamKerja()
    {
        $this->data['current_module']['judul_module'] = 'Jam Kerja Pelayanan';
        $this->view('layananpublik/jamkerja/jamkerja.php', $this->data);
    }

    //--------------------------------------------------------------------
    // FOLDER: laporan
    //--------------------------------------------------------------------
    public function laporanAkuntabilitas()
    {
        $this->data['current_module']['judul_module'] = 'Laporan Akuntabilitas';
        $this->view('layananpublik/laporan/akuntabilitas.php', $this->data);
    }

    public function laporanHasilPenelitian()
    {
        $this->data['current_module']['judul_module'] = 'Laporan Hasil Penelitian';
        $this->view('layananpublik/laporan/hasilpenelitian.php', $this->data);
    }

    public function laporanKeuangan()
    {
        $this->data['current_module']['judul_module'] = 'Laporan Keuangan';
        $this->view('layananpublik/laporan/laporankeuangan.php', $this->data);
    }

    public function laporanPelayananPublik()
    {
        $this->data['current_module']['judul_module'] = 'Laporan Pelayanan Publik';
        $this->view('layananpublik/laporan/laporanpelayananpublik.php', $this->data);
    }

    public function laporanSurvey()
    {
        $this->data['current_module']['judul_module'] = 'Laporan Survey';
        $this->view('layananpublik/laporan/laporansurvey.php', $this->data);
    }

    public function laporanTahunan()
    {
        $this->data['current_module']['judul_module'] = 'Laporan Tahunan';
        $this->view('layananpublik/laporan/laporantahunan.php', $this->data);
    }

    public function lhkpn()
    {
        $this->data['current_module']['judul_module'] = 'LHKPN';
        $this->view('layananpublik/laporan/lhkpn.php', $this->data);
    }

    public function ringkasanDaftarAset()
    {
        $this->data['current_module']['judul_module'] = 'Ringkasan Daftar Aset';
        $this->view('layananpublik/laporan/ringkasandaftaraset.php', $this->data);
    }
    
    public function ringkasanLaporan()
    {
        $this->data['current_module']['judul_module'] = 'Ringkasan Laporan';
        $this->view('layananpublik/laporan/ringkasanlaporan.php', $this->data);
    }

    public function sakip()
    {
        $this->data['current_module']['judul_module'] = 'SAKIP';
        $this->view('layananpublik/laporan/sakip.php', $this->data);
    }

    //--------------------------------------------------------------------
    // FOLDER: layanandisabilitas
    //--------------------------------------------------------------------
    public function layananPenyandangDisabilitas()
    {
        $this->data['current_module']['judul_module'] = 'Layanan Penyandang Disabilitas';
        $this->view('layananpublik/layanandisabilitas/penyandangdisabilitas.php', $this->data);
    }

    public function saranaPrasaranaDisabilitas()
    {
        $this->data['current_module']['judul_module'] = 'Sarana & Prasarana Disabilitas';
        $this->view('layananpublik/layanandisabilitas/saranaprasaranadisabilitas.php', $this->data);
    }

    //--------------------------------------------------------------------
    // FOLDER: pengaduanlayananpublik
    //--------------------------------------------------------------------
    public function pengaduanDasarHukum()
    {
        $this->data['current_module']['judul_module'] = 'Dasar Hukum Pengaduan';
        $this->view('layananpublik/pengaduanlayananpublik/dasarhukum.php', $this->data);
    }

    public function pengaduanProsedur()
    {
        $this->data['current_module']['judul_module'] = 'Prosedur Pengaduan';
        $this->view('layananpublik/pengaduanlayananpublik/prosedurpengaduan.php', $this->data);
    }

    //--------------------------------------------------------------------
    // FOLDER: pengumuman
    //--------------------------------------------------------------------
    public function pengumumanDendaTilang()
    {
        $this->data['current_module']['judul_module'] = 'Pengumuman Denda Tilang';
        $this->view('layananpublik/pengumuman/dendatilang.php', $this->data);
    }

    public function pengumumanLelangBarang()
    {
        $this->data['current_module']['judul_module'] = 'Pengumuman Lelang Barang';
        $this->view('layananpublik/pengumuman/lelangbarang.php', $this->data);
    }

    public function pengumumanPanggilanTdkDiketahui()
    {
        $this->data['current_module']['judul_module'] = 'Panggilan Tidak Diketahui';
        $this->view('layananpublik/pengumuman/panggilantdkdiketahui.php', $this->data);
    }

    public function pengumumanPenerimaanPegawai()
    {
        $this->data['current_module']['judul_module'] = 'Pengumuman Penerimaan Pegawai';
        $this->view('layananpublik/pengumuman/penerimaanpegawai.php', $this->data);
    }
    
    public function pengumumanLainnya()
    {
        $this->data['current_module']['judul_module'] = 'Pengumuman Lainnya';
        $this->view('layananpublik/pengumuman/pengumumanlainnya.php', $this->data);
    }

    //--------------------------------------------------------------------
    // FOLDER: prosedurpermohonan
    //--------------------------------------------------------------------
    public function prosedurPermohonan()
    {
        $this->data['current_module']['judul_module'] = 'Prosedur Permohonan';
        $this->view('layananpublik/prosedurpermohonan/prosedurpermohonan.php', $this->data);
    }

    //--------------------------------------------------------------------
    // FOLDER: ptsp
    //--------------------------------------------------------------------
    public function ptsp()
    {
        $this->data['current_module']['judul_module'] = 'PTSP';
        $this->view('layananpublik/ptsp/ptsp.php', $this->data);
    }
    
    public function ptspIndex()
    {
        $this->data['current_module']['judul_module'] = 'PTSP';
        $this->view('layananpublik/ptsp/index.php', $this->data);
    }

    public function ptspJenisLayanan()
    {
        $this->data['current_module']['judul_module'] = 'Jenis Layanan PTSP';
        $this->view('layananpublik/ptsp/jenislayanan.php', $this->data);
    }

    public function ptspKompensasiPelayanan()
    {
        $this->data['current_module']['judul_module'] = 'Kompensasi Pelayanan PTSP';
        $this->view('layananpublik/ptsp/kompensasipelayanan.php', $this->data);
    }

    public function ptspMaklumatPelayanan()
    {
        $this->data['current_module']['judul_module'] = 'Maklumat Pelayanan PTSP';
        $this->view('layananpublik/ptsp/maklumatpelayanan.php', $this->data);
    }

    public function ptspStandarPelayanan()
    {
        $this->data['current_module']['judul_module'] = 'Standar Pelayanan PTSP';
        $this->view('layananpublik/ptsp/standarpelayanan.php', $this->data);
    }
}