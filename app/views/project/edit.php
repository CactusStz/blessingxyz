
<section class="content-header">
    <h1>Edit Project</h1>
</section>

<section class="content">
<div class="card card-warning">
    <div class="card-header">
        <h3 class="card-title">Project Information</h3>
    </div>

    <form action="project.php?action=update&id=<?= $project['project_id'] ?>" method="POST">
        <div class="card-body">

            <div class="form-group">
                <label>Project Name</label>
                <input type="text"
                       name="project_name"
                       class="form-control"
                       value="<?= htmlspecialchars($project['project_name']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="project_description"
                          class="form-control"
                          rows="4"><?= htmlspecialchars($project['project_description']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <?php foreach (['To do','In Progress','Success'] as $s): ?>
                        <option value="<?= $s ?>"
                            <?= $project['status'] === $s ? 'selected' : '' ?>>
                            <?= $s ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Department</label>
                <select name="department_id" class="form-control" required>
                    <option value="">-- Select Department --</option>
                    <?php foreach ($departments as $d): ?>
                        <option value="<?= $d['department_id'] ?>"
                            <?= (int)$project['department_id'] === (int)$d['department_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d['department_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>


            <div class="form-group">
                <label>Deadline Date</label>
                <input type="date"
                       name="deadline_date"
                       class="form-control"
                       value="<?= $project['deadline_date'] ?>">
            </div>

            <div class="form-group">
                <label>Progress (%)</label>
                <input type="number"
                       name="progress"
                       class="form-control"
                       min="0"
                       max="100"
                       value="<?= $project['progress'] ?>">
            </div>

        </div>

        <div class="card-footer d-flex justify-content-between">
            <a href="project.php?action=detail&id=<?= $project['project_id'] ?>"
               class="btn btn-secondary">
                Cancel
            </a>
            <button type="submit" class="btn btn-warning">
                Update Project
            </button>
        </div>
    </form>
</div>
</section>

