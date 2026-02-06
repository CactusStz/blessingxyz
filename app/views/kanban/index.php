<section class="content-header">
    <div class="container-fluid">
        <h1>My Projects</h1>
    </div>
</section>

<section class="content">
<div class="row">

<!-- TO DO -->
<div class="col-md-4">
    <div class="card card-secondary">
        <div class="card-header"><h3 class="card-title">To Do</h3></div>
        <div class="card-body">
            <?php foreach ($todo as $p): ?>
                <div class="card">
                    <div class="card-body">
                        <?= htmlspecialchars($p['project_name']) ?>
                        <a href="kanban.php?action=detail&id=<?= $p['project_id'] ?>"
                           class="btn btn-info btn-sm float-right">
                           View
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- IN PROGRESS -->
<div class="col-md-4">
    <div class="card card-primary">
        <div class="card-header"><h3 class="card-title">In Progress</h3></div>
        <div class="card-body">
            <?php foreach ($in_progress as $p): ?>
                <div class="card">
                    <div class="card-body">
                        <?= htmlspecialchars($p['project_name']) ?>
                        <a href="kanban.php?action=detail&id=<?= $p['project_id'] ?>"
                           class="btn btn-info btn-sm float-right">
                           View
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- SUCCESS -->
<div class="col-md-4">
    <div class="card card-success">
        <div class="card-header"><h3 class="card-title">Success</h3></div>
        <div class="card-body">
            <?php foreach ($success as $p): ?>
                <div class="card">
                    <div class="card-body">
                        <?= htmlspecialchars($p['project_name']) ?>
                        <a href="kanban.php?action=detail&id=<?= $p['project_id'] ?>"
                           class="btn btn-info btn-sm float-right">
                           View
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

</div>
</section>
