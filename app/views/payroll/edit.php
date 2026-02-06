<section class="content-header">
    <h1>Edit Payroll</h1>
</section>

<section class="content">
<div class="container-fluid">

<form method="POST">
    <input type="hidden" name="payroll_id" value="<?= $payroll['payroll_id'] ?>">

    <div class="form-group">
        <label>Bonus (Rp)</label>
        <input type="number" name="bonus" class="form-control"
               value="<?= $payroll['bonuses'] ?>">
    </div>

    <div class="form-group">
        <label>Deduction (Rp)</label>
        <input type="number" name="deduction" class="form-control"
               value="<?= $payroll['deductions'] ?>">
    </div>

    <button class="btn btn-success">Save</button>
    <a href="payroll.php" class="btn btn-secondary">Back</a>
</form>

</div>
</section>
