<?php

namespace App\Models;

use CodeIgniter\Model;

class ModuleDepartLevel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'm_depart_level';
    protected $primaryKey       = 'mdl_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['mdl_id', 'mdl_depart_id', 'mdl_level_id'];        
}
