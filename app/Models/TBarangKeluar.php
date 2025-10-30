<?php

namespace App\Models;

use CodeIgniter\Model;

class TBarangKeluar extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 't_barang_keluar';
    protected $primaryKey       = 'tbk_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['tbk_id', 'tb_id', 'tbi_id', 'tbk_date', 'tbk_selesai', 'tbk_jumlahkeluar', 'tbk_keperluan', 'tbk_user',
    'tbk_username', 'tbk_progress', 'tbk_status', 'tbk_useride', 'tbk_userupde', 'tbk_created_at', 'tbk_updated_at'];

    public function list_process()
    {
        return $this->db->table('t_barang_keluar')
            ->join('t_users', 't_users.tu_id = t_barang_keluar.tbk_useride')
            ->join('t_users as t_users2', 't_users2.tu_id = t_barang_keluar.tbk_userupde', 'left')
            ->join('m_barang', 'm_barang.tb_id = t_barang_keluar.tb_id')
            ->join('p_common', 'p_common.pc_fieldcd = m_barang.tb_category')
            ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
            ->where('tb_deleted_at', null)
            ->select('tbk_id, m_barang.tb_id as tb_masuk, tb_name, tb_jenis, tbk_date, tbk_username, tbk_jumlahkeluar, tbk_user, tbk_keperluan, tbk_progress, tbk_status, tbk_created_at, tbk_updated_at, t_users.tu_nama, t_users2.tu_nama AS td_user_update, p_common.pc_descrip as pc_category, pCommon.pc_descrip as pc_jenis')
            ->orderBy('tbk_id', 'DESC')
            ->whereIn('tbk_progress', [0])
            ->get()
            ->getResultArray();
    }

    public function list_laporan()
    {
        return $this->db->table('t_barang_keluar')
            ->join('t_users', 't_users.tu_id = t_barang_keluar.tbk_useride')
            ->join('t_users as t_users2', 't_users2.tu_id = t_barang_keluar.tbk_userupde', 'left')
            ->join('m_barang', 'm_barang.tb_id = t_barang_keluar.tb_id')
            ->where('tb_deleted_at', null)
            ->select('tbk_id, m_barang.tb_id as tb_masuk, tb_jenis, tb_name, tbk_date, tbk_username, tb_category, tbk_jumlahkeluar, tbk_keperluan, tbk_progress, tbk_status, tbk_created_at, tbk_updated_at, t_users.tu_nama AS tbk_user, t_users2.tu_nama AS td_user_update')
            ->orderBy('tbk_id', 'DESC')
            ->whereIn('tbk_progress', [1,2])
            ->get()
            ->getResultArray();
    }

    public function findBarangKeluar($id)
    {
        return $this->db->table('t_barang_keluar')
            ->join('t_users', 't_users.tu_id = t_barang_keluar.tbk_user', 'left')
            ->join('t_users as t_users2', 't_users2.tu_id = t_barang_keluar.tbk_useride', 'left')            
            ->join('m_barang', 'm_barang.tb_id = t_barang_keluar.tb_id', 'left')
            ->where('tbk_id', $id)
            ->select('tbk_id, m_barang.tb_id, t_barang_keluar.tbi_id, m_barang.tb_name, tbk_date, tbk_username, tbk_jumlahkeluar, tbk_keperluan, tbk_progress, tbk_user, tbk_status, tbk_created_at, tbk_updated_at, t_users.tu_nama, t_users2.tu_nama AS tbk_userentry, tbk_selesai, tb_jenis')
            ->get()
            ->getRowArray();
    }

    public function riwayatRuangan($startDate, $endDate, $barang, $status)
    {
        $query = $this->db->table('t_barang_keluar')
        ->join('t_users', 't_users.tu_id = t_barang_keluar.tbk_useride')
            ->join('t_users as t_users2', 't_users2.tu_id = t_barang_keluar.tbk_userupde', 'left')
            ->join('m_barang', 'm_barang.tb_id = t_barang_keluar.tb_id')
            ->where('tb_deleted_at', null)
            ->orderBy('tbk_id', 'DESC')
            ->whereIn('tbk_progress', [1,2])
            ->select('tbk_id, m_barang.tb_id as tb_masuk, tb_jenis, tb_name, tbk_date, tbk_username, tb_category, tbk_jumlahkeluar, tbk_keperluan, tbk_progress, tbk_status, tbk_created_at, tbk_updated_at, t_users.tu_nama AS tbk_user, t_users2.tu_nama AS td_user_update');            

        if (!empty($startDate)) {
            $query->where('tbk_date >=', $startDate);
        }

        if (!empty($endDate)) {
            $query->where('tbk_date <=', $endDate);
        }    

        if (!empty($barang) && $barang != '0') {
            $query->where('t_barang_keluar.tb_id', $barang);
        }

        if (!empty($status)) {
            if ($status === 'Semua') {
                $query = $query->whereIn('tbk_status', ['Disetujui', 'Dibatalkan', 'Reject']);
            } else {
                $query->where('tbk_status', $status);
            }
        }

        $query->orderBy('t_barang_keluar.tbk_updated_at', 'DESC');
        return $query->get()->getResultArray();
    }

}
