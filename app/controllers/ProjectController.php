<?php
session_start();

if (!isset($_SESSION['employee_id']) || $_SESSION['department_id'] != 6) {
    header("Location: /BlessingXYZ/public/login.php");
    exit;
}

require_once __DIR__ . '/../models/ProjectModel.php';
$model = new ProjectModel();

$action = $_GET['action'] ?? 'index';
$status = $_GET['status'] ?? null;
$view   = 'index';

/* DELETE */
if ($action === 'delete' && isset($_GET['id'])) {
    $model->delete((int)$_GET['id']);
    header("Location: project.php");
    exit;
}

/* STORE */
if ($action === 'store' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $model->insert($_POST);
    header("Location: project.php");
    exit;
}

/* UPDATE */
if ($action === 'update' && isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $model->update((int)$_GET['id'], $_POST);
    header("Location: project.php");
    exit;
}

/* VIEWS */
if ($action === 'create') {
    $view = 'create';
}

if ($action === 'edit' && isset($_GET['id'])) {
    $project = $model->getById((int)$_GET['id']);
    $view = 'edit';
}

if ($action === 'detail' && isset($_GET['id'])) {
    $project = $model->getById((int)$_GET['id']);
    $view = 'detail';
}

/* FILTERS */
$search        = $_GET['search'] ?? null;
$department_id = $_GET['department_id'] ?? null;
$sort_deadline = $_GET['sort_deadline'] ?? 'asc';

/* LIST */
$projects = $model->getAll(
    $status,
    $search,
    $department_id,
    $sort_deadline
);

$departments = $model->getDepartments();


