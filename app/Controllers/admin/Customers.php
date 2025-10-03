<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class Customers extends BaseController
{

    protected $commonModel;

    public function __construct()
    {
        $this->commonModel = new CommonModel();
    }

    public function customers_list()
    {
        if (!session()->has('email')) {
            return redirect()->to(base_url("admin/login"));
        }

        $data = [];
        $data['breadcrumb']     = ['Home' => base_url('admin/home'), 'Customer' => ''];
        $data['page_heading']   = 'Customers List';
        $data['page_desc']      = 'All customers list, You can edit, update or delete them.';

        $customersData = $this->commonModel->getAll('users', ['type' => 'user']);
        $data['customers'] = ($customersData !== false) ? $this->customer_data($customersData) : [];

        return view('admin/customers', $data);
    }

    protected function customer_data($customersData)
    {
        $data = [];
        foreach ($customersData as $item) {
            $added_by = 'Admin';
            if ($item['added_by'] != 'admin' && is_numeric($item['added_by'])) {
                $result = $this->commonModel->getOne('users', ['id' => $item['added_by']], 'name');
                if (!empty($result) && is_array($result)) {
                    $added_by = $result['name'];
                }
            }

            $is_claim_exist = '0';
            $claims = $this->commonModel->getOne('claims', ['user_id' => $item['id']]);
            if (!empty($claims) && is_array($claims)) {
                $is_claim_exist = '1';
            }

            $data[] = [
                'id'        => $item['id'],
                 'first_name'      => $item['first_name'],
                'name'      => $item['name'],
                'email'     => $item['email'],
                'phone'     => empty($item['phone']) ? '' : $item['phone'],
                'number'    => empty($item['customer_no']) ? '' : $item['customer_no'],
                'added_by'  => $added_by,
                'added'     => $item['added'],
                'status'    => $item['status'],
                'claims'    => $is_claim_exist,
            ];
        }
        return $data;
    }

    public function addNewCustomer()
    {
      
            $post = $this->request->getPost();
            $validation = \Config\Services::validation();
    
            // Validation rules for both add and update
            $rules = [
                'name'      => 'required',
                'email'     => 'required|valid_email',
            ];
    
            // Only require password if adding new user
            if (empty($post['c_id'])) {
                $rules['password'] = 'required|min_length[6]';
            }
    
            if (!$this->validate($rules)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'errors' => $validation->getErrors()
                ]);
            }
    
            // Adding new user
            if ($post['type'] === 'add' && empty($post['c_id'])) {
                if (!$this->is_valid($post['email'], 'email')) {
                    return $this->response->setJSON(['status' => 'error', 'message' => 'Email already exists']);
                }
    
                if (!$this->is_valid($post['phone'], 'customer_no')) {
                    return $this->response->setJSON(['status' => 'error', 'message' => 'Phone number already exists']);
                }
    
                $add_data = [
                    'name'         => $post['name'],
                    'username'     => $post['name'],
                    'phone'        => $post['phone'],
                    'customer_no'  => $post['cusnumber'],
                    'email'        => $post['email'],
                    'password'     => password_hash($post['password'], PASSWORD_DEFAULT),
                    'enc_pass'     => base64_encode($post['password']),
                    'type'         => 'user',
                    'added'        => date('Y-m-d H:i:s'),
                ];
    
                $added = $this->commonModel->addNew('users', $add_data);
    
                if ($added !== false) {
                    $response = [
                        'status'    => 'success',
                        'message'   => 'User added successfully',
                        'insert_id' => $added
                    ];
                } else {
                    $response = ['status' => 'error', 'message' => 'Failed to insert data'];
                }
            }
    
            // Updating existing user
            elseif ($post['type'] === 'update' && !empty($post['c_id']) && is_numeric($post['c_id'])) {
                $update_data = ['updated' => date('Y-m-d H:i:s')];
    
                if (!empty($post['name'])) {
                    $update_data['name'] = $post['name'];
                    $update_data['username'] = $post['name'];
                }
    
                if (!empty($post['email'])) {
                    $update_data['email'] = $post['email'];
                }
    
                if (!empty($post['phone'])) {
                    $update_data['phone'] = $post['phone'];
                }
    
                if (!empty($post['cusnumber'])) {
                    $update_data['customer_no'] = $post['cusnumber'];
                }
    
                if (!empty($post['password'])) {
                    $update_data['password'] = password_hash($post['password'], PASSWORD_DEFAULT);
                    $update_data['enc_pass'] = base64_encode($post['password']);
                }
    
                $updated = $this->commonModel->letUpdate('users', $update_data, $post['c_id']);
    
                $response = ($updated !== false)
                    ? ['status' => 'success', 'message' => 'User updated successfully']
                    : ['status' => 'error', 'message' => 'Failed to update user'];
            }
       
    
        return $this->response->setJSON($response);
    }
    
    // public function addNewCustomer()
    // {
    //     $response = ['response' => 'empty'];
    //     if ($this->request->getMethod() === 'post') {
    //         $post = $this->request->getPost();

    //         // Adding new Record
    //         if ($post['type'] == 'add' && $post['c_id'] == '') {
    //             // Checking Email Duplication
    //             if (!$this->is_valid($post['email'], 'email')) {
    //                 $response['response'] = 'email_exist';
    //             }
    //             // Checking customer number Duplication
    //             elseif (!$this->is_valid($post['phone'], 'customer_no')) {
    //                 $response['response'] = 'number_exist';
    //             } else {
    //                 $add_data = [
    //                     'name'          => $post['name'],
    //                     'username'      => $post['name'],
    //                     'phone'         => $post['phone'],
    //                     'customer_no'   => $post['cusnumber'],
    //                     'email'         => $post['email'],
    //                     'password'      => password_hash($post['password'], PASSWORD_DEFAULT),
    //                     'enc_pass'      => base64_encode($post['password']),
    //                     'type'          => 'user',
    //                     'added'         => date('Y-m-d H:i:s'),
    //                 ];

    //                 $added = $this->commonModel->addNew('users', $add_data);
    //                 if ($added !== false) {
    //                     $response['response'] = 'success';
    //                     $response['data_id'] = $added;
    //                 } else {
    //                     $response['response'] = 'error';
    //                 }
    //             }
    //         }
    //         // Updating Existing Record
    //         elseif ($post['type'] == 'update' && $post['c_id'] != '' && is_numeric($post['c_id'])) {
    //             $update_data = ['updated' => date('Y-m-d H:i:s')];

    //             if (!empty($post['name'])) {
    //                 $update_data['name'] = $post['name'];
    //                 $update_data['username'] = $post['name'];
    //             }
    //             if (!empty($post['email'])) {
    //                 $update_data['email'] = $post['email'];
    //             }
    //             if (!empty($post['phone'])) {
    //                 $update_data['phone'] = $post['phone'];
    //             }
    //             if (!empty($post['cusnumber'])) {
    //                 $update_data['customer_no'] = $post['cusnumber'];
    //             }
    //             if (!empty($post['password'])) {
    //                 $update_data['password'] = password_hash($post['password'], PASSWORD_DEFAULT);
    //                 $update_data['enc_pass'] = base64_encode($post['password']);
    //             }

    //             $updated = $this->commonModel->letUpdate('users', $update_data, $post['c_id']);
    //             $response['response'] = ($updated !== false) ? 'success' : 'error';
    //         }
    //     }
    //     return $this->response->setJSON($response);
    // }

    protected function is_valid($target, $type = 'email')
    {
        $result = $this->commonModel->getOne('users', [$type => $target], 'id');
        return ($result === false || empty($result));
    }

    public function getCustomer()
    {
        $response = ['response' => 'empty'];
     
            $id = $this->request->getPost('id');
            $result = $this->commonModel->getOne('users', ['id' => $id]);

            if (!empty($result) && is_array($result)) {
                $response['response'] = 'success';
                $response['data'] = [
                    'name'      => $result['name'],
                    'email'     => $result['email'],
                    'phone'     => $result['phone'],
                    'number'    => $result['customer_no'],
                    'password'  => base64_decode($result['enc_pass']),
                ];
            } else {
                $response['response'] = 'error';
            }
      
        return $this->response->setJSON($response);
    }

    public function deleteCustomer()
    {
        $response = ['response' => 'empty'];
       
            $id = $this->request->getPost('id');
            $result = $this->commonModel->getOne('users', ['id' => $id]);

            if (!empty($result) && is_array($result)) {
                $deleted = $this->commonModel->letDelete('users', $id);
                if ($deleted !== false) {
                    // Removing Claims for customer
                    $this->removeAllClaims($id);
                    $response['response'] = 'success';
                } else {
                    $response['response'] = 'error';
                }
            } else {
                $response['response'] = 'not_found';
            }
       
        return $this->response->setJSON($response);
    }

    protected function removeAllClaims($user_id)
    {
        $claims = $this->commonModel->getAll('claims', ['user_id' => $user_id]);
        if (!empty($claims) && is_array($claims)) {
            foreach ($claims as $cl) {
                $this->commonModel->letDelete('claims', $cl['id']);
            }
        }
    }

    public function enableCustomer()
    {
        $response = ['response' => 'empty'];
       
            $id = $this->request->getPost('id');
            $where = ['id' => $id, 'status' => '0'];
            $result = $this->commonModel->getOne('users', $where);

            if (!empty($result) && is_array($result)) {
                // update/enable user account
                $updated = $this->commonModel->letUpdate('users', ['status' => '1'], $id);
                $response['response'] = ($updated !== false) ? 'success' : 'error';
            } else {
                $response['response'] = 'not_found';
            }
      
        return $this->response->setJSON($response);
    }
}
