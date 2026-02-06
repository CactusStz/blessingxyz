<?php

require_once __DIR__ . '/../config/database.php';

class PayrollModel
{
    private $conn;

    public function __construct()
    {
        require __DIR__ . '/../config/database.php';
        $this->conn = $conn;
    }

    /*
    |--------------------------------------------------------------------------
    | Payroll Periods
    |--------------------------------------------------------------------------
    */
    public function getPayrollPeriods()
    {
        $sql = "SELECT * FROM payroll_periods ORDER BY start_date DESC";
        $result = $this->conn->query($sql);

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    /*
    |--------------------------------------------------------------------------
    | Payroll List by Period
    |--------------------------------------------------------------------------
    */
    public function getPayrollByPeriod($periodId)
    {
        $sql = "
            SELECT 
                p.*,
                e.name
            FROM payroll p
            JOIN employees e ON e.employee_id = p.employee_id
            WHERE p.payroll_period_id = ?
            ORDER BY e.name
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $periodId);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }

    public function getPayrollById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM payroll WHERE payroll_id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    /*
    |--------------------------------------------------------------------------
    | Generate Payroll (attendance_daily)
    |--------------------------------------------------------------------------
    */
    public function generatePayroll($periodId)
    {
        /**
         * Get payroll period
         */
        $stmt = $this->conn->prepare(
            "SELECT start_date, end_date FROM payroll_periods WHERE payroll_period_id = ?"
        );
        $stmt->bind_param("i", $periodId);
        $stmt->execute();
        $period = $stmt->get_result()->fetch_assoc();

        if (!$period) {
            return false;
        }

        /**
         * Prevent duplicate generation
         */
        $check = $this->conn->prepare(
            "SELECT COUNT(*) AS total FROM payroll WHERE payroll_period_id = ?"
        );
        $check->bind_param("i", $periodId);
        $check->execute();
        $exists = $check->get_result()->fetch_assoc();

        if ($exists['total'] > 0) {
            return false;
        }

        /**
         * Insert payroll
         */
        $sql = "
            INSERT INTO payroll (
                payroll_period_id,
                employee_id,
                base_salary,
                hourly_rate,
                total_work_hours,
                deductions,
                bonuses,
                gross_salary,
                net_salary
            )
            SELECT
                ?,
                e.employee_id,
                e.base_salary,
                e.hourly_rate,
                ROUND(SUM(a.total_work_hours), 2),
                0,
                0,
                e.base_salary,
                e.base_salary
            FROM attendance_daily a
            JOIN employees e ON e.employee_id = a.employee_id
            WHERE a.work_date BETWEEN ? AND ?
              AND a.attendance_status != 'absent'
            GROUP BY e.employee_id
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "iss",
            $periodId,
            $period['start_date'],
            $period['end_date']
        );

        return $stmt->execute();
    }

    /*
    |--------------------------------------------------------------------------
    | Update Payroll (Bonus & Deduction)
    |--------------------------------------------------------------------------
    */
    public function updatePayroll($id, $bonus, $deduction)
    {
        $sql = "
            UPDATE payroll
            SET
                bonuses = ?,
                deductions = ?,
                gross_salary = base_salary + ?,
                net_salary = base_salary + ? - ?
            WHERE payroll_id = ?
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "dddddi",
            $bonus,
            $deduction,
            $bonus,
            $bonus,
            $deduction,
            $id
        );

        return $stmt->execute();
    }
}
