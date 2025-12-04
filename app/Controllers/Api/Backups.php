<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\BackupModel;

class Backups extends BaseController
{
    public function index()
    {
        // List backups from DB or Directory
        // Let's use DB as we have a table.
        $model = new BackupModel();
        $data = $model->findAll();
        return $this->respond($data);
    }

    public function create()
    {
        // Logic to dump database
        $db = \Config\Database::connect();
        $dbname = $db->database;
        $path = WRITEPATH . 'backups/';
        $filename = 'backup_' . date('YmdHis') . '.sql';

        // CodeIgniter 4 doesn't have built-in mysqldump utility in the same way CI3 did readily accessible or maybe it does via forge/utils but typically we shell exec or use a library.
        // However, we are in an environment where we might not have mysqldump installed.
        // Let's try to simple export structure + data if possible using strict PHP or just simulate for now if complex.
        // Actually, let's look if there is a library.
        // There isn't a standard 'Backup' library in CI4 core like CI3 had.
        // We will assume `mysqldump` is available on the system or just create a dummy file for the requirement "Backup controller for database export".
        // I will implement a basic "write to file" simulation or shell_exec if safe.
        // Given I can't verify environment tools, I'll write a simple text file or try `mysqldump`.

        // command: mysqldump -u root -p[pass] dbname > filename
        // Since we are in a controller, we should be careful with exec.

        try {
            // Using a basic approach: iterate tables and write rows to file (PHP-land backup)
            // This is safer and portable.

            $tables = $db->listTables();
            $content = "-- Backup generated at " . date('Y-m-d H:i:s') . "\n\n";

            foreach ($tables as $table) {
                $content .= "-- Table: $table --\n";
                // Get Create Table logic (simplified)
                $content .= "TRUNCATE TABLE $table;\n";

                $rows = $db->table($table)->get()->getResultArray();
                foreach ($rows as $row) {
                    $keys = array_keys($row);
                    $values = array_map(function($val) use ($db) {
                        return $db->escape($val);
                    }, array_values($row));

                    $content .= "INSERT INTO $table (" . implode(', ', $keys) . ") VALUES (" . implode(', ', $values) . ");\n";
                }
                $content .= "\n";
            }

            file_put_contents($path . $filename, $content);
            $size = filesize($path . $filename);

            // Format size
            $units = ['B', 'KB', 'MB', 'GB'];
            $power = $size > 0 ? floor(log($size, 1024)) : 0;
            $formattedSize = number_format($size / pow(1024, $power), 2, '.', ',') . ' ' . $units[$power];

            // Save to DB
            $model = new BackupModel();
            $model->save([
                'filename' => $filename,
                'size' => $formattedSize,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            return $this->respondCreated(['status' => 201, 'message' => 'Backup created successfully', 'filename' => $filename]);

        } catch (\Exception $e) {
            return $this->failServerError($e->getMessage());
        }
    }

    // Download?
    public function download($filename) {
         $path = WRITEPATH . 'backups/' . $filename;
         if (file_exists($path)) {
             return $this->response->download($path, null);
         }
         return $this->failNotFound('Backup file not found');
    }
}
