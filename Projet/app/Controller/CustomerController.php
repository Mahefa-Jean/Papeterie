<?php 
namespace App\Controller;

use flight\Engine;
use App\Model\Customer;
use Flight;
class CustomerController
{
    private Customer $model;

    public function __construct(
        Customer $model
    ) {
        $this->model = $model;
    }

    public function index()
    {
        $customers = $this->model->findAll();

        Flight::render(
            'customers/index',
            [
                'customers' => $customers
            ]
        );
    }
}