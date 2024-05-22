<?php

namespace App\Controllers\Master\Barang;

use App\Controllers\BaseController;
use App\Models\PCommonModel;
use App\Models\TBarangMasuk;
use App\Models\tBarang;
use App\Models\TLogBarang;
use App\Models\TLogBarangMasuk;
use App\Models\TUserModel;

class Masuk extends BaseController
{
    protected $title;
    protected $route;
    protected $userName;
    protected $userID;
    protected $tUser;
    protected $pCommon;   

    public function __construct()
    {
        $this->pCommon = new PCommonModel();        
        $this->userID = session()->get('user_id');
        $this->userName = session()->get('user_name');
        $this->title = "Barang Masuk";
        $this->route = "barang";
        $this->tUser = new TUserModel();
        $this->userID = session('user_id');

        $user = $this->tUser->find($this->userID);
        // if (!in_array($user['tu_department_id'], ['0000', '0029'])) {
        //     throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        // }
    }

    public function index()
    {
        $data = [
            'title' => $this->title,            
        ];
        return view('pages/master/barang/masuk/index', $data);
    }

    public function createATK()
    {
        $data = [
            'title' => $this->title,            
        ];
        return view('pages/master/barang/masuk/createATK', $data);
    }

    public function createNonATK()
    {
        $data = [
            'title' => $this->title,            
        ];
        return view('pages/master/barang/masuk/createNonATK', $data);
    }

    public function edit()
    {
        $data = [
            'title' => $this->title,            
        ];
        return view('pages/master/barang/masuk/edit', $data);
    }

    public function listSetuju()
    {
        $data = [
            'title' => $this->title,            
        ];
        return view('pages/master/barang/masuk/listSetuju', $data);
    }
    
    public function formSetuju()
    {
        $data = [
            'title' => $this->title,            
        ];
        return view('pages/master/barang/masuk/setujuATK', $data);
    }

    public function formSetujuNon()
    {
        $data = [
            'title' => $this->title,            
        ];
        return view('pages/master/barang/masuk/setujuNonATK', $data);
    }

    public function laporan()
    {
        $data = [
            'title' => $this->title,            
        ];
        return view('pages/master/barang/masuk/laporan', $data);
    }

    public function detailLaporan()
    {
        $data = [
            'title' => $this->title,            
        ];
        return view('pages/master/barang/masuk/detailLaporan', $data);
    }

}
