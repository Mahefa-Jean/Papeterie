<?php
namespace App\Model;
use flight\database\SimplePdo;
class Audit_log 
{
    private SimplePdo $db ;

    public function __construct(SimplePdo  $db)
    {
        $this->db = $db;
    }

    public function findAll()
    {
        $stmt = $this->db->query(
        'SELECT
            a.id AS audit_id,
            a.user_id,
            a.action,
            a.entity_type,
            a.entity_id,
            a.details,
            a.created_at,

            u.id AS user_id,
            u.full_name AS user_name

        FROM audit_log AS a

        LEFT JOIN user AS u
            ON u.id = a.user_id

        ORDER BY a.created_at DESC'
    );


        return $stmt->fetchAll(
            \PDO::FETCH_ASSOC
        );
    }
}