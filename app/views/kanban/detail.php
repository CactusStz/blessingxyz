<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Project Details</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="kanban.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Kanban
                </a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">

        <!-- Project Info Card -->
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    <?= htmlspecialchars($project['project_name']) ?>
                </h3>
            </div>

            <div class="card-body">
                <p>
                    <strong>Description:</strong><br>
                    <?= nl2br(htmlspecialchars($project['project_description'])) ?>
                </p>

                <p>
                    <strong>Deadline:</strong>
                    <?= htmlspecialchars($project['deadline_date']) ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <span class="badge badge-info">
                        <?= htmlspecialchars($project['status']) ?>
                    </span>
                </p>

                <!-- Progress Bar -->
                <div class="mt-4">
                    <strong>Progress</strong>
                    <div class="progress progress-sm">
                        <div
                            class="progress-bar bg-success"
                            role="progressbar"
                            aria-valuenow="<?= (int)$project['progress'] ?>"
                            aria-valuemin="0"
                            aria-valuemax="100"
                            style="width: <?= (int)$project['progress'] ?>%"
                        >
                        </div>
                    </div>
                    <small><?= (int)$project['progress'] ?>% Complete</small>
                </div>
            </div>
        </div>

        <!-- Update Status & Progress -->
        <div class="card card-outline card-secondary">
            <div class="card-header">
                <h3 class="card-title">Update Project</h3>
            </div>

            <form method="POST"
                  action="kanban.php?action=update&id=<?= (int)$project['project_id'] ?>">

                <div class="card-body">

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="To do"
                                <?= $project['status'] === 'To do' ? 'selected' : '' ?>>
                                To do
                            </option>
                            <option value="In Progress"
                                <?= $project['status'] === 'In Progress' ? 'selected' : '' ?>>
                                In Progress
                            </option>
                            <option value="Success"
                                <?= $project['status'] === 'Success' ? 'selected' : '' ?>>
                                Success
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="progress">Progress (%)</label>
                        <input
                            type="number"
                            name="progress"
                            id="progress"
                            class="form-control"
                            min="0"
                            max="100"
                            value="<?= (int)$project['progress'] ?>"
                            required
                        >
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                </div>

            </form>
        </div>

    </div>
</section>
