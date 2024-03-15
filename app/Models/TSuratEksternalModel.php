<?php

namespace App\Models;

use CodeIgniter\Model;

class TSuratEksternalModel extends Model
{
    protected $table = 't_surat_eksternal';
    protected $primaryKey = 'tse_id';
    protected $defaultConditions = ['tse_deleted_at' => null];
    protected $useSoftDeletes = true;
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'tse_nomor',
        'tse_perihal',
        'tse_status',
        'tse_divisi',
        'tse_diminta_oleh',
        'tse_created_at',
        'tse_date',
        'tse_user_id'
    ];
    protected $useTimestamps = true;
    protected $deletedField  = 'tse_deleted_at';
    protected $createdField = 'tse_created_at';
    protected $updatedField  = 'tse_updated_at';

    public function divisiRequest($id)
    {
        $data = $this->db->table('t_surat_eksternal')
            ->select('tse_perihal,tse_id,tse_nomor, tse_status, tse_diminta_oleh, pc_descrip')
            ->where('tse_id', $id)
            ->where($this->defaultConditions)
            ->join('p_common', 'p_common.pc_fieldcd = t_surat_eksternal.tse_divisi')
            ->get()
            ->getRowArray();

        $words = explode(' ', $data['tse_diminta_oleh']);

        $initials = '';
        foreach ($words as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }
        $data['initial'] = $initials;
        return $data;
    }

    public function list($status)
    {
        $data = $this->db->table('t_surat_eksternal')
            ->select('tse_perihal,tse_diminta_oleh, tse_id,tse_nomor, tse_status  ,tse_diminta_oleh, pc_descrip, tse_created_at, tse_date')
            ->join('p_common', 'p_common.pc_fieldcd = t_surat_eksternal.tse_divisi')
            ->whereIn('tse_status', $status)
            ->where($this->defaultConditions)
            ->orderBy('FIELD(tse_status, "0","1")', '', false) // custom order
            ->orderBy('tse_nomor', 'DESC')
            ->get()
            ->getResultArray();

        return $data;
    }

    public function listPeminjamUser($status, $id)
    {
        $data = $this->db->table('t_surat_eksternal')
            ->select('tse_perihal,tse_diminta_oleh, tse_id,tse_nomor, tse_status  ,tse_diminta_oleh, pc_descrip, tse_created_at, tse_date')
            ->join('p_common', 'p_common.pc_fieldcd = t_surat_eksternal.tse_divisi')
            ->whereIn('tse_status', $status)
            ->where('tse_user_id', $id)
            ->where($this->defaultConditions)
            ->orderBy('FIELD(tse_status, "0","1")', '', false) // custom order
            ->orderBy('tse_nomor', 'DESC')
            ->get()
            ->getResultArray();

        return $data;
    }

    public function lapor($status, $id, $department)
    {
        if (in_array($department, ['0000', '0006'])) {
            $data = $this->db->table('t_surat_eksternal')
                ->select('tse_perihal,tse_diminta_oleh, tse_id,tse_nomor, tse_status  ,tse_diminta_oleh, pc_descrip, tse_created_at, tse_date')
                ->join('p_common', 'p_common.pc_fieldcd = t_surat_eksternal.tse_divisi')
                ->whereIn('tse_status', $status)
                ->where($this->defaultConditions)
                ->orderBy('tse_updated_at', 'DESC')
                ->orderBy('tse_nomor', 'DESC')
                ->get()
                ->getResultArray();
        } else {
            $data = $this->db->table('t_surat_eksternal')
                ->select('tse_perihal,tse_diminta_oleh, tse_id,tse_nomor, tse_status  ,tse_diminta_oleh, pc_descrip, tse_created_at, tse_date')
                ->join('p_common', 'p_common.pc_fieldcd = t_surat_eksternal.tse_divisi')
                ->whereIn('tse_status', $status)
                ->where('tse_user_id', $id)
                ->where($this->defaultConditions)
                ->orderBy('tse_updated_at', 'DESC')
                ->orderBy('tse_nomor', 'DESC')
                ->get()
                ->getResultArray();
        }
        return $data;
    }

    public function getSuratEksternalByDateRange($startDate, $endDate, $status, $id, $department)
    {
        $suratEksternals = $this->where('tse_date >=', $startDate)
            ->where('tse_status !=', 3)
            ->where('tse_date <=', $endDate);

        if (!in_array($department, ['0000', '0006'])) {
            $suratEksternals->where('tse_user_id', $id);
        }

        if (!empty($status)) {
            if ($status == 'Semua') {
                $suratEksternals = $suratEksternals->whereIn('tse_status', [1, 2]);
            } else {
                $suratEksternals = $suratEksternals->where('tse_status', $status);
            }
        }

        $suratEksternals = $suratEksternals->join('p_common', 'p_common.pc_fieldcd = t_surat_eksternal.tse_divisi')
            ->orderBy('tse_updated_at', 'DESC')
            ->select('tse_perihal,tse_diminta_oleh, tse_id,tse_nomor, tse_status, tse_diminta_oleh, pc_descrip, tse_created_at, tse_date')
            ->findAll();

        return $suratEksternals;
    }

    public function lastNomorSurat()
    {
        $data = $this->db->table('t_surat_eksternal')
            ->select('tse_nomor')
            ->where($this->defaultConditions)
            ->where('tse_nomor !=', null)
            ->orderBy('tse_nomor', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        return $data;
    }
}
