<?php

namespace App\Models;

use CodeIgniter\Model;
use ArrayObject;

class AdminModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect('default', true);
    }

    public function adminsLogin(string $username, string $password)
    {
        $usernameColumn = is_numeric($username) ? 'phone' : 'email';

        $query = $this->db->query("
            SELECT id, username, name, email, password, phone
            FROM users
            WHERE {$usernameColumn} = :username: AND type = 'admin'
            LIMIT 1", ['username' => $username]
        );

        if ($query) {
            return [
                'response' => 'success',
                'data' => $query->getResultArray()
            ];
        }

        return ['response' => 'sql error'];
    }

    public function gettingOneUser($recordId)
    {
        $query = $this->db->table('oleh_users')->where('id', $recordId)->get();
        $data = $query->getRowArray();

        if (!empty($data)) {
            $userData = [
                'id'            => $data['id'],
                'name'          => $data['name'],
                'email'         => $data['email'],
                'phone'         => $data['phone'] ?? '',
                'company'       => $data['company'] ?? '',
                'date_of_birth' => $data['date_of_birth'] ?? '',
                'nationality'   => $data['nationality'] ?? '',
                'city'          => $data['city'] ?? '',
                'country'       => $data['country'] ?? '',
                'user_role'     => $data['user_role'],
                'added_date'    => $data['added_date'],
                'modified_date' => $data['modified_date'] ?? '',
                'status'        => $data['status'],
            ];

            return new ArrayObject($userData);
        }

        return false;
    }
}
