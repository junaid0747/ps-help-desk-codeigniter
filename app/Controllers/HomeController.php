<?php

namespace App\Controllers;

use App\Models\CommonModel;
use CodeIgniter\Controller;

class HomeController extends BaseController
{
    protected $common;

    public function __construct()
    {
        $this->common = new CommonModel();
        date_default_timezone_set('Asia/Dubai');
    }

    public function index()
    {
        return view('home');
    }

    public function page404()
    {
        return view('404');
    }

    public function deleteMyAccountRequest()
    {
        return view('delete-account');
    }

    public function deleteAccountRequestByAjax()
    {
        $input = $this->request->getJSON(true);
        $email = trim($input['email'] ?? '');
        $password = trim($input['password'] ?? '');

        if (empty($email) || empty($password)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Email and password are required.']);
        }

        $user = $this->common->getUserByEmail($email);
        if (!$user) {
            return $this->response->setJSON(['success' => false, 'message' => 'User not found.']);
        }

        if (!password_verify($password, $user['password'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Incorrect password.']);
        }

        if ($this->common->letUpdate('users', ['status' => '0'], null, ['id' => $user['id']])) {
            return $this->response->setJSON(['success' => true, 'message' => 'Account deleted successfully.']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete the account.']);
    }
}
