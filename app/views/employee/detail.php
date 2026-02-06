<section class="content-header">
    <div class="container-fluid">
        <h1>Employee Detail</h1>
    </div>
</section>

    <section class="content">
              <div class="card">   
                <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Name</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($employee['name']) ?></dd>

                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($employee['email']) ?></dd>

                    <dt class="col-sm-4">Phone</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($employee['phone']) ?></dd>

                    <dt class="col-sm-4">Address</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($employee['address']) ?></dd>

                    <dt class="col-sm-4">Gender</dt>
                    <dd class="col-sm-8"><?= $employee['gender'] ?></dd>

                    <dt class="col-sm-4">Date of Birth</dt>
                    <dd class="col-sm-8"><?= $employee['date_of_birth'] ?></dd>

                    <dt class="col-sm-4">Department</dt>
                    <dd class="col-sm-8"><?= $employee['department_name'] ?></dd>

                    <dt class="col-sm-4">Wage</dt>
                    <dd class="col-sm-8"><?= number_format($employee['wage']) ?></dd>

                    <dt class="col-sm-4">Working Days</dt>
                    <dd class="col-sm-8"><?= $employee['working_days'] ?></dd>

                    <dt class="col-sm-4">Working Hours</dt>
                    <dd class="col-sm-8"><?= $employee['working_hours'] ?></dd>

                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8"><?= $employee['status'] ?></dd>
                </dl>

                <hr>

                <a href="employee.php?action=edit&id=<?= $employee['employee_id'] ?>"
                   class="btn btn-info">
                    Edit
                </a>

                <?php if ($employee['status'] !== 'Resigned'): ?>
                    <a href="employee.php?action=delete&id=<?= $employee['employee_id'] ?>"
                       class="btn btn-warning"
                       onclick="return confirm('Mark employee as resigned?')">
                        Resign
                    </a>
                <?php endif; ?>

                <a href="employee.php?action=forceDelete&id=<?= $employee['employee_id'] ?>"
                    class="btn btn-danger"
                    onclick="return confirm('This will permanently delete the employee. Continue?')">
                    Delete Permanently
                </a>

                <a href="employee.php" class="btn btn-secondary float-right">
                    Back
                </a>

            </div>
        </div>
    </section>

