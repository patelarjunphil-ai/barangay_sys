<?php

namespace App\Models;

use CodeIgniter\Model;

class ResidentModel extends Model
{
    protected $table = 'residents';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields = ['name', 'age', 'gender', 'address', 'photo_path', 'civil_status', 'voter_status'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'name'         => 'required|min_length[3]',
        'age'          => 'required|integer',
        'gender'       => 'required|in_list[Male,Female,Other]',
        'address'      => 'required',
        'civil_status' => 'required|in_list[Single,Married,Widowed,Separated]',
        'voter_status' => 'required|in_list[Registered,Not Registered]',
    ];
}
