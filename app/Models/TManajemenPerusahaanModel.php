<?php

namespace App\Models;

use CodeIgniter\Model;

class TManajemenPerusahaanModel extends Model
{
    protected $table      = 't_manajemen_perusahaan';
    protected $primaryKey = 'tmp_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['ti_id', 'tmp_nomor_id', 'tmp_nama_lengkap', 'tmp_date_of_birth', 'tmp_jabatan', 'tmp_foto_id','tmp_form_slik'];
    protected $useTimestamps = true;
    protected $createdField  = 'tmp_update_dte';
    protected $updatedField  = 'tmp_update_dtu';

}
