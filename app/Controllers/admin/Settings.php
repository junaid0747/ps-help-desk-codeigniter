<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class Settings extends BaseController
{
    protected $commonModel;

    public function __construct()
    {
        $this->commonModel = new CommonModel();
    }

    public function profileSettings()
    {
        $data = [
            'breadcrumb'   => ['Home' => base_url('admin/home'), 'Profile Setting' => ''],
            'page_heading' => 'Profile Settings',
            'page_desc'    => 'Admin profile settings.',
        ];

        $result = $this->commonModel->getOne('users', ['type' => 'admin']);

        if (!empty($result) && is_array($result)) {
            $data['data'] = $result;
        }

        return view('admin/profile', $data);
    }

    public function updateData()
    {
        $response = ['msg' => 'empty'];

        if ($this->request->getPost()) {
            $id = $this->request->getPost('id');
            $updateData = ['updated' => date('Y-m-d h:i:s')];

            $name  = $this->request->getPost('name');
            $email = $this->request->getPost('email');
            $phone = $this->request->getPost('phone');

            if (!empty($name))  $updateData['name']  = $name;
            if (!empty($email)) $updateData['email'] = $email;
            if (!empty($phone)) $updateData['phone'] = $phone;

            $updated = $this->commonModel->letUpdate('users', $updateData, $id);

            $response['msg'] = $updated ? 'success' : 'error';
        }

        return $this->response->setJSON($response);
    }

    public function adminChangePassword()
    {
        $data = [
            'breadcrumb'   => ['Home' => base_url('admin/home'), 'Profile Setting' => ''],
            'page_heading' => 'Profile Settings',
            'page_desc'    => 'Admin profile settings.',
        ];

        $result = $this->commonModel->getOne('users', ['type' => 'admin']);

        if (!empty($result) && is_array($result)) {
            $data['data'] = $result;
        }

        return view('admin/change-password', $data);
    }

    public function update_admin_password()
    {
        $response = ['msg' => 'empty'];

        $id      = $this->request->getPost('id');
        $oldpass = $this->request->getPost('oldpass');
        $newpass = $this->request->getPost('newpass');
      
        if (!empty($oldpass) && !empty($newpass)) {
            $user = $this->commonModel->getOne('users', ['id' => $id], 'password');

            if (!empty($user) && is_array($user)) {
                if (password_verify($oldpass, $user['password'])) {
                    $updateData = [
                        'updated'   => date('Y-m-d h:i:s'),
                        'password'  => password_hash($newpass, PASSWORD_DEFAULT),
                        'enc_pass'  => base64_encode($newpass),
                    ];

                    $updated = $this->commonModel->letUpdate('users', $updateData, $id);
                    $response['msg'] = $updated ? 'success' : 'error';
                } else {
                    $response['msg'] = 'oldwrong';
                }
            }
        }

        return $this->response->setJSON($response);
    }
}
