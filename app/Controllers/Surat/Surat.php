<?php

namespace App\Controllers\Surat;

use App\Controllers\BaseController;
use App\Models\PCommonModel;
use App\Models\TLogPeminjamMobilModel;
use App\Models\TLogSuratEksternalModel;
use App\Models\TLogSuratInternalModel;
use App\Models\TMobilModel;
use App\Models\TPeminjamMobilModel;
use App\Models\TSuratEksternalModel;
use App\Models\TSuratInternalModel;

class Surat extends BaseController
{
  protected $tSuratInternal;
  protected $tSuratEksternal;
  protected $tLogSuratInternal;
  protected $tLogSuratEksternal;
  protected $tDepartment;
  protected $userID;
  protected $title;
  protected $route;

  public function __construct()
  {
    $this->tSuratInternal = new TSuratInternalModel();
    $this->tSuratEksternal = new TSuratEksternalModel();
    $this->tLogSuratInternal = new TLogSuratInternalModel();
    $this->tLogSuratEksternal = new TLogSuratEksternalModel();
    $this->tDepartment = new PCommonModel();
    $this->userID = session()->get('user_id');
    $this->title = "Surat";
    $this->route = "history";
  }

  public function index()
  {
    $data = [
      'title' => $this->title,
    ];
    return view('pages/surat/index', $data);
  }


  public function request()
  {
    $data = [
      'title' => $this->title,
      'validation' => $this->validator,
      'divisi' => $this->tDepartment->getAllDepartment(),
    ];
    return view('pages/surat/request', $data);
  }


}
