<?php

namespace App\Controllers\admin;

use App\Models\CommonModel;
use App\Controllers\BaseController; 
use CodeIgniter\Controller;

class AdminMainController extends BaseController
{
    protected $modal;
    protected $session;
    public function __construct()
    {
        $this->modal = new CommonModel();
        helper(['url', 'form']);
        $this->session = \Config\Services::session();
    }

    public function index()
    {
        if ($this->session->get('email')) {
            return redirect()->to(base_url('admin/home'));
        } else {
            return redirect()->to(base_url('admin/login'));
        }
    }

    public function homePage()
    {
        if ($this->session->get('email')) {
            $data['breadcrumb'] = ['Home' => base_url('admin/home'), 'Dashboard' => '#'];
            $data['page_heading'] = 'Admin Dashboard';
            $data['page_desc'] = 'Welcome to administration area of Parts Specialists.';
            $data['user_session'] = $this->session->get();

            $data['customer_count'] = $this->modal->letCount('users', ['type' => 'user']);
            $claimsCount = $this->modal->letCount('claims');
            $data['claims_count'] = $claimsCount ?: '0';
            $data['uri_segment'] = service('uri')->getSegment(2);
            
            return view('admin/dashboard', $data);
        }

        return redirect()->to(base_url('admin/login'));
    }

    public function loginPage()
    {
        if (!$this->session->get('email')) {
          
            return view('admin/admin_login');
        }

        return redirect()->to(base_url('admin/home'));
    }

    public function adminLogin()
    {
        $response['response'] = 'empty';
        $request = service('request');
        $username = $request->getPost('email');
        $password = $request->getPost('password');
        $remember = $request->getPost('remember') ? 'yes' : 'no';

        if (!empty($username) && !empty($password)) {
            $getData = $this->modal->getOne('users', [
                'type' => 'admin',
                'email' => $username,
                'status' => '1'
            ]);

            if ($getData) {
                if (password_verify($password, $getData['password'])) {
                    $response['response'] = 'success';
                    $this->session->set($getData);

                    if ($remember === 'yes') {
                        setcookie('loginId', $username, time() + (10 * 365 * 24 * 60 * 60));
                        setcookie('loginPass', $password, time() + (10 * 365 * 24 * 60 * 60));
                    } else {
                        setcookie('loginId', '', time() - 3600);
                        setcookie('loginPass', '', time() - 3600);
                    }
                } else {
                    $response['response'] = 'wrong password';
                }
            } else {
                $response['response'] = 'no record';
            }
        }

        return $this->response->setJSON($response);
    }

    public function adminLogout()
    {
        if ($this->session->get('email')) {
            $this->session->remove(['id', 'name', 'email', 'phone', 'photo']);
            return redirect()->to(base_url('admin/login'));
        }

        return redirect()->to(base_url('admin/home'));
    }

    public function blankPage()
    {
        $data['page_heading'] = 'Admin Blank Page';
        $data['page_desc'] = 'Admin Blank Page';
        return view('admin/_blank', $data);
    }
}
