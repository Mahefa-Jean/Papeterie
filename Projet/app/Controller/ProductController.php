<?php 
namespace App\Controller;

use flight\Engine;
use App\Model\Product;
use Flight;
class ProductController
{
    private Product $model;

    public function __construct(
        Product $model
    ) {
        $this->model = $model;
    }

    public function index()
    {
        $products = $this->model->findAll();

        Flight::render(
            'products/index',
            [
                'products' => $products
            ]
        );
    }
}