<?php
namespace App\Model;
use flight\database\SimplePdo;
class Customer 
{
    private SimplePdo $db ;

    public function __construct(SimplePdo  $db)
    {
        $this->db = $db;
    }

    public function findAll()
    {
        $stmt = $this->db->query(
            'SELECT customer.id , customer.name , customer.email , customer.phone , customer.address , customer.created_at ,customer_type.name AS customer_type_name FROM customer
            JOIN customer_type ON customer.customer_type_id = customer_type.id'
        );

        return $stmt->fetchAll(
            \PDO::FETCH_ASSOC
        );
    }
}