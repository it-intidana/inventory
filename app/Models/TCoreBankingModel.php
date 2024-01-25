<?php

namespace App\Models;

use CodeIgniter\Model;

class TCoreBankingModel extends Model
{
    protected $table      = 't_core_banking';
    protected $primaryKey = 'tcb_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'cb_no_reff', 'cb_tgl_transaksi', 'cb_ghstat', 'cb_ghseqn', 'cb_ghwico', 'cb_ghbrco', 'cb_ghglco', 'cb_ghcyco', 'cb_ghcost', 'cb_ghdtpo', 'cb_ghdtvl', 'cb_ghrefn', 'cb_ghdesc', 'cb_ghdept', 'cb_ghamnt', 'cb_ghameq', 'cb_ghprog', 'cb_ghmodu', 'cb_ghuser',
    ];

    public function getDate($date)
    {
        return $this->db->table('t_core_banking')
            ->select('cb_tgl_transaksi')
            ->where('cb_tgl_transaksi', $date)
            ->get()
            ->getRowArray();
    }


    public function getDataSame_2($date)
    {
        $result = $this->db->table('t_core_banking')
            ->select('cb_no_reff, mb_no_reff, cb_ghamnt, mb_harga_pokok, cb_ghglco, cb_ghdtpo, cb_ghdesc, cb_ghdept, cb_ghuser, mb_tgl_eksekusi, mb_biaya_admin')
            ->join('t_mobile_banking', 'cb_no_reff = CONCAT(mb_no_reff, "F")', 'left')
            ->where('cb_tgl_transaksi', $date)
            ->where('cb_ghamnt >=', 0)
            ->where('DATE(cb_ghdtpo) = DATE(mb_tgl_eksekusi)', null, false)
            ->get()
            ->getResultArray();

        $resultGrouped = [];
        foreach ($result as $item) {
            $cb_no_reff = $item['cb_no_reff'];
            $feeType = ($item['cb_ghamnt'] == $item['mb_harga_pokok']) ? 'harga_pokok' : 'biaya_admin';

            $resultGrouped[$cb_no_reff]['cb_no_reff'] = $cb_no_reff;
            $resultGrouped[$cb_no_reff]['cb_ghamnt'] = $item['cb_ghamnt'];
            $resultGrouped[$cb_no_reff]['mb_no_reff'] = $item['mb_no_reff'];
            $resultGrouped[$cb_no_reff]['mb_harga_pokok'] = $item['mb_harga_pokok'];
            $resultGrouped[$cb_no_reff]['mb_biaya_admin'] = $item['mb_biaya_admin'];
            $resultGrouped[$cb_no_reff]['mb_tgl_eksekusi'] = $item['mb_tgl_eksekusi'];
            $resultGrouped[$cb_no_reff]['cb_ghdtpo'] = $item['cb_ghdtpo'];
            $resultGrouped[$cb_no_reff]['cb_ghglco'] = $item['cb_ghglco'];
            $resultGrouped[$cb_no_reff]['cb_ghdept'] = $item['cb_ghdept'];
            $resultGrouped[$cb_no_reff]['cb_ghuser'] = $item['cb_ghuser'];
            $resultGrouped[$cb_no_reff]['cb_ghdesc'] = $item['cb_ghdesc'];
            $resultGrouped[$cb_no_reff]['fee'] = [];

            $resultGrouped[$cb_no_reff]['fee'][] = [
                'cb_no_reff' => $item['cb_no_reff'],
                'cb_ghamnt' => $item['cb_ghamnt'],
                'fee_type' => $feeType,
            ];

            $resultGrouped[] = $item;
        }

        $resultGroupedWithFee = array_filter($resultGrouped, function ($item) {
            return !empty($item['fee']);
        });
        return array_values($resultGroupedWithFee);
    }

    public function getDataSame($date)
    {
        $same = $this->db->table('t_core_banking')
            ->select('cb_no_reff, mb_no_reff, cb_ghamnt, mb_harga_pokok, cb_ghglco, cb_ghdtpo, cb_ghdesc, cb_ghdept, cb_ghuser, mb_tgl_eksekusi, mb_biaya_admin')
            ->join('t_mobile_banking', 'cb_no_reff = mb_no_reff', 'left')
            ->where('cb_tgl_transaksi', $date)
            ->where('cb_ghamnt >=', 0)
            ->where('cb_ghamnt = mb_harga_pokok')
            ->where('DATE(cb_ghdtpo) = DATE(mb_tgl_eksekusi)', null, false)
            ->get()
            ->getResultArray();

        $fee = $this->db->table('t_core_banking')
            ->select('cb_no_reff, cb_ghamnt, mb_no_reff, mb_biaya_admin')
            ->join('t_mobile_banking', 'cb_no_reff =  CONCAT(mb_no_reff, "F")', 'left')
            ->where('cb_tgl_transaksi', $date)
            ->where('cb_ghamnt >=', 0)
            ->where('cb_ghamnt = mb_biaya_admin')
            ->where('DATE(cb_ghdtpo) = DATE(mb_tgl_eksekusi)', null, false)
            ->get()
            ->getResultArray();

        $result = [];

        foreach ($same as $itemA) {
            $cb_no_reff = $itemA['cb_no_reff'];
            $cb_fee = $itemA['cb_ghamnt'];


            $resultFee = [];
            foreach ($fee as $itemB) {
                $mb_no_reff = $itemB['mb_no_reff'];
                if ($cb_no_reff == $mb_no_reff) {

                    $resultFee[] = [
                        'cb_no_reff' => $itemB['cb_no_reff'],
                        'cb_ghamnt' => $itemB['cb_ghamnt'],
                    ];
                }
            }
            $itemA['fee'] = $resultFee;
            $result[] = $itemA;
        }
        return $result;
    }




    public function getDataNotFoundInCB($date)
    {

        $data =  $this->db->table('t_mobile_banking')
            ->select('mb_no_reff, DATE(mb_tgl_eksekusi) as mb_tgl_eksekusi, cb_no_reff, DATE(cb_ghdtpo) as cb_ghdtpo, mb_status, cb_ghamnt, mb_harga_pokok, cb_ghglco, cb_ghdesc, cb_ghdept, cb_ghuser, mb_biaya_admin')
            ->join('t_core_banking', 't_core_banking.cb_no_reff = t_mobile_banking.mb_no_reff', 'left')
            ->where('mb_tgl_transaksi', $date)
            ->where('(t_core_banking.cb_no_reff IS NULL)')
            ->where('(cb_ghamnt > 0 OR cb_ghamnt IS NULL)')
            ->groupBy('mb_no_reff')
            ->get()
            ->getResultArray();

        // wirh check date
        // $data2 =  $this->db->table('t_mobile_banking')
        //     ->select('mb_no_reff, DATE(mb_tgl_eksekusi) as mb_tgl_eksekusi, cb_no_reff, DATE(cb_ghdtpo) as cb_ghdtpo, mb_status, cb_ghamnt, mb_harga_pokok, cb_ghglco, cb_ghdesc, cb_ghdept, cb_ghuser, mb_biaya_admin')
        //     ->join('t_core_banking', 't_core_banking.cb_no_reff = t_mobile_banking.mb_no_reff', 'left')
        //     ->where('mb_tgl_transaksi', $date)
        //     ->where('(DATE(t_core_banking.cb_ghdtpo) != DATE(mb_tgl_eksekusi) OR t_core_banking.cb_no_reff IS NULL)')
        //     ->where('(cb_ghamnt > 0 OR cb_ghamnt IS NULL)')
        //     ->groupBy('mb_no_reff')
        //     ->get()
        //     ->getResultArray();


        return $data;
    }

    public function getDataNotFoundInMB($date)
    {

        $data = $this->db->table('t_core_banking')
            ->select('mb_no_reff, DATE(mb_tgl_eksekusi) as mb_tgl_eksekusi, cb_no_reff, DATE(cb_ghdtpo) as cb_ghdtpo, mb_status, cb_ghamnt, mb_harga_pokok, cb_ghglco, cb_ghdesc, cb_ghdept, cb_ghuser, mb_biaya_admin')
            ->join('t_mobile_banking', 't_mobile_banking.mb_no_reff = t_core_banking.cb_no_reff', 'left')
            ->where('cb_ghamnt >=', 0)
            ->where('cb_tgl_transaksi', $date)
            ->where('t_mobile_banking.mb_no_reff IS NULL')
            ->where("SUBSTRING(cb_no_reff, -1) != 'F'")
            ->groupBy('cb_no_reff')
            ->get()->getResultArray();


        $result = [];

        foreach ($data as $item) {
            $cb_no_reff = $item['cb_no_reff'];

            $fee = $this->db->table('t_core_banking')
                ->select('cb_no_reff, cb_ghamnt')
                ->where('cb_no_reff', $cb_no_reff . 'F')
                ->where('cb_ghamnt >=', 0)
                ->get()
                ->getResultArray();

            $item['fee'] = $fee;
            $result[] = $item;
        }



        // with check date
        // $data2 = $this->db->table('t_core_banking')
        // ->select('mb_no_reff, DATE(mb_tgl_eksekusi) as mb_tgl_eksekusi, cb_no_reff, DATE(cb_ghdtpo) as cb_ghdtpo, mb_status, cb_ghamnt, mb_harga_pokok, cb_ghglco, cb_ghdesc, cb_ghdept, cb_ghuser, mb_biaya_admin')
        // ->join('t_mobile_banking', 't_mobile_banking.mb_no_reff = t_core_banking.cb_no_reff', 'left')
        // ->where('cb_ghamnt >=', 0)
        // ->where('cb_tgl_transaksi', $date)
        // ->where('(DATE(t_core_banking.cb_ghdtpo) != DATE(mb_tgl_eksekusi)) OR t_mobile_banking.mb_no_reff IS NULL')
        // ->where("SUBSTRING(cb_no_reff, -1) != 'F'")
        // ->groupBy('cb_no_reff')
        // ->get()->getResultArray();

        return $result;
    }
}
