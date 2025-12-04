<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\Response;

class FileServer extends Controller
{
    public function serve($folder, $filename)
    {
        // Whitelist allowed folders
        $allowedFolders = ['residents', 'officials', 'households', 'documents', 'blotters'];

        if (!in_array($folder, $allowedFolders)) {
            return $this->response->setStatusCode(403, 'Forbidden');
        }

        $path = WRITEPATH . 'uploads/' . $folder . '/' . $filename;

        if (!file_exists($path)) {
            return $this->response->setStatusCode(404, 'File not found');
        }

        $mime = mime_content_type($path);

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"')
            ->setBody(file_get_contents($path));
    }
}
