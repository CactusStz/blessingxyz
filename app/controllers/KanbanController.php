<?php
session_start();

if (!isset($_SESSION['employee_id'])) {
    header("Location: /BlessingXYZ/public/login.php");
    exit;
}

require_once __DIR__ . '/../models/ProjectModel.php';

$model = new ProjectModel();
$department_id = (int) $_SESSION['department_id'];
$action = $_GET['action'] ?? 'index';

/*
|--------------------------------------------------------------------------
| Kanban Routing
|--------------------------------------------------------------------------
*/

switch ($action) {

    /* =========================
       DETAIL VIEW
       ========================= */
    case 'detail':

        if (!isset($_GET['id'])) {
            header("Location: kanban.php");
            exit;
        }

        $id = (int) $_GET['id'];
        $project = $model->getById($id);

        if (!$project || $project['department_id'] != $department_id) {
            header("Location: kanban.php");
            exit;
        }

        $view = 'detail';
        break;

    /* =========================
       UPDATE (STATUS + PROGRESS ONLY)
       ========================= */
    case 'update':

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: kanban.php");
            exit;
        }

        if (!isset($_GET['id'])) {
            header("Location: kanban.php");
            exit;
        }

        $id = (int) $_GET['id'];

        $project = $model->getById($id);
        if (!$project || $project['department_id'] != $department_id) {
            header("Location: kanban.php");
            exit;
        }

        $status   = $_POST['status'] ?? $project['status'];
        $progress = (int) ($_POST['progress'] ?? $project['progress']);

        /*
        |--------------------------------------------------------------------------
        | Business Rule Enforcement
        |--------------------------------------------------------------------------
        | Success is only allowed when progress is 100%
        */
        if ($status === 'Success' && $progress < 100) {
            header("Location: kanban.php?action=detail&id={$id}&error=progress");
            exit;
        }

        $data = [
            'status'   => $status,
            'progress' => $progress,
        ];

        $model->update($id, array_merge($project, $data));

        header("Location: kanban.php?action=detail&id={$id}");
        exit;


    /* =========================
       INDEX (KANBAN BOARD)
       ========================= */
    default:

        $projects = $model->getAll(
            null,
            null,
            $department_id
        );

        $todo = [];
        $in_progress = [];
        $success = [];

        while ($p = $projects->fetch_assoc()) {
            switch ($p['status']) {
                case 'To do':
                    $todo[] = $p;
                    break;
                case 'In Progress':
                    $in_progress[] = $p;
                    break;
                case 'Success':
                    $success[] = $p;
                    break;
            }
        }

        $view = 'index';
        break;
}
