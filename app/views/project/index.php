<section class="content-header">
    <h1>Project Management</h1>
</section>

<section class="content">
    <div class="card">
<div class="card-header">
    <form method="GET" class="d-flex flex-wrap align-items-end w-100">
        <input type="hidden" name="action" value="index">

        <!-- Status -->
        <div class="mr-2">
            <label class="mb-1">Status</label>
            <select name="status" class="form-control">
                <option value="">All</option>
                <?php foreach (['To do','In Progress','Success'] as $s): ?>
                    <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>>
                        <?= $s ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Search -->
        <div class="mr-2">
            <label class="mb-1">Search</label>
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Project name..."
                   value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
        </div>

        <!-- Department -->
        <div class="mr-2">
            <label class="mb-1">Department</label>
            <select name="department_id" class="form-control">
                <option value="">All</option>

                <?php foreach ($departments as $d): ?>
                    <option value="<?= $d['department_id'] ?>"
                        <?= ($_GET['department_id'] ?? '') == $d['department_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($d['department_name']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <!-- Deadline Sort -->
        <div class="mr-2">
            <label class="mb-1">Deadline</label>
            <select name="sort_deadline" class="form-control">
                <option value="asc"
                    <?= ($_GET['sort_deadline'] ?? 'asc') === 'asc' ? 'selected' : '' ?>>
                    Earliest
                </option>
                <option value="desc"
                    <?= ($_GET['sort_deadline'] ?? '') === 'desc' ? 'selected' : '' ?>>
                    Latest
                </option>
            </select>
        </div>

        <!-- Submit -->
        <button class="btn btn-secondary mr-auto">
            Filter
        </button>

        <!-- Add -->
        <a href="project.php?action=create"
           class="btn btn-primary">
            Add Project
        </a>

    </form>
        </div>
        <div class="card-body">
            <table class="table table-striped projects">
                <thead>
                    <tr>
                        <th style="width:1%">#</th>
                        <th style="width:20%">Project</th>
                        <th style="width:20%">Department</th>
                        <th>Progress</th>
                        <th style="width:10%" class="text-center">Status</th>
                        <th style="width:10%" class="text-center">Deadline</th>
                        <th style="width:20%"></th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($projects->num_rows > 0): ?>
                    <?php while ($row = $projects->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['project_id'] ?></td>

                            <td>
                                <?= htmlspecialchars($row['project_name']) ?><br>
                                <small>Created <?= date('d.m.Y', strtotime($row['created'])) ?></small>
                            </td>

                            <td><?= htmlspecialchars($row['department_name']) ?></td>

                            <td class="project_progress">
                                <div class="progress progress-sm">
                                    <div class="progress-bar bg-success"
                                         style="width: <?= $row['progress'] ?>%">
                                    </div>
                                </div>
                                <small><?= $row['progress'] ?>% Complete</small>
                            </td>

                            <td class="text-center">
                                <?php
                                $badge = match ($row['status']) {
                                    'To do' => 'secondary',
                                    'In Progress' => 'warning',
                                    'Success' => 'success',
                                };
                                ?>
                                <span class="badge badge-<?= $badge ?>">
                                    <?= $row['status'] ?>
                                </span>
                            </td>

                            <td class="text-center">
                                <?= $row['deadline_date']
                                    ? date('d.m.Y', strtotime($row['deadline_date']))
                                    : '-' ?>
                            </td>

                            <td class="text-right">
                                <a href="project.php?action=detail&id=<?= $row['project_id'] ?>"
                                   class="btn btn-primary btn-sm">
                                    <i class="fas fa-folder"></i> View
                                </a>

                                <a href="project.php?action=delete&id=<?= $row['project_id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this project?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">No projects found</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
