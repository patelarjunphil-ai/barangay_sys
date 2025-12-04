<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields = ['username', 'password_hash', 'email', 'role', 'status', 'last_login'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'username' => 'required|is_unique[users.username,id,{id}]|min_length[3]',
        'email'    => 'required|valid_email|is_unique[users.email,id,{id}]',
        'role'     => 'required|in_list[admin,staff,viewer]',
        'status'   => 'in_list[active,inactive]',
    ];
}
