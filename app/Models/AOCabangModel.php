<?php

namespace App\Models;

use CodeIgniter\Model;

class AOCabangModel extends Model
{
    protected $table      = 'ao_cabang';
    protected $primaryKey = 'ac_id';

    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $allowedFields = ['ac_kode_cabang', 'ac_employee_id', 'ac_nama_ao', 'ac_businesscd'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'ac_delete_at';


    public function findAo()
    {

        $cabang = $this->db->table("p_branch")
            ->select('pb_brncd, pb_brnnm')
            ->get()->getResult();
        // $nama_ao = array();
        foreach ($cabang as $key) {
            $nama_ao[$key->pb_brncd] = $this->db->query("select ac_id,ac_nama_ao from ao_cabang where ac_kode_cabang = '" . $key->pb_brncd . "'")
                ->getResultArray();
            foreach ($nama_ao as $ao) {
                $key->nama_ao =  $ao;
            }
        }

        // echo json_encode($cabang);
        return $cabang;
    }

    public function getAll()    #use in Index
    {
        return $this->db->table('ao_cabang')
            ->select('ac_id , ac_kode_cabang, ac_nama_ao, ac_businesscd, pb_brnnm, ac_employee_id')
            ->join('p_branch', 'p_branch.pb_brncd = ao_cabang.ac_kode_cabang')
            ->where('ac_delete_at', null)
            ->orderBy('ac_kode_cabang', 'ASC')
            ->get()->getResultArray();
    }

    public function findEmployeeIdAO($id)    #use in Index
    {
        return $this->db->table('ao_cabang')
            ->select('ac_id , ac_nama_ao, ac_employee_id')
            ->where('ac_employee_id', $id)
            ->get()->getRowArray();
    }

    public function getAllAoName()
    { #use in page create
        return $this->db->table("ao_cabang")
            ->select('ac_nama_ao, ac_id, ac_kode_cabang')
            ->where('ac_delete_at', null)
            ->get()->getResultArray();
    }

    public function getAllAoCabang($id)
    { #use in page create
        return $this->db->table("ao_cabang")
            ->select('ac_nama_ao, ac_id, ac_kode_cabang')
            ->where('ac_delete_at', null)
            ->where('ac_kode_cabang', $id)
            ->get()->getResultArray();
    }

    public function getAoCabangv1()
    {
        $cabang = $this->db->table("p_branch")
            ->select('pb_brncd, pb_brnnm, pb_target')
            ->get()->getResultArray();
        $nama_ao = array();
        $plafond = array();

        foreach ($cabang as &$row) {
            $kode_cabang = $row['pb_brncd'];
            $nama_ao[$kode_cabang] = $this->db->table('ao_cabang')->where('ac_kode_cabang', $kode_cabang)->countAllResults();
            $plafond_result = $this->db->table('t_ibi')->selectSum('ti_plafond')->where('ti_kode_cabang', $kode_cabang)->get()->getRowArray();
            $plafond[$kode_cabang] = isset($plafond_result['ti_plafond']) ? $plafond_result['ti_plafond'] : 0;
            $row['count_ao'] = $nama_ao[$kode_cabang];
            $row['count_plafond'] = $plafond[$kode_cabang];
        }
        unset($row); // unset the reference to the last element to avoid side-effects
        echo json_encode($cabang);
        return $cabang;
    }

    public function getAoCabang()
    {
        $cabang = $this->db->table("p_branch")
            ->select('pb_brncd, pb_brnnm, pb_target')
            ->get()->getResultArray();
        $result = array();
        foreach ($cabang as $row) {
            $kode_cabang = $row['pb_brncd'];
            $count_ao = $this->db->table('ao_cabang')->where('ac_kode_cabang', $kode_cabang)->countAllResults();

            $nasabah = $this->db->table('t_ibi')
                ->where('ac_kode_cabang', $kode_cabang);
            // pk cair start
            $plafond_pk_done = $this->db->table('t_ibi')
                ->selectSum('ti_plafond')
                ->where('ti_kode_cabang', $kode_cabang)
                ->where('ti_progress_id', '5')
                ->get()->getRowArray();

            $rek_plafond_pk_done = $this->db->table('t_progress')
                ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
                ->selectSum('tp_plafond')
                ->where('ti_kode_cabang', $kode_cabang)
                ->where('tp_progress_id', '5')
                ->get()->getRowArray();

            $count_pk_done =  $this->db->table('t_progress')
                ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
                ->where('ti_kode_cabang', $kode_cabang)
                ->where('tp_progress_id', '5')
                ->countAllResults();
            // pk cair end
            // pk hari ini start
            $plafond_pk = $this->db->table('t_ibi')
                ->selectSum('ti_plafond')
                ->where('ti_kode_cabang', $kode_cabang)
                ->where('ti_progress_id', '4')
                ->get()->getRowArray();

            $rek_plafond_pk = $this->db->table('t_progress')
                ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
                ->selectSum('tp_plafond')
                ->where('ti_kode_cabang', $kode_cabang)
                ->where('tp_progress_id', '4')
                ->get()->getRowArray();

            $count_pk =  $this->db->table('t_progress')
                ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
                ->where('ti_kode_cabang', $kode_cabang)
                ->where('tp_progress_id', '4')
                ->countAllResults();
            // pk hari ini end
            // SPPK start
            $plafond_sppk = $this->db->table('t_ibi')
                ->selectSum('ti_plafond')
                ->where('ti_kode_cabang', $kode_cabang)
                ->where('ti_progress_id', '3')
                ->get()->getRowArray();


            $rek_plafond_sppk =  $this->db->table('t_ibi')
                ->join('t_progress', 't_ibi.ti_id = t_progress.ti_id')
                ->selectSum('t_progress.tp_plafond')
                ->where('ti_kode_cabang', $kode_cabang)
                ->where('tp_progress_id', '3')
                ->get()->getRowArray();

            $count_sppk =  $this->db->table('t_progress')
                ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
                ->where('ti_kode_cabang', $kode_cabang)
                ->where('tp_progress_id', '3')
                ->countAllResults();
            // SPPk end

            // MAK start
            $plafond_mak = $this->db->table('t_ibi')
                ->where('ti_kode_cabang', $kode_cabang)
                ->where('ti_progress_id', '2')
                ->selectSum('ti_plafond')
                ->get()->getRowArray();



            $count_mak =  $this->db->table('t_progress')
                ->join('t_ibi', 't_ibi.ti_id = t_progress.ti_id')
                ->where('tp_progress_id', '2')
                ->where('ti_kode_cabang', $kode_cabang)
                ->countAllResults();
            // MAK end



            $pk_done = array(
                'plafond' => $plafond_pk_done['ti_plafond'] ?? '0.00',
                'rek_plafond' => $rek_plafond_pk_done['tp_plafond'] ?? '0.00',
                'count_pk_done' => $count_pk_done,
            );

            $pk_today = array(
                'plafond' => $plafond_pk['ti_plafond'] ?? '0.00',
                'rek_plafond' => $rek_plafond_pk['tp_plafond'] ?? '0.00',
                'count_pk' => $count_pk,
            );

            $sppk = array(
                'plafond' => $plafond_sppk['ti_plafond'] ?? '0.00',
                'rek_plafond' => $rek_plafond_sppk['tp_plafond'] ?? '0.00',
                'count_pk' => $count_sppk,
            );

            $mak = array(
                'plafond' => $plafond_mak['ti_plafond'] ?? '0.00',
                'count_pk' => $count_mak,
            );


            $row['count_ao'] = $count_ao;
            $row['pk_done'] = $pk_done;
            $row['pk_today'] = $pk_today;
            $row['sppk'] = $sppk;
            $row['mak'] = $mak;
            $result[] = $row;
        }

        return $result;
    }

    public function getNasabahCabang()
    {
        $cabang = $this->db->table("p_branch")
            ->select('pb_brncd, pb_brnnm, pb_target')
            ->get()->getResultArray();
        $result = array();
        foreach ($cabang as $row) {
            $kode_cabang = $row['pb_brncd'];
            $nasabah = $this->db->table('t_ibi')->where('ti_delete_at', null)->where('ti_kode_cabang', $kode_cabang)->select('ti_id, ti_kode_cabang,ti_progress_id ,ti_nama_calon_debitur,ti_plafond, ti_plan')->get()->getResultArray();
            $count_ao = $this->db->table('ao_cabang')->where('ac_kode_cabang', $kode_cabang)->countAllResults();
            $count_nasabah = $this->db->table('t_ibi')->where('ti_delete_at', null)->where('ti_kode_cabang', $kode_cabang)->countAllResults();
            $nasabahWithProgress = array();
            foreach ($nasabah as $item) {
                $idNasabah = $item['ti_id'];
                $progressNasabah = $item['ti_progress_id'];

                // Get sum of tp_plafond from t_progress table
                $plafondProgress = $this->db->table('t_progress')
                    ->select('tp_progress_id, tp_plafond, ti_id ')
                    ->where('ti_id', $idNasabah)
                    ->where('tp_progress_id', $progressNasabah)
                    ->get()->getRowArray();

                // Add the sum to the $item array

                $item['progress'] = $plafondProgress;
                $nasabahWithProgress[] = $item;
            }

            $row['count_nasabah'] = $count_nasabah;
            $row['count_ao'] = $count_ao;
            $row['nasabah'] = $nasabahWithProgress;
            $result[] = $row;
        }

        // echo json_encode($result);
        return $result;
    }

    public function getNasabahCabangFind($start_date, $end_date, $date_diff)
    {
        $cabang = $this->db->table("p_branch")
            ->select('pb_brncd, pb_brnnm, pb_target')
            ->get()->getResultArray();
        $result = array();
        foreach ($cabang as $row) {
            $kode_cabang = $row['pb_brncd'];
            $nasabah = $this->db->table('t_ibi')
                ->where('ti_delete_at', null)
                ->where("ti_tanggal_submit_dokumen BETWEEN '$start_date' AND '$end_date'")
                ->where('ti_kode_cabang', $kode_cabang)
                ->select('ti_id, ti_kode_cabang,ti_progress_id ,ti_nama_calon_debitur,ti_plafond, ti_plan')
                ->get()->getResultArray();

            $count_ao = $this->db->table('ao_cabang')->where('ac_kode_cabang', $kode_cabang)->countAllResults();
            $count_nasabah = $this->db->table('t_ibi')->where('ti_delete_at', null)->where('ti_kode_cabang', $kode_cabang)->countAllResults();
            $nasabahWithProgress = array();
            foreach ($nasabah as $item) {
                $idNasabah = $item['ti_id'];
                $progressNasabah = $item['ti_progress_id'];

                // Get sum of tp_plafond from t_progress table
                $plafondProgress = $this->db->table('t_progress')
                    ->select('tp_progress_id, tp_plafond, ti_id ')
                    ->where('ti_id', $idNasabah)
                    ->where('tp_progress_id', $progressNasabah)
                    ->get()->getRowArray();

                // Add the sum to the $item array

                $item['progress'] = $plafondProgress;
                $nasabahWithProgress[] = $item;
            }
            $row['pb_target'] = $row['pb_target'] * $date_diff;
            $row['count_nasabah'] = $count_nasabah;
            $row['count_ao'] = $count_ao;
            $row['nasabah'] = $nasabahWithProgress;
            $result[] = $row;
        }
        return $result;
    }

    public function getNasabahSingleCabang($kode_cabang)
    {
        $cabang = $this->db->table('p_branch')
            ->select('pb_brncd, pb_brnnm, pb_target')
            ->where('pb_brncd', $kode_cabang)->get()->getRowArray();
        $nasabah = $this->db->table('t_ibi')->where('ti_kode_cabang', $cabang['pb_brncd'])->select('ti_id, ti_kode_cabang,ti_progress_id ,ti_nama_calon_debitur,ti_plafond, ti_plan')->get()->getResultArray();
        $count_ao = $this->db->table('ao_cabang')->where('ac_kode_cabang', $cabang['pb_brncd'])->countAllResults();
        $count_nasabah = $this->db->table('t_ibi')->where('ti_delete_at', null)->where('ti_kode_cabang', $cabang['pb_brncd'])->countAllResults();
        $nasabahWithProgress = array();
        foreach ($nasabah as $item) {
            $idNasabah = $item['ti_id'];
            $progressNasabah = $item['ti_progress_id'];

            // Get sum of tp_plafond from t_progress table
            $plafondProgress = $this->db->table('t_progress')
                ->select('tp_progress_id, tp_plafond, ti_id ')
                ->where('ti_id', $idNasabah)
                ->where('tp_progress_id', $progressNasabah)
                ->get()->getRowArray();

            // Add the sum to the $item array

            $item['progress'] = $plafondProgress;
            $nasabahWithProgress[] = $item;
        }
        $result = [
            'pb_brncd' => $cabang['pb_brncd'],
            'pb_brnnm' => $cabang['pb_brnnm'],
            'pb_target' => $cabang['pb_target'],
            'count_nasabah' => $count_nasabah,
            'count_ao' => $count_ao,
            'nasabah' => $nasabahWithProgress
        ];

        return $result;
    }

    public function getNasabahSingleCabangFind($kode_cabang, $start_date, $end_date, $date_diff)
    {
        $cabang = $this->db->table('p_branch')
            ->select('pb_brncd, pb_brnnm, pb_target')
            ->where('pb_brncd', $kode_cabang)->get()->getRowArray();
        $nasabah = $this->db->table('t_ibi')
            ->where('ti_kode_cabang', $cabang['pb_brncd'])
            ->where("ti_tanggal_submit_dokumen BETWEEN '$start_date' AND '$end_date'")
            ->select('ti_id, ti_kode_cabang,ti_progress_id ,ti_nama_calon_debitur,ti_plafond, ti_plan')
            ->get()->getResultArray();
        $count_ao = $this->db->table('ao_cabang')->where('ac_kode_cabang', $cabang['pb_brncd'])->countAllResults();
        $count_nasabah = $this->db->table('t_ibi')->where('ti_delete_at', null)->where('ti_kode_cabang', $cabang['pb_brncd'])->countAllResults();
        $nasabahWithProgress = array();
        foreach ($nasabah as $item) {
            $idNasabah = $item['ti_id'];
            $progressNasabah = $item['ti_progress_id'];

            // Get sum of tp_plafond from t_progress table
            $plafondProgress = $this->db->table('t_progress')
                ->select('tp_progress_id, tp_plafond, ti_id ')
                ->where('ti_id', $idNasabah)
                ->where('tp_progress_id', $progressNasabah)
                ->get()->getRowArray();

            // Add the sum to the $item array

            $item['progress'] = $plafondProgress;
            $nasabahWithProgress[] = $item;
        }
        $result = [
            'pb_brncd' => $cabang['pb_brncd'],
            'pb_brnnm' => $cabang['pb_brnnm'],
            'pb_target' => $cabang['pb_target'] * $date_diff,
            'count_nasabah' => $count_nasabah,
            'count_ao' => $count_ao,
            'nasabah' => $nasabahWithProgress
        ];

        return $result;
    }


    public function getAoCabang2()
    {
        $cabang = $this->db->table("p_branch")
            ->select('pb_brncd, pb_brnnm, pb_target')
            ->get()->getResultArray();
        $result = array();
        foreach ($cabang as $row) {
            $kode_cabang = $row['pb_brncd'];
            $count_ao = $this->db->table('ao_cabang')->where('ac_kode_cabang', $kode_cabang)->countAllResults();

            $nasabah = $this->db->table('t_ibi')
                ->where('ti_kode_cabang', $kode_cabang)
                ->select('ti_nama_calon_debitur, ti_kode_cabang, ti_plafond, ti_id, ti_progress_id')
                ->get()
                ->getResultArray();
            foreach ($nasabah as $item) {
                $idNasabah = $item['ti_id'];
                $progNasabah = $item['ti_progress_id'];

                $progressNasabah = $this->db->table('t_ibi')
                    ->join('t_progress', 't_progress.ti_id = t_ibi.ti_id')
                    // ->selectSum('tp_plafond')
                    ->where('t_progress.ti_id', $idNasabah)
                    ->where('ti_kode_cabang', $kode_cabang)
                    ->where('tp_progress_id', $progNasabah)
                    ->get()->getResultArray();
            }
            $row['progressNasabah'] = $progressNasabah;
            $row['count_ao'] = $count_ao;
            $row['nasabah'] = $nasabah;
            $result[] = $row;
        }

        return $result;
    }

    public function getBusinessCd($id)
    {
        return $this->db->table('ao_cabang')
            ->select('ac_id, ac_businesscd')
            ->where('ac_id', $id)
            ->get()->getRowArray();
    }

    public function getAoCountByBranch($branchCode)
    {
        return $this->db->table('ao_cabang')
            ->where('ac_kode_cabang', $branchCode)
            ->countAllResults();
    }
}
