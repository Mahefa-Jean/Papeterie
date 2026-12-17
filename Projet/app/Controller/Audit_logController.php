<?php 
namespace App\Controller;

use flight\Engine;
use App\Model\Audit_log;
use Flight;
class Audit_logController
{
    private Audit_log $model;

    public function __construct(
        Audit_log $model
    ) {
        $this->model = $model;
    }

    public function index()
    {
        $audit_logs = $this->model->findAll();

        Flight::render(
            'audit_logs/index',
            [
                'audit_logs' => $audit_logs
            ]
        );
    }
}