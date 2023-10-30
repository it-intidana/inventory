<?php

namespace App\Models;

use CodeIgniter\Model;

class HTransactionModel extends Model
{
    protected $table      = 'h_t_transaction';
    protected $primaryKey = 'htr_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'htr_no_rekening', 'htr_user_id', 'htr_tujuan', 'htr_nama_pelanggan',
        'htr_harga_pokok', 'htr_biaya_admin', 'htr_jumlah', 'htr_no_reff', 'htr_tgl_eksekusi', 'htr_tgl_transaksi',
        'htr_status', 'ttr_useride', 'ttr_update_dte','htr_update_dte'
    ];
}
