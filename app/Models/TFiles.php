<?php

namespace App\Models;

use CodeIgniter\Model;

class TFiles extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 't_files';
    protected $primaryKey       = 'tf_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['tf_id', 'tf_td_id', 'tf_filename', 'tf_url', 'tf_created_at', 'tf_updated_at', 'tf_deleted_at'];
}
