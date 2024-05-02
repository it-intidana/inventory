<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\MMenuModel;
use App\Models\MSubMenuModel;
use App\Models\TUserModel;
use CodeIgniter\HTTP\ResponseTrait;

class SubMenu extends BaseController
{
    use ResponseTrait;
    protected $tUser;

    protected $mMenu;

    protected $msMenu;

    protected $title;    

    protected $submenu;
    protected $route;
    protected $tu_level;

    protected $role;

    public function __construct()
  {
    $this->tUser = new TUserModel();
    $this->mMenu = new MMenuModel();
    $this->msMenu = new MSubMenuModel();    
    $this->title = "User";
    $this->submenu = "Submenu";
    $this->route = "user";
    $this->role = session()->get('user_department');        
  }

  public function index($id)
  {
    $menu = $this->mMenu->find($id);
    if (!$menu) {          
      return redirect()->back()->with('error', 'menu not found.');
  }
    if ($this->role != "0000") {
        return view('errors/html/error_404');
      }
      $data = [
        'title' => $this->title,         
        'menu' => $menu,
        'submenu' => $this->submenu,           
      ];
      return view('pages/master/menu/submenu', $data);
  }

  public function addSubMenu($id)
  {
      $menu = $this->mMenu->find($id);
      if (!$menu) {          
          return redirect()->back()->with('error', 'menu not found.');
      }
  
      $ms_name = $this->request->getPost('ms_name');
      $ms_url = $this->request->getPost('ms_url');
      $ms_menu_id = $id;      
  
      $data = [
          'ms_name' => $ms_name,
          'ms_url' => $ms_url,
          'ms_menu_id' => $ms_menu_id,          
      ];
  
      $this->msMenu->insert($data);
      session()->setFlashdata('message', 'Berhasil menambahkan submenu');
      return redirect()->to('update/' . $id);      
  }

  public function updateSub($id)
  {
    $menu = $this->msMenu->find($id);
    if (!$menu) {          
        return redirect()->back()->with('error', 'menu not found.');
    }
    $data = [
      'title' => $this->title,
      'menu' => $menu,      
      'submenu' => $this->submenu,
    ];
    return view('pages/master/menu/updateSub', $data);
  }

  public function updateSubMenu($id)
  {
    $menu = $this->msMenu->find($id);
    if (!$menu) {          
        return redirect()->back()->with('error', 'menu not found.');
    }
    $ms_name = $this->request->getPost('ms_name');
    $ms_url = $this->request->getPost('ms_url');    
    $data = array(
      'ms_name' => $ms_name,
      'ms_url' => $ms_url,      
    );
    $this->msMenu->update($id, $data);
    session()->setFlashdata('message', 'Berhasil mengubah submenu');
    return redirect()->to('menu');    
  }

  public function getMenuId($id)
  {
    $data = $this->msMenu->find($id);
    return $this->response->setJSON($data);
  }

  public function getSubMenu($id)
  {
    $data = $this->msMenu->where('ms_menu_id', $id)->findAll();
    return $this->response->setJSON($data);
  }

  public function getAllSubMenu()
  {
    $data = $this->msMenu->findAll();
    return $this->response->setJSON($data);
  }

  public function deleteSubMenu($id)
  {    
    $menu = $this->msMenu->find($id);
    if (!$menu) {          
        return redirect()->back()->with('error', 'menu not found.');
    }
    $this->msMenu->delete($id);
    session()->setFlashdata('message', 'Berhasil menghapus submenu');
    return redirect()->to('update/' . $menu['ms_menu_id']);
  }
}