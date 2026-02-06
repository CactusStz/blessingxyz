<section class="content-header">
    <div class="container-fluid">
        <h1>Edit Employee</h1>
    </div>
</section>

<section class="content">
    <div class="container-fluid">

        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Edit Employee Information</h3>
            </div>

            <form method="POST"
                  action="employee.php?action=update&id=<?= $employee['employee_id'] ?>">

                <div class="card-body">

                    <div class="row">
                        <div class="col-md-6">

                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name"
                                       value="<?= htmlspecialchars($employee['name']) ?>"
                                       class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email"
                                       value="<?= htmlspecialchars($employee['email']) ?>"
                                       class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Password (leave blank to keep)</label>
                                <input type="password" name="password" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="phone"
                                       value="<?= htmlspecialchars($employee['phone']) ?>"
                                       class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Address</label>
                                <textarea name="address"
                                          class="form-control"><?= htmlspecialchars($employee['address']) ?></textarea>
                            </div>

                            <div class="form-group">
                                <label>Gender</label>
                                <select name="gender" class="form-control">
                                    <option value="Male" <?= $employee['gender']=='Male'?'selected':'' ?>>Male</option>
                                    <option value="Female" <?= $employee['gender']=='Female'?'selected':'' ?>>Female</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Date of Birth</label>
                                <input type="date" name="date_of_birth"
                                       value="<?= $employee['date_of_birth'] ?>"
                                       class="form-control">
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group">
                                <label>Department ID</label>
                                <input type="number" name="department_id"
                                       value="<?= $employee['department_id'] ?>"
                                       class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Wage</label>
                                <input type="number" name="wage"
                                       value="<?= $employee['wage'] ?>"
                                       class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Working Days</label>
                                <input type="number" name="working_days"
                                       value="<?= $employee['working_days'] ?>"
                                       class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Working Hours</label>
                                <input type="number" name="working_hours"
                                       value="<?= $employee['working_hours'] ?>"
                                       class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <?php foreach (['Active','On Leave','Resigned'] as $s): ?>
                                        <option value="<?= $s ?>" <?= $employee['status']===$s?'selected':'' ?>>
                                            <?= $s ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                        </div>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-success">Update</button>
                    <a href="employee.php?action=detail&id=<?= $employee['employee_id'] ?>"
                       class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>

    </div>
</section>
