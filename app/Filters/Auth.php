<?php namespace App\Filters;
 
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use DateTime;
 
class Auth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // jika user belum login
        if(! session()->get('logged_in')){
            // maka redirct ke halaman login
            return redirect()->to('');
        }

        $userID = session()->get('user_id');
        $userModel = new \App\Models\TUserModel();
        $commonModel = new \App\Models\PCommonModel();
        $user = $userModel->find($userID);

        if ($user) {
            $expiredDays = $commonModel->where('pc_fieldcd', 'ET1')->first();
            $days_limit = isset($expiredDays['pc_descrip']) ? intval($expiredDays['pc_descrip']) : 90;

            $last_login = new DateTime($user['tu_last_login']);
            $lastdate_pass = $user['tu_last_updated_password'] ? new DateTime($user['tu_last_updated_password']) : null;
            $limit_date = (clone $last_login)->modify("-{$days_limit} days");

            if (is_null($lastdate_pass) || $lastdate_pass < $limit_date) {
                return redirect()->to(base_url('user/password'));
            }
        }

    }
 
    //--------------------------------------------------------------------
 
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
       
    }
}