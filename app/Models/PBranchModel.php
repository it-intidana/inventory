<?php

namespace App\Models;

use CodeIgniter\Model;

class PBranchModel extends Model
{
    protected $table      = 'p_branch';
    protected $primaryKey = 'pb_brncd';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['pb_brnnm', 'pb_address', 'pb_useride', 'pb_updatedte', 'pb_target', 'pb_target_ia'];
    protected $useTimestamps = true;
    protected $createdField  = 'pb_update_dte';
    protected $updatedField  = 'pb_update_dte';

    public function findCabangAo()
    {
        return $this->db->table('p_branch')
            ->join('ao_cabang', 'ao_cabang.ac_id = p_branch.pb_brncd')
            ->get()->getResultArray();
    }

    public function countAoInBranch()
    {
        $branch = $this->db->table("p_branch")
            ->select('pb_brnnm, pb_brncd')
            ->get()->getResult();

        foreach ($branch as $key) {
            $ao[$key->pb_brncd] = $this->db->table('ao_cabang')->where('ac_kode_cabang', $key->pb_brncd)->countAllResults();

            foreach ($ao as $item) {
                $key->jumlah = $item;
            }
        }
        // echo json_encode($branch);

        return $branch;
    }

    public function getAllBranchName()
    { #use in MAK
        return $this->db->table("p_branch")
            ->select('pb_brnnm, pb_brncd')
            ->get()->getResultArray();
    }

    public function findBranchTarget($id)
    {
        return $this->db->table("p_branch")
            ->where('pb_brncd', $id)
            ->select('pb_brnnm, pb_brncd, pb_target, pb_target_ia, pb_target_ia_p')
            ->get()->getRowArray();
    }

    public function pitstopAll()
    {
        $sum = $this->db->table("p_branch")
            ->select('pb_brnnm, pb_brncd, pb_target, pb_target_ia, pb_target_ia_p')
            ->selectSum('pb_target')
            ->selectSum('pb_target_ia')
            ->selectSum('pb_target_ia_p')
            ->get()->getRowArray();;
        
        return $sum;
    }

    public function getPipelineSummary($tiProg)
    {
        $cabang = $this->db->table("p_branch")
            ->select('pb_brncd, pb_brnnm')
            ->get()->getResultArray();
        $result = array();
        foreach ($cabang as $row) {
            $kode_cabang = $row['pb_brncd'];
            $nasabah = $this->db->table('t_ibi')->where('ti_kode_cabang', $kode_cabang)
                ->select('ti_id, ti_kode_cabang,ti_progress_id ,ti_nama_calon_debitur,ti_plafond, ti_plan')
                ->where('ti_progress_id', $tiProg)
                ->get()->getResultArray();
            $count_nasabah = $this->db->table('t_ibi')->where('ti_kode_cabang', $kode_cabang)->where('ti_progress_id', $tiProg)->countAllResults();
            $row['count_nasabah'] = $count_nasabah;
            $row['nasabah'] = array(); // initialize nasabah array
            foreach ($nasabah as $item) {
                $idNasabah = $item['ti_id'];
                $progressNasabah = $item['ti_progress_id'];
                $progress = $this->db->table('t_progress')->select('tp_id, ti_id, tp_progress_id, tp_plafond')->where('t_progress.ti_id', $idNasabah)
                    ->where('t_progress.tp_progress_id', $progressNasabah)->get()->getRowArray();

                $item['progress'] = $progress;
                $row['nasabah'][] = $item;
            }

            // sum ti_plafond for each nasabah
            $plafond = array_sum(array_column($row['nasabah'], 'ti_plafond'));
            $row['plafond'] = $plafond;

            // sum tp_plafond for each nasabah progress
            $rekomendasi_plafond = array_sum(array_column(array_column($row['nasabah'], 'progress'), 'tp_plafond'));
            $row['rekomendasi_plafond'] = $rekomendasi_plafond;

            $result[] = $row;
        }

        return $result;
    }

