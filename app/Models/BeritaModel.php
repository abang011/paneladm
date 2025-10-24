<?php
namespace App\Models;

class BeritaModel extends \App\Models\BaseModel
{
    public function __construct() {
        parent::__construct();
    }
    
    // =========================================================================
    // FUNGSI KHUSUS UNTUK ADMIN (CRUD)
    // =========================================================================
    
    /**
     * Mengambil semua data Berita/Pengumuman untuk ditampilkan di tabel Admin
     * @param string $where Kondisi WHERE tambahan untuk query (misalnya filtering)
     * @return array Data Berita/Pengumuman
     */
public function getAllBerita($where = '') { // <-- TAMBAHKAN = ''
        // Menggunakan tabel 'berita'
        $sql = 'SELECT * FROM berita' . $where; 
        $berita = $this->db->query($sql)->getResultArray();
        return $berita;
    }
    
    /**
     * Menghapus data Berita/Pengumuman
     * Menggunakan 'id_berita' sebagai primary key
     */
    public function deleteBerita()
    {
        // Pastikan menggunakan 'id_berita'
        $delete = $this->db->table('berita')->delete(['id_berita' => $_POST['id'] ]);
        
        $message = [];
        if ($delete) {
            $message['status'] = 'ok';
            $message['message'] = 'Data berhasil dihapus';
        } else {
            $message['status'] = 'error';
            $message['message'] = 'Data gagal dihapus';
        }
        
        return $message;
    }
    
    /**
     * Mengambil data Berita/Pengumuman untuk keperluan Edit form
     * @param int $id_berita ID Berita yang akan diedit
     * @param string $where Kondisi WHERE tambahan
     * @return array Data yang sudah diformat untuk View
     */
    public function setData($id_berita, $where) 
    {
        $berita = []; 
        $feature_image = [];
        
        if ($id_berita) 
        {
            // Menggunakan 'id_berita'
            $sql = 'SELECT * FROM berita ' . $where . ' AND id_berita = ?'; 
            $query = $this->db->query($sql, $id_berita)->getRowArray();
            
            if ($query) {
                foreach ($query as $key => $val) {
                    $berita[$key] = $val; 
                }
                
                // Asumsi field feature image disimpan di 'id_file_picker'
                if (isset($berita['id_file_picker']) && $berita['id_file_picker']) { 
                    $sql = 'SELECT * FROM file_picker WHERE id_file_picker = ?';
                    $feature_image = $this->db->query($sql, $berita['id_file_picker'])->getRowArray(); 
                }
            }
        }
        
        // Data relasi (author dan kategori) disederhanakan 
        // Anda perlu memastikan tabel 'author' dan 'kategori' tersedia jika ini digunakan.
        $sql_author = 'SELECT id_author, nama_author FROM author';
        $query_author = $this->db->query($sql_author)->getResultArray();
        $ref_author = array_combine(array_column($query_author, 'id_author'), array_column($query_author, 'nama_author'));
        
        $sql_kategori = 'SELECT id_kategori, judul_kategori FROM kategori';
        $query_kategori = $this->db->query($sql_kategori)->getResultArray();
        $ref_kategori = array_combine(array_column($query_kategori, 'id_kategori'), array_column($query_kategori, 'judul_kategori'));

        return [
            // 'berita' sesuai dengan variabel di view
            'berita'            => $berita 
            , 'ref_author'      => $ref_author
            , 'ref_kategori'    => $ref_kategori
            , 'id_berita'       => $id_berita // Menggunakan id_berita
            , 'feature_image'   => $feature_image
        ];
    }
    
    /**
     * Validasi data sebelum disimpan
     */
    private function validateForm() 
    {
        $error = false;
        
        // Mengganti 'judul_artikel' menjadi 'judul'
        if (empty(trim($_POST['judul']))) { 
            $error[] = 'Judul harus diisi';
        }
        
        if (empty(trim($_POST['konten']))) {
            $error[] = 'Konten berita harus diisi';
        }
        
        if (empty(trim($_POST['jenis']))) {
            $error[] = 'Jenis (Berita/Pengumuman) harus dipilih';
        }
        
        // Mengganti 'slug'
        if (empty(trim($_POST['slug']))) {
            $error[] = 'Slug harus diisi';
        }
        
        if (empty($_POST['id_author'])) { 
            $error[] = 'Author harus diisi';
        }
        
        // Mengganti 'tgl_terbit' menjadi 'tgl_berita' (sesuai form)
        if (empty($_POST['tgl_berita'])) {
            $error[] = 'Tgl. Berita harus diisi';
        }
        
        if (empty($_POST['status'])) {
            $error[] = 'Status harus diisi';
        }

        return $error;
    }

    /**
     * Menyimpan atau memperbarui data Berita/Pengumuman
     */
    public function saveData() 
    {
        $message = [];
        $id_berita = ''; // Menggunakan id_berita
        $this->db->transBegin();
        
        if (!empty($_POST['submit'])) {
            $error = $this->validateForm();
            if ($error) {
                $message['status'] = 'error';
                $message['message'] = $error;
            } else {
                
                // Mapping data ke kolom tabel 'berita'
                $data_db['judul']       = trim($_POST['judul']); // Mengganti 'judul_artikel'
                $data_db['slug']        = trim($_POST['slug']);
                $data_db['konten']      = trim($_POST['konten']);
                $data_db['jenis']       = trim($_POST['jenis']); // Tambah field jenis
                $data_db['status']      = trim($_POST['status']);
                
                // Relasi dan Meta
                $data_db['id_kategori'] = !empty($_POST['id_kategori']) ? $_POST['id_kategori'][0] : null; 
                $data_db['id_author']   = !empty($_POST['id_author']) ? $_POST['id_author'][0] : null; 
                $data_db['id_file_picker'] = trim($_POST['feature_image']);
                $data_db['meta_description'] = trim($_POST['meta_description']);
                
                // Mengganti tgl_terbit menjadi tgl_berita
                $data_db['tgl_berita'] = trim($_POST['tgl_berita'] . ' ' . date('H:i:s')); // Tambahkan waktu saat ini

                // MODE EDIT
                if (!empty($_POST['id'])) {
                    $data_db['id_user_update'] = $_SESSION['user']['id_user'];
                    $data_db['tgl_update'] = date('Y-m-d H:i:s');
                    
                    // Menggunakan id_berita
                    $query = $this->db->table('berita')->update($data_db, ['id_berita' => $_POST['id']]);
                    $id_berita = $_POST['id'];
                } 
                // MODE TAMBAH
                else {
                    $data_db['tgl_create'] = date('Y-m-d H:i:s');
                    $data_db['id_user_create'] = $_SESSION['user']['id_user'];
                    $query = $this->db->table('berita')->insert($data_db);
                    $id_berita = $this->db->insertID(); // Menggunakan id_berita
                }
                
                if ($this->db->transComplete()) {
                    $message['status'] = 'ok';
                    $message['message'] = 'Data berhasil disimpan';
                } else {
                    $message['status'] = 'error';
                    $message['message'] = 'Data gagal disimpan';
                }
            }
        }
        // Mengembalikan id_berita
        return ['message' => $message, 'id_berita' => $id_berita];
    }
}
