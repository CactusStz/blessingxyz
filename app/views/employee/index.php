<section class="content-header">
    <h1>Employee Management</h1>
</section>

<section class="content">
    <div class="card">
        <div class="card-header d-flex align-items-center">
            <form method="GET" class="mb-0">
                <label class="mb-1">Status</label>
                <input type="hidden" name="action" value="index">
                <select name="status"
                        class="form-control form-control-sm"
                        onchange="this.form.submit()">
                    <?php foreach (['Active','On Leave','Resigned'] as $s): ?>
                        <option value="<?= $s ?>" <?= $s === $status ? 'selected' : '' ?>>
                            <?= $s ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>

            <a href="employee.php?action=create"
            class="btn btn-primary btn-sm ml-auto">
                Add Employee
            </a>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th><th>Name</th><th>Email</th>
                        <th>Phone</th><th>Department</th><th>Action</th>
                    </tr>
                </thead>
                    <tbody>
                    <?php while ($row = $employees->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['employee_id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['department_name']) ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                        <td>
                            <a href="employee.php?action=detail&id=<?= $row['employee_id'] ?>"
                                class="btn btn-info btn-sm">
                                Details
                            </a>
                            <?php if ($row['status'] !== 'Resigned'): ?>
                            <a href="employee.php?action=delete&id=<?= $row['employee_id'] ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Mark this employee as resigned?')">
                                Resign
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
            </table>
        </div>
    </div>
</section>
