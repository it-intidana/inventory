<?php

namespace App\Models;

use CodeIgniter\Model;

class PProgressModel extends Model
{
    protected $table      = 'p_progress';
    protected $primaryKey = 'pp_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['pp_progress_id', 'pp_progress_name', 'pp_business_code'];
   
}