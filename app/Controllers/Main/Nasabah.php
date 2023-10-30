<?php

namespace App\Controllers\Main;

use App\Controllers\BaseController;
use App\Models\AOCabangModel;
use App\Models\PBranchModel;
use App\Models\PCommonModel;
use App\Models\RCompareModel;
use App\Models\TIbiModel;
use App\Models\TIndividuDetailModel;
use App\Models\TManajemenPerusahaanModel;
use App\Models\TProgressModel;
use App\Models\TSlikModel;

class Nasabah extends BaseController
{
  protected $tIbi;
  protected $tCommon;
  protected $tProgress;
  protected $tCabang;
  protected $tIndividuDetail;
  protected $tManajemenPerusahaan;
  protected $tSlik;
  protected $tAo;
  protected $rCompare;
  protected $userName;
  protected $title;
  protected $userCabang;

  public function __construct()
  {
    $this->tIbi = new TIbiModel();
    $this->tCommon = new PCommonModel();
    $this->tProgress = new TProgressModel();
    $this->tCabang = new PBranchModel();
    $this->tIndividuDetail = new TIndividuDetailModel();
    $this->tManajemenPerusahaan = new TManajemenPerusahaanModel();
    $this->tSlik = new TSlikModel();
    $this->tAo = new AOCabangModel();
    $this->rCompare = new RCompareModel();
    $this->userName = session()->get('user_name');
    $this->title =  "Nasabah";
    $this->userCabang = session()->get('user_cabang');
  }

  public function index()
  {
    if (
      session()->get('user_department') == "0017_1" || session()->get('user_department') == "0013" ||
      session()->get('user_department') == "0000"
    ) {
      if ($this->userCabang == "001") {
        $data = [
          'nasabah' => $this->tIbi->getNasabah(),
          'title' => $this->title,
        ];
      } else {
        $data = [
          'nasabah' => $this->tIbi->getNasabahCabang($this->userCabang),
          'title' => $this->title,
        ];
      }

      return view('pages/main/nasabah/index', $data);
    } else {
      return view('errors/html/error_404');
    }
  }

  public function create()
  {
    if (
      session()->get('user_department') == "0017_1" || session()->get('user_department') == "0013" ||
      session()->get('user_department') == "0000"
    ) {
      if ($this->userCabang == "001") {
        $data = [
          'title' => $this->title,
          'branch' => $this->tCabang->getAllBranchName(),
          'ao' => $this->tAo->getAllAoName(),
          'usaha' => $this->tCommon->getAllJenisUsaha(),
          'status' => $this->tCommon->getAllStatusCredit(),
          'kota' => $this->tCommon->getAllKota(),
          'gender' => $this->tCommon->getAllGender(),
          'jenis' => $this->tCommon->getAllJenisNasabah(),
          'plan' => $this->tCommon->getAllPlan(),
        ];
      } else {
        $data = [
          'title' => $this->title,
          'branch' => $this->tCabang->getAllBranchName(),
          'ao' => $this->tAo->getAllAoCabang($this->userCabang),
          'usaha' => $this->tCommon->getAllJenisUsaha(),
          'status' => $this->tCommon->getAllStatusCredit(),
          'kota' => $this->tCommon->getAllKota(),
          'gender' => $this->tCommon->getAllGender(),
          'jenis' => $this->tCommon->getAllJenisNasabah(),
          'plan' => $this->tCommon->getAllPlan(),
        ];
      }
      return view('pages/main/nasabah/create', $data);
    } else {
      return view('errors/html/error_404');
    }
  }

  public function save()
  {
    helper(['form', 'url']);

    $common_rules = $this->getCommonRules();

    list($validation, $date_birth_nasabah, $gender, $endProg, $date_change) = $this->validateDataNasabah($common_rules);

    if (!$validation) {
      return $this->showValidationErrors();
    } else {
      $jenis_nasabah = $this->request->getVar('jenis_nasabah');
      $dataTI = $this->prepareDataTI($endProg, $date_birth_nasabah, $gender, $date_change, $jenis_nasabah);
      $this->tIbi->db->transBegin();
      $insert_id = $this->tIbi->insert($dataTI);
      $this->insertProgressData($endProg, $insert_id);
      $this->insertIndividuDetails($insert_id, $jenis_nasabah);
      $this->insertSlikData($insert_id, $jenis_nasabah);
      if ($this->tIbi->transStatus() === false) {
        $this->tIbi->transRollback();
        session()->setFlashdata('error', 'Gagal melakukan pengajuan nasabah');
        return redirect()->to(base_url('nasabah'));
      } else {
        $this->tIbi->transCommit();
        session()->setFlashdata('message', 'Berhasil menambahkan pengajuan nasabah');
        return redirect()->to(base_url('nasabah'));
      }
    }
  }

