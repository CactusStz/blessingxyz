<section class="content-header">
   <div class="container-fluid">
        <h1>Add Project</h1>
    </div>
</section>

<section class="content">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Project Information</h3>
        </div>

        <form action="project.php?action=store" method="POST">
            <div class="card-body">

                <div class="form-group">
                    <label>Project Name</label>
                    <input type="text"
                        name="project_name"
                        class="form-control"
                        required>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="project_description"
                            class="form-control"
                            rows="4"></textarea>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="">-- Select Status --</option>
                        <?php foreach (['To do','In Progress','Success'] as $s): ?>
                            <option value="<?= $s ?>"><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Department</label>
                    <select name="department_id" class="form-control" required>
                        <option value="">-- Select Department --</option>
                        <?php foreach ($departments as $d): ?>
                            <option value="<?= $d['department_id'] ?>">
                                <?= htmlspecialchars($d['department_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Deadline Date</label>
                    <input type="date"
                        name="deadline_date"
                        class="form-control">
                </div>

                <div class="form-group">
                    <label>Progress (%)</label>
                    <input type="number"
                        name="progress"
                        class="form-control"
                        min="0"
                        max="100"
                        value="0">
                </div>

            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Save Project</button>
                <a href="project.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</section>
                        