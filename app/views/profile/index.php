<?php require_once __DIR__ . '/../../config/init.php'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Employee Profile</h1>
    </section>

    <section class="content">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php else: ?>
            <div class="card">
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-4">Employee ID</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars($employee['employee_id']) ?></dd>

                        <dt class="col-sm-4">Name</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars($employee['name']) ?></dd>

                        <dt class="col-sm-4">Email</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars($employee['email']) ?></dd>

                        <dt class="col-sm-4">Phone</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars($employee['phone']) ?></dd>

                        <dt class="col-sm-4">Department</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars($employee['department_name']) ?></dd>
                    </dl>
                </div>
            </div>
        <?php endif; ?>
    </section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
