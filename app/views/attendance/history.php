<section class="content-header">
    <h1>Attendance History</h1>
</section>

<section class="content">
    <div class="container-fluid">

        <!-- FILTER FORM -->
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Filter Attendance</h3>
            </div>

            <form method="GET" action="attendancehistory.php">
                <div class="card-body">
                    <div class="row">

                        <div class="col-md-4">
                            <label>Date</label>
                            <input type="date" name="date" class="form-control"
                                   value="<?= htmlspecialchars($date ?? '') ?>">
                        </div>

                        <div class="col-md-4">
                            <label>Employee</label>
                            <select name="employee_id" class="form-control">
                                <option value="">All Employees</option>
                                <?php foreach ($employees as $emp): ?>
                                    <option value="<?= $emp['employee_id'] ?>"
                                        <?= ($employee_id == $emp['employee_id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($emp['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4 d-flex align-items-end">
                            <button class="btn btn-primary btn-block">
                                Apply Filter
                            </button>
                        </div>

                    </div>
                </div>
            </form>
        </div>

        <!-- ATTENDANCE TABLE -->
        <div class="card">
            <div class="card-body table-responsive p-0">
                <table class="table table-bordered table-hover text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th>Photo</th>
                            <th>Employee</th>
                            <th>Date</th>
                            <th>Check In</th>
                            <th>Check In Status</th>
                            <th>Check Out</th>
                            <th>Check Out Status</th>
                            <th>Work Hours</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php if (empty($history)): ?>
                            <tr>
                                <td colspan="9">No attendance records found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($history as $row): ?>

                                <?php
                                $hours = $row['work_minutes']
                                    ? round($row['work_minutes'] / 60, 2)
                                    : 0;

                                $fulfilled = $hours >= 8;
                                ?>

                                <tr>
                                    <td>
                                        <?php if ($row['photo']): ?>
                                            <img src="/BlessingXYZ/public/<?= htmlspecialchars($row['photo']) ?>"
                                                 width="60" class="img-thumbnail">
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>

                                    <td><?= htmlspecialchars($row['employee_name']) ?></td>

                                    <td><?= htmlspecialchars($row['attendance_date']) ?></td>

                                    <td><?= $row['check_in'] ? date('H:i:s', strtotime($row['check_in'])) : '-' ?></td>

                                    <td><?= $row['check_in_status'] ?: '-' ?></td>

                                    <td><?= $row['check_out'] ? date('H:i:s', strtotime($row['check_out'])) : '-' ?></td>

                                    <td><?= $row['check_out_status'] ?: '-' ?></td>

                                    <td><?= $hours ?> hrs</td>

                                    <td>
                                        <span class="badge <?= $fulfilled ? 'badge-success' : 'badge-warning' ?>">
                                            <?= $fulfilled ? 'Fulfilled' : 'Not Fulfilled' ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>
