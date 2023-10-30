<?php

namespace App\Models;

use CodeIgniter\Model;

class TMobileBankingModel extends Model
{
    protected $table      = 't_mobile_banking';
    protected $primaryKey = 'tmb_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['mb_noref', 'mb_tgl_transaksi'];
   
    public function getDate ($date){
        return $this->db->table('t_mobile_banking')
        ->select('mb_tgl_transaksi')
        ->where('mb_tgl_transaksi', $date)
        ->get()
        ->getRowArray();
    }

}
