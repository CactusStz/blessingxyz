<?php
require_once __DIR__ . '/../app/controllers/KanbanController.php';

require_once __DIR__ . '/../app/views/layouts/header.php';
require_once __DIR__ . '/../app/views/layouts/navbar.php';
require_once __DIR__ . '/../app/views/layouts/sidebar.php';

echo '<div class="content-wrapper">';
require_once __DIR__ . '/../app/views/kanban/' . $view . '.php';

require_once __DIR__ . '/../app/views/layouts/footer.php';
