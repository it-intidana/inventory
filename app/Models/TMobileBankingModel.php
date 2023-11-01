<?php

namespace App\Models;

use CodeIgniter\Model;

class TMobileBankingModel extends Model
{
    protected $table      = 't_mobile_banking';
    protected $primaryKey = 'tmb_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'mb_no_rekening', 'mb_user_id', 'mb_tujuan', 'mb_nama_pelanggan', 'mb_harga_pokok', 'mb_biaya_admin', 'mb_jumlah', 'mb_no_reff', 'mb_tgl_eksekusi', 'mb_tgl_transaksi', 'mb_status', 'mb_useride', 'mb_update_dte'
    ];

    public function getDate($date)
    {
        return $this->db->table('t_mobile_banking')
            ->select('mb_tgl_transaksi')
            ->where('mb_tgl_transaksi', $date)
            ->get()
            ->getRowArray();
    }
}
