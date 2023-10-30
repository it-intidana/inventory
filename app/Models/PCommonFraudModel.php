<?php

namespace App\Models;

use CodeIgniter\Model;

class PCommonFraudModel extends Model
{
    protected $table      = 'p_common_fraud';
    protected $primaryKey = 'pcf_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['pf_id, ', 'pcf_descrip', 'pcf_value'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
