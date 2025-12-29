<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo isset($title) ? $title . ' | ' : ''; ?>Student Portal</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
            padding-top: 20px;
        }
        .sidebar .nav-link {
            color: #adb5bd;
            padding: 10px 20px;
            margin: 2px 0;
        }
        .sidebar .nav-link:hover {
            color: #fff;
            background-color: #495057;
        }
        .sidebar .nav-link.active {
            color: #fff;
            background-color: #007bff;
        }
        .main-content {
            padding: 20px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo site_url('student/dashboard'); ?>">
                <i class="fas fa-graduation-cap"></i> Student Portal
            </a>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?php echo $this->session->userdata('name'); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?php echo site_url('student/profile'); ?>">
                                <i class="fas fa-user-circle"></i> Profile
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo site_url('auth/logout'); ?>">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar d-none d-md-block">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link <?php echo uri_string() == 'student/dashboard' ? 'active' : ''; ?>" 
                           href="<?php echo site_url('student/dashboard'); ?>">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo uri_string() == 'student/profile' ? 'active' : ''; ?>" 
                           href="<?php echo site_url('student/profile'); ?>">
                            <i class="fas fa-user"></i> Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo uri_string() == 'student/attendance' ? 'active' : ''; ?>" 
                           href="<?php echo site_url('student/attendance'); ?>">
                            <i class="fas fa-calendar-check"></i> Attendance
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo uri_string() == 'student/marks' ? 'active' : ''; ?>" 
                           href="<?php echo site_url('student/marks'); ?>">
                            <i class="fas fa-chart-line"></i> Marks
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo uri_string() == 'student/assignments' ? 'active' : ''; ?>" 
                           href="<?php echo site_url('student/assignments'); ?>">
                            <i class="fas fa-tasks"></i> Assignments
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo uri_string() == 'student/timetable' ? 'active' : ''; ?>" 
                           href="<?php echo site_url('student/timetable'); ?>">
                            <i class="fas fa-clock"></i> Timetable
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo uri_string() == 'student/fees' ? 'active' : ''; ?>" 
                           href="<?php echo site_url('student/fees'); ?>">
                            <i class="fas fa-money-bill"></i> Fees
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo uri_string() == 'student/library' ? 'active' : ''; ?>" 
                           href="<?php echo site_url('student/library'); ?>">
                            <i class="fas fa-book"></i> Library
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo uri_string() == 'student/notices' ? 'active' : ''; ?>" 
                           href="<?php echo site_url('student/notices'); ?>">
                            <i class="fas fa-bullhorn"></i> Notices
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto px-md-4 main-content">
                <?php if($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo $this->session->flashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo $this->session->flashdata('error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>