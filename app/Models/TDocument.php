<?php

namespace App\Models;

use CodeIgniter\Model;

class TDocument extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 't_document';
    protected $primaryKey       = 'td_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['td_id','td_name', 'td_file_name', 'td_description', 'td_divisi', 'td_user_id', 'td_size','td_type','td_is_booked','td_created_at','td_updated_at'];

    

}
