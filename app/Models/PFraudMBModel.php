<?php

namespace App\Models;

use CodeIgniter\Model;

class PFraudMBModel extends Model
{
    protected $table      = 'p_fraud_mb';
    protected $primaryKey = 'pf_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['pf_fieldcd', 'pf_parameter'];

}
