<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\BaseConnection;

class CommonModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db =  \Config\Database::connect();
    }

    public function letQuery(string $sql, array $params = [])
    {
        $response = false;
        $query = $this->db->query($sql, $params);

        if ($query && $query->getNumRows() > 0) {
            $response = $query->getResultArray();
        }

        return $response;
    }




    public function getAll(string $table, array $where = [], ?string $orderBy = null)

    {
        $builder = $this->db->table($table);

        if (!empty($where)) {
            $builder->where($where);
        }

        if (!empty($orderBy)) {
            $parts = explode(' ', trim($orderBy));
            $column = $parts[0] ?? null;
            $direction = strtoupper($parts[1] ?? 'ASC'); // default to ASC if not provided
    
            if ($column) {
                $builder->orderBy($column, in_array($direction, ['ASC', 'DESC']) ? $direction : 'ASC');
            }
        }

        $query = $builder->get();
        return $query->getResultArray() ?: false;
    }


    public function getOne(string $table, array $where, string $cols = '*', string $order_by = '', string $order_type = 'ASC')
    {
        $builder = $this->db->table($table)->select($cols)->where($where);
        if (!empty($order_by)) {
            $builder->orderBy($order_by, $order_type);
        }
        $query = $builder->get(1);
        $result = $query->getResultArray();
        return $result[0] ?? false;
    }

    public function addNew(string $table, array $data)
    {
        $this->db->transBegin();

        $this->db->table($table)->insert($data);

        log_message('debug', 'Insert Query: ' . $this->db->getLastQuery());

        $insertId = $this->db->insertID();

        if ($this->db->transStatus() === false) {
            log_message('error', 'Insert Failed: ' . print_r($data, true));
            $this->db->transRollback();
            return false;
        }

        $this->db->transCommit();
        return $insertId;
    }


    public function letUpdate(string $table, array $data, $id = null, array $where = [])
    {
        $this->db->transBegin();
        $builder = $this->db->table($table);
        if (!empty($where)) {
            $builder->where($where);
        } else {
            $builder->where('id', $id);
        }
        $builder->update($data);

        if ($this->db->transStatus() === false) {
            $this->db->transRollback();
            return false;
        }
        $this->db->transCommit();
        return true;
    }

    public function letDelete(string $table, $id = null, array $multi_cond = [])
    {
        $this->db->transBegin();
        $builder = $this->db->table($table);
        if (!empty($multi_cond)) {
            $builder->where($multi_cond);
        } else {
            $builder->where('id', $id);
        }
        $builder->delete();

        if ($this->db->transStatus() === false) {
            $this->db->transRollback();
            return false;
        }
        $this->db->transCommit();
        return true;
    }

    public function letCount(string $table, array $where = [])
    {
        $builder = $this->db->table($table)->select('id');
        if (!empty($where)) {
            $builder->where($where);
        }
        return $builder->countAllResults();
    }

    public function letFind(string $cols = '*', string $table = '', array $where = [], $limit = null)
    {
        $builder = $this->db->table($table)->select($cols);
        if (!empty($where)) {
            $builder->where($where);
        }
        if ($limit !== null) {
            $builder->limit($limit);
        }
        $query = $builder->get();
        return $query->getResultArray() ?: false;
    }

    public function getUserByEmail(string $email)
    {
        return $this->db->table('users')
            ->where(['email' => $email, 'status' => '1'])
            ->get()
            ->getRowArray();
    }
}
