<?php
session_start();

if (!isset($_SESSION['employee_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../app/views/layouts/header.php';
require_once __DIR__ . '/../app/views/layouts/navbar.php';
require_once __DIR__ . '/../app/views/layouts/sidebar.php';
?>

<!-- Content Wrapper -->
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Layout Test Page</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <p>If you can see:</p>
                    <ul>
                        <li>Navbar on top</li>
                        <li>Sidebar on the left</li>
                        <li>AdminLTE styling</li>
                    </ul>
                    <strong>Then your layout system is working correctly.</strong>
                </div>
            </div>
        </div>
    </section>
</div>

<?php
require_once __DIR__ . '/../app/views/layouts/footer.php';

?>
