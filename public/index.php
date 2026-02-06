<?php
session_start();
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/config/auth.php';

if (!isset($_SESSION['employee_id'], $_SESSION['department_id'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

if ($_SESSION['department_id'] == 6) {
    header("Location: profile.php");
    exit();
}

header("Location: profile.php");
exit();