    public function getPipelineSummaryPlan($tiProg, $plan)
    {
        $cabang = $this->db->table("p_branch")
            ->select('pb_brncd, pb_brnnm')
            ->get()->getResultArray();
        $result = array();
        foreach ($cabang as $row) {
            $kode_cabang = $row['pb_brncd'];
            $nasabah = $this->db->table('t_ibi')->where('ti_kode_cabang', $kode_cabang)
                ->select('ti_id, ti_kode_cabang,ti_progress_id ,ti_nama_calon_debitur,ti_plafond, ti_plan')
                ->where('ti_progress_id', $tiProg)
                ->where('ti_plan', $plan)
                ->get()->getResultArray();
            $count_nasabah = $this->db->table('t_ibi')->where('ti_kode_cabang', $kode_cabang)->where('ti_progress_id', $tiProg)->where('ti_plan', $plan)->countAllResults();
            $row['count_nasabah'] = $count_nasabah;
            $row['nasabah'] = array(); // initialize nasabah array
            foreach ($nasabah as $item) {
                $idNasabah = $item['ti_id'];
                $progressNasabah = $item['ti_progress_id'];
                $progress = $this->db->table('t_progress')->select('tp_id, ti_id, tp_progress_id, tp_plafond')->where('t_progress.ti_id', $idNasabah)
                    ->where('t_progress.tp_progress_id', $progressNasabah)->get()->getRowArray();

                $item['progress'] = $progress;
                $row['nasabah'][] = $item;
            }

            // sum ti_plafond for each nasabah
            $plafond = array_sum(array_column($row['nasabah'], 'ti_plafond'));
            $row['plafond'] = $plafond;

            // sum tp_plafond for each nasabah progress
            $rekomendasi_plafond = array_sum(array_column(array_column($row['nasabah'], 'progress'), 'tp_plafond'));
            $row['rekomendasi_plafond'] = $rekomendasi_plafond;

            $result[] = $row;
        }

        return $result;
    }

    public function getPipelineSummaryBusinessCd($tiProg, $businessCode)
    {
        $cabang = $this->db->table("p_branch")
            ->select('pb_brncd, pb_brnnm')
            ->get()->getResultArray();
        $result = array();
        foreach ($cabang as $row) {
            $kode_cabang = $row['pb_brncd'];
            $nasabah = $this->db->table('t_ibi')->where('ti_kode_cabang', $kode_cabang)
                ->select('ti_id, ti_kode_cabang,ti_progress_id ,ti_nama_calon_debitur,ti_plafond, ti_plan')
                ->where('ti_progress_id', $tiProg)
                ->where('ti_businesscd', $businessCode)
                ->get()->getResultArray();
            $count_nasabah = $this->db->table('t_ibi')->where('ti_kode_cabang', $kode_cabang)->where('ti_progress_id', $tiProg)->where('ti_businesscd', $businessCode)->countAllResults();
            $row['count_nasabah'] = $count_nasabah;
            $row['nasabah'] = array(); // initialize nasabah array
            foreach ($nasabah as $item) {
                $idNasabah = $item['ti_id'];
                $progressNasabah = $item['ti_progress_id'];
                $progress = $this->db->table('t_progress')->select('tp_id, ti_id, tp_progress_id, tp_plafond')->where('t_progress.ti_id', $idNasabah)
                    ->where('t_progress.tp_progress_id', $progressNasabah)->get()->getRowArray();

                $item['progress'] = $progress;
                $row['nasabah'][] = $item;
            }

            // sum ti_plafond for each nasabah
            $plafond = array_sum(array_column($row['nasabah'], 'ti_plafond'));
            $row['plafond'] = $plafond;

            // sum tp_plafond for each nasabah progress
            $rekomendasi_plafond = array_sum(array_column(array_column($row['nasabah'], 'progress'), 'tp_plafond'));
            $row['rekomendasi_plafond'] = $rekomendasi_plafond;

            $result[] = $row;
        }

        return $result;
    }
}
