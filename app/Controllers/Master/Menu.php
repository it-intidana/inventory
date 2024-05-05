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
    $this->tu_level = session()->get('tu_level');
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
      'level' => $this->pCommon->getAllLevel(),
      'menu' => $this->mMenu->getAllMenu(),
      'submenus' => $this->msMenu->getAllSubMenu(),
    ];
    return view('pages/master/menu/addDepartment', $data);
  }

  public function addDepartLevel()
  {
      $department_id = $this->request->getPost('department');
      $level_id = $this->request->getPost('level');
      $menu_ids = $this->request->getPost('menu');
      $submenu_ids = $this->request->getPost('submenu');
      helper(['form', 'url']);
      $validation = [
          'menu' => [
              'rules' => 'required',
              'errors' => [
                  'required' => 'Tambahkan setidaknya 1 menu'
              ]
          ],
          'department' => [
              'rules' => 'required',
              'errors' => [
                  'required' => 'Pilih department'
              ]
          ],
          'submenu' => [
              'rules' => 'required',
              'errors' => [
                  'required' => 'Tambahkan setidaknya 1 submenu'
              ]
          ],
          'level' => [
              'rules' => 'required',
              'errors' => [
                  'required' => 'Pilih level'
              ]
          ],
      ];
  
      if (!$this->validate($validation)) {
          $errors = $this->validator->getErrors(); // Ambil pesan kesalahan dari validasi
          $data = [
              'title' => $this->title,
              'submenu' => $this->submenu,
              'department' => $this->department,
              'divisi' => $this->pCommon->getAllDepartment(),
              'level' => $this->pCommon->getAllLevel(),
              'menu' => $this->mMenu->getAllMenu(),
              'submenus' => $this->msMenu->getAllSubMenu(),
              'errors' => $errors, // Kirim pesan kesalahan ke view
          ];
          session()->setFlashdata('error', 'Tambahkan 1 menu dan 1 submenu');
          return view('pages/master/menu/addDepartment', $data);
      } else {
          // Lakukan operasi penambahan divisi
          foreach ($menu_ids as $menu_id) {
              $submenus = $this->msMenu->where('ms_menu_id', $menu_id)->findAll();
              if (empty($submenus)) {
                  $this->tPermission->insert([
                      'tp_department_id' => $department_id,
                      'tp_level' => $level_id,
                      'tp_menu_id' => $menu_id,
                      'tp_submenu_id' => null
                  ]);
              } else {
                  foreach ($submenu_ids as $submenu_id) {
                      $submenu = $this->msMenu->find($submenu_id);
                      if ($submenu && $submenu['ms_menu_id'] === $menu_id) {
                          $this->tPermission->insert([
                              'tp_department_id' => $department_id,
                              'tp_level' => $level_id,
                              'tp_menu_id' => $menu_id,
                              'tp_submenu_id' => $submenu_id
                          ]);
                      }
                  }
              }
          }
          session()->setFlashdata('message', 'Berhasil menambahkan divisi');
          return redirect()->to(base_url('user/permission'));
      }
  }  

  public function deleteDepartLevel($id)
  {
    $tp_department_id = $this->tPermission->where('tp_id', $id)->first()['tp_department_id'];
    $level = $this->tPermission->where('tp_id', $id)->first()['tp_level'];
    $this->tPermission->where('tp_department_id', $tp_department_id)
      ->where('tp_level', $level)
      ->delete();
    session()->setFlashdata('message', 'Berhasil menghapus akses department');
    return redirect()->to('user/permission');
  }
}