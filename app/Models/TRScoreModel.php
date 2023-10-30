<?php

namespace App\Models;

use CodeIgniter\Model;

class TRScoreModel extends Model
{
    protected $table      = 't_rscore';
    protected $primaryKey = 'tr_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['tr_branch', 'tr_branch', 'tr_ao', 'tr_booking', 'tr_ia', 'tr_ia_p', 'tr_date'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
