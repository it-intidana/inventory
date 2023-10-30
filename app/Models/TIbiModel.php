<?php

namespace App\Models;

use CodeIgniter\Model;

class TIbiModel extends Model
{
    protected $table      = 't_ibi';
    protected $primaryKey = 'ti_id';

    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $allowedFields = [
        'ti_kode_cabang', 'ti_date', 'ti_chg_iap', 'ti_jns_usaha', 'ti_plan','ti_businesscd', 
        'ti_status_credit', 'ti_kode_nama_ao', 'ti_nomor_id', 'ti_nama_calon_debitur',
        'ti_kode_jenis_kredit', 'ti_plafond', 'ti_tanggal_submit_dokumen', 'ti_useride', 'ti_useridu',
        'ti_progress_id', 'ti_userid', 'ti_status', 'ti_no_npwp', 'ti_alamat', 'ti_rt_rw','ti_provinsi', 
        'ti_kecamatan','ti_kelurahan', 'ti_kode_pos', 'ti_status_pernikahan', 'ti_tanggal_pendirian',
        'ti_no_akta_pendirian', 'ti_no_tlp','ti_no_hp_pic','ti_foto_id', 'ti_form_slik', 'ti_keterangan', 
        'ti_date_of_birth', 'ti_gender','ti_domisili', 'ti_jenis_nasabah', 'ti_delete_at'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'ti_update_dte';
    protected $updatedField  = 'ti_update_dtu';
    protected $deletedField  = 'ti_delete_at';

    public function getNasabah() #use in nasabah
    {
        $query = $this->select('t_ibi.ti_id , ti_nomor_id, ti_nama_calon_debitur, ti_plafond,
         ti_tanggal_submit_dokumen, ti_status, ti_update_dte, ti_progress_id, pb_brnnm, 
         ac_nama_ao, CONCAT(t1.pc_descrip) as jns_usaha, CONCAT(t2.pc_descrip) as status_credit,
         ti_useride, ti_progress_id, , ti_keterangan, ti_date, ti_useridu, ti_update_dtu')
            ->where('ti_delete_at', null)
            ->groupStart()
            ->where('ti_progress_id', '1')
            ->orWhere('ti_progress_id', '1A')
            ->orWhere('ti_progress_id', '1S')
            ->groupEnd()
            ->orderBy('t_ibi.ti_id', 'DESC')
            ->join('p_branch', 'p_branch.pb_brncd = t_ibi.ti_kode_cabang', 'left')
            ->join('ao_cabang', 'ao_cabang.ac_id = t_ibi.ti_kode_nama_ao', 'left')
            ->join('p_common t1', 't1.pc_fieldcd = t_ibi.ti_jns_usaha', 'left')
            ->join('p_common t2', 't2.pc_fieldcd = t_ibi.ti_status_credit', 'left')
            ->get()->getResultArray();
        $result = array();
        foreach ($query as $item) {
            $ti_id = $item['ti_id'];

            $max = $this->db->table('t_progress')
                ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
                ->selectMax('tp_id')
                ->where('t_progress.ti_id', $ti_id);

            $progress =  $this->db->table('t_progress')
                ->select(
                    'tp_useridu, tp_useride, tp_update_dtu, tp_progress_id'
                )
                ->where('tp_id', $max)
                ->get()->getRowArray();

            $item['tp_useridu'] = $progress['tp_useridu'];
            $item['tp_useride'] = $progress['tp_useride'];
            $item['tp_update_dtu'] = $progress['tp_update_dtu'];


            $result[] = $item;
        }
        return $result;
    }

    public function getNasabahCabang($cabang) #use in nasabah
    {
        $query = $this->select('ti_id , ti_nomor_id, ti_nama_calon_debitur, ti_plafond,
         ti_tanggal_submit_dokumen, ti_status, ti_update_dte, ti_progress_id, pb_brnnm, 
         ac_nama_ao, ti_useride, ti_progress_id, ti_keterangan, ti_date , CONCAT(t1.pc_descrip) as jns_usaha,
          CONCAT(t2.pc_descrip) as status_credit, ti_useride, ti_progress_id, , ti_keterangan, 
          ti_date, ti_useridu, ti_update_dtu')
            ->where('ti_delete_at', null)
            ->where('ti_kode_cabang', $cabang)
            ->groupStart()
            ->where('ti_progress_id ', '1')
            ->orWhere('ti_progress_id', '1A')
            ->orWhere('ti_progress_id', '1S')
            ->groupEnd()
            ->orderBy('ti_id', 'DESC')
            ->join('p_branch', 'p_branch.pb_brncd = t_ibi.ti_kode_cabang', 'left')
            ->join('ao_cabang', 'ao_cabang.ac_id = t_ibi.ti_kode_nama_ao', 'left')
            ->join('p_common t1', 't1.pc_fieldcd = t_ibi.ti_jns_usaha', 'left')
            ->join('p_common t2', 't2.pc_fieldcd = t_ibi.ti_status_credit', 'left')
            ->get()->getResultArray();

        $result = array();
        foreach ($query as $item) {
            $ti_id = $item['ti_id'];
            $max = $this->db->table('t_progress')
                ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
                ->selectMax('tp_id')
                ->where('t_progress.ti_id', $ti_id);

            $progress =  $this->db->table('t_progress')
                ->select(
                    'tp_useridu, tp_useride, tp_update_dtu, tp_progress_id'
                )
                ->where('tp_id', $max)
                ->get()->getRowArray();

            $item['tp_useridu'] = $progress['tp_useridu'];
            $item['tp_useride'] = $progress['tp_useride'];
            $item['tp_update_dtu'] = $progress['tp_update_dtu'];

            $result[] = $item;
        }
        return $result;
    }


    public function pipeline() #for all flow
    {
        $query = $this->select('t_ibi.ti_id , ti_nomor_id, ti_nama_calon_debitur, ti_plafond,
        ti_tanggal_submit_dokumen, ti_status, ti_update_dte, ti_progress_id, pb_brnnm, pb_brncd, 
        ac_nama_ao, CONCAT(t1.pc_descrip) as jns_usaha, CONCAT(t2.pc_descrip) as status_credit,
        ti_useride, ti_date, ti_progress_id, ti_keterangan, ti_plan')
            ->where('ti_delete_at', null)
            ->orderBy('ti_id', 'DESC')
            ->join('p_branch', 'p_branch.pb_brncd = t_ibi.ti_kode_cabang', 'left')
            ->join('ao_cabang', 'ao_cabang.ac_id = t_ibi.ti_kode_nama_ao', 'left')
            ->join('p_common t1', 't1.pc_fieldcd = t_ibi.ti_jns_usaha', 'left')
            ->join('p_common t2', 't2.pc_fieldcd = t_ibi.ti_status_credit', 'left');
        return $query->get()->getResultArray();
    }

    public function pipelineFind($branch, $start_date, $end_date) #for all flow
    {
        $query = $this->select('t_ibi.ti_id , ti_nomor_id, ti_nama_calon_debitur, ti_plafond,
        ti_tanggal_submit_dokumen, ti_status, ti_update_dte, ti_progress_id, pb_brnnm, pb_brncd, 
        ac_nama_ao, CONCAT(t1.pc_descrip) as jns_usaha, CONCAT(t2.pc_descrip) as status_credit,
        ti_useride, ti_date, ti_progress_id, ti_keterangan, ti_plan')
            ->where('ti_delete_at', null)
            ->where('ti_kode_cabang', $branch)
            ->where("ti_tanggal_submit_dokumen BETWEEN '$start_date' AND '$end_date'")
            ->orderBy('ti_id', 'DESC')
            ->join('p_branch', 'p_branch.pb_brncd = t_ibi.ti_kode_cabang', 'left')
            ->join('ao_cabang', 'ao_cabang.ac_id = t_ibi.ti_kode_nama_ao', 'left')
            ->join('p_common t1', 't1.pc_fieldcd = t_ibi.ti_jns_usaha', 'left')
            ->join('p_common t2', 't2.pc_fieldcd = t_ibi.ti_status_credit', 'left');
        return $query->get()->getResultArray();
    }

    public function pipelineFindCtrlBrnch($branch, $start_date, $end_date) #for all flow
    {
        $query = $this->select('t_ibi.ti_id , ti_nomor_id, ti_nama_calon_debitur, ti_plafond,
        ti_tanggal_submit_dokumen, ti_status, ti_update_dte, ti_progress_id, pb_brnnm, pb_brncd, 
        ac_nama_ao, CONCAT(t1.pc_descrip) as jns_usaha, CONCAT(t2.pc_descrip) as status_credit,
        ti_useride, ti_date, ti_progress_id, ti_keterangan, ti_plan')
            ->where('ti_delete_at', null)
            ->where('pb_ctrlbrncd', $branch)
            ->where("ti_tanggal_submit_dokumen BETWEEN '$start_date' AND '$end_date'")
            ->orderBy('ti_id', 'DESC')
            ->join('p_branch', 'p_branch.pb_brncd = t_ibi.ti_kode_cabang', 'left')
            ->join('ao_cabang', 'ao_cabang.ac_id = t_ibi.ti_kode_nama_ao', 'left')
            ->join('p_common t1', 't1.pc_fieldcd = t_ibi.ti_jns_usaha', 'left')
            ->join('p_common t2', 't2.pc_fieldcd = t_ibi.ti_status_credit', 'left');
        return $query->get()->getResultArray();
    }

    public function getAll_($start, $end) #for all flow
    {

        $query = $this->select('t_ibi.ti_id , ti_nomor_id, ti_nama_calon_debitur, ti_plafond,
        ti_tanggal_submit_dokumen, ti_status, ti_update_dte, ti_progress_id, pb_brnnm, pb_brncd, 
        ac_nama_ao, CONCAT(t1.pc_descrip) as jns_usaha, CONCAT(t2.pc_descrip) as status_credit,
        ti_useride, ti_date, ti_progress_id, ti_keterangan, ti_plan, ti_useridu, ti_update_dtu')
            ->where('ti_delete_at', null)
            ->groupStart()
            ->where('ti_progress_id', $start)
            ->orWhere('ti_progress_id', $end)
            ->groupEnd()
            ->orderBy('ti_id', 'DESC')
            ->join('p_branch', 'p_branch.pb_brncd = t_ibi.ti_kode_cabang', 'left')
            ->join('ao_cabang', 'ao_cabang.ac_id = t_ibi.ti_kode_nama_ao', 'left')
            ->join('p_common t1', 't1.pc_fieldcd = t_ibi.ti_jns_usaha', 'left')
            ->join('p_common t2', 't2.pc_fieldcd = t_ibi.ti_status_credit', 'left');
        return $query->get()->getResultArray();
    }

    public function getAll($start, $end) #for all flow
    {
        $query = $this->select('t_ibi.ti_id , ti_nomor_id, ti_nama_calon_debitur, ti_plafond,
        ti_tanggal_submit_dokumen, ti_status, ti_update_dte, pb_brnnm, pb_brncd, 
        ac_nama_ao, CONCAT(t1.pc_descrip) as jns_usaha, CONCAT(t2.pc_descrip) as status_credit,
        ti_useride, ti_date, ti_progress_id, ti_keterangan, ti_plan, ti_useridu, ti_update_dtu')
            ->where('ti_delete_at', null)
            ->groupStart()
            ->where('ti_progress_id', $start)
            ->orWhere('ti_progress_id', $end)
            ->groupEnd()
            ->orderBy('ti_id', 'DESC')
            ->join('p_branch', 'p_branch.pb_brncd = t_ibi.ti_kode_cabang', 'left')
            ->join('ao_cabang', 'ao_cabang.ac_id = t_ibi.ti_kode_nama_ao', 'left')
            ->join('p_common t1', 't1.pc_fieldcd = t_ibi.ti_jns_usaha', 'left')
            ->join('p_common t2', 't2.pc_fieldcd = t_ibi.ti_status_credit', 'left')
            ->get()->getResultArray();

        $result = array();

        foreach ($query as $item) {
            $ti_id = $item['ti_id'];
            $max = $this->db->table('t_progress')
                ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
                ->selectMax('tp_id')
                ->where('t_progress.ti_id', $ti_id);

            $progress =  $this->db->table('t_progress')
                ->select(
                    'tp_useridu, tp_useride, tp_update_dtu, tp_progress_id, tp_keterangan'
                )
                ->where('tp_id', $max)
                ->get()->getRowArray();

            if ($progress['tp_progress_id'] == $end) {
                $item['tp_useridu'] = $progress['tp_useridu'];
                $item['tp_useride'] = $progress['tp_useride'];
                $item['tp_update_dtu'] = $progress['tp_update_dtu'];
                $item['tp_keterangan'] = $progress['tp_keterangan'];
            } else {
                $item['tp_useridu'] = null;
                $item['tp_useride'] =  $progress['tp_useridu'] == null ?  $progress['tp_useride'] :  $progress['tp_useridu'];
                $item['tp_update_dtu'] = $progress['tp_update_dtu'];
                $item['tp_keterangan'] = $progress['tp_keterangan'];
            }
            $result[] = $item;
        }
        return $result;
    }

    public function getAll2($start, $end, $business_cd) #for all flow
    {
        $nasabah = $this->select('t_ibi.ti_id , ti_nomor_id, ti_nama_calon_debitur, ti_plafond,
        ti_tanggal_submit_dokumen, ti_status, ti_update_dte, ti_progress_id, pb_brnnm, pb_brncd, 
        ac_nama_ao, CONCAT(t1.pc_descrip) as jns_usaha, CONCAT(t2.pc_descrip) as status_credit,
        ti_useride, ti_date, ti_progress_id, ti_keterangan, ti_plan')
            ->where('ti_delete_at', null)
            ->where('ti_businesscd', $business_cd)
            ->groupStart()
            ->where('ti_progress_id', $start)
            ->orWhere('ti_progress_id', $end)
            ->groupEnd()
            ->orderBy('ti_id', 'DESC')
            ->join('p_branch', 'p_branch.pb_brncd = t_ibi.ti_kode_cabang', 'left')
            ->join('ao_cabang', 'ao_cabang.ac_id = t_ibi.ti_kode_nama_ao', 'left')
            ->join('p_common t1', 't1.pc_fieldcd = t_ibi.ti_jns_usaha', 'left')
            ->join('p_common t2', 't2.pc_fieldcd = t_ibi.ti_status_credit', 'left')
            ->get()->getResultArray();

        $result = array();
        foreach ($nasabah as $item) {
            $ti_id = $item['ti_id'];
            $max = $this->db->table('t_progress')
                ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
                ->selectMax('tp_id')
                ->where('t_progress.ti_id', $ti_id);

            $progress =  $this->db->table('t_progress')
                ->select(
                    'tp_useridu, tp_useride, tp_update_dtu, tp_progress_id, tp_keterangan'
                )
                ->where('tp_id', $max)
                ->get()->getRowArray();

            if ($progress['tp_progress_id'] == $end) {
                $item['tp_useridu'] = $progress['tp_useridu'];
                $item['tp_useride'] = $progress['tp_useride'];
                $item['tp_update_dtu'] = $progress['tp_update_dtu'];
                $item['tp_keterangan'] = $progress['tp_keterangan'];
            } else {
                $item['tp_useridu'] = null;
                $item['tp_useride'] =  $progress['tp_useridu'] == null ?  $progress['tp_useride'] :  $progress['tp_useridu'];
                $item['tp_update_dtu'] = $progress['tp_update_dtu'];
                $item['tp_keterangan'] = $progress['tp_keterangan'];
            }
            $result[] = $item;
        }

        return $result;
    }

    public function getAllCabang($start, $end, $cabang) #for all flow
    {
        $query = $this->select('t_ibi.ti_id , ti_nomor_id, ti_nama_calon_debitur, ti_plafond,
        ti_tanggal_submit_dokumen, ti_status, ti_date, ti_update_dte, ti_progress_id, pb_brnnm, 
        ac_nama_ao, CONCAT(t1.pc_descrip) as jns_usaha, CONCAT(t2.pc_descrip) as status_credit,
        ti_useride, ti_progress_id, ti_plan, ti_keterangan, ,ti_useridu, ti_update_dtu')
            ->where('ti_delete_at', null)
            ->where('ti_kode_cabang', $cabang)
            ->groupStart()
            ->where('ti_progress_id', $start)
            ->orWhere('ti_progress_id', $end)
            ->groupEnd()
            ->orderBy('ti_id', 'DESC')
            ->join('p_branch', 'p_branch.pb_brncd = t_ibi.ti_kode_cabang', 'left')
            ->join('ao_cabang', 'ao_cabang.ac_id = t_ibi.ti_kode_nama_ao', 'left')
            ->join('p_common t1', 't1.pc_fieldcd = t_ibi.ti_jns_usaha', 'left')
            ->join('p_common t2', 't2.pc_fieldcd = t_ibi.ti_status_credit', 'left')
            ->get()->getResultArray();

        $result = array();
        foreach ($query as $item) {
            $ti_id = $item['ti_id'];
            $max = $this->db->table('t_progress')
                ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
                ->selectMax('tp_id')
                ->where('t_progress.ti_id', $ti_id);

            $progress =  $this->db->table('t_progress')
                ->select(
                    'tp_useridu, tp_useride, tp_update_dtu, tp_progress_id, tp_keterangan'
                )
                ->where('tp_id', $max)
                ->get()->getRowArray();

            if ($progress['tp_progress_id'] == $end) {
                $item['tp_useridu'] = $progress['tp_useridu'];
                $item['tp_useride'] = $progress['tp_useride'];
                $item['tp_update_dtu'] = $progress['tp_update_dtu'];
                $item['tp_keterangan'] = $progress['tp_keterangan'];
            } else {
                $item['tp_useridu'] = null;
                $item['tp_useride'] =  $progress['tp_useridu'] == null ?  $progress['tp_useride'] :  $progress['tp_useridu'];
                $item['tp_update_dtu'] = $progress['tp_update_dtu'];
                $item['tp_keterangan'] = $progress['tp_keterangan'];
            }
            $result[] = $item;
        }
        return $result;
    }

    public function getAllCabang2($start, $end, $cabang, $business_cd) #for all flow
    {
        $nasabah = $this->select('t_ibi.ti_id , ti_nomor_id, ti_nama_calon_debitur, ti_plafond,
        ti_tanggal_submit_dokumen, ti_status, ti_date, ti_update_dte, ti_progress_id, pb_brnnm, 
        ac_nama_ao, CONCAT(t1.pc_descrip) as jns_usaha, CONCAT(t2.pc_descrip) as status_credit,
        ti_useride, ti_progress_id, ti_keterangan')
            ->where('ti_delete_at', null)
            ->where('ti_kode_cabang', $cabang)
            ->where('ti_businesscd', $business_cd)
            ->groupStart()
            ->where('ti_progress_id', $start)
            ->orWhere('ti_progress_id', $end)
            ->groupEnd()
            ->orderBy('ti_id', 'DESC')
            ->join('p_branch', 'p_branch.pb_brncd = t_ibi.ti_kode_cabang', 'left')
            ->join('ao_cabang', 'ao_cabang.ac_id = t_ibi.ti_kode_nama_ao', 'left')
            ->join('p_common t1', 't1.pc_fieldcd = t_ibi.ti_jns_usaha', 'left')
            ->join('p_common t2', 't2.pc_fieldcd = t_ibi.ti_status_credit', 'left')
            ->get()->getResultArray();
        $result = array();
        foreach ($nasabah as $item) {
            $ti_id = $item['ti_id'];
            $max = $this->db->table('t_progress')
                ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
                ->selectMax('tp_id')
                ->where('t_progress.ti_id', $ti_id);

            $progress =  $this->db->table('t_progress')
                ->select(
                    'tp_useridu, tp_useride, tp_update_dtu, tp_progress_id, tp_keterangan'
                )
                ->where('tp_id', $max)
                ->get()->getRowArray();

            if ($progress['tp_progress_id'] == $end) {
                $item['tp_useridu'] = $progress['tp_useridu'];
                $item['tp_useride'] = $progress['tp_useride'];
                $item['tp_update_dtu'] = $progress['tp_update_dtu'];
                $item['tp_keterangan'] = $progress['tp_keterangan'];
            } else {
                $item['tp_useridu'] = null;
                $item['tp_useride'] =  $progress['tp_useridu'] == null ?  $progress['tp_useride'] :  $progress['tp_useridu'];
                $item['tp_update_dtu'] = $progress['tp_update_dtu'];
                $item['tp_keterangan'] = $progress['tp_keterangan'];
            }
            $result[] = $item;
        }

        return $result;
    }

    public function findNasabah($id) #use in flow page create
    {
        $query = $this->select('ti_id , ti_nomor_id, ti_nama_calon_debitur, ti_plafond,
        ti_tanggal_submit_dokumen, ti_date,
        ti_status, ti_update_dte,
        ti_progress_id, pb_brnnm, 
        ac_nama_ao,  CONCAT(t1.pc_descrip) as jns_usaha, CONCAT(t2.pc_descrip) as status_credit, 
        CONCAT(t3.pc_descrip) as gender, CONCAT(t4.pc_descrip) as domisili, 
        CONCAT(t5.pc_descrip) as jenis_nasabah, ti_businesscd, ti_date_of_birth, ti_useride')
            ->where('t_ibi.ti_id', $id)
            ->where('ti_delete_at', null)
            ->join('p_branch', 'p_branch.pb_brncd = t_ibi.ti_kode_cabang', 'left')
            ->join('ao_cabang', 'ao_cabang.ac_id = t_ibi.ti_kode_nama_ao', 'left')
            ->join('p_common t1', 't1.pc_fieldcd = t_ibi.ti_jns_usaha', 'left')
            ->join('p_common t2', 't2.pc_fieldcd = t_ibi.ti_status_credit', 'left')
            ->join('p_common t3', 't3.pc_fieldcd = t_ibi.ti_gender', 'left')
            ->join('p_common t4', 't4.pc_fieldcd = t_ibi.ti_domisili', 'left')
            ->join('p_common t5', 't5.pc_fieldcd = t_ibi.ti_jenis_nasabah', 'left');
        return $query->get()->getRowArray();
    }

    public function findNoIDNasabah($noID)
    {
        return $this->db->table('t_ibi')
            ->select('ti_id , ti_date, ti_nomor_id, ti_nama_calon_debitur, ti_plafond,
        ti_tanggal_submit_dokumen, 
        ti_status, ti_update_dte, 
        ti_progress_id, pb_brnnm, 
        ac_nama_ao, pc_descrip ')
            ->where('t_ibi.ti_nomor_id', $noID)
            ->join('p_branch', 'p_branch.pb_brncd = t_ibi.ti_kode_cabang', 'left')
            ->join('ao_cabang', 'ao_cabang.ac_id = t_ibi.ti_kode_nama_ao', 'left')
            ->join('p_common', 'p_common.pc_fieldcd = t_ibi.ti_kode_jenis_kredit', 'left')
            ->get()->getRowArray();
    }

    public function nasabahAoWeek($month, $year)
    {
        $numWeeks = getNumOfWorkWeeksInMonth($month, $year);
        $nasabahDataByWeek = array();

        for ($week = 1; $week <= $numWeeks; $week++) {
            // Calculate the start and end dates for the current week
            $startOfWeek = date("Y-m-d", strtotime("$year-$month-01 +" . ($week - 1) . " week"));
            $endOfWeek = date("Y-m-d", strtotime("$startOfWeek +6 days"));


            // Query the database to get the nasabah data for the current week
            $nasabahData = $this->db->query("SELECT * FROM t_ibi WHERE ti_plan = 'IA' AND MONTH(ti_tanggal_submit_dokumen) = ? AND YEAR(ti_tanggal_submit_dokumen) = ? AND ti_tanggal_submit_dokumen BETWEEN ? AND ?", [$month, $year, $startOfWeek, $endOfWeek])->getResultArray();

            // Add the nasabah data for the current week to the nasabahDataByWeek array
            $nasabahDataByWeek[$week] = $nasabahData;
        }

        return $nasabahDataByWeek;
    }

    // Laporan scoreboard
    public function getTargetAcheivement($cabang, $month, $year, $plan)
    {

        $numWeeks = getNumOfWorkWeeksInMonth($month, $year);
        for ($week = 1; $week <= $numWeeks; $week++) {
            // Calculate the start and end dates for the current week
            $startOfWeek = date("Y-m-d", strtotime("$year-$month-01 +" . ($week - 1) . " week"));
            $endOfWeek = date("Y-m-d", strtotime("$startOfWeek +6 days"));

            // Query the database to get the nasabah data for the current AO and week
            $query = "SELECT COUNT(*) as count_nasabah, SUM(ti_plafond) as booking, ti_tanggal_submit_dokumen, ti_plan, ti_delete_at FROM t_ibi 
                      JOIN p_branch ON p_branch.pb_brncd = t_ibi.ti_kode_cabang
                      WHERE t_ibi.ti_kode_cabang = '$cabang'
                      AND t_ibi.ti_plan = '$plan' AND MONTH(ti_tanggal_submit_dokumen) = $month AND YEAR(ti_tanggal_submit_dokumen) = $year
                      AND ti_tanggal_submit_dokumen BETWEEN '$startOfWeek' AND '$endOfWeek'  AND ti_delete_at IS NULL";
            $nasabahData = $this->db->query($query)->getRowArray();
            $result[] = $nasabahData;
        }

        return $result;
    }

    public function getTargetAcheivementAll($month, $year, $plan)
    {
        $numWeeks = getNumOfWorkWeeksInMonth($month, $year);
        for ($week = 1; $week <= $numWeeks; $week++) {
            // Calculate the start and end dates for the current week
            $startOfWeek = date("Y-m-d", strtotime("$year-$month-01 +" . ($week - 1) . " week"));
            $endOfWeek = date("Y-m-d", strtotime("$startOfWeek +6 days"));

            $query = "SELECT COUNT(*) as count_nasabah, SUM(ti_plafond) as booking, ti_tanggal_submit_dokumen, ti_plan, ti_delete_at FROM t_ibi 
            WHERE MONTH(ti_tanggal_submit_dokumen) = $month AND YEAR(ti_tanggal_submit_dokumen) = $year
            AND t_ibi.ti_plan = '$plan' AND ti_tanggal_submit_dokumen BETWEEN '$startOfWeek' AND '$endOfWeek'  AND ti_delete_at IS NULL ";
            $nasabahData = $this->db->query($query)->getRowArray();

            $result[] = $nasabahData;
        }
        return $result;
    }


    public function aoPitstop($cabang, $month, $year, $plan)
    {
        $ao = $this->db->table("ao_cabang")
            ->select('ac_id, ac_nama_ao, ac_kode_cabang')
            ->where('ac_kode_cabang', $cabang)
            ->get()
            ->getResultArray();

        foreach ($ao as $row) {
            $idAo = $row['ac_id'];
            $nasabahDataByWeek = array();
            $numWeeks = getNumOfWorkWeeksInMonth($month, $year);
            for ($week = 1; $week <= $numWeeks; $week++) {
                // Calculate the start and end dates for the current week
                $startOfWeek = date("Y-m-d", strtotime("$year-$month-01 +" . ($week - 1) . " week"));
                $endOfWeek = date("Y-m-d", strtotime("$startOfWeek +6 days"));

                // Query the database to get the nasabah data for the current AO and week
                $query = "SELECT COUNT(*) as count_nasabah, SUM(ti_plafond) as booking, ti_tanggal_submit_dokumen, ti_plan FROM t_ibi 
                      JOIN p_branch ON p_branch.pb_brncd = t_ibi.ti_kode_cabang
                      WHERE t_ibi.ti_kode_cabang = '$cabang' AND t_ibi.ti_kode_nama_ao = $idAo 
                      AND t_ibi.ti_plan = '$plan' AND MONTH(ti_tanggal_submit_dokumen) = $month AND YEAR(ti_tanggal_submit_dokumen) = $year
                      AND ti_tanggal_submit_dokumen BETWEEN '$startOfWeek' AND '$endOfWeek'  AND ti_delete_at IS NULL";
                $nasabahData = $this->db->query($query)->getRowArray();
                $nasabahDataByWeek[$week] = $nasabahData;
            }
            $row['nasabah'] = $nasabahDataByWeek;
            $result[] = $row;
        }

        return $result;
    }

    public function aoPitstopAll($month, $year, $plan)
    {
        $ao = $this->db->table("ao_cabang")
            ->select('ac_id, ac_nama_ao, ac_kode_cabang')
            ->orderBy('ac_kode_cabang')
            ->orderBy('ac_nama_ao')
            ->get()
            ->getResultArray();

        foreach ($ao as $row) {
            $idAo = $row['ac_id'];
            $nasabahDataByWeek = array();
            $numWeeks = getNumOfWorkWeeksInMonth($month, $year);
            for ($week = 1; $week <= $numWeeks; $week++) {
                // Calculate the start and end dates for the current week
                $startOfWeek = date("Y-m-d", strtotime("$year-$month-01 +" . ($week - 1) . " week"));
                $endOfWeek = date("Y-m-d", strtotime("$startOfWeek +6 days"));

                // Query the database to get the nasabah data for the current AO and week
                $query = "SELECT COUNT(*) as count_nasabah, SUM(ti_plafond) as booking, ti_tanggal_submit_dokumen, ti_plan FROM t_ibi 
                      WHERE t_ibi.ti_kode_nama_ao = $idAo 
                      AND MONTH(ti_tanggal_submit_dokumen) = $month AND t_ibi.ti_plan = '$plan' AND YEAR(ti_tanggal_submit_dokumen) = $year
                      AND ti_tanggal_submit_dokumen BETWEEN '$startOfWeek' AND '$endOfWeek'  AND ti_delete_at IS NULL";
                $nasabahData = $this->db->query($query)->getRowArray();
                $nasabahDataByWeek[$week] = $nasabahData;
            }
            $row['nasabah'] = $nasabahDataByWeek;
            $result[] = $row;
        }

        return $result;
    }
}
