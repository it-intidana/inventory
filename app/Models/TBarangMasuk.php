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
    protected $allowedFields = [
        'tbm_id',
        'tb_id',
        'tbm_date',
        'tbm_jumlahmasuk',
        'tbm_keterangan',
        'tbm_merek',
        'tbm_satuan',
        'tbm_jumlahharga',
        'tbm_noorder',
        'tbm_progress',
        'tbm_status',
        'tbm_kantor',
        'tbm_vendor',
        'tbm_useride',
        'tbm_userupde',
        'tbm_created_at',
        'tbm_updated_at'
    ];

    public function list_process($progress)
    {
        return $this->db->table('t_barang_masuk')
            ->join('t_users', 't_users.tu_id = t_barang_masuk.tbm_useride')
            ->join('t_users as t_users2', 't_users2.tu_id = t_barang_masuk.tbm_userupde', 'left')
            ->join('m_barang', 'm_barang.tb_id = t_barang_masuk.tb_id')
            ->join('t_barang_inventaris', 't_barang_inventaris.tbi_tbm_id = t_barang_masuk.tbm_id', 'left')
            ->join('p_common', 'p_common.pc_fieldcd = t_barang_masuk.tbm_vendor')
            ->join('p_common as pCommon', 'pCommon.pc_fieldcd = t_barang_masuk.tbm_merek')
            ->where('tb_deleted_at', null)
            ->select('t_barang_inventaris.*, tbm_id, m_barang.tb_id as tb_masuk, m_barang.tb_jenis, tb_name, tbm_vendor, tbm_merek, tbm_date, tbm_kantor, tbm_jumlahmasuk, tbm_jumlahharga, tbm_satuan, tbm_keterangan, tbm_progress, tbm_status, tbm_created_at, tbm_updated_at, t_users.tu_nama AS tbm_user, t_users2.tu_nama AS td_user_update, tbm_noorder, p_common.pc_descrip as pc_vendor, pCommon.pc_descrip as pc_merek')
            ->orderBy('tbi_noinv', 'asc')
            ->groupStart()
            ->where('tbm_progress', $progress)
            ->groupEnd()
            ->get()
            ->getResultArray();
    }

    public function listLaporan()
    {
        return $this->db->table('t_barang_masuk')
            ->join('t_users', 't_users.tu_id = t_barang_masuk.tbm_useride')
            ->join('t_users as t_users2', 't_users2.tu_id = t_barang_masuk.tbm_userupde', 'left')
            ->join('m_barang', 'm_barang.tb_id = t_barang_masuk.tb_id')
            ->join('p_common', 'p_common.pc_fieldcd = t_barang_masuk.tbm_vendor')
            ->where('tb_deleted_at', null)
            ->select('tbm_id, m_barang.tb_id as tb_masuk, m_barang.tb_jenis, tb_name, tbm_vendor, tbm_date, tbm_kantor, tbm_jumlahmasuk, tbm_jumlahharga, tbm_satuan, tbm_keterangan, tbm_progress, tbm_status, tbm_created_at, tbm_updated_at, t_users.tu_nama AS tbm_user, t_users2.tu_nama AS td_user_update, tbm_noorder, pc_descrip')
            ->orderBy('tbm_updated_at', 'DESC')
            ->where('tbm_progress', 1)
            ->orWhere('tbm_progress', 3)
            ->get()
            ->getResultArray();
    }

    public function findBarangMasuk($id)
    {
        return $this->db->table('t_barang_masuk')
            ->join('t_users', 't_users.tu_id = t_barang_masuk.tbm_useride')
            ->join('m_barang', 'm_barang.tb_id = t_barang_masuk.tb_id')
            ->join('p_branch', 'p_branch.pb_shrtnm = t_barang_masuk.tbm_kantor')
            ->join('p_common', 'p_common.pc_fieldcd = t_barang_masuk.tbm_merek')
            ->join('p_common as pCommon', 'pCommon.pc_fieldcd = t_barang_masuk.tbm_vendor')
            ->where('tbm_id', $id)
            ->select('tbm_id, m_barang.tb_id, m_barang.tb_name, tbm_vendor, p_branch.*, tbm_noorder, tbm_merek, tbm_date, tbm_kantor, tbm_jumlahmasuk, tbm_satuan, tbm_jumlahharga, tbm_keterangan, tbm_progress, tbm_status, tbm_created_at, tbm_updated_at, t_users.tu_nama AS tbm_user, tb_jenis, p_common.pc_descrip as pc_merek, pCommon.pc_descrip as pc_vendor')
            ->get()
            ->getRowArray();
    }

    public function riwayatRuangan($startDate, $endDate, $barang, $vendor)
    {
        $query = $this->db->table('t_barang_masuk')
            ->join('t_users', 't_users.tu_id = t_barang_masuk.tbm_useride')
            ->join('t_users as t_users2', 't_users2.tu_id = t_barang_masuk.tbm_userupde', 'left')
            ->join('m_barang', 'm_barang.tb_id = t_barang_masuk.tb_id')
            ->join('p_common', 'p_common.pc_fieldcd = t_barang_masuk.tbm_vendor')
            ->where('tb_deleted_at', null)
            ->where('tbm_progress', 3)
            ->orderBy('tbm_id', 'DESC')
            ->select('tbm_id, m_barang.tb_id as tb_masuk, m_barang.tb_jenis, tb_name, tbm_vendor, tbm_date, tbm_kantor, tbm_jumlahmasuk, tbm_jumlahharga, tbm_satuan, tbm_keterangan, tbm_progress, tbm_status, tbm_created_at, tbm_updated_at, t_users.tu_nama AS tbm_user, t_users2.tu_nama AS td_user_update, tbm_noorder, pc_descrip');

        if (!empty($startDate)) {
            $query->where('tbm_date >=', $startDate);
        }

        if (!empty($endDate)) {
            $query->where('tbm_date <=', $endDate);
        }

        if (!empty($vendor) && $vendor != '0') {
            $query->where('t_barang_masuk.tbm_vendor', $vendor);
        }

        if (!empty($barang) && $barang != '0') {
            $query->where('t_barang_masuk.tb_id', $barang);
        }

        $query->orderBy('t_barang_masuk.tbm_updated_at', 'DESC');
        return $query->get()->getResultArray();
    }

    public function cariInventaris($startDate, $endDate, $barang, $vendor, $merek)
    {
        $query = $this->db->table('t_barang_masuk')
            ->join('t_users', 't_users.tu_id = t_barang_masuk.tbm_useride')
            ->join('t_users as t_users2', 't_users2.tu_id = t_barang_masuk.tbm_userupde', 'left')
            ->join('m_barang', 'm_barang.tb_id = t_barang_masuk.tb_id')
            ->join('t_barang_inventaris', 't_barang_inventaris.tbi_tbm_id = t_barang_masuk.tbm_id', 'left')
            ->join('p_common', 'p_common.pc_fieldcd = t_barang_masuk.tbm_merek')
            ->join('p_common as pCommon', 'pCommon.pc_fieldcd = t_barang_masuk.tbm_vendor')
            ->where('tb_deleted_at', null)
            ->select('t_barang_inventaris.*, tbm_id, m_barang.tb_id as tb_masuk, m_barang.tb_jenis, tb_name, tbm_vendor, tbm_merek, tbm_date, tbm_kantor, tbm_jumlahmasuk, tbm_jumlahharga, tbm_satuan, tbm_keterangan, tbm_progress, tbm_status, tbm_created_at, tbm_updated_at, t_users.tu_nama AS tbm_user, t_users2.tu_nama AS td_user_update, tbm_noorder, p_common.pc_descrip as pc_merek, pCommon.pc_descrip as pc_vendor')
            ->groupStart()
            ->where('tbm_progress', 2)
            ->orWhere('tbi_progress', 2)
            ->orWhere('tbi_progress', 3)
            ->orWhere('tbi_progress', 4)
            ->groupEnd();

        if (!empty($startDate)) {
            $query->where('YEAR(tbm_date) >=', $startDate);
        }

        if (!empty($endDate)) {
            $query->where('YEAR(tbm_date) <=', $endDate);
        }

        if (!empty($merek) && $merek != '0') {
            $query->where('t_barang_masuk.tbm_merek', $merek);
        }

        if (!empty($vendor) && $vendor != '0') {
            $query->where('t_barang_masuk.tbm_vendor', $vendor);
        }

        if (!empty($barang) && $barang != '0') {
            $query->where('t_barang_masuk.tb_id', $barang);
        }

        $query->orderBy('t_barang_inventaris.tbi_noinv', 'asc');
        return $query->get()->getResultArray();
    }

    public function nomorInventaris()
    {
        return $this->db->table('t_barang_masuk')
            ->join('t_users', 't_users.tu_id = t_barang_masuk.tbm_useride')
            ->join('t_users as t_users2', 't_users2.tu_id = t_barang_masuk.tbm_userupde', 'left')
            ->join('m_barang', 'm_barang.tb_id = t_barang_masuk.tb_id')
            ->join('t_barang_inventaris', 't_barang_inventaris.tbi_tbm_id = t_barang_masuk.tbm_id', 'left')
            ->join('t_barang_keluar', 't_barang_keluar.tbk_id = t_barang_inventaris.tbi_tbk_id', 'left')
            ->join('t_users as t_users3', 't_users3.tu_id = t_barang_inventaris.tbi_user_at', 'left')
            ->join('p_common', 'p_common.pc_fieldcd = t_barang_masuk.tbm_merek')
            ->join('p_common as pCommon', 'pCommon.pc_fieldcd = t_barang_masuk.tbm_vendor')
            ->where('tb_deleted_at', null)
            ->select('t_barang_inventaris.*, t_barang_keluar.*, t_barang_inventaris.tbi_id, tbm_id, m_barang.tb_id as tb_masuk, m_barang.tb_jenis, tb_name, tbm_vendor, tbm_merek, tbm_date, tbm_kantor, tbm_jumlahmasuk, tbm_jumlahharga, tbm_satuan, tbm_keterangan, tbm_progress, tbm_status, tbm_created_at, tbm_updated_at, t_users.tu_nama AS tbm_user, t_users2.tu_nama AS td_user_update, t_users3.tu_nama AS tbi_user, tbm_noorder, p_common.pc_descrip as pc_merek, pCommon.pc_descrip as pc_vendor')
            ->orderBy('tbi_noinv', 'asc')
            ->groupStart()
            ->where('tbm_progress', 2)
            ->orWhere('tbi_progress', 2)
            ->orWhere('tbi_progress', 3)
            ->orWhere('tbi_progress', 4)
            ->groupEnd()
            ->get()
            ->getResultArray();
    }

    public function getBarangMasuk()
    {
        return $this->db->table('t_barang_masuk')
            ->join('m_barang', 'm_barang.tb_id = t_barang_masuk.tb_id')
            ->select('tbm_id, m_barang.tb_id as tb_masuk, m_barang.tb_jenis, tb_name, tbm_vendor, tbm_merek, tbm_date, tbm_kantor, tbm_jumlahmasuk, tbm_jumlahharga, tbm_satuan, tbm_keterangan, tbm_progress, tbm_status, tbm_created_at, tbm_updated_at')
            ->where('tbm_progress', 3)
            ->get()
            ->getResultArray();
    }
}
