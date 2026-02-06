<?php

class EmployeeModel
{
    private $conn;

    public function __construct()
    {
        require __DIR__ . '/../config/database.php';
        $this->conn = $conn;
    }
    public function getByStatus($status)
    {
        $stmt = $this->conn->prepare(
            "SELECT e.*, d.department_name
             FROM employees e
             JOIN departments d ON e.department_id = d.department_id
             WHERE e.status = ?"
        );
        $stmt->bind_param("s", $status);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM employees WHERE employee_id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getFullById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT e.*, d.department_name
             FROM employees e
             JOIN departments d ON e.department_id = d.department_id
             WHERE e.employee_id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insert($data)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO employees (
                name, email, phone, address, gender, date_of_birth,
                password, wage, department_id,
                working_days, working_hours, status
            ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)"
        );

        $stmt->bind_param(
            "sssssssiiiis",
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['address'],
            $data['gender'],
            $data['date_of_birth'],
            $data['password'],    
            $data['wage'],
            $data['department_id'],
            $data['working_days'],
            $data['working_hours'],
            $data['status']
        );

        return $stmt->execute();
    }
    public function update($id, $data)
    {
        $stmt = $this->conn->prepare(
            "UPDATE employees SET
                name = ?,
                email = ?,
                phone = ?,
                address = ?,
                gender = ?,
                date_of_birth = ?,
                password = ?,
                wage = ?,
                department_id = ?,
                working_days = ?,
                working_hours = ?,
                status = ?
             WHERE employee_id = ?"
        );

        $stmt->bind_param(
            "sssssssiiiisi",
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['address'],
            $data['gender'],
            $data['date_of_birth'],
            $data['password'],
            $data['wage'],
            $data['department_id'],
            $data['working_days'],
            $data['working_hours'],
            $data['status'],
            $id
        );

        return $stmt->execute();
    }
    public function softDelete($id)
    {
        $stmt = $this->conn->prepare(
            "UPDATE employees SET status = 'Resigned' WHERE employee_id = ?"
        );
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM employees WHERE employee_id = ?"
        );
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

     public function getDepartmentsE()
    {
        $stmt = $this->conn->prepare(
            "SELECT department_id, department_name FROM departments ORDER BY department_name"
        );
        $stmt->execute();
        return $stmt->get_result();
    }

}
