<?php

namespace App\Models;

use CodeIgniter\Model;

class BackupModel extends Model
{
    protected $table = 'backups';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['filename', 'size', 'created_at'];
    protected $useTimestamps = false; // We manage created_at manually or rely on DB default if needed, but easier to just let model handle it if we used useTimestamps=true with createdField.
    // Wait, the migration has created_at. Let's set useTimestamps to true for createdField only.

    // Actually, for backups, we might insert it manually after file creation.
    // Let's stick to simple setup.
}
