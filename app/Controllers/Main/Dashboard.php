<?php

namespace App\Controllers\Main;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
  protected $userName;
  protected $title;
  protected $userCabang;
  protected $route;

  public function __construct()
  {
    $this->userName = session()->get('user_name');
    $this->title =  "Dashboard";
    $this->userCabang = session()->get('user_cabang');
    $this->route = 'dashboard';
  }

  public function index()
  {
    $data = [
      'title' => $this->title,
    ];

    return view('pages/main/dashboard/index', $data);
  }
}
