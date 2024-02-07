<?php namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class LevelFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
{
    // Dapatkan tu_level pengguna dari sesi
    $userLevel = (int) session()->get('tu_level');

    // Jika tu_level pengguna tidak sesuai dengan yang diizinkan untuk rute ini, tolak akses
    if ($userLevel !== 505) {
        return redirect()->to('/unauthorized');
    }
}


    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // 
    }
}
