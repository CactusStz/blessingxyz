<?php
session_start();
require_once __DIR__ . '/../app/config/init.php';
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/config/auth.php';
require_once __DIR__ . '/../app/controllers/ProfileController.php';

checkAuth(); 

$controller = new ProfileController();
$controller->index();
