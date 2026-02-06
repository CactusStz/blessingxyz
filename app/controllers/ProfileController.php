<?php
require_once __DIR__ . '/../models/ProfileModel.php';

class ProfileController
{
    public function index()
    {
        $employeeId = $_SESSION['employee_id'];
        $employee = Profile::findWithDetails($employeeId);

        if (!$employee) {
            $error = "Employee not found.";
        }

        require __DIR__ . '/../views/profile/index.php';
    }
}
