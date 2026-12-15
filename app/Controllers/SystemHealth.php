<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;

class SystemHealth extends BaseController
{
    public function page()
    {
        return view('pages/maintenance');
    }

    public function database()
    {
        try {
            $db = db_connect();
            $db->query('SELECT 1');
            return $this->response->setJSON([
                'status' => 'healthy',
                'database' => 'connected',
            ]);
        } catch (DatabaseException $exception) {
            log_message('error', 'Database health check failed: {message}', [
                'message' => $exception->getMessage(),
            ]);
            return $this->response->setStatusCode(503)->setJSON([
                'status' => 'unhealthy',
                'database' => 'disconnected',
            ]);
        }
    }
}
