<?php

namespace App\Models;

use CodeIgniter\Model;

class TCoreBankingModel extends Model
{
    protected $table      = 't_core_banking';
    protected $primaryKey = 'tcb_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['cb_noref', 'cb_tgl_transaksi'];

    public function getDate($date)
    {
        return $this->db->table('t_core_banking')
            ->select('cb_tgl_transaksi')
            ->where('cb_tgl_transaksi', $date)
            ->get()
            ->getRowArray();
    }

    public function getDataSame($date)
    {
        $t_cb = $this->db->table('t_core_banking')
            ->where('cb_tgl_transaksi', $date)
            ->get()
            ->getResultArray();


        $t_mb = $this->db->table('t_mobile_banking')
            ->where('mb_tgl_transaksi', $date)
            ->get()
            ->getResultArray();

        $same = [];

        foreach ($t_cb as $rowA) {
            $cb_noref = $rowA['cb_noref'];
            foreach ($t_mb as $rowB) {
                $mb_noref = $rowB['mb_noref'];

                if ($cb_noref === $mb_noref) {
                    $same[] = [
                        'cb_noref' => $rowA['cb_noref'],
                        'mb_noref' => $rowB['mb_noref'],
                        'result' => 'Sesuai',
                    ];
                    break;
                }
            }
        }

        return $same;
    }

    public function getDataNotFoundInCB($date)
    {
        return $this->db->table('t_mobile_banking')
            ->join('t_core_banking', 't_core_banking.cb_noref = t_mobile_banking.mb_noref', 'left')
            ->where('mb_tgl_transaksi', $date)
            ->where('t_core_banking.cb_noref', null)
            ->get()->getResultArray();
    }

    public function getDataNotFoundInMB($date)
    {
        return $this->db->table('t_core_banking')
            ->join('t_mobile_banking', 't_mobile_banking.mb_noref = t_core_banking.cb_noref', 'left')
            ->where('cb_tgl_transaksi', $date)
            ->where('t_mobile_banking.mb_noref', null)
            ->get()->getResultArray();
    }
}
