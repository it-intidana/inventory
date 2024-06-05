<?php

namespace App\Models;

use CodeIgniter\Model;

class TBarangInventaris extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 't_barang_inventaris';
    protected $primaryKey       = 'tbi_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['tbi_id', 'tbi_tb_id', 'tbi_tbm_id', 'tbi_noinv', 'tbi_namainv', 'tbi_kondisi', 'tbi_noseri', 'tbi_progress'];

}
