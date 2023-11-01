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

    public function getDataSame($date)
    {
        $t_cb = $this->db->table('t_core_banking')
            ->where('cb_tgl_transaksi', $date)
            ->where('cb_ghamnt >=', 0)
            ->get()
            ->getResultArray();

        $t_mb = $this->db->table('t_mobile_banking')
            ->where('mb_tgl_transaksi', $date)
            ->get()
            ->getResultArray();

        $same = [];

        foreach ($t_cb as $rowA) {
            $cb_no_reff = $rowA['cb_no_reff'];
            $cb_date = $rowA['cb_ghdtpo'];
            $cb_fee = $rowA['cb_ghamnt'];
            foreach ($t_mb as $rowB) {
                $mb_no_reff = $rowB['mb_no_reff'];
                $mb_date = date('Y-m-d', strtotime($rowB['mb_tgl_eksekusi']));
                $mb_fee = $rowB['mb_biaya_admin'];

                if ($cb_no_reff === $mb_no_reff  && $cb_date === $mb_date) {

                    $same[] = [
                        'cb_no_reff' => $rowA['cb_no_reff'],
                        'mb_no_reff' => $rowB['mb_no_reff'],
                        'cb_ghamnt' => $rowA['cb_ghamnt'],
                        'mb_harga_pokok' => $rowB['mb_harga_pokok'],
                        'cb_ghglco' => $rowA['cb_ghglco'],
                        'cb_ghdtpo' => $rowA['cb_ghdtpo'],
                        'cb_ghdesc' => $rowA['cb_ghdesc'],
                        'cb_ghdept' => $rowA['cb_ghdept'],
                        'cb_ghuser' => $rowA['cb_ghuser'],
                        'mb_date' => $mb_date,
                        'result' => 'Sesuai',
                    ];
                    break;
                }
            }
        }

        return $same;
    }

    public function getDataSame2($date)
    {
        $t_cb = $this->db->table('t_core_banking')
            ->where('cb_tgl_transaksi', $date)
            ->where('cb_ghamnt >=', 0)
            ->get()
            ->getResultArray();

        $t_mb = $this->db->table('t_mobile_banking')
            ->where('mb_tgl_transaksi', $date)
            ->get()
            ->getResultArray();

        $same = [];

        // Create a dictionary to store CB transactions for easy lookup
        $cbTransactions = [];
        foreach ($t_cb as $rowA) {
            $cb_no_reff = $rowA['cb_no_reff'];
            $cb_fee = $rowA['cb_ghamnt'];
            $cbTransactions[$cb_no_reff] = [
                'cb_no_reff' => $cb_no_reff,
                'cb_fee' => $cb_fee,
                'cb_date' => $rowA['cb_ghdtpo'],
            ];
        }

        foreach ($t_mb as $rowB) {
            $mb_no_reff = $rowB['mb_no_reff'];
            $mb_fee = $rowB['mb_biaya_admin'];
            $mb_date = date('Y-m-d', strtotime($rowB['mb_tgl_eksekusi']));

            // Check if there's a corresponding CB transaction
            if (array_key_exists($mb_no_reff, $cbTransactions) || array_key_exists($mb_no_reff . 'F', $cbTransactions)) {
                $nominal = null;
                if (array_key_exists($mb_no_reff . 'F', $cbTransactions)) {
                    $nominal = [
                        'cb_no_reff' => $cbTransactions[$mb_no_reff . 'F']['cb_no_reff'],
                        'fee' => $cbTransactions[$mb_no_reff . 'F']['cb_fee'],
                    ];
                }

                $same[] = [
                    'mb_no_reff' => $mb_no_reff,
                    'tgl_eksekusi' => $mb_date,
                    'nominal' => $nominal,
                    'result' => 'Sesuai',
                ];
            }
        }

        return $same;
    }

    public function getDataSame3($date)
    {
        $t_cb = $this->db->table('t_core_banking')
            ->where('cb_tgl_transaksi', $date)
            ->where('cb_ghamnt >=', 0)
            ->get()
            ->getResultArray();

        $t_mb = $this->db->table('t_mobile_banking')
            ->where('mb_tgl_transaksi', $date)
            ->get()
            ->getResultArray();

        $same = [];

        // Create a dictionary to store CB transactions for easy lookup
        $cbTransactions = [];
        foreach ($t_cb as $rowA) {
            $cb_no_reff = $rowA['cb_no_reff'];
            $cb_fee = $rowA['cb_ghamnt'];
            $cbTransactions[$cb_no_reff] = [
                'cb_no_reff' => $cb_no_reff,
                'cb_fee' => $cb_fee,
                'cb_date' => $rowA['cb_ghdtpo'],
            ];
        }

        foreach ($t_mb as $rowB) {
            $mb_no_reff = $rowB['mb_no_reff'];
            $mb_fee = $rowB['mb_biaya_admin'];
            $mb_date = date('Y-m-d', strtotime($rowB['mb_tgl_eksekusi']));

            // Check if there's a corresponding CB transaction
            if (array_key_exists($mb_no_reff, $cbTransactions) || array_key_exists($mb_no_reff . 'F', $cbTransactions)) {
                $nominal = null;
                if (array_key_exists($mb_no_reff . 'F', $cbTransactions)) {
                    $nominal = [
                        'cb_no_reff' => $mb_no_reff . 'F',
                        'fee' => $cbTransactions[$mb_no_reff . 'F']['cb_fee'],
                    ];
                }

                $same[] = [
                    'cb_no_reff' => $cb_no_reff,
                    'mb_no_reff' => $mb_no_reff,
                    'tgl_eksekusi' => $mb_date,
                    'nominal' => $nominal,
                    'result' => 'Sesuai',
                ];
            }
        }

        return $same;
    }

    public function getDataSame4($date)
    {
        $t_cb = $this->db->table('t_core_banking')
            ->where('cb_tgl_transaksi', $date)
            ->where('cb_ghamnt >=', 0)
            ->get()
            ->getResultArray();

        $t_mb = $this->db->table('t_mobile_banking')
            ->where('mb_tgl_transaksi', $date)
            ->get()
            ->getResultArray();

        $same = [];

        // Create a dictionary to store CB transactions for easy lookup
        $cbTransactions = [];
        foreach ($t_cb as $rowA) {
            $cb_no_reff = $rowA['cb_no_reff'];
            $cb_fee = $rowA['cb_ghamnt'];
            $cbTransactions[$cb_no_reff] = [
                'cb_no_reff' => $cb_no_reff,
                'cb_fee' => $cb_fee,
                'cb_date' => $rowA['cb_ghdtpo'],
            ];
        }

        foreach ($t_mb as $rowB) {
            $mb_no_reff = $rowB['mb_no_reff'];
            $mb_fee = $rowB['mb_biaya_admin'];
            $mb_date = date('Y-m-d', strtotime($rowB['mb_tgl_eksekusi']));

            // Check if there's a corresponding CB transaction or CB transaction with flag 'F'
            if (array_key_exists($mb_no_reff, $cbTransactions) || array_key_exists($mb_no_reff . 'F', $cbTransactions)) {
                $nominal = null;

                if (array_key_exists($mb_no_reff . 'F', $cbTransactions)) {
                    $nominal = [
                        'cb_no_reff' => $mb_no_reff . 'F',
                        'fee' => $cbTransactions[$mb_no_reff . 'F']['cb_fee'],
                    ];
                } elseif (array_key_exists($mb_no_reff . 'F', $cbTransactions)) {
                    $nominal = [
                        'cb_no_reff' => $mb_no_reff,
                        'fee' => $cbTransactions[$mb_no_reff]['cb_fee'],
                    ];
                }

                $same[] = [
                    'cb_no_reff' => $cb_no_reff,
                    'mb_no_reff' => $mb_no_reff,
                    'tgl_eksekusi' => $mb_date,
                    'nominal' => $nominal,
                    'result' => 'Sesuai',
                ];
            }
        }

        return $same;
    }

    public function getDataSame5($date)
    {
        // Get core banking transactions for the specified date with a positive amount
        $cbTransactions = $this->db->table('t_core_banking')
            ->select('cb_no_reff, cb_ghamnt, cb_ghdtpo')
            ->where('cb_tgl_transaksi', $date)
            ->where('cb_ghamnt >=', 0)
            ->get()
            ->getResultArray();

        // Get mobile banking transactions for the specified date
        $mbTransactions = $this->db->table('t_mobile_banking')
            ->select('mb_no_reff, mb_biaya_admin, mb_tgl_eksekusi')
            ->where('mb_tgl_transaksi', $date)
            ->get()
            ->getResultArray();

        $same = [];

        foreach ($mbTransactions as $mbTransaction) {
            $mb_no_reff = $mbTransaction['mb_no_reff'];
            $mb_fee = $mbTransaction['mb_biaya_admin'];
            $mb_date = date('Y-m-d', strtotime($mbTransaction['mb_tgl_eksekusi']));

            // Check if there's a corresponding CB transaction or CB transaction with flag 'F'
            $matchingCBTransaction = $cbTransactions[$mb_no_reff] ?? null;
            $matchingCBTransactionF = $cbTransactions[$mb_no_reff . 'F'] ?? null;

            if ($matchingCBTransaction || $matchingCBTransactionF) {
                $nominal = null;

                if ($matchingCBTransactionF) {
                    $nominal = [
                        'cb_no_reff' => $mb_no_reff . 'F',
                        'fee' => $matchingCBTransactionF['cb_ghamnt'],
                    ];
                } elseif ($matchingCBTransaction) {
                    $nominal = [
                        'cb_no_reff' => $mb_no_reff,
                        'fee' => $matchingCBTransaction['cb_ghamnt'],
                    ];
                }

                $result = ($mb_date == $date && $mb_no_reff == $matchingCBTransaction['cb_no_reff'] && $mb_fee == $matchingCBTransaction['cb_ghamnt']) ? 'Sesuai' : 'Tidak Sesuai';

                $same[] = [
                    'cb_no_reff' => $matchingCBTransaction['cb_no_reff'],
                    'mb_no_reff' => $mb_no_reff,
                    'tgl_eksekusi' => $mb_date,
                    'nominal' => $nominal,
                    'result' => $result,
                ];
            }
        }

        return $same;
    }

    public function getDataSame6($date)
    {
        $t_cb = $this->db->table('t_core_banking')
            ->where('cb_tgl_transaksi', $date)
            ->where('cb_ghamnt >=', 0)
            ->get()
            ->getResultArray();

        $t_mb = $this->db->table('t_mobile_banking')
            ->where('mb_tgl_transaksi', $date)
            ->get()
            ->getResultArray();

        $same = [];

        // Create a dictionary to store CB transactions for easy lookup
        $cbTransactions = [];
        foreach ($t_cb as $rowA) {
            $cb_no_reff = $rowA['cb_no_reff'];
            $cb_fee = $rowA['cb_ghamnt'];
            $cb_date = $rowA['cb_ghdtpo'];
            $cbTransactions[$cb_no_reff] = [
                'cb_no_reff' => $cb_no_reff,
                'cb_fee' => $cb_fee,
                'cb_date' => $rowA['cb_ghdtpo'],
            ];
        }

        foreach ($t_mb as $rowB) {
            $mb_no_reff = $rowB['mb_no_reff'];
            $mb_fee = $rowB['mb_biaya_admin'];
            $mb_date = date('Y-m-d', strtotime($rowB['mb_tgl_eksekusi']));

            $nominal = null;

            if (array_key_exists($mb_no_reff, $cbTransactions) || array_key_exists($mb_no_reff . 'F', $cbTransactions)) {
                // Check if there's a corresponding CB transaction or CB transaction with flag 'F'
                if (array_key_exists($mb_no_reff . 'F', $cbTransactions)) {
                    $nominal = [
                        'cb_no_reff' => $cbTransactions[$mb_no_reff . 'F']['cb_no_reff'],
                        'fee' => $cbTransactions[$mb_no_reff . 'F']['cb_fee'],
                    ];
                } elseif (array_key_exists($mb_no_reff, $cbTransactions)) {
                    $nominal = [
                        'cb_no_reff' => $mb_no_reff,
                        'fee' => $cbTransactions[$mb_no_reff]['cb_fee'],
                    ];
                }

                // Include a check for cb_no_reff == mb_no_reff and cb_date == mb_date
                if ($cb_no_reff === $mb_no_reff && $cb_date === $mb_date) {
                    $same[] = [
                        'mb_no_reff' => $mb_no_reff,
                        'tgl_eksekusi' => $mb_date,
                        'nominal' => $nominal,
                        'result' => 'Sesuai',
                    ];
                }
            }
        }

        return $same;
    }




    public function getDataNotFoundInCB($date)
    {
        return $this->db->table('t_mobile_banking')
            ->select('mb_no_reff, mb_tgl_transaksi, mb_no_rekening, mb_user_id, mb_tujuan, mb_nama_pelanggan, mb_harga_pokok, mb_biaya_admin, mb_jumlah, mb_tgl_eksekusi, mb_status')
            ->join('t_core_banking', 't_core_banking.cb_no_reff = t_mobile_banking.mb_no_reff', 'left')
            ->where('mb_tgl_transaksi', $date)
            ->where('t_core_banking.cb_no_reff', null)
            ->get()->getResultArray();
    }

    public function getDataNotFoundInMB($date)
    {
        return $this->db->table('t_core_banking')
            ->select('cb_no_reff, cb_ghamnt, cb_ghglco, cb_ghdtpo, cb_ghdesc, cb_ghdept, cb_ghuser, cb_ghcyco')
            ->join('t_mobile_banking', 't_mobile_banking.mb_no_reff = t_core_banking.cb_no_reff', 'left')
            ->where('cb_tgl_transaksi', $date)
            ->where('t_mobile_banking.mb_no_reff', null)
            ->where("SUBSTRING(cb_no_reff, -1) != 'F'")
            ->get()->getResultArray();
    }
}
