<?php
// ============================================================
// includes/filter_form.php
// The search and filter bar above a task table.
//
// Expects:  $filter_projects   - list of projects for the project dropdown
//           $filter_employees  - list of employees for the employee dropdown
//                                (use an empty array to hide that dropdown)
// ============================================================

$filter_tab     = $_GET['tab'] ?? '';
$filter_search  = $_GET['q'] ?? '';
$filter_status  = $_GET['status'] ?? '';
$filter_project = $_GET['project'] ?? '';
$filter_emp     = $_GET['emp'] ?? '';
$filter_due     = $_GET['due'] ?? '';
?>
<form class="filters" method="get">
  <input type="hidden" name="tab" value="<?= e($filter_tab) ?>">

  <div class="input-group">
    <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
    <input class="form-control" name="q" placeholder="Search tasks or projects" value="<?= e($filter_search) ?>">
  </div>

  <select name="status" class="form-select" onchange="this.form.submit()">
    <option value="">All statuses</option>
    <option <?= $filter_status === 'Pending' ? 'selected' : '' ?>>Pending</option>
    <option <?= $filter_status === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
    <option <?= $filter_status === 'Completed' ? 'selected' : '' ?>>Completed</option>
  </select>

  <select name="project" class="form-select" onchange="this.form.submit()">
    <option value="">All projects</option>
    <?php foreach ($filter_projects as $project): ?>
      <option value="<?= $project['id'] ?>" <?= $filter_project == $project['id'] ? 'selected' : '' ?>><?= e($project['name']) ?></option>
    <?php endforeach; ?>
  </select>

  <?php if ($filter_employees): ?>
    <select name="emp" class="form-select" onchange="this.form.submit()">
      <option value="">All employees</option>
      <?php foreach ($filter_employees as $employee): ?>
        <option value="<?= $employee['id'] ?>" <?= $filter_emp == $employee['id'] ? 'selected' : '' ?>><?= e($employee['name']) ?></option>
      <?php endforeach; ?>
    </select>
  <?php endif; ?>

  <select name="due" class="form-select" onchange="this.form.submit()">
    <option value="">Any deadline</option>
    <option value="alert" <?= $filter_due === 'alert' ? 'selected' : '' ?>>Due soon or overdue</option>
  </select>

  <button class="btn btn-brand">Search</button>
  <a class="btn btn-light" href="?<?= $filter_tab ? 'tab=' . e($filter_tab) : '' ?>">Reset</a>
</form>
