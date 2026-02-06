<?php
session_start();

/* =========================
   ACCESS CONTROL (HR ONLY)
========================= */
if (!isset($_SESSION['employee_id']) || $_SESSION['department_id'] != 6) {
    header("Location: /BlessingXYZ/public/login.php");
    exit;
}

require_once __DIR__ . '/../models/AttendanceModel.php';

$model = new AttendanceModel();
$view='index';

/* =========================
   FILTERS
========================= */
$date        = $_GET['date'] ?? null;
$employee_id = $_GET['employee_id'] ?? null;

/* =========================
   DATA
========================= */
$history   = $model->getDailyHistory($date, $employee_id);
$employees = $model->getAllEmployees();
