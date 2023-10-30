<?php

namespace App\Models;

use CodeIgniter\Model;

class TIndividuDetailModel extends Model
{
    protected $table      = 't_individu_detail';
    protected $primaryKey = 'tid_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['ti_id', 'tid_nomor_id', 'tid_nama_lengkap', 'tid_date_of_birth', 'tid_hub_nasabah', 'tid_nomor_hp','tid_foto_id','tid_form_slik'];
    protected $useTimestamps = true;
    protected $createdField  = 'tid_update_dte';
    protected $updatedField  = 'tid_update_dtu';

}
