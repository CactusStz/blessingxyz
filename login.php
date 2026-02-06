<?php
session_start();
require_once __DIR__ . '/../app/config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("
        SELECT employee_id, name, password, department_id, status
        FROM employees
        WHERE email = ?
        LIMIT 1
    ");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {

        if ($user['status'] !== 'Active') {
            $error = 'Your account is not active.';
        }
        elseif ($password !== $user['password']) {
            $error = 'Invalid email or password.';
        }
        else {
            $_SESSION['employee_id']  = $user['employee_id'];
            $_SESSION['name']         = $user['name'];
            $_SESSION['department_id'] = $user['department_id'];

            header("Location:index.php");
            exit();
        }

    } else {
        $error = 'Invalid email or password.';
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Login</title>
    <link rel="stylesheet" href="assets/custom/login.css">
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <?php if (!empty($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="post" action="">
            <label for="email">Email</label>
            <input type="text" id="email" name="email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <a href="forgot_password.php">Forgot Password?</a>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
