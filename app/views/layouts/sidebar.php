<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="/BlessingXYZ/public/attendance.php" class="brand-link">
        <img src="/BlessingXYZ/public/assets/custom/blessing_logo.png"
             class="brand-image img-circle elevation-3">
        <span class="brand-text font-weight-light">BlessingXYZ</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                data-accordion="false">

                <li class="nav-header">EMPLOYEE MENU</li>

                <li class="nav-item">
                    <a href="/BlessingXYZ/public/attendance.php"
                       class="nav-link <?= $currentPage === 'attendance.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-clock"></i>
                        <p>Attendance</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/BlessingXYZ/public/kanban.php"
                       class="nav-link <?= $currentPage === 'kanban.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-columns"></i>
                        <p>Kanban Board</p>
                    </a>
                </li>

                <?php if ($_SESSION['department_id'] == 6): ?>

                <li class="nav-header">HR MENU</li>

                <li class="nav-item">
                    <a href="/BlessingXYZ/public/employee.php"
                       class="nav-link <?= $currentPage === 'employee.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Employee Management</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/BlessingXYZ/public/attendancehistory.php"
                       class="nav-link <?= $currentPage === 'attendancehistory.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-clipboard-list"></i>
                        <p>Attendance History</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/BlessingXYZ/public/project.php"
                       class="nav-link <?= $currentPage === 'project.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-folder"></i>
                        <p>Project Management</p>
                    </a>
                </li>
                    <li class="nav-item">
                    <a href="/BlessingXYZ/public/payroll.php"
                       class="nav-link <?= $currentPage === 'payroll.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-money-bill-wave"></i>
                        <p>Payroll</p>
                    </a>
                </li>
                <?php endif; ?>

            </ul>
        </nav>
    </div>
</aside>
