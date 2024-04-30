<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\MMenuModel;
use App\Models\MSubMenuModel;
use App\Models\PCommonModel;
use App\Models\TPermission;
use App\Models\TUserModel;

use CodeIgniter\API\ResponseTrait;

class Menu extends BaseController
{
  use ResponseTrait;
  protected $tUser;

  protected $mMenu;

  protected $tPermission;

  protected $department;

  protected $pCommon;

  protected $msMenu;

  protected $submenu;

  protected $title;

  protected $role;

  public function __construct()
  {
    $this->tUser = new TUserModel();
    $this->mMenu = new MMenuModel();
    $this->msMenu = new MSubMenuModel();
    $this->tPermission = new TPermission();
    $this->pCommon = new PCommonModel();
    $this->title = "Menu";
    $this->department = "Department";
    $this->submenu = "Submenu";
    $this->role = session()->get('user_department');
    // $this->tu_level = session()->get('tu_level');
  }

  public function index()
  {
    if ($this->role != "0000") {
      return view('errors/html/error_404');
    }
    $data = [
      'title' => $this->title,
      'menu' => $this->mMenu->getAllMenu(),
    ];
    return view('pages/master/menu/menu', $data);
  }

  public function add()
  {
    $data = [
      'title' => $this->title,
      'submenu' => $this->submenu,
      'module' => $this->mMenu->getAllModule(),
    ];
    return view('pages/master/menu/addMenu', $data);
  }

  public function addMenu()
  {
    $m_name = $this->request->getPost('m_name');
    $m_url = $this->request->getPost('m_url');
    $m_icon = $this->request->getPost('m_icon');
    $cabang = $this->request->getPost('cabang');
    $module = $this->request->getVar('module');

    $this->mMenu->insert([
      'm_name' => $m_name,
      'm_url' => $m_url,
      'm_icon' => $m_icon,
      'm_module_id' => $module
    ]);

    $menu = $this->mMenu->where('m_name', $m_name)->first();

    session()->setFlashdata('message', 'Berhasil menambahkan menu');
    return redirect()->to('menu');
  }

  public function update($id)
  {
    $data = [
      'title' => $this->title,
      'menu' => $this->mMenu->find($id),
      'msMenu' => $this->msMenu->where('ms_menu_id', $id)->findAll(),
      'submenu' => $this->submenu,
      'module' => $this->mMenu->getAllModule(),
    ];
    return view('pages/master/menu/updateMenu', $data);
  }

  public function updateMenu($id)
  {
    $m_name = $this->request->getPost('m_name');
    $m_url = $this->request->getPost('m_url');
    $m_icon = $this->request->getPost('m_icon');
    $cabang = $this->request->getPost('cabang');
    $module = $this->request->getVar('module');

    $data = [
      'm_name' => $m_name,
      'm_url' => $m_url,
      'm_icon' => $m_icon,
      'm_module_id' => $module
    ];

    $this->mMenu->update($id, $data);

    session()->setFlashdata('message', 'Berhasil mengupdate menu');
    return redirect()->to('update/' . $id);
  }

  public function getAllMenu()
  {
    $data = $this->mMenu->findAll();
    return $this->response->setJSON($data);
  }

  public function getMenu($id)
  {
    $data = $this->mMenu->find($id);
    return $this->response->setJSON($data);
  }

  public function deleteMenu($id)
{
    // Hapus submenu terlebih dahulu
    $this->msMenu->deleteSubMenuByMenuId($id);

    // Hapus menu
    $this->mMenu->delete($id);

    session()->setFlashdata('message', 'Berhasil menghapus menu');
    return redirect()->to('menu');
}

  public function addDepartmentMenu()
  {
    $data = [
      'title' => $this->title,
      'submenu' => $this->submenu,
      'department' => $this->department,
      'divisi' => $this->pCommon->getAllDepartment(),
      // 'level' => $this->pCommon->getAllLevel(),
    ];
    return view('pages/master/menu/addDepartment', $data);
  }

