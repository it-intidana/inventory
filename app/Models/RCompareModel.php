<?php

namespace App\Models;

use CodeIgniter\Model;

class RCompareModel extends Model
{
    protected $table      = 'r_compare';
    protected $primaryKey = 'rcp_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['rcp_nama_calon_debitur', 'rcp_cabang', 'rcp_progress', 'rcp_date', 'rcp_status'];

    private $progressMap;

    public function getByDebitur($debitur)
    {

        return $this->db->table('r_compare')
            ->where('rcp_nama_calon_debitur', $debitur)
            ->get()->getRowArray();
    }

    public function updateCompare($debitur, $updatedData)
    {
        $this->db->table('r_compare')
            ->set($updatedData)
            ->where('rcp_nama_calon_debitur', $debitur)
            ->update();
    }

    private function getProgressMap()
    {
        if ($this->progressMap === null) {
            $progress = $this->db->table('p_progress')
                ->get()
                ->getResultArray();

            foreach ($progress as $row) {
                $progressCompare = $row['pp_business_code'];
                $progressMapValue = $row['pp_progress_id'];

                $this->progressMap[$progressCompare] = $progressMapValue;
            }
        }

        return $this->progressMap;
    }

    public function getDataSame()
    {
        $t_ibi = $this->db->table('t_ibi')
            ->select('ti_nama_calon_debitur, ti_progress_id')
            ->get()
            ->getResultArray();

        $progressMap = $this->getProgressMap();

        $r_compare = $this->db->table('r_compare')
            ->select('rcp_nama_calon_debitur, rcp_progress, rcp_cabang, pb_brnnm, rcp_status')
            ->join('p_branch', 'p_branch.pb_brncd = r_compare.rcp_cabang')
            ->orderBy('pb_brnnm')
            ->orderBy('rcp_nama_calon_debitur')
            ->get()
            ->getResultArray();

        $same = [];

        foreach ($t_ibi as $rowB) {
            $debiturIBI = strtolower(str_replace(' ', '', $rowB['ti_nama_calon_debitur']));
            $progressIBI = $rowB['ti_progress_id'];

            if ($progressIBI === "4" || $progressIBI === "5") {
                $progressIBI = "07. PK";
            }

            foreach ($progressMap as $progressCompare => $progressMapValue) {
                if ($progressCompare === $progressIBI) {
                    $progressIBI = $progressMapValue;
                    break;
                }
            }

            foreach ($r_compare as $rowA) {
                $debiturCompare = strtolower(str_replace(' ', '', $rowA['rcp_nama_calon_debitur']));
                $progressCompare = $rowA['rcp_progress'];

                if ($debiturCompare === $debiturIBI && $progressCompare === $progressIBI) {
                    $same[] = [
                        'name' => $rowA['rcp_nama_calon_debitur'],
                        'cabang' => $rowA['pb_brnnm'],
                        'progress_compare' => $rowA['rcp_progress'],
                        'progress_ibi' => $rowB['ti_progress_id'],
                        'rcp_status' => $rowA['rcp_status'],
                        'result' => 'Sesuai',
                    ];
                    break;
                }
            }
        }

        return $same;
    }


    public function getDataNotSame()
    {

        $t_ibi = $this->db->table('t_ibi')
            ->select('ti_nama_calon_debitur, ti_progress_id')
            ->get()
            ->getResultArray();

        $progressMap = $this->getProgressMap();

        $r_compare = $this->db->table('r_compare')
            ->select('rcp_nama_calon_debitur, rcp_progress, rcp_cabang, pb_brnnm, rcp_status')
            ->join('p_branch', 'p_branch.pb_brncd = r_compare.rcp_cabang')
            ->orderBy('pb_brnnm')
            ->orderBy('rcp_nama_calon_debitur')
            ->get()
            ->getResultArray();

        $notSame = [];

        foreach ($t_ibi as $rowB) {
            $debiturIBI = strtolower(str_replace(' ', '', $rowB['ti_nama_calon_debitur']));
            $progressIBI = $rowB['ti_progress_id'];

            if ($progressIBI === "4" || $progressIBI === "5") {
                $progressIBI = "07. PK";
            }

            foreach ($progressMap as $progressCompare => $progressMapValue) {
                if ($progressCompare === $progressIBI) {
                    $progressIBI = $progressMapValue;
                    break;
                }
            }

            foreach ($r_compare as $rowA) {
                $debiturCompare = strtolower(str_replace(' ', '', $rowA['rcp_nama_calon_debitur']));
                $progressCompare = $rowA['rcp_progress'];

                if ($debiturCompare === $debiturIBI && $progressCompare !== $progressIBI) {
                    $notSame[] = [
                        'name' => $rowA['rcp_nama_calon_debitur'],
                        'cabang' => $rowA['pb_brnnm'],
                        'progress_compare' => $rowA['rcp_progress'],
                        'progress_ibi' => $rowB['ti_progress_id'],
                        'rcp_status' => $rowA['rcp_status'],
                        'result' => 'Sesuai',
                    ];
                    break;
                }
            }
        }


        return $notSame;
    }

    public function getDataNotFound()
    {
        $t_ibi = $this->db->table('t_ibi')
            ->select('ti_nama_calon_debitur, ti_progress_id')
            ->get()
            ->getResultArray();
        $r_compare = $this->db->table('r_compare')
            ->select('rcp_nama_calon_debitur, rcp_progress, rcp_cabang, pb_brnnm, rcp_status')
            ->join('p_branch', 'p_branch.pb_brncd = r_compare.rcp_cabang')
            ->orderBy('pb_brnnm')
            ->orderBy('rcp_nama_calon_debitur')
            ->get()
            ->getResultArray();

        $notFound = [];

        foreach ($r_compare as $rowA) {
            $foundMatch = false;
            foreach ($t_ibi as $rowB) {
                if ($rowA['rcp_nama_calon_debitur'] === $rowB['ti_nama_calon_debitur']) {
                    $foundMatch = true;
                    break;
                }
            }
            if (!$foundMatch) {
                $notFound[] = [
                    'name' => $rowA['rcp_nama_calon_debitur'],
                    'cabang' => $rowA['pb_brnnm'],
                    'progress_compare' => $rowA['rcp_progress'],
                    'rcp_status' => $rowA['rcp_status'],
                    'result' => 'N/A'
                ];
            }
        }

        return $notFound;
    }
}
