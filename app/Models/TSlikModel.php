<?php

namespace App\Models;

use CodeIgniter\Model;

class TSlikModel extends Model
{
    protected $table      = 't_slik';
    protected $primaryKey = 'ts_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['ti_id', 'ts_jabatan', 'ts_hub_nasabah', 'ts_filename'];
    protected $useTimestamps = true;
    protected $createdField  = 'ts_update_dte';
    protected $updatedField  = 'ts_update_dtu';

}
