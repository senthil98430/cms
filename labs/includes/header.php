<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= $page_title ?? 'Lab 360 System' ?></title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    background: #f5f7fb;
}

/* Navbar */
.navbar {
    background: linear-gradient(135deg, #0d6efd, #0b5ed7);
}

.navbar-brand {
    font-weight: 600;
    color: #fff !important;
}

.nav-link {
    color: #e9ecef !important;
    margin-right: 10px;
}

.nav-link:hover {
    color: #fff !important;
}

/* User dropdown */
.user-img {
    width: 35px;
    height: 35px;
    border-radius: 50%;
}

/* Page container */
.page-container {
    padding: 20px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark shadow">
<div class="container-fluid">

    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center" href="#">
        <i class="fas fa-vr-cardboard me-2"></i>
        Lab 360 System
    </a>

    <!-- Toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse" id="navMenu">

        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a class="nav-link" href="/labs/public/index.php">
                    <i class="fas fa-building"></i> Labs
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/labs/admin/lab360-list.php">
                    <i class="fas fa-cogs"></i> Admin
                </a>
            </li>
        </ul>

        <!-- Right side -->
        <ul class="navbar-nav">

            <!-- Notification -->
            <li class="nav-item me-3">
                <a class="nav-link" href="#">
                    <i class="fas fa-bell"></i>
                </a>
            </li>

            <!-- User Dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                    <img src="https://i.pravatar.cc/40" class="user-img me-2">
                    Admin
                </a>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#"><i class="fas fa-user"></i> Profile</a></li>
                    <li><a class="dropdown-item" href="#"><i class="fas fa-cog"></i> Settings</a></li>
                    <li><hr></li>
                    <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </li>

        </ul>

    </div>
</div>
</nav>

<!-- PAGE START -->
<div class="page-container"></div>