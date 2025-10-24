<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Login');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(true);
$routes->set404Override();

// autoRoute(true) tetap dipertahankan sesuai struktur template Anda.
$routes->setAutoRoute(true);


/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// Rute utama ke halaman login
$routes->get('/', 'Login::index');

// Upload image untuk artikel (dari file Anda)
$routes->post('artikel/upload-image', 'Artikel::uploadImage');


/*
|--------------------------------------------------------------------------
| ROUTES UNTUK ADMIN PANEL
|--------------------------------------------------------------------------
|
| Ini adalah "Dapur" Anda. Biarkan apa adanya.
|
*/

// --- CRUD UNTUK HALAMAN STATIS (MASTER DATA) ---
$routes->get('halamanstatis', 'HalamanStatis::index');
$routes->get('halamanstatis/create', 'HalamanStatis::create');
$routes->post('halamanstatis/store', 'HalamanStatis::store');
$routes->get('halamanstatis/edit/(:num)', 'HalamanStatis::edit/$1');
$routes->post('halamanstatis/update/(:num)', 'HalamanStatis::update/$1');
$routes->post('halamanstatis', 'HalamanStatis::delete', ['as' => 'halamanstatis-delete']);

// --- RUTE PINTAR UNTUK SEMUA MENU HALAMAN STATIS ---
$routes->get('kelola-halaman/(:segment)', 'KelolaHalaman::index/$1');
$routes->post('kelola-halaman/update/(:segment)', 'KelolaHalaman::update/$1');
$routes->post('kelola-halaman/upload-image', 'KelolaHalaman::upload_image');

// --- ROUTES ADMIN LAINNYA (DARI FILE ANDA) ---
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], static function ($routes) {
    // BERANDA ADMIN
    $routes->get('beranda/beranda', 'Beranda::beranda');

    // CRUD BERITA (ADMIN)
    $routes->get('berita', 'Berita::index');
    $routes->get('berita/add', 'Berita::add');
    $routes->post('berita/add', 'Berita::add');
    // ... dan seterusnya untuk berita ...
});


// --- ROUTES TENTANG PENGADILAN ---
$routes->group('tentangpengadilan', function($routes) {
    // Rute Terpusat untuk Profil Pegawai
    $routes->get('profilPegawai', 'Tentangpengadilan::profilPegawai');
    $routes->get('formProfil', 'Tentangpengadilan::formProfil'); // Form Tambah
    $routes->get('formProfil/(:num)', 'Tentangpengadilan::formProfil/$1'); // Form Edit
    $routes->post('simpanProfil', 'Tentangpengadilan::simpanProfil');
    $routes->get('hapusProfil/(:num)', 'Tentangpengadilan::hapusProfil/$1');
});

/*
|--------------------------------------------------------------------------
| ROUTES UNTUK FRONTEND WEBSITE (ETALASE)
|--------------------------------------------------------------------------
|
| PERUBAHAN BESAR ADA DI SINI
|
*/

// --- RUTE DINAMIS UNTUK SEMUA HALAMAN STATIS ---
// RUTE BARU INI AKAN MENANGANI SEMUA HALAMAN DARI DATABASE
// Contoh: /halaman/sejarah-pengadilan, /halaman/profil-pengadilan, dll.
// Ini memanggil Controller 'Halaman' (frontend) yang kita bahas.
$routes->get('halaman/(:segment)', 'Halaman::index/$1');


// --- Rute Frontend Lainnya (NON-STATIS) ---
// Rute ini BUKAN halaman statis, jadi biarkan saja.
// --- Berita (Front-End) ---
$routes->group('berita', function($routes){
    $routes->get('beritaTerkini', 'Berita::beritaTerkini');
    $routes->get('formBerita/(:num?)', 'Berita::formBerita/$1');
    $routes->post('simpanBerita', 'Berita::simpanBerita');
    $routes->get('hapusBerita/(:num)', 'Berita::hapusBerita/$1');
});
$routes->get('berita/pengumuman', 'Berita::pengumuman');


// --- CRUD UNTUK PENGUMUMAN ---
$routes->get('pengumuman', 'Pengumuman::index');
$routes->get('pengumuman/create', 'Pengumuman::create');
$routes->post('pengumuman/store', 'Pengumuman::store');
$routes->get('pengumuman/edit/(:num)', 'Pengumuman::edit/$1');
$routes->post('pengumuman/update/(:num)', 'Pengumuman::update/$1');
$routes->post('pengumuman', 'Pengumuman::delete', ['as' => 'pengumuman-delete']);
$routes->post('pengumuman/upload-image', 'Pengumuman::uploadImage');

/*
|--------------------------------------------------------------------------
| RUTE LAMA YANG TIDAK DIPERLUKAN LAGI
|--------------------------------------------------------------------------
|
| Semua rute di bawah ini sekarang ditangani oleh rute dinamis di atas.
| Anda bisa menghapusnya, tapi saya komentari agar Anda tahu perbedaannya.
|
*/

/*
// --- Layanan Publik ---
$routes->get('layanan-publik', 'Layananpublik::index');
$routes->get('layanan-publik/prosedur-permohonan', 'Layananpublik::prosedurPermohonan');
$routes->get('layanan-publik/ptsp', 'Layananpublik::ptsp');

// --- Layanan Hukum ---
$routes->get('layanan-hukum', 'Layananhukum::index');
$routes->get('layanan-hukum/ecourt', 'Layananhukum::ecourt');
$routes->get('layanan-hukum/mediasi', 'Layananhukum::mediasi');

// --- Hubungi Kami ---
$routes->get('hubungi-kami/alamat-pengadilan', 'Hubungikami::alamatPengadilan');
$routes->get('hubungi-kami/sosial-media', 'Hubungikami::sosialMedia');

// --- Reformasi Birokrasi ---
$routes->get('reformasi-birokrasi/akreditasi/manual-mutu', 'Reformasibirokrasi::manualMutu');
$routes->get('reformasi-birokrasi/zona-integritas/areaenam', 'Reformasibirokrasi::zonaIntegritasAreaEnam');
*/


/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}