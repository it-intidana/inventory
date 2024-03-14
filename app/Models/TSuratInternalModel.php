<?php

namespace App\Models;

use CodeIgniter\Model;

class TSuratInternalModel extends Model
{
    protected $table = 't_surat_internal';
    protected $primaryKey = 'tsi_id';

    protected $defaultConditions = ['tsi_deleted_at' => null];
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $allowedFields = [
        'tsi_nomor',
        'tsi_perihal',
        'tsi_status',
        'tsi_divisi',
        'tsi_diminta_oleh',
        'tsi_created_at',
        'tsi_updated_at',
        'tsi_date',
        'tsi_user_id'
    ];
    protected $useTimestamps = true;
    protected $deletedField = 'tsi_deleted_at';
    protected $createdField = 'tsi_created_at';
    protected $updatedField  = 'tsi_updated_at';

    public function divisiRequest($id)
    {
        $data = $this->db->table('t_surat_internal')
            ->select('tsi_perihal,tsi_id,tsi_nomor, tsi_status  ,tsi_diminta_oleh, pc_descrip')
            ->where('tsi_id', $id)
            ->where($this->defaultConditions)
            ->join('p_common', 'p_common.pc_fieldcd = t_surat_internal.tsi_divisi')
            ->get()
            ->getRowArray();

        $words = explode(' ', $data['tsi_diminta_oleh']);

        $initials = '';
        foreach ($words as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }
        $data['initial'] = $initials;
        return $data;
    }

    public function list($status)
    {
        $data = $this->db->table('t_surat_internal')
            ->select('tsi_perihal,tsi_diminta_oleh, tsi_id,tsi_nomor, tsi_status, tsi_diminta_oleh, pc_descrip, tsi_created_at, tsi_date')
            ->join('p_common', 'p_common.pc_fieldcd = t_surat_internal.tsi_divisi')
            ->whereIn('tsi_status', $status)
            ->where($this->defaultConditions)
            ->orderBy('FIELD(tsi_status, "0","1")', '', false) // custom order
            ->orderBy('tsi_nomor', 'DESC')
            ->get()
            ->getResultArray();

        return $data;
    }

    public function listPeminjamUser($status, $id)
    {
        $data = $this->db->table('t_surat_internal')
            ->select('tsi_perihal,tsi_diminta_oleh, tsi_id,tsi_nomor, tsi_status, tsi_diminta_oleh, pc_descrip, tsi_created_at, tsi_date')
            ->join('p_common', 'p_common.pc_fieldcd = t_surat_internal.tsi_divisi')
            ->whereIn('tsi_status', $status)
            ->where('tsi_user_id', $id)
            ->where($this->defaultConditions)
            ->orderBy('FIELD(tsi_status, "0","1")', '', false) // custom order
            ->orderBy('tsi_nomor', 'DESC')
            ->get()
            ->getResultArray();

        return $data;
    }


    public function lapor($status, $id, $department)
    {
        if (in_array($department, ['0000', '0006'])) {
            $data = $this->db->table('t_surat_internal')
                ->select('tsi_perihal,tsi_diminta_oleh, tsi_id,tsi_nomor, tsi_status, tsi_diminta_oleh, pc_descrip, tsi_created_at, tsi_date')
                ->join('p_common', 'p_common.pc_fieldcd = t_surat_internal.tsi_divisi')
                ->whereIn('tsi_status', $status)
                ->where($this->defaultConditions)
                ->orderBy('tsi_updated_at', 'DESC')
                ->orderBy('tsi_nomor', 'DESC')
                ->get()
                ->getResultArray();
        } else {
            $data = $this->db->table('t_surat_internal')
                ->select('tsi_perihal,tsi_diminta_oleh, tsi_id,tsi_nomor, tsi_status, tsi_diminta_oleh, pc_descrip, tsi_created_at, tsi_date')
                ->join('p_common', 'p_common.pc_fieldcd = t_surat_internal.tsi_divisi')
                ->whereIn('tsi_status', $status)
                ->where('tsi_user_id', $id)
                ->where($this->defaultConditions)
                ->orderBy('tsi_updated_at', 'DESC')
                ->orderBy('tsi_nomor', 'DESC')
                ->get()
                ->getResultArray();
        }
        return $data;
    }

    public function getSuratInternalByDateRange($startDate, $endDate, $status, $id, $department)
    {
        $suratInternals = $this->where('tsi_date >=', $startDate)
            ->where('tsi_date <=', $endDate);

        if (!in_array($department, ['0000', '0006'])) {
            $suratInternals->where('tsi_user_id', $id);
        }
        if (!empty($status)) {
            if ($status == 'Semua') {
                $suratInternals = $suratInternals->whereIn('tsi_status', [1, 2]);
            } else {
                $suratInternals = $suratInternals->where('tsi_status', $status);
            }
        }

        $suratInternals = $suratInternals->join('p_common', 'p_common.pc_fieldcd = t_surat_internal.tsi_divisi')
            ->select('tsi_perihal,tsi_diminta_oleh, tsi_id,tsi_nomor, tsi_status, tsi_diminta_oleh, pc_descrip, tsi_created_at, tsi_date')
            ->orderBy('tsi_updated_at', 'DESC')
            ->findAll();

        return $suratInternals;
    }

    public function reqBatal()
    {
        $data = $this->db->table('t_surat_internal')
            ->select('tsi_perihal,tsi_diminta_oleh, tsi_id,tsi_nomor, tsi_status  ,tsi_diminta_oleh, pc_descrip')
            ->join('p_common', 'p_common.pc_fieldcd = t_surat_internal.tsi_divisi')
            ->where('tsi_status', 3)
            ->where($this->defaultConditions)
            ->orderBy('FIELD(tsi_status, "0", "1")', '', false) // custom order
            ->orderBy('tsi_nomor', 'DESC')
            ->get()
            ->getResultArray();

        return $data;
    }

    public function lastNomorSurat()
    {
        $data = $this->db->table('t_surat_internal')
            ->select('tsi_nomor')
            ->where($this->defaultConditions)
            ->where('tsi_nomor !=', null)
            ->orderBy('tsi_nomor', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        return $data;
    }
}
