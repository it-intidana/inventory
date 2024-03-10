<?php

namespace App\Models;

use CodeIgniter\Model;

class TAktivitasNasabahModel extends Model
{
    protected $table      = 't_aktivitas_nasabah';
    protected $primaryKey = 'tan_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['tan_user_id', 'tan_type', 'tan_info', 'tan_date', 'tan_useride', 'tan_update_dte'];
}
