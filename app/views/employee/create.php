<section class="content-header">
    <div class="container-fluid">
        <h1>Add Employee</h1>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Employee Information</h3>
            </div>

            <form method="POST" action="employee.php?action=store">
                <div class="card-body">

                    <div class="row">
                        <div class="col-md-6">

                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Address</label>
                                <textarea name="address" class="form-control"></textarea>
                            </div>

                            <div class="form-group">
                                <label>Gender</label>
                                <select name="gender" class="form-control">
                                    <option value="">-- Select --</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Date of Birth</label>
                                <input type="date" name="date_of_birth" class="form-control">
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group">
                                <label>Department</label>
                                <select name="department_id" class="form-control" required>
                                    <option value="">-- Select Department --</option>
                                    <?php foreach ($departmentsE as $dE): ?>
                                        <option value="<?= $dE['department_id'] ?>">
                                            <?= htmlspecialchars($dE['department_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>


                            <div class="form-group">
                                <label>Wage</label>
                                <input type="number" name="wage" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Working Days</label>
                                <input type="number" name="working_days" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Working Hours</label>
                                <input type="number" name="working_hours" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="Active" selected>Active</option>
                                    <option value="On Leave">On Leave</option>
                                    <option value="Resigned">Resigned</option>
                                </select>
                            </div>

                        </div>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="employee.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>

    </div>
</section>