  private function getCommonRules()
  {
    return [
      'cabang' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Pilih Cabang.'
        ]
      ],
      'kode_nama_ao' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Pilih AO.'
        ]
      ],
      'usaha' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Pilih Jenis Usaha.'
        ]
      ],
      'keterangan' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Masukkan keterangan.'
        ]
      ],
      'status' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Pilih status.'
        ]
      ],
      'jenis_nasabah' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Pilih jenis nasabah'
        ]
      ],
      'plan' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Pilih jenis IA/IA+'
        ]
      ],
      'tgl_pengajuan' => [
        'rules' => 'required|date_not_future',
        'errors' => [
          'required' => 'Masukkan tanggal pengajuan',
          'date_not_future' => 'Masukkan tanggal saat ini atau sebelumnya.'
        ]
      ],
    ];
  }

  private function validateDataNasabah($common_rules)
  {
    $validation = false;
    $date_birth_nasabah = null;
    $gender = null;
    $date_change = null;
    $endProg = 1;

    if ($this->request->getVar('jenis_nasabah') == 'JN01') {
      $validation = $this->validate(array_merge($common_rules, [
        // Define rules jenis nasbah individu
        'nomor_id' => [
          'rules'  => 'required|is_unique[t_ibi.ti_nomor_id]|is_unique[m_blacklist.mb_nomor_id,mb_progress_id,6]',
          'errors' => [
            'required' => 'Masukkan Nomor Id.',
            'is_unique' => 'Nomor ID sudah terdaftar'
          ]
        ],
        'nama_calon_debitur' => [
          'rules'  => 'required',
          'errors' => [
            'required' => 'Masukkan Nama Calon Debitur.'
          ]
        ],
        'plafond' => [
          'rules'  => 'required',
          'errors' => [
            'required' => 'Masukkan Plafond.'
          ]
        ],
        'domisili' => [
          'rules' => 'required',
          'errors' => [
            'required' => 'Pilih kota domisili'
          ]
        ],
        'birth' => [
          'rules'  => 'required|date_not_future',
          'errors' => [
            'required' => 'Masukkan tanggal lahir',
            'date_not_future' => 'Masukkan tanggal saat ini atau sebelumnya.'
          ]
        ],
        'gender' => [
          'rules' => 'required',
          'errors' => [
            'required' => 'Pilih jenis kelamin'
          ],
        ],
      ]));
      if ($validation) {
        $date = str_replace('/', '-', $this->request->getVar('birth'));
        $date_birth_nasabah =  date("Y-m-d", strtotime($date));
        $gender = $this->request->getVar('gender');
      }
    } else {
      $validation = $this->validate(array_merge($common_rules, [
        'p_nama_calon_debitur' => [
          'rules'  => 'required',
          'errors' => [
            'required' => 'Masukkan Nama Perusahaan.'
          ]
        ],
        'p_nomor_npwp' => [
          'rules'  => 'required|is_unique[t_ibi.ti_nomor_id]|is_unique[m_blacklist.mb_nomor_id,mb_progress_id,6]',
          'errors' => [
            'required' => 'Masukkan Nomor NPWP.',
            'is_unique' => 'Nomor NPWP sudah terdaftar'
          ]
        ],
      ]));
      $date_birth_nasabah;
      $gender;
    }

    if ($this->request->getVar('plan') == 'IA_P') {
      // Define rules nasabah plan IA +
      $validation = $this->validate(array_merge($common_rules, [
        'date_change' => [
          'rules' => 'required|date_not_future',
          'errors' => [
            'date_not_future' => 'Masukkan tanggal saat ini atau sebelumnya.',
            'required' => 'Masukkan tanggal perubahan IA+'
          ]
        ],
      ]));

      if ($validation) {
        $rplc_date_change = str_replace('/', '-',  $this->request->getVar('date_change'));
        $date_change =  date("Y-m-d", strtotime($rplc_date_change));
        $endProg = "1A"; //label for IA+
      }
    } else {
      $validation = $this->validate($common_rules);
      $date_change;
      $endProg;
    }
    return [$validation, $date_birth_nasabah, $gender, $endProg, $date_change];
  }

  private function showValidationErrors()
  {
    if ($this->userCabang == '001') {
      $data = [
        'title' => $this->title,
        'validation' => $this->validator,
        'branch' => $this->tCabang->getAllBranchName(),
        'ao' => $this->tAo->getAllAoName(),
        'usaha' => $this->tCommon->getAllJenisUsaha(),
        'status' => $this->tCommon->getAllStatusCredit(),
        'kota' => $this->tCommon->getAllKota(),
        'gender' => $this->tCommon->getAllGender(),
        'jenis' => $this->tCommon->getAllJenisNasabah(),
        'plan' => $this->tCommon->getAllPlan(),
      ];
    } else {
      $data = [
        'title' => $this->title,
        'validation' => $this->validator,
        'branch' => $this->tCabang->getAllBranchName(),
        'ao' => $this->tAo->getAllAoCabang($this->userCabang),
        'usaha' => $this->tCommon->getAllJenisUsaha(),
        'status' => $this->tCommon->getAllStatusCredit(),
        'kota' => $this->tCommon->getAllKota(),
        'gender' => $this->tCommon->getAllGender(),
        'jenis' => $this->tCommon->getAllJenisNasabah(),
        'plan' => $this->tCommon->getAllPlan(),
      ];
    }
    return view('pages/main/nasabah/create', $data);
  }

  private function prepareDataTI($endProg, $date_birth_nasabah, $gender, $date_change, $jenis_nasabah)
  {
    $var_date_pengajuan = $this->request->getVar('tgl_pengajuan');
    $date_pengajuan = date("Y-m-d", strtotime(str_replace('/', '-', $var_date_pengajuan)));

    $rt = $this->request->getVar('in_rt');
    $rw = $this->request->getVar('in_rw');
    $rt_rw = "RT " . $rt . " / RW   " . $rw;

    $file_foto_id = $this->request->getFile('in_foto_id');
    $file_form_slik = $this->request->getFile('in_form_slik');

    if ($file_foto_id->getError() == 4) {
      $foto_id = null;
    } else {
      $foto_id = $file_foto_id->getName();
      $file_foto_id->move('doc/', $foto_id);
    }

    if ($file_form_slik->getError() == 4) {
      $form_slik = null;
    } else {
      $form_slik = $file_form_slik->getName();
      $file_form_slik->move('doc/', $form_slik);
    }


    $dataTI = [
      "ti_kode_cabang" => $this->request->getVar('cabang'),
      "ti_kode_nama_ao" => $this->request->getVar('kode_nama_ao'),
      "ti_jns_usaha" => $this->request->getVar('usaha'),
      'ti_plan' => $this->request->getVar('plan'),
      'ti_chg_iap' => $date_change,
      'ti_jenis_nasabah' => $jenis_nasabah,
      "ti_status_credit" => $this->request->getVar('status'),
      'ti_tanggal_submit_dokumen' => $date_pengajuan,
      'ti_keterangan' => $this->request->getVar('keterangan'),
      'ti_status' => "A",
    ];

    if ($jenis_nasabah == 'JN001') {
      $dataTI += [
        "ti_nomor_id" => $this->request->getVar('nomor_id'),
        "ti_nama_calon_debitur" => $this->request->getVar('nama_calon_debitur'),
        "ti_businesscd" => $this->tAo->getBusinessCd($this->request->getVar('kode_nama_ao'))['ac_businesscd'],
        "ti_plafond" => (int)str_replace(',', '', $this->request->getVar('plafond')),
        "ti_progress_id" => $endProg,
        "ti_userid" => session()->get('user_id'),
        "ti_useride" => ucwords($this->userName),
        'ti_date_of_birth' => $date_birth_nasabah,
        'ti_gender' => $gender,
        'ti_domisili' => $this->request->getVar('domisili'),
        'ti_no_npwp' => $this->request->getVar('in_nomor_npwp'),
        'ti_alamat' => $this->request->getVar('in_alamat'),
        'ti_rt_rw' => $rt_rw,
        'ti_provinsi' => $this->request->getVar('in_provinsi'),
        'ti_kecamatan' => $this->request->getVar('in_kecamatan'),
        'ti_kelurahan' => $this->request->getVar('in_kelurahan'),
        'ti_kode_pos' => $this->request->getVar('in_kode_pos'),
        'ti_status_pernikahan' => $this->request->getVar('in_status_pernikahan'),
        'ti_foto_id' => $foto_id,
        'ti_form_slik' => $form_slik,
      ];
    } else {
      $var_date_pendirian = $this->request->getVar('p_tanggal_pendirian');
      $date_pendirian = date("Y-m-d", strtotime(str_replace('/', '-', $var_date_pendirian)));
      $dataTI += [
        "ti_nama_calon_debitur" => $this->request->getVar('p_nama_calon_debitur'),
        "ti_businesscd" => $this->tAo->getBusinessCd($this->request->getVar('kode_nama_ao'))['ac_businesscd'],
        "ti_plafond" => (int)str_replace(',', '', $this->request->getVar('p_plafond')),
        "ti_domisili" => $this->request->getVar('p_domisili'),
        "ti_progress_id" => $endProg,
        "ti_userid" => session()->get('user_id'),
        "ti_useride" => ucwords($this->userName),
        'ti_tanggal_pendirian' => $date_pendirian,
        'ti_no_akta_pendirian' => $this->request->getVar('p_no_akta_pendirian'),
        'ti_no_npwp' => $this->request->getVar('p_nomor_npwp'),
        'ti_nomor_id' => $this->request->getVar('p_nomor_npwp'),
        'ti_no_tlp' => $this->request->getVar('p_no_tlp'),
        'ti_no_hp_pic' => $this->request->getVar('p_no_hp_pic'),
      ];
    }


    return $dataTI;
  }

  private function insertProgressData($endProg, $insert_id)
  {
    $dataTP = [
      'ti_id' => $insert_id,
      'tp_progress_id' => $endProg,
      'tp_businesscd' => $this->tAo->getBusinessCd($this->request->getVar('kode_nama_ao'))['ac_businesscd'],
      'tp_plafond' => (int)str_replace(',', '', $this->request->getVar('plafond')),
      "tp_useride" => ucwords($this->userName),
      "tp_status" => "A",
      'tp_keterangan' => $this->request->getVar('keterangan'),
    ];

    $this->tProgress->insert($dataTP);
  }

  private function insertIndividuDetails($insert_id, $jenis_nasabah)
  {
    $var = $this->request->getVar();
    $files = $this->request->getFiles();

    if ($jenis_nasabah == 'JN01') {
      if (isset($var['tid_nomor_id']) && is_array($var['tid_nomor_id'])) {
        foreach ($var['tid_nomor_id'] as $i => $tid_nomor_id) {
          if (!empty($tid_nomor_id)) {
            $name_foto_id = null;
            $name_form_slik = null;

            $var_tid_birth = str_replace('/', '-',  $var['tid_date_of_birth'][$i]);
            $tid_birth =  date("Y-m-d", strtotime($var_tid_birth));

            if (isset($files['tid_foto_id'][$i])) {
              $file_foto_id = $files['tid_foto_id'][$i];

              if ($file_foto_id->getError() == 4) {
                $name_foto_id;
              } else {
                $name_foto_id = $file_foto_id->getName();
                $file_foto_id->move('doc/', $name_foto_id);
              }

              $file_form_slik = $files['tid_form_slik'][$i];

              if ($file_form_slik->getError() == 4) {
                $name_form_slik;
              } else {
                $name_form_slik = $file_form_slik->getName();
                $file_form_slik->move('doc/', $name_form_slik);
              }
            }


            $dataTID = [
              'ti_id' => $insert_id,
              'tid_nomor_id' => $tid_nomor_id,
              'tid_nama_lengkap' => $var['tid_nama_lengkap'][$i],
              'tid_date_of_birth' => $tid_birth,
              'tid_hub_nasabah' => $var['tid_hub_nasabah'][$i],
              'tid_nomor_hp' => $var['tid_nomor_hp'][$i],
              'tid_foto_id' => $name_foto_id,
              'tid_form_slik' => $name_form_slik,

            ];

            $this->tIndividuDetail->insert($dataTID);
          }
        }
      }
    } else {
      if (isset($var['tmp_nomor_id']) && is_array($var['tmp_nomor_id'])) {
        foreach ($var['tmp_nomor_id'] as $i => $tmp_nomor_id) {
          if (!empty($tmp_nomor_id)) {
            $name_foto_id = null;
            $name_form_slik = null;

            $var_tmp_birth = str_replace('/', '-',  $var['tmp_date_of_birth'][$i]);
            $tmp_birth =  date("Y-m-d", strtotime($var_tmp_birth));

            if (isset($files['tmp_foto_id'][$i])) {
              $file_foto_id = $files['tmp_foto_id'][$i];

              if ($file_foto_id->getError() == 4) {
                $name_foto_id;
              } else {
                $name_foto_id = $file_foto_id->getName();
                $file_foto_id->move('doc/', $name_foto_id);
              }

              $file_form_slik = $files['tmp_form_slik'][$i];

              if ($file_form_slik->getError() == 4) {
                $name_form_slik;
              } else {
                $name_form_slik = $file_form_slik->getName();
                $file_form_slik->move('doc/', $name_form_slik);
              }
            }


            $dataTMP = [
              'ti_id' => $insert_id,
              'tmp_nomor_id' => $tmp_nomor_id,
              'tmp_nama_lengkap' => $var['tmp_nama_lengkap'][$i],
              'tmp_date_of_birth' => $tmp_birth,
              'tmp_jabatan' => $var['tmp_jabatan'][$i],
              'tmp_foto_id' => $name_foto_id,
              'tmp_form_slik' => $name_form_slik,

            ];

            $this->tManajemenPerusahaan->insert($dataTMP);
          }
        }
      }
    }
  }


  private function insertSlikData($insert_id, $jenis_nasabah)
  {
    $var = $this->request->getVar();
    $files = $this->request->getFiles();

    if ($jenis_nasabah == 'JN01') {
      if (isset($var['ts_hub_nasabah']) && is_array($var['ts_hub_nasabah'])) {
        foreach ($var['ts_hub_nasabah'] as $i => $ts_hub_nasabah) {
          if (!empty($ts_hub_nasabah)) {
            if (isset($files['ts_attachments'][$i])) {
              $i_file = $files['ts_attachments'][$i];

              if ($i_file->getError() == 4) {
                $i_attachment_name = null;
              } else {
                $i_attachment_name = $i_file->getName();
                $i_file->move('doc/', $i_attachment_name);
              }
            }
            $dataTSI = [
              'ti_id' => $insert_id,
              'ts_hub_nasabah' => $ts_hub_nasabah,
              'ts_filename' => $i_attachment_name,
            ];

            $this->tSlik->insert($dataTSI);
          }
        }
      }
    } else {
      if (isset($var['ts_jabatan']) && is_array($var['ts_jabatan'])) {
        foreach ($var['ts_jabatan'] as $i => $ts_jabatan) {
          if (!empty($ts_jabatan)) {
            if (isset($files['ts_attachments_p'][$i])) {
              $p_file = $files['ts_attachments_p'][$i];

              if ($p_file->getError() == 4) {
                $p_attachment_name = null;
              } else {
                $p_attachment_name = $p_file->getName();
                $p_file->move('doc/', $p_attachment_name);
              }
            }
            $dataTSP = [
              'ti_id' => $insert_id,
              'ts_jabatan' => $ts_jabatan,
              'ts_filename' => $p_attachment_name,
            ];

            $this->tSlik->insert($dataTSP);
          }
        }
      }
    }
  }

  public function edit($id)
  {
    if (
      session()->get('user_department') == "0017_1" || session()->get('user_department') == "0013" ||
      session()->get('user_department') == "0000"
    ) {
      $data = array(
        'nasabah' => $this->tIbi->find($id),
        'title' => $this->title,
        'branch' => $this->tCabang->getAllBranchName(),
        'ao' => $this->tAo->getAllAoName(),
        'usaha' => $this->tCommon->getAllJenisUsaha(),
        'status' => $this->tCommon->getAllStatusCredit(),
        'kota' => $this->tCommon->getAllKota(),
        'gender' => $this->tCommon->getAllGender(),
        'jenis' => $this->tCommon->getAllJenisNasabah(),
        'plan' => $this->tCommon->getAllPlan(),
      );
      return view('pages/main/nasabah/edit', $data);
    } else {
      return view('errors/html/error_404');
    }
  }

  public function update($id)
  {
    $action = $this->request->getVar('action');

    $tpID = $this->tProgress->getTpIDNasabah($id);
    $nasabah = $this->tIbi->find($id);
    $original_value = $nasabah['ti_nomor_id'];

    if ($this->request->getVar('nomor_id') != $original_value) {
      $is_unique = '|is_unique[t_ibi.ti_nomor_id]';
    } else {
      $is_unique = '';
    }

    helper(['form', 'url']);

    $common_rules = [
      'nomor_id' => [
        'rules'  => 'required' . $is_unique,
        'errors' => [
          'required' => 'Masukkan Nomor Id.',
          'is_unique' => 'Nomor ID sudah terdaftar'
        ]
      ],
      'cabang' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Pilih Cabang.'
        ]
      ],
      'kode_nama_ao' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Pilih AO.'
        ]
      ],
      'usaha' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Pilih Jenis Usaha.'
        ]
      ],
      'keterangan' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Masukkan keterangan.'
        ]
      ],
      'nama_calon_debitur' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Masukkan Nama Calon Debitur.'
        ]
      ],
      'status' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Pilih status.'
        ]
      ],
      'plafond' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Masukkan Plafond.'
        ]
      ],
      'domisili' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Pilih kota domisili'
        ]
      ],
      'jenis_nasabah' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Pilih jenis nasabah'
        ]
      ],
      'plan' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Pilih jenis plan'
        ]
      ],
      'tgl_pengajuan' => [
        'rules' => 'required|date_not_future',
        'errors' => [
          'date_not_future' => 'Masukkan tanggal saat ini atau sebelumnya.',
          'required' => 'Masukkan tanggal pengajuan',
        ]
      ],
    ];

    if ($this->request->getVar('jenis_nasabah') == 'JN01') {
      $validation = $this->validate(array_merge($common_rules, [
        'birth' => [
          'rules' => 'required|date_not_future',
          'errors' => [
            'required' => 'Masukkan tanggal lahir',
            'date_not_future' => 'Masukkan tanggal saat ini atau sebelumnya.'
          ]
        ],
        'gender' => [
          'rules' => 'required',
          'errors' => [
            'required' => 'Pilih jenis kelamin'
          ],
        ],
      ]));
      if ($validation) {
        $replaceBirth = str_replace('/', '-', $this->request->getVar('birth'));
        $birth = date("Y-m-d", strtotime($replaceBirth));
        $gender = $this->request->getVar('gender');
      }
    } else {
      $validation = $this->validate($common_rules);
      $birth = null;
      $gender = null;
    }

    if ($this->request->getVar('plan') == 'IA_P') {
      $validation = $this->validate(array_merge($common_rules, [
        'date_change' => [
          'rules' => 'required|date_not_future',
          'errors' => [
            'required' => 'Masukkan tanggal perubahan IA+',
            'date_not_future' => 'Masukkan tanggal saat ini atau sebelumnya.'
          ]
        ],
      ]));
      if ($validation) {
        $rplc_date_change = str_replace('/', '-',  $this->request->getVar('date_change'));
        $date_change =  date("Y-m-d", strtotime($rplc_date_change));
        $endProg = "1A"; //label for IA+
      }
    } else {
      $validation = $this->validate($common_rules);
      $date_change = null;
      $endProg = "1"; //label for IA
    }

    if (!$validation) {
      return view('pages/main/nasabah/edit', [
        'nasabah' => $this->tIbi->find($id),
        'title' => $this->title,
        'branch' => $this->tCabang->getAllBranchName(),
        'ao' => $this->tAo->getAllAoName(),
        'usaha' => $this->tCommon->getAllJenisUsaha(),
        'status' => $this->tCommon->getAllStatusCredit(),
        'kota' => $this->tCommon->getAllKota(),
        'gender' => $this->tCommon->getAllGender(),
        'jenis' => $this->tCommon->getAllJenisNasabah(),
        'plan' => $this->tCommon->getAllPlan(),
        'validation' => $this->validator,
      ]);
    } else {
      if ($action === 'save') {
        $separator =  $this->request->getVar('plafond');
        $idAo =  $this->request->getVar('kode_nama_ao');
        $ao = $this->tAo->getBusinessCd($idAo);
        $var_dt_pengajuan = $this->request->getVar('tgl_pengajuan');
        $rplce_date = str_replace('/', '-', $var_dt_pengajuan);
        $pengajuan_date =  date("Y-m-d", strtotime($rplce_date));
        $plan = $this->request->getVar('plan');

        $dataTL = [
          "ti_kode_cabang" => $this->request->getVar('cabang'),
          "ti_kode_nama_ao" => $idAo,
          "ti_nomor_id" => $this->request->getVar('nomor_id'),
          "ti_status_credit" => $this->request->getVar('status'),
          "ti_nama_calon_debitur" => $this->request->getVar('nama_calon_debitur'),
          'ti_tanggal_submit_dokumen' => $pengajuan_date,
          "ti_jns_usaha" => $this->request->getVar('usaha'),
          "ti_businesscd" => $ao['ac_businesscd'],
          'ti_date_of_birth' => $birth,
          'ti_gender' => $gender,
          'ti_plan'  => $plan,
          'ti_chg_iap' => $date_change,
          'ti_domisili' => $this->request->getVar('domisili'),
          'ti_jenis_nasabah' => $this->request->getVar('jenis_nasabah'),
          "ti_plafond" => (int)str_replace(',', '', $separator),
          "ti_useridu" => ucwords($this->userName),
          'ti_keterangan' => $this->request->getVar('keterangan'),
          "ti_progress_id" => $endProg,
        ];
        $this->tIbi->update($id, $dataTL);

        if ($nasabah['ti_plan'] == 'IA' && $plan == 'IA_P') {
          $dataTP = [
            'ti_id' => $id,
            'tp_plafond' => (int)str_replace(',', '', $separator),
            "tp_useride" => ucwords($this->userName),
            "tp_status" => "A",
            'tp_businesscd' => $ao['ac_businesscd'],
            'tp_keterangan' => $this->request->getVar('keterangan'),
            "tp_progress_id" => $endProg,
          ];
          $this->tProgress->insert($dataTP);
        } else {
          // progress update
          $dataTP = [
            'tp_plafond' => (int)str_replace(',', '', $separator),
            "tp_useridu" => ucwords($this->userName),
            "tp_status" => "A",
            'tp_keterangan' => $this->request->getVar('keterangan'),
            "tp_progress_id" => $endProg,
          ];
          $this->tProgress->update($tpID, $dataTP);
        }
        session()->setFlashdata('message', 'Data nasabah berhasil di update');
        return redirect()->to(base_url('nasabah'));
      } elseif ($action == "reject") {
        $dataTL = [
          "ti_keterangan" => $this->request->getVar('keterangan'),
          "ti_status" => "R",
          "ti_useridu" => ucwords($this->userName),
          "ti_delete_at" => date('Y-m-d H:i:s')
        ];
        $this->tIbi->update($id, $dataTL);
        $dataTP = [
          "tp_status" => "R",
          "tp_useridu" => ucwords($this->userName),
        ];
        $this->tProgress->update($tpID, $dataTP);
        session()->setFlashdata('message', 'Data nasabah berhasil ditolak');
        return redirect()->to(base_url('nasabah'));
      } else {
        $dataTL = [
          "ti_useridu" => ucwords($this->userName),
          "ti_status" => "D",
        ];
        $this->tIbi->update($id, $dataTL);
        $this->tIbi->delete($id);
        $dataTP = [
          "tp_status" => "D",
          "tp_useridu" => ucwords($this->userName),
        ];
        $this->tProgress->update($tpID, $dataTP);
        session()->setFlashdata('message', 'Data nasabah berhasil dihapus');
        return redirect()->to(base_url('nasabah'));
      }
    }
  }

  public function getAoCabang()
  {
    $kode_cabang = $this->request->getVar('cabang');
    if ($kode_cabang) {
      $ao = $this->tAo->getAllAoCabang($kode_cabang);
      echo json_encode($ao);
    }
  }
}
