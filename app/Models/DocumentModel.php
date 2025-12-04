<?php

namespace App\Models;

use CodeIgniter\Model;

class DocumentModel extends Model
{
    protected $table = 'documents';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false; // No soft delete requirement for documents usually, or as per preference
    protected $allowedFields = ['resident_id', 'type', 'purpose', 'status', 'certificate_number', 'pdf_path'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'resident_id' => 'required|integer',
        'type'        => 'required',
        'status'      => 'in_list[Pending,Approved,Rejected,Released]',
    ];
}
