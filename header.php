<?php
// ============================================================
// includes/header.php
// The top of every logged-in page: <head>, mobile top bar,
// sidebar menu, and the start of <main>.
//
// The page must set these two variables BEFORE including this file:
//   $page_title  - text for the browser tab and the big heading
//   $active_tab  - which sidebar link is highlighted
// ============================================================

$current_user_name = $_SESSION['user']['name'];
$current_user_role = $_SESSION['user']['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= e($page_title) ?> · Taskyard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <link href="assets/style.css" rel="stylesheet">
</head>
<body>

<div class="app">

  <!-- Top bar (phones and tablets only) -->
  <header class="mtop d-lg-none">
    <span class="brand"><i class="fa-solid fa-layer-group"></i> Taskyard</span>
    <button class="btn btn-sm btn-light" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
  </header>

  <!-- Sidebar -->
  <aside class="side collapse d-lg-flex" id="sidebar-menu">
    <div class="brand d-none d-lg-block"><i class="fa-solid fa-layer-group"></i> Taskyard</div>

    <nav>
      <?php if ($current_user_role === 'manager'): ?>
        <a class="<?= $active_tab === 'dashboard' ? 'on' : '' ?>" href="manager.php?tab=dashboard"><i class="fa-solid fa-gauge-high"></i>Dashboard</a>
        <a class="<?= $active_tab === 'projects' ? 'on' : '' ?>" href="manager.php?tab=projects"><i class="fa-solid fa-folder-open"></i>Projects</a>
        <a class="<?= $active_tab === 'tasks' ? 'on' : '' ?>" href="manager.php?tab=tasks"><i class="fa-solid fa-list-check"></i>Tasks</a>
        <a class="<?= $active_tab === 'employees' ? 'on' : '' ?>" href="manager.php?tab=employees"><i class="fa-solid fa-users"></i>Employees</a>
        <a class="<?= $active_tab === 'activity' ? 'on' : '' ?>" href="manager.php?tab=activity"><i class="fa-solid fa-clock-rotate-left"></i>Activity log</a>
      <?php else: ?>
        <a class="<?= $active_tab === 'work' ? 'on' : '' ?>" href="employee.php?tab=work"><i class="fa-solid fa-briefcase"></i>My work</a>
      <?php endif; ?>
    </nav>

    <!-- Logged-in user and log out button -->
    <div class="me">
      <div class="av"><?= e(mb_strtoupper(mb_substr($current_user_name, 0, 1))) ?></div>
      <div class="flex-grow-1"><strong><?= e($current_user_name) ?></strong><small><?= e($current_user_role) ?></small></div>
      <a href="logout.php" title="Log out" aria-label="Log out"><i class="fa-solid fa-right-from-bracket"></i></a>
    </div>
  </aside>

  <!-- Main content area (closed in footer.php) -->
  <main class="content">

    <?php if (!empty($_SESSION['flash'])): ?>
      <?php
        // The flash message is shown once, then removed from the session.
        $flash_type    = $_SESSION['flash'][0];
        $flash_message = $_SESSION['flash'][1];
        unset($_SESSION['flash']);
      ?>
      <div class="alert alert-<?= $flash_type ?> alert-dismissible"><?= e($flash_message) ?><button class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <h1 class="pt"><?= e($page_title) ?></h1>
