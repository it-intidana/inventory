<?php namespace App\Filters;
 
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
 
class UserFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Check if the user has the required role
        $role = session()->get('user_department');
        if ($role != '0000') {
            return redirect()->to('/laporanCab'); // Redirect to login page
        }
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
       
    }

}