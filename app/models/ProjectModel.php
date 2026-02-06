<?php

class ProjectModel
{
    private $conn;

    public function __construct()
    {
        require __DIR__ . '/../config/database.php';
        $this->conn = $conn;
    }

public function getAll(
    $status = null,
    $search = null,
    $department_id = null,
    $sort_deadline = 'asc'
) {
    $sql = "
        SELECT p.*, d.department_name
        FROM projects p
        LEFT JOIN departments d ON p.department_id = d.department_id
        WHERE 1
    ";

    $types  = '';
    $params = [];

    if ($status) {
        $sql .= " AND p.status = ?";
        $types .= 's';
        $params[] = $status;
    }

    if ($search) {
        $sql .= " AND (
            p.project_name LIKE ?
            OR p.project_description LIKE ?
        )";
        $types .= 'ss';
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    if ($department_id) {
        $sql .= " AND p.department_id = ?";
        $types .= 'i';
        $params[] = $department_id;
    }

    /* Sort */
    $sort_deadline = strtolower($sort_deadline) === 'desc' ? 'DESC' : 'ASC';
    $sql .= " ORDER BY p.deadline_date $sort_deadline";

    $stmt = $this->conn->prepare($sql);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    return $stmt->get_result();
}


    public function getById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT p.*, d.department_name
             FROM projects p
             LEFT JOIN departments d ON p.department_id = d.department_id
             WHERE p.project_id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insert($data)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO projects (
                project_name,
                project_description,
                status,
                department_id,
                deadline_date,
                progress
            ) VALUES (?,?,?,?,?,?)"
        );

        $stmt->bind_param(
            "sssisi",
            $data['project_name'],
            $data['project_description'],
            $data['status'],
            $data['department_id'],
            $data['deadline_date'],
            $data['progress']
        );

        return $stmt->execute();
    }

    public function update($id, $data)
    {
        $stmt = $this->conn->prepare(
            "UPDATE projects SET
                project_name = ?,
                project_description = ?,
                status = ?,
                department_id = ?,
                deadline_date = ?,
                progress = ?
             WHERE project_id = ?"
        );

        $stmt->bind_param(
            "sssisii",
            $data['project_name'],
            $data['project_description'],
            $data['status'],
            $data['department_id'],
            $data['deadline_date'],
            $data['progress'],
            $id
        );

        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM projects WHERE project_id = ?"
        );
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    public function getDepartments()
    {
        $result = $this->conn->query(
            "SELECT department_id, department_name FROM departments ORDER BY department_name"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /*For Kanban Board*/
    public function getByDepartment($department_id)
{
    $stmt = $this->conn->prepare(
        "SELECT *
         FROM projects
         WHERE department_id = ?
         ORDER BY deadline_date ASC"
    );

    $stmt->bind_param("i", $department_id);
    $stmt->execute();
    return $stmt->get_result();
}

public function getByIdAndDepartment($project_id, $department_id)
{
    $stmt = $this->conn->prepare(
        "SELECT *
         FROM projects
         WHERE project_id = ?
         AND department_id = ?"
    );

    $stmt->bind_param("ii", $project_id, $department_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

public function updateStatusAndProgress($project_id, $status, $progress)
{
    $stmt = $this->conn->prepare(
        "UPDATE projects
         SET status = ?, progress = ?
         WHERE project_id = ?"
    );

    $stmt->bind_param("sii", $status, $progress, $project_id);
    return $stmt->execute();
}


}
