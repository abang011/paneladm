<?php

namespace App\Models;

use CodeIgniter\Model;

class PtspModel extends Model
{
    protected $table      = 'ptsp_online';
    protected $primaryKey = 'id_ptsp';
    protected $allowedFields = ['nama_meja', 'whatsapp', 'icon', 'status'];
    protected $useTimestamps = true;
}
