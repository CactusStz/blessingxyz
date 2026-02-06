<?php
require_once __DIR__ . '/../config/database.php';

class Profile
{
    public static function findWithDetails($id)
    {
        global $conn;

        $sql = "
            SELECT e.employee_id, e.name, e.phone, e.email,
                   d.department_name
            FROM employees e
            JOIN departments d ON e.department_id = d.department_id
            WHERE e.employee_id = ?
        ";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
}