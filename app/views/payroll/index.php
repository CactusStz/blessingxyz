<section class="content-header">
    <h1>Payroll</h1>
</section>

<section class="content">
<div class="container-fluid">

<?php if (!empty($message)): ?>
    <div class="alert alert-success"><?= $message ?></div>
<?php endif; ?>

<form method="GET" class="mb-3">
    <label>Payroll Period</label>
    <select name="period_id" class="form-control" onchange="this.form.submit()">
        <option value="">-- Select Period --</option>
        <?php foreach ($periods as $p): ?>
            <option value="<?= $p['payroll_period_id'] ?>"
                <?= ($_GET['period_id'] ?? '') == $p['payroll_period_id'] ? 'selected' : '' ?>>
                <?= $p['start_date'] ?> → <?= $p['end_date'] ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>

<?php if (!empty($_GET['period_id'])): ?>
    <a href="payroll.php?action=generate&period_id=<?= $_GET['period_id'] ?>"
       class="btn btn-primary mb-3"
       onclick="return confirm('Generate payroll for this period?')">
        Generate Payroll
    </a>
<?php endif; ?>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Employee</th>
            <th>Base Salary</th>
            <th>Work Hours</th>
            <th>Bonus</th>
            <th>Deduction</th>
            <th>Net Salary</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($payrolls as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td>Rp <?= number_format($row['base_salary']) ?></td>
            <td><?= $row['total_work_hours'] ?></td>
            <td>Rp <?= number_format($row['bonuses']) ?></td>
            <td>Rp <?= number_format($row['deductions']) ?></td>
            <td><strong>Rp <?= number_format($row['net_salary']) ?></strong></td>
            <td>
                <a href="payroll.php?action=edit&id=<?= $row['payroll_id'] ?>"
                   class="btn btn-sm btn-warning">
                   Edit
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

</div>
</section>
