<?php

namespace App\Models;

use CodeIgniter\Model;

class TProgressModel extends Model
{
    protected $table      = 't_progress';
    protected $primaryKey = 'tp_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['tp_progress_id', 'tp_businesscd', 'tp_status', 'tp_date', 'ti_id', 'tp_useride', 'tp_useridu', 'tp_plafond', 'tp_document_in', 'tp_document_out', 'tp_keterangan', 'tp_attachment_1', 'tp_attachment_2', 'tp_attachment_3'];
    protected $useTimestamps = true;
    protected $createdField  = 'tp_update_dte';
    protected $updatedField  = 'tp_update_dtu';



    public function getHistory($id) #use in all flow
    {
        return $this->db->table('t_progress')
            ->select(
                'ti_useride, tp_progress_id, tp_plafond, ti_plafond, tp_date,
             tp_document_in, tp_document_out, tp_keterangan, tp_update_dte, 
             tp_useride, tp_status, tp_id,  tp_businesscd, ti_tanggal_submit_dokumen, tp_useridu, tp_update_dtu, tp_update_dte, ti_chg_iap'
            )
            ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
            ->where('t_progress.ti_id', $id)
            ->get()->getResultArray();
    }

    public function getTpIDNasabah($id) #use in all flow
    {
        return $this->db->table('t_progress')
            ->select(
                'ti_useride, tp_progress_id, tp_plafond, ti_plafond, tp_date,
             tp_document_in, tp_document_out, tp_keterangan, tp_update_dte, tp_useride, tp_status, tp_id,  tp_businesscd'
            )
            ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
            ->where('t_progress.ti_id', $id)
            ->get()->getRowArray();
    }

    public function detailValidation($id, $endProg) #use all flow
    {
        $max = $this->db->table('t_progress')
            ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
            ->selectMax('tp_id')
            ->where('tp_progress_id >=', $endProg)
            ->where('t_progress.ti_id', $id);

        $query = $this->db->table('t_progress')
            ->where('tp_id', $max);

        return $query->get()->getRowArray();
    }

    public function getDetailFlow($id, $stat, $endProg) #use in all flow detail
    {
        $max = $this->db->table('t_progress')
            ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
            ->selectMax('tp_id')
            ->where('tp_progress_id >=', $endProg)
            ->where('t_progress.ti_id', $id)
            ->where('t_progress.tp_status', $stat);
        $query = $this->db->table('t_progress')
            ->where('tp_id', $max);

        return $query->get()->getRowArray();
    }

    public function reportPipeline($id) #use in all flow detail
    {
        $max = $this->db->table('t_progress')
            ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
            ->selectMax('tp_id')
            ->where('t_progress.ti_id', $id);
        $query = $this->db->table('t_progress')
            ->where('tp_id', $max);

        return $query->get()->getRowArray();
    }


    public function reportPipelineNasabah($id) #use in all flow detail
    {
        $query = $this->db->table('t_ibi')
            ->select('t_ibi.ti_id , ti_nomor_id, ti_nama_calon_debitur, ti_plafond,
        ti_jns_usaha, ti_jenis_nasabah,
        ti_tanggal_submit_dokumen, ti_status, ti_date, ti_update_dte, ti_progress_id, pb_brnnm, ti_chg_iap,
        ac_nama_ao, ti_plan, CONCAT(t1.pc_descrip) as jns_usaha, CONCAT(t2.pc_descrip) as status_credit,
        CONCAT(t3.pc_descrip) as gender, CONCAT(t4.pc_descrip) as domisili, CONCAT(t5.pc_descrip) as jenis_nasabah,
        ti_useride, ti_progress_id, ti_keterangan, ti_date_of_birth')
            ->where('ti_delete_at', null)
            ->where('ti_id', $id)
            ->orderBy('ti_id', 'DESC')
            ->join('p_branch', 'p_branch.pb_brncd = t_ibi.ti_kode_cabang', 'left')
            ->join('ao_cabang', 'ao_cabang.ac_id = t_ibi.ti_kode_nama_ao', 'left')
            ->join('p_common t1', 't1.pc_fieldcd = t_ibi.ti_jns_usaha', 'left')
            ->join('p_common t2', 't2.pc_fieldcd = t_ibi.ti_status_credit', 'left')
            ->join('p_common t3', 't3.pc_fieldcd = t_ibi.ti_gender', 'left')
            ->join('p_common t4', 't4.pc_fieldcd = t_ibi.ti_domisili', 'left')
            ->join('p_common t5', 't5.pc_fieldcd = t_ibi.ti_jenis_nasabah', 'left');
        return $query->get()->getRowArray();
    }

    public function search($cabang, $ao, $noID, $nama) # use in module Laporan LOS
    {
        $array = [
            't_ibi.ti_nomor_id' => $noID,
            't_ibi.ti_nama_calon_debitur' => $nama
        ];

        $query = $this->db->table('t_progress')
            ->select('pb_brnnm, ti_kode_cabang, ti_kode_nama_ao, ac_nama_ao, t_progress.ti_id, ti_status, ti_update_dte, ti_nomor_id, ti_nama_calon_debitur, ti_useride')
            ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
            ->join('p_branch', 'p_branch.pb_brncd = t_ibi.ti_kode_cabang', 'left')
            ->join('ao_cabang', 'ao_cabang.ac_id = t_ibi.ti_kode_nama_ao', 'left')
            ->join('p_common', 'p_common.pc_fieldcd = t_ibi.ti_kode_jenis_kredit', 'left')
            ->where('ti_delete_at', null)
            ->like($array)
            ->groupBy('t_progress.ti_id')
            ->orderBy('tp_progress_id', 'DESC');

        if ($cabang !== null) {
            $query->where('ti_kode_cabang', $cabang);
        } else {
            $query->like('ti_kode_cabang');
        }

        if ($ao !== null) {
            $query->where('ti_kode_nama_ao', $ao);
        } else {
            $query->like('ti_kode_nama_ao');
        }


        return $query->get()->getResultArray();
    }

    public function getFormDetail($id) #use in modul form detail
    {
        return $this->db->table('t_progress')
            ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
            ->select('tp_id,tp_plafond, tp_document_in, tp_date, tp_keterangan, tp_attachment_1, tp_attachment_2, tp_attachment_3, tp_status, tp_progress_id, ti_status, t_progress.ti_id, ti_tanggal_submit_dokumen')
            ->where('t_progress.tp_id', $id)
            ->get()->getRowArray();
    }

    public function getPlafondPk($id, $prog) #use all flow
    {
        return $this->db->table('t_progress')
            ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
            ->where('t_progress.ti_id', $id)
            ->where('tp_progress_id', $prog)
            ->get()->getRowArray();
    }
}
