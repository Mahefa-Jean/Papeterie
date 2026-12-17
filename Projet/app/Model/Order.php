<?php
namespace App\Model;
use flight\database\SimplePdo;
class Order
{
    private SimplePdo $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    public function findAll()
    {
        $stmt = $this->db->query(
            'SELECT
        o.id AS order_id,
        o.order_number,
        o.total_amount,
        o.ordered_at,
        o.created_at,
        o.updated_at,

        c.id AS customer_id,
        c.name AS customer_name,

        u.id AS user_id,
        u.full_name AS user_name,

        os.id AS status_id,
        os.name AS status_name,

        ol.id AS order_line_id,
        ol.quantity,
        ol.unit_price,
        ol.line_total,

        p.id AS product_id,
        p.sku AS product_sku,
        p.name AS product_name

    FROM "order" AS o

    JOIN customer AS c
        ON o.customer_id = c.id

    JOIN user AS u
        ON o.user_id = u.id

    JOIN order_status AS os
        ON o.order_status_id = os.id

    LEFT JOIN order_line AS ol
        ON o.id = ol.order_id

    LEFT JOIN product AS p
        ON ol.product_id = p.id'
        );

        return $stmt->fetchAll(
            \PDO::FETCH_ASSOC
        );
    }
}