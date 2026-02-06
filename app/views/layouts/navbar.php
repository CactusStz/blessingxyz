<nav class="main-header navbar navbar-expand navbar-white navbar-light">

    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
</ul>
    <ul class="navbar-nav ml-auto">

        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="fas fa-user"></i>
                <span class="ml-1">
                    <?= htmlspecialchars($_SESSION['name'] ?? 'User') ?>
                </span>
            </a>

            <div class="dropdown-menu dropdown-menu-right">
                <a href="/BlessingXYZ/public/profile.php" class="dropdown-item">
                    <i class="fas fa-user-circle mr-2"></i> Profile
                </a>

                <div class="dropdown-divider"></div>

                <a href="/BlessingXYZ/public/logout.php" class="dropdown-item">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </a>
            </div>
        </li>

    </ul>
</nav>
