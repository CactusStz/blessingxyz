<section class="content-header">
    <h1>Project Detail</h1>
</section>

<section class="content">
<div class="card">
<div class="card-body">
<dl class="row">
    <dt class="col-sm-4">Project Name</dt>
    <dd class="col-sm-8"><?= htmlspecialchars($project['project_name']) ?></dd>

    <dt class="col-sm-4">Description</dt>
    <dd class="col-sm-8"><?= nl2br(htmlspecialchars($project['project_description'])) ?></dd>

    <dt class="col-sm-4">Status</dt>
    <dd class="col-sm-8"><?= $project['status'] ?></dd>

    <dt class="col-sm-4">Department</dt>
    <dd class="col-sm-8"><?= $project['department_name'] ?></dd>

    <dt class="col-sm-4">Deadline</dt>
    <dd class="col-sm-8"><?= $project['deadline_date'] ?></dd>

    <dt class="col-sm-4">Progress</dt>
    <dd class="col-sm-8"><?= $project['progress'] ?>%</dd>
</dl>

<hr>

<a href="project.php?action=edit&id=<?= $project['project_id'] ?>" class="btn btn-warning">
    Edit
</a>

<a href="project.php?action=delete&id=<?= $project['project_id'] ?>"
   class="btn btn-danger"
   onclick="return confirm('Delete this project?')">
   Delete
</a>

<a href="project.php" class="btn btn-secondary float-right">Back</a>
</div>
</div>
</section>

