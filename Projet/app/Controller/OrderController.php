<?php 
namespace App\Controller;

use flight\Engine;
use App\Model\Order;
use Flight;
class OrderController
{
    private Order $model;

    public function __construct(
        Order $model
    ) {
        $this->model = $model;
    }

    public function index()
    {
        $order = $this->model->findAll();

        Flight::render(
            'order/index',
            [
                'orders' => $order
            ]
        );
    }
}