  public function addDepartLevel()
  {
    $department_id = $this->request->getPost('department');
    // $level_id = $this->request->getPost('level');    

    $this->tPermission->insert([
      'tp_department_id' => $department_id,
      // 'tp_level_id' => $level_id,
      'tp_menu_id' => 1,
      'tp_submenu_id' => 24
    ]);

    $this->tPermission->insert([
      'tp_department_id' => $department_id,
      // 'tp_level_id' => $level_id,
      'tp_menu_id' => 4,
      'tp_submenu_id' => 7
    ]);

    $this->tPermission->insert([
      'tp_department_id' => $department_id,
      // 'tp_level_id' => $level_id,
      'tp_menu_id' => 4,
      'tp_submenu_id' => 8
    ]);

    $this->tPermission->insert([
      'tp_department_id' => $department_id,
      // 'tp_level_id' => $level_id,
      'tp_menu_id' => 4,
      'tp_submenu_id' => 11
    ]);

    $this->tPermission->insert([
      'tp_department_id' => $department_id,
      // 'tp_level_id' => $level_id,
      'tp_menu_id' => 5,
      'tp_submenu_id' => 12
    ]);


    $this->tPermission->insert([
      'tp_department_id' => $department_id,
      // 'tp_level_id' => $level_id,
      'tp_menu_id' => 5,
      'tp_submenu_id' => 13
    ]);

    $this->tPermission->insert([
      'tp_department_id' => $department_id,
      // 'tp_level_id' => $level_id,
      'tp_menu_id' => 5,
      'tp_submenu_id' => 16
    ]);

    $this->tPermission->insert([
      'tp_department_id' => $department_id,
      // 'tp_level_id' => $level_id,
      'tp_menu_id' => 6,
      'tp_submenu_id' => 17
    ]);

    $this->tPermission->insert([
      'tp_department_id' => $department_id,
      // 'tp_level_id' => $level_id,
      'tp_menu_id' => 6,
      'tp_submenu_id' => 18
    ]);

    $this->tPermission->insert([
      'tp_department_id' => $department_id,
      // 'tp_level_id' => $level_id,
      'tp_menu_id' => 6,
      'tp_submenu_id' => 19
    ]);

    $this->tPermission->insert([
      'tp_department_id' => $department_id,
      // 'tp_level_id' => $level_id,
      'tp_menu_id' => 6,
      'tp_submenu_id' => 20
    ]);

    $this->tPermission->insert([
      'tp_department_id' => $department_id,
      // 'tp_level_id' => $level_id,
      'tp_menu_id' => 6,
      'tp_submenu_id' => 21
    ]);

    $this->tPermission->insert([
      'tp_department_id' => $department_id,
      // 'tp_level_id' => $level_id,
      'tp_menu_id' => 12,
      'tp_submenu_id' => 24
    ]);

    $this->tPermission->insert([
      'tp_department_id' => $department_id,
      // 'tp_level_id' => $level_id,
      'tp_menu_id' => 13,
      'tp_submenu_id' => 24
    ]);
    session()->setFlashdata('message', 'Berhasil menambahkan divisi');
    return redirect()->to(base_url('user/permission'));
  }

  public function updateDepartmentMenu($id)
  {
    $data = [
      'title' => $this->title,
      'divisi' => $this->pCommon->getAllDepartment(),
      // 'level' => $this->pCommon->getAllLevel(),
      'permission' => $this->tPermission->find($id),
    ];
    return view('pages/master/menu/updateDepartment', $data);
  }

  public function updateDepartLevel($id)
  {
    $department_id = $this->request->getPost('department');
    // $level_id = $this->request->getPost('level');    

    $data = array(
      'tp_department_id' => $department_id,
      // 'tp_level_id' => $level_id,      
    );
    $this->tPermission->update($id, $data);
    session()->setFlashdata('message', 'Berhasil mengubah akses');
    return redirect()->to(base_url('user/permission'));
  }

  public function deleteDepartLevel($id)
{
  $tp_department_id = $this->tPermission->where('tp_id', $id)->first()['tp_department_id'];
  $this->tPermission->where('tp_department_id', $tp_department_id)->delete();

  session()->setFlashdata('message', 'Berhasil menghapus akses department');
  return redirect()->to('user/permission');
}


}