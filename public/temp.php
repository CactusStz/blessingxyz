
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blessing XYZ HR System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet"
            href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <link rel="stylesheet"
        href="/BlessingXYZ/public/assets/AdminLTE/plugins/fontawesome-free/css/all.min.css">

    <link rel="stylesheet"
        href="/BlessingXYZ/public/assets/AdminLTE/dist/css/adminlte.min.css">


</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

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
                    admin                </span>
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
<aside class="main-sidebar sidebar-dark-primary elevation-4">

     <a href="index3.html" class="brand-link">
      <img src="/blessingxyz/public/assets/custom/blessing_logo.png" alt="Blessing Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">AdminLTE 3</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column">
                                <li class="nav-header">HR MENU</li>
                <li class="nav-item">
                    <a href="/BlessingXYZ/public/employee.php" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Employee Management</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/BlessingXYZ/public/project.php" class="nav-link">
                        <i class="nav-icon fas fa-folder"></i>
                        <p>Project Management</p>
                    </a>
                </li>
                            </ul>
        </nav>
    </div>
</aside>
<div class="content-wrapper"><section class="content-header">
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
                                    <option value="To do" >
                        To do                    </option>
                                    <option value="In Progress" >
                        In Progress                    </option>
                                    <option value="Success" >
                        Success                    </option>
                            </select>
        </div>

        <!-- Search -->
        <div class="mr-2">
            <label class="mb-1">Search</label>
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Project name..."
                   value="">
        </div>

        <!-- Department -->
        <div class="mr-2">
            <label class="mb-1">Department</label>
            <select name="department_id" class="form-control">
                <option value="">All</option>
                                            <option value="5"
                            >
                            Finance and Accounting                        </option>
                                            <option value="6"
                            >
                            Human Resources                        </option>
                                            <option value="2"
                            >
                            Packaging and Sorting                        </option>
                                            <option value="1"
                            >
                            Production                        </option>
                                            <option value="7"
                            >
                            Purchasing and Inventory                        </option>
                                            <option value="4"
                            >
                            Sales and Marketing                        </option>
                                            <option value="3"
                            >
                            Shipping and Logistics                        </option>
                                </select>
        </div>

        <!-- Deadline Sort -->
        <div class="mr-2">
            <label class="mb-1">Deadline</label>
            <select name="sort_deadline" class="form-control">
                <option value="asc"
                    selected>
                    Earliest
                </option>
                <option value="desc"
                    >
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
                                                            <tr>
                            <td>1</td>

                            <td>
                                Pick up egg<br>
                                <small>Created 05.10.2024</small>
                            </td>

                            <td>Production</td>

                            <td class="project_progress">
                                <div class="progress progress-sm">
                                    <div class="progress-bar bg-success"
                                         style="width: 100%">
                                    </div>
                                </div>
                                <small>100% Complete</small>
                            </td>

                            <td class="text-center">
                                                                <span class="badge badge-success">
                                    Success                                </span>
                            </td>

                            <td class="text-center">
                                10.10.2024                            </td>

                            <td class="text-right">
                                <a href="project.php?action=detail&id=1"
                                   class="btn btn-primary btn-sm">
                                    <i class="fas fa-folder"></i> View
                                </a>

                                <a href="project.php?action=delete&id=1"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this project?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                                            <tr>
                            <td>2</td>

                            <td>
                                Buy lamps and heaters<br>
                                <small>Created 06.10.2024</small>
                            </td>

                            <td>Purchasing and Inventory</td>

                            <td class="project_progress">
                                <div class="progress progress-sm">
                                    <div class="progress-bar bg-success"
                                         style="width: 50%">
                                    </div>
                                </div>
                                <small>50% Complete</small>
                            </td>

                            <td class="text-center">
                                                                <span class="badge badge-secondary">
                                    To do                                </span>
                            </td>

                            <td class="text-center">
                                12.10.2024                            </td>

                            <td class="text-right">
                                <a href="project.php?action=detail&id=2"
                                   class="btn btn-primary btn-sm">
                                    <i class="fas fa-folder"></i> View
                                </a>

                                <a href="project.php?action=delete&id=2"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this project?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                                            <tr>
                            <td>3</td>

                            <td>
                                Test<br>
                                <small>Created 06.10.2024</small>
                            </td>

                            <td>Production</td>

                            <td class="project_progress">
                                <div class="progress progress-sm">
                                    <div class="progress-bar bg-success"
                                         style="width: 90%">
                                    </div>
                                </div>
                                <small>90% Complete</small>
                            </td>

                            <td class="text-center">
                                                                <span class="badge badge-warning">
                                    In Progress                                </span>
                            </td>

                            <td class="text-center">
                                28.10.2024                            </td>

                            <td class="text-right">
                                <a href="project.php?action=detail&id=3"
                                   class="btn btn-primary btn-sm">
                                    <i class="fas fa-folder"></i> View
                                </a>

                                <a href="project.php?action=delete&id=3"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this project?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                                            <tr>
                            <td>5</td>

                            <td>
                                Test<br>
                                <small>Created 07.10.2024</small>
                            </td>

                            <td>Human Resources</td>

                            <td class="project_progress">
                                <div class="progress progress-sm">
                                    <div class="progress-bar bg-success"
                                         style="width: 80%">
                                    </div>
                                </div>
                                <small>80% Complete</small>
                            </td>

                            <td class="text-center">
                                                                <span class="badge badge-warning">
                                    In Progress                                </span>
                            </td>

                            <td class="text-center">
                                30.10.2024                            </td>

                            <td class="text-right">
                                <a href="project.php?action=detail&id=5"
                                   class="btn btn-primary btn-sm">
                                    <i class="fas fa-folder"></i> View
                                </a>

                                <a href="project.php?action=delete&id=5"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this project?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                                            <tr>
                            <td>6</td>

                            <td>
                                123<br>
                                <small>Created 09.12.2024</small>
                            </td>

                            <td>Human Resources</td>

                            <td class="project_progress">
                                <div class="progress progress-sm">
                                    <div class="progress-bar bg-success"
                                         style="width: 0%">
                                    </div>
                                </div>
                                <small>0% Complete</small>
                            </td>

                            <td class="text-center">
                                                                <span class="badge badge-warning">
                                    In Progress                                </span>
                            </td>

                            <td class="text-center">
                                27.12.2024                            </td>

                            <td class="text-right">
                                <a href="project.php?action=detail&id=6"
                                   class="btn btn-primary btn-sm">
                                    <i class="fas fa-folder"></i> View
                                </a>

                                <a href="project.php?action=delete&id=6"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this project?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                                                    </tbody>
            </table>
        </div>
    </div>
</section>
</div> 

<script src="/blessingxyz/public/assets/AdminLTE/plugins/jquery/jquery.min.js"></script>
<script src="/blessingxyz/public/assets/AdminLTE/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/blessingxyz/public/assets/AdminLTE/dist/js/adminlte.min.js"></script>
<script src="/BlessingXYZ/public/assets/AdminLTE/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="/BlessingXYZ/public/assets/AdminLTE/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>

<script>
$(function () {
    $('#employeeTable').DataTable({
        responsive: true,
        autoWidth: false
    });
});
</script>
</body>
</html>
