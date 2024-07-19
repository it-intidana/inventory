<?php

namespace App\Models;

use CodeIgniter\Model;

class TBarangMasuk extends Model
{
    protected $DBGroup = 'default';
    protected $table = 't_barang_masuk';
    protected $primaryKey = 'tbm_id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['tbm_id', 'tb_id', 'tbm_date', 'tbm_jumlahmasuk', 'tbm_keterangan', 'tbm_merek', 'tbm_satuan', 'tbm_jumlahharga', 'tbm_noorder', 'tbm_progress', 'tbm_status',
    'tbm_kantor', 'tbm_vendor', 'tbm_useride', 'tbm_userupde', 'tbm_created_at', 'tbm_updated_at'];

    public function list_process()
    {
        return $this->db->table('t_barang_masuk')
            ->join('t_users', 't_users.tu_id = t_barang_masuk.tbm_useride')
            ->join('t_users as t_users2', 't_users2.tu_id = t_barang_masuk.tbm_userupde', 'left')
            ->join('m_barang', 'm_barang.tb_id = t_barang_masuk.tb_id')
            ->where('tb_deleted_at', null)
            ->select('tbm_id, m_barang.tb_id as tb_masuk, m_barang.tb_jenis, tb_name, tbm_vendor, tbm_date, tbm_kantor, tbm_jumlahmasuk, tbm_jumlahharga, tbm_satuan, tbm_keterangan, tbm_progress, tbm_status, tbm_created_at, tbm_updated_at, t_users.tu_nama AS tbm_user, t_users2.tu_nama AS td_user_update')
            ->orderBy('tbm_id', 'DESC')
            ->whereIn('tbm_progress', [0])
            ->get()
            ->getResultArray();
    }    

    public function list_laporan()
    {
        return $this->db->table('t_barang_masuk')
            ->join('t_users', 't_users.tu_id = t_barang_masuk.tbm_useride')
            ->join('t_users as t_users2', 't_users2.tu_id = t_barang_masuk.tbm_userupde', 'left')
            ->join('m_barang', 'm_barang.tb_id = t_barang_masuk.tb_id')
            ->where('tb_deleted_at', null)
            ->select('tbm_id, m_barang.tb_id as tb_masuk, m_barang.tb_jenis, tb_name, tbm_vendor, tbm_date, tbm_noorder, tbm_kantor, tbm_jumlahmasuk, tbm_jumlahharga, tbm_satuan, tbm_keterangan, tbm_progress, tbm_status, tbm_created_at, tbm_updated_at, t_users.tu_nama AS tbm_user, t_users2.tu_nama AS td_user_update')
            ->orderBy('tbm_id', 'DESC')
            ->whereIn('tbm_progress', [2])
            ->get()
            ->getResultArray();
    }

    public function findBarangMasuk($id)
    {
        return $this->db->table('t_barang_masuk')
            ->join('t_users', 't_users.tu_id = t_barang_masuk.tbm_useride')            
            ->join('m_barang', 'm_barang.tb_id = t_barang_masuk.tb_id')
            ->where('tbm_id', $id)                        
            ->select('tbm_id, m_barang.tb_id, m_barang.tb_name, tbm_vendor, tbm_noorder, tbm_merek, tbm_date, tbm_kantor, tbm_jumlahmasuk, tbm_satuan, tbm_jumlahharga, tbm_keterangan, tbm_progress, tbm_status, tbm_created_at, tbm_updated_at, t_users.tu_nama AS tbm_user, tb_jenis')
            ->get()
            ->getRowArray();
    }    

    public function riwayatRuangan($startDate, $endDate, $barang, $category, $status)
    {
        $query = $this->db->table('t_barang_masuk')
        ->join('m_barang', 'm_barang.tb_id = t_barang_masuk.tb_id')
        ->join('t_users', 't_users.tu_id = t_barang_masuk.tbm_useride')
        ->join('t_users as t_users2', 't_users2.tu_id = t_barang_masuk.tbm_userupde', 'left')
        ->select('tbm_id, m_barang.tb_id as tb_masuk, tb_name, tbm_vendor, tbm_date, tbm_kantor, tb_category, tbm_jumlahmasuk, tbm_keterangan, tbm_progress, tbm_status, tbm_created_at, tbm_updated_at, t_users.tu_nama AS tbm_user, t_users2.tu_nama AS td_user_update');              

        if (!empty($startDate)) {
            $query->where('tbm_date >=', $startDate);
        }

        if (!empty($endDate)) {
            $query->where('tbm_date <=', $endDate);
        }

        if (!empty($status)) {
            if ($status === 'Semua') {
                $query = $query->whereIn('tbm_status', ['Disetujui', 'Reject']);
            } else {
                $query->where('tbm_status', $status);
            }
        }

        if (!empty($category) && $category != '0') {
            $query->where('m_barang.tb_category', $category);
        }

        if (!empty($barang) && $barang != '0') {
            $query->where('m_barang.tb_name', $barang);
        }

        $query->orderBy('t_barang_masuk.tbm_updated_at', 'DESC');
        return $query->get()->getResultArray();
    }

    public function getBarangMasuk()
    {
        return $this->db->table('t_barang_masuk')            
            ->join('m_barang', 'm_barang.tb_id = t_barang_masuk.tb_id')
            ->select('tbm_id, m_barang.tb_id as tb_masuk, m_barang.tb_jenis, tb_name, tbm_vendor, tbm_merek, tbm_date, tbm_kantor, tbm_jumlahmasuk, tbm_jumlahharga, tbm_satuan, tbm_keterangan, tbm_progress, tbm_status, tbm_created_at, tbm_updated_at')
            ->where('tbm_progress', 2)                             
            ->get()
            ->getResultArray();
    }
}
