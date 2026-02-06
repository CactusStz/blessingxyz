<?php
require_once __DIR__ . '/../config/database.php';

class AttendanceModel
{
    private $db;

    public function __construct()
    {
        $this->db = $GLOBALS['conn'];
    }

    /* =====================================================
       TAP IN / TAP OUT (USED BY attendancecontroller.php)
    ===================================================== */

    public function store(array $data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO attendance
             (employee_id, tap_date, status, photo_path, check_in_status, check_out_status)
             VALUES (?, NOW(), ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "issss",
            $data['employee_id'],
            $data['status'],
            $data['photo_path'],
            $data['check_in_status'],
            $data['check_out_status']
        );

        return $stmt->execute();
    }

    public function getLastToday(int $employee_id)
    {
        $stmt = $this->db->prepare(
            "SELECT status
             FROM attendance
             WHERE employee_id = ?
               AND DATE(tap_date) = CURDATE()
             ORDER BY tap_date DESC
             LIMIT 1"
        );

        $stmt->bind_param("i", $employee_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function hasTapInToday(int $employee_id)
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) AS total
             FROM attendance
             WHERE employee_id = ?
               AND DATE(tap_date) = CURDATE()
               AND status = 'Tap in'"
        );

        $stmt->bind_param("i", $employee_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()['total'] > 0;
    }

    /* =====================================================
       ATTENDANCE HISTORY (USED BY HR)
    ===================================================== */

    public function getDailyHistory($date = null, $employee_id = null)
    {
        $sql = "
            SELECT
                e.employee_id,
                e.name AS employee_name,
                DATE(a.tap_date) AS attendance_date,

                MIN(CASE WHEN a.status = 'Tap in' THEN a.tap_date END) AS check_in,
                MAX(CASE WHEN a.status = 'Tap out' THEN a.tap_date END) AS check_out,

                MIN(CASE WHEN a.status = 'Tap in' THEN a.photo_path END) AS photo,

                MIN(CASE WHEN a.status = 'Tap in' THEN a.check_in_status END) AS check_in_status,
                MAX(CASE WHEN a.status = 'Tap out' THEN a.check_out_status END) AS check_out_status,

                TIMESTAMPDIFF(
                    MINUTE,
                    MIN(CASE WHEN a.status = 'Tap in' THEN a.tap_date END),
                    MAX(CASE WHEN a.status = 'Tap out' THEN a.tap_date END)
                ) AS work_minutes

            FROM attendance a
            JOIN employees e ON e.employee_id = a.employee_id
            WHERE a.tap_date IS NOT NULL
        ";

        $params = [];
        $types  = "";

        if ($date) {
            $sql .= " AND DATE(a.tap_date) = ?";
            $params[] = $date;
            $types .= "s";
        }

        if ($employee_id) {
            $sql .= " AND a.employee_id = ?";
            $params[] = $employee_id;
            $types .= "i";
        }

        $sql .= "
            GROUP BY e.employee_id, DATE(a.tap_date)
            ORDER BY attendance_date DESC
        ";

        $stmt = $this->db->prepare($sql);

        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getAllEmployees()
    {
        $stmt = $this->db->prepare(
            "SELECT employee_id, name FROM employees ORDER BY name"
        );
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function HasTapOutToday(int $employee_id): bool
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) AS total
            FROM attendance
            WHERE employee_id = ?
            AND DATE(tap_date) = CURDATE()
            AND status = 'Tap out'"
        );

        $stmt->bind_param("i", $employee_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()['total'] > 0;
    }

    public function upsertAttendanceDaily(int $employee_id, string $work_date)
{
    $stmt = $this->db->prepare("
        SELECT
            MIN(CASE WHEN status = 'Tap in' THEN tap_date END) AS check_in,
            MAX(CASE WHEN status = 'Tap out' THEN tap_date END) AS check_out
        FROM attendance
        WHERE employee_id = ?
          AND DATE(tap_date) = ?
    ");

    $stmt->bind_param("is", $employee_id, $work_date);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!$row['check_in'] || !$row['check_out']) {
        return false;
    }

    $minutes = (strtotime($row['check_out']) - strtotime($row['check_in'])) / 60;
    $hours   = round($minutes / 60, 2);

    $status = $hours >= 8 ? 'present' : 'incomplete';

    $stmt = $this->db->prepare("
        INSERT INTO attendance_daily
        (employee_id, work_date, first_check_in, last_check_out, total_work_hours, attendance_status)
        VALUES (?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            first_check_in = VALUES(first_check_in),
            last_check_out = VALUES(last_check_out),
            total_work_hours = VALUES(total_work_hours),
            attendance_status = VALUES(attendance_status)
    ");

    $stmt->bind_param(
        "isssds",
        $employee_id,
        $work_date,
        $row['check_in'],
        $row['check_out'],
        $hours,
        $status
    );

    return $stmt->execute();
}

}
