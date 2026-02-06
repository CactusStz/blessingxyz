<?php
function checkHRAccess() {
    if (!isset($_SESSION['department_id']) || $_SESSION['department_id'] != 6) {
        header("Location: /public/index.php");
        exit();
    }
}
function checkAuth()
{
    if (!isset($_SESSION['employee_id'])) {
        header("Location: /public/login.php");
        exit();
    }
}

