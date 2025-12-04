<?php

namespace App\Models;

use CodeIgniter\Model;

class BlotterModel extends Model
{
    protected $table = 'blotters';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['complaint_type', 'complainant_id', 'respondent_id', 'incident_date', 'status', 'resolution', 'pdf_path'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'complaint_type' => 'required',
        'incident_date'  => 'required|valid_date',
        'status'         => 'in_list[Pending,Ongoing,Resolved,Dismissed]',
    ];
}
