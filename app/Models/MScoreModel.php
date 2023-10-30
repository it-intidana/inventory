<?php

namespace App\Models;

use CodeIgniter\Model;

class MScoreModel extends Model
{
    protected $table      = 'm_score';
    protected $primaryKey = 'msc_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['msc_branch', 'msc_month', 'msc_year', 'msc_booking', 'msc_ia', 'msc_ia_p'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
