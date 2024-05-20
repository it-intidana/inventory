<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\MMenuModel;
use App\Models\ModuleDepartLevel;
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
  protected $mDepartLevel;

  protected $submenu;

  protected $title;

  protected $role;

  public function __construct()
  {
    $this->tUser = new TUserModel();
    $this->mMenu = new MMenuModel();
    $this->msMenu = new MSubMenuModel();
    $this->mDepartLevel = new ModuleDepartLevel();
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
      'department' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Pilih department'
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
      $errors = $this->validator->getErrors();
      $data = [
        'title' => $this->title,
        'submenu' => $this->submenu,
        'department' => $this->department,
        'divisi' => $this->pCommon->getAllDepartment(),
        'level' => $this->pCommon->getAllLevel(),
        'menu' => $this->mMenu->getAllMenu(),
        'submenus' => $this->msMenu->getAllSubMenu(),
        'errors' => $errors,
      ];
      session()->setFlashdata('error', 'Tambahkan setidaknya 1 menu');
      return view('pages/master/menu/addDepartment', $data);
    } else {
      $existingDepartLevel = $this->mDepartLevel
        ->where('mdl_depart_id', $department_id)
        ->where('mdl_level_id', $level_id)
        ->first();

      if ($existingDepartLevel) {
        $depart_id = $existingDepartLevel['mdl_id'];
        $existingPermission = $this->tPermission
          ->where('tp_mdl_id', $depart_id)
          ->first();

        if ($existingPermission) {
          $tp_id = $existingPermission['tp_id'];
          session()->setFlashdata('info', 'Maaf divisi dan level sudah dibuat sebelumnya');
          return redirect()->to(base_url('user/akses/' . $tp_id));
        }
      } else {
        $data = [
          'mdl_depart_id' => $department_id,
          'mdl_level_id' => $level_id,
        ];
        $depart_id = $this->mDepartLevel->insert($data);
      }

      if (empty($menu_ids)) {
        $this->tPermission->insert([
          'tp_mdl_id' => $depart_id,
          'tp_menu_id' => null,
          'tp_submenu_id' => null,
        ]);
      } else {
        foreach ($menu_ids as $menu_id) {
          $submenus = $this->msMenu->where('ms_menu_id', $menu_id)->findAll();
          if (empty($submenus)) {
            $this->tPermission->insert([
              'tp_mdl_id' => $depart_id,
              'tp_menu_id' => $menu_id,
              'tp_submenu_id' => null,
            ]);
          } else {
            foreach ($submenu_ids as $submenu_id) {
              $submenu = $this->msMenu->find($submenu_id);
              if ($submenu && $submenu['ms_menu_id'] === $menu_id) {
                $this->tPermission->insert([
                  'tp_mdl_id' => $depart_id,
                  'tp_menu_id' => $menu_id,
                  'tp_submenu_id' => $submenu_id,
                ]);
              }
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
    $depart = $this->tPermission->where('tp_id', $id)->first()['tp_mdl_id'];
    $this->tPermission->where('tp_mdl_id', $depart)
      ->delete();
    session()->setFlashdata('message', 'Berhasil menghapus akses department');
    return redirect()->to('user/permission');
  }
}