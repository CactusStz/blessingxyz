    <?php
    session_start();

    if (!isset($_SESSION['employee_id'])) {
        header("Location: /BlessingXYZ/public/login.php");
        exit;
    }

    require_once __DIR__ . '/../models/PayrollModel.php';

    $model = new PayrollModel();

    $view = 'index';
    $message = '';

    /*
    |--------------------------------------------------------------------------
    | Actions
    |--------------------------------------------------------------------------
    */
    $action = $_GET['action'] ?? null;

    if ($action === 'generate' && isset($_GET['period_id'])) {
        $model->generatePayroll((int)$_GET['period_id']);
        $message = 'Payroll generated successfully.';
    }

    if ($action === 'edit' && isset($_GET['id'])) {
        $payroll = $model->getPayrollById((int)$_GET['id']);
        $view = 'edit';
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $model->updatePayroll(
            (int) $_POST['payroll_id'],
            (float) $_POST['bonus'],
            (float) $_POST['deduction']
        );


        header("Location: payroll.php");
        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | Default Data
    |--------------------------------------------------------------------------
    */
    $periods = $model->getPayrollPeriods();

    if (!empty($_GET['period_id'])) {
        $payrolls = $model->getPayrollByPeriod((int)$_GET['period_id']);
    } else {
        $payrolls = [];
    }
