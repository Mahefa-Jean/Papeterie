<?php
namespace App\Model;
use flight\database\SimplePdo;
class Product 
{
    private SimplePdo $db ;

    public function __construct(SimplePdo  $db)
    {
        $this->db = $db;
    }

    public function findAll()
    {
        $stmt = $this->db->query(
            'SELECT product.id , product.sku , product.category_id , product.name , product.image , product.unit_price,product.stock_quantity,product.reorder_threshold,product.is_active,product.created_at,product.updated_at ,category.name AS category_name FROM product
            JOIN category ON product.category_id = category.id'
        );

        return $stmt->fetchAll(
            \PDO::FETCH_ASSOC
        );
    }
}