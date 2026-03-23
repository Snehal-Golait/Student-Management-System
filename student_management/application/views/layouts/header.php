<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($title) ? $title.' | SMS' : 'Student Management System' ?></title>
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<!-- Main CSS -->
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<?php if ($this->session->userdata('logged_in')): ?>
<!-- ===== SIDEBAR ===== -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-logo">
      <div class="brand-icon"><i class="bi bi-mortarboard-fill"></i></div>
      <div class="brand-text">
        <strong>EduManage</strong>
        <span>Student Portal</span>
      </div>
    </div>
  </div>

  <div class="sidebar-user">
    <div class="user-avatar"><?= strtoupper(substr($this->session->userdata('user_name'), 0, 2)) ?></div>
    <div class="user-info">
      <strong><?= $this->session->userdata('user_name') ?></strong>
      <span><?= $this->session->userdata('user_role') ?></span>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-label">Main Menu</div>
    <a href="<?= site_url('dashboard') ?>" class="nav-item <?= $this->uri->segment(1)=='dashboard'?'active':'' ?>">
      <span class="nav-icon"><i class="bi bi-grid-1x2-fill"></i></span> Dashboard
    </a>

    <div class="nav-label">Academic</div>
    <a href="<?= site_url('students') ?>" class="nav-item <?= $this->uri->segment(1)=='students'?'active':'' ?>">
      <span class="nav-icon"><i class="bi bi-people-fill"></i></span> Students
    </a>
    <a href="<?= site_url('courses') ?>" class="nav-item <?= $this->uri->segment(1)=='courses'?'active':'' ?>">
      <span class="nav-icon"><i class="bi bi-book-half"></i></span> Courses
    </a>

    <div class="nav-label">Tracking</div>
    <a href="<?= site_url('attendance') ?>" class="nav-item <?= $this->uri->segment(1)=='attendance' && $this->uri->segment(2)==''?'active':'' ?>">
      <span class="nav-icon"><i class="bi bi-calendar3-week-fill"></i></span> Attendance Log
    </a>
    <a href="<?= site_url('attendance/mark') ?>" class="nav-item <?= $this->uri->segment(2)=='mark'?'active':'' ?>">
      <span class="nav-icon"><i class="bi bi-check2-square"></i></span> Mark Attendance
    </a>
    <a href="<?= site_url('attendance/report') ?>" class="nav-item <?= $this->uri->segment(2)=='report'?'active':'' ?>">
      <span class="nav-icon"><i class="bi bi-bar-chart-fill"></i></span> Reports
    </a>
  </nav>

  <div class="sidebar-footer">
    <a href="<?= site_url('logout') ?>" class="nav-item" style="color:rgba(255,100,100,.8)">
      <span class="nav-icon"><i class="bi bi-box-arrow-left"></i></span> Logout
    </a>
  </div>
</aside>

<div class="main-wrapper">
  <!-- ===== TOPBAR ===== -->
  <header class="topbar">
    <div class="topbar-left">
      <h1><?= isset($title) ? $title : 'Dashboard' ?></h1>
    </div>
    <div class="topbar-actions">
      <div class="topbar-date"><i class="bi bi-calendar3 me-2"></i><?= date('D, d M Y') ?></div>
      <a href="<?= site_url('students/add') ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Add Student
      </a>
    </div>
  </header>

  <main class="page-content">
    <!-- Flash messages -->
    <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
      <i class="bi bi-check-circle-fill"></i>
      <?= $this->session->flashdata('success') ?>
    </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger">
      <i class="bi bi-x-circle-fill"></i>
      <?= $this->session->flashdata('error') ?>
    </div>
    <?php endif; ?>

<?php endif; ?>
