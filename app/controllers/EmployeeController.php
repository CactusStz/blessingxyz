<?php
session_start();

if (!isset($_SESSION['employee_id']) || $_SESSION['department_id'] != 6) {
    header("Location: /BlessingXYZ/public/login.php");
    exit;
}

require_once __DIR__ . '/../models/EmployeeModel.php';
$model = new EmployeeModel();

$action = $_GET['action'] ?? 'index';
$status = $_GET['status'] ?? 'Active';
$view   = 'index';

if ($action === 'forceDelete' && isset($_GET['id'])) {
    $model->delete((int)$_GET['id']);
    header("Location: employee.php");
    exit;
}

/* SOFT DELETE */
if ($action === 'delete' && isset($_GET['id'])) {
    $model->softDelete((int)$_GET['id']);
    header("Location: employee.php");
    exit;
}

/* STORE */
if ($action === 'store' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $model->insert($_POST);
    header("Location: employee.php");
    exit;
}

/* UPDATE */
if ($action === 'update' && isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $model->update((int)$_GET['id'], $_POST);
    header("Location: employee.php");
    exit;
}

/* VIEWS */
if ($action === 'create') {
    $view = 'create';
}

if ($action === 'edit' && isset($_GET['id'])) {
    $employee = $model->getById((int)$_GET['id']);
    $view = 'edit';
}

/* LIST */
$employees = $model->getByStatus($status);
$departmentsE = $model->getDepartmentsE();

/* DETAIL */
if ($action === 'detail' && isset($_GET['id'])) {
    $employee = $model->getFullById((int)$_GET['id']);
    $view = 'detail';
}
