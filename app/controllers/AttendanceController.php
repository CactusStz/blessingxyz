<?php
session_start();
date_default_timezone_set('Asia/Jakarta'); 
if (!isset($_SESSION['employee_id'])) {
    header("Location: /BlessingXYZ/public/login.php");
    exit;
}

require_once __DIR__ . '/../models/AttendanceModel.php';

$model = new AttendanceModel();
$employee_id = (int) $_SESSION['employee_id'];

$view = 'index';
$message = '';

$today = date('Y-m-d');

$officeStart = new DateTime($today . ' 09:00');
$officeEnd   = new DateTime($today . ' 18:00');


/*
|--------------------------------------------------------------------------
| Fetch attendance state
|--------------------------------------------------------------------------
*/
$last        = $model->getLastToday($employee_id);
$hasTapIn   = $model->hasTapInToday($employee_id);
$hasTapOut  = $model->hasTapOutToday($employee_id);
/*
|
| Handle POST
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $status = $_POST['status'] ?? null;

    if (!in_array($status, ['Tap in', 'Tap out'], true)) {
        $message = 'Invalid action.';
        goto render;
    }

/*
|--------------------------------------------------------------------------
| Business Rules (ONE check-in & ONE check-out per day)
|--------------------------------------------------------------------------
*/

if ($status === 'Tap in') {

    if ($hasTapIn) {
        $message = 'You have already tapped in today.';
        goto render;
    }
}

if ($status === 'Tap out') {

    if (!$hasTapIn) {
        $message = 'You must tap in before tapping out.';
        goto render;
    }

    if ($hasTapOut) {
        $message = 'You have already tapped out today.';
        goto render;
    }
}


    /*
    |--------------------------------------------------------------------------
    | File Validation
    |--------------------------------------------------------------------------
    */
    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        $message = 'Please upload your face photo.';
        goto render;
    }

    $allowed = ['jpg', 'jpeg', 'png'];
    $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed, true)) {
        $message = 'Invalid image format.';
        goto render;
    }

    if ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
        $message = 'Image must be under 2MB.';
        goto render;
    }

    /*
    |--------------------------------------------------------------------------
    | Save Image
    |--------------------------------------------------------------------------
    */
    $uploadDir = __DIR__ . '/../../public/uploads/attendance/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $filename = uniqid('att_', true) . '.' . $ext;
    $path = 'uploads/attendance/' . $filename;

    if (!move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__ . '/../../public/' . $path)) {
        $message = 'Failed to upload image.';
        goto render;
    }

    /*
    |--------------------------------------------------------------------------
    | TIME STATUS LOGIC
    |--------------------------------------------------------------------------
    */
    $now = new DateTime();

    $checkInStatus  = null;
    $checkOutStatus = null;

    if ($status === 'Tap in') {
        $checkInStatus = ($now <= $officeStart)
            ? 'ontime'
            : 'late check in';
    }

    if ($status === 'Tap out') {
        $checkOutStatus = ($now < $officeEnd)
            ? 'early tap out'
            : 'ontime';
    }

    /*
    |--------------------------------------------------------------------------
    | Store Attendance
    |--------------------------------------------------------------------------
    */
    $model->store([
        'employee_id'      => $employee_id,
        'status'           => $status,
        'photo_path'       => $path,
        'check_in_status'  => $checkInStatus,
        'check_out_status' => $checkOutStatus
    ]);
    
    if ($status === 'Tap out') {
    $model->upsertAttendanceDaily($employee_id, $today);
    }


    $message = "Successfully recorded {$status}.";

    $last      = $model->getLastToday($employee_id);
    $hasTapIn = $model->hasTapInToday($employee_id);
}

render:
