<?php
session_start();
$pdo = new PDO('mysql:host=localhost;dbname=pm_system;charset=utf8mb4', 'root', '', [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
  http_response_code(419); exit('Session expired. Reload the page and try again.');
}
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function csrf() { return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">'; }
function need($role) { if (($_SESSION['user']['role'] ?? '') !== $role) { header('Location: index.php'); exit; } }
function flash($type, $msg) { $_SESSION['flash'] = [$type, $msg]; }
function logact($m) { global $pdo; $pdo->prepare('INSERT INTO activity_log(user_id,message) VALUES(?,?)')->execute([$_SESSION['user']['id'], $m]); }
function stb($s) { return '<span class="st st-' . strtolower(str_replace(' ', '', $s)) . '">' . e($s) . '</span>'; }
function due($t) {
  if ($t['status'] === 'Completed') return '';
  $d = (int)round((strtotime($t['due_date']) - strtotime(date('Y-m-d'))) / 86400);
  if ($d < 0) return '<span class="dd dd-over"><i class="fa-solid fa-circle-exclamation"></i> Overdue ' . -$d . 'd</span>';
  if ($d <= 3) return '<span class="dd dd-soon"><i class="fa-regular fa-clock"></i> ' . ($d ? "Due in {$d}d" : 'Due today') . '</span>';
  return '';
}
function ago($t) { $d = time() - strtotime($t); return $d < 60 ? 'just now' : ($d < 3600 ? floor($d/60) . ' min ago' : ($d < 86400 ? floor($d/3600) . ' h ago' : date('M j, H:i', strtotime($t)))); }
function task_query($uid = null) {
  global $pdo; $w = []; $a = [];
  if ($uid) { $w[] = 't.assigned_to=?'; $a[] = $uid; }
  if (($q = trim($_GET['q'] ?? '')) !== '') { $w[] = '(t.title LIKE ? OR p.name LIKE ?)'; array_push($a, "%$q%", "%$q%"); }
  if (!empty($_GET['status'])) { $w[] = 't.status=?'; $a[] = $_GET['status']; }
  if (!empty($_GET['project'])) { $w[] = 't.project_id=?'; $a[] = (int)$_GET['project']; }
  if (!$uid && !empty($_GET['emp'])) { $w[] = 't.assigned_to=?'; $a[] = (int)$_GET['emp']; }
  if (($_GET['due'] ?? '') === 'alert') $w[] = "t.status<>'Completed' AND t.due_date<=DATE_ADD(CURDATE(),INTERVAL 3 DAY)";
  $s = $pdo->prepare('SELECT t.*,p.name pn,u.name un FROM tasks t JOIN projects p ON p.id=t.project_id JOIN users u ON u.id=t.assigned_to'
    . ($w ? ' WHERE ' . implode(' AND ', $w) : '') . ' ORDER BY t.due_date');
  $s->execute($a); return $s->fetchAll();
}
function filter_bar($projects, $emps = null) {
  $g = fn($k) => $_GET[$k] ?? ''; $tab = $g('tab'); ?>
<form class="filters" method="get"><input type="hidden" name="tab" value="<?= e($tab) ?>">
  <div class="input-group"><span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
  <input class="form-control" name="q" placeholder="Search tasks or projects" value="<?= e($g('q')) ?>"></div>
  <select name="status" class="form-select" onchange="this.form.submit()"><option value="">All statuses</option>
    <?php foreach (['Pending','In Progress','Completed'] as $s): ?><option <?= $g('status') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
  <select name="project" class="form-select" onchange="this.form.submit()"><option value="">All projects</option>
    <?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>" <?= $g('project') == $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option><?php endforeach; ?></select>
  <?php if ($emps): ?><select name="emp" class="form-select" onchange="this.form.submit()"><option value="">All employees</option>
    <?php foreach ($emps as $u): ?><option value="<?= $u['id'] ?>" <?= $g('emp') == $u['id'] ? 'selected' : '' ?>><?= e($u['name']) ?></option><?php endforeach; ?></select><?php endif; ?>
  <select name="due" class="form-select" onchange="this.form.submit()"><option value="">Any deadline</option><option value="alert" <?= $g('due') === 'alert' ? 'selected' : '' ?>>Due soon or overdue</option></select>
  <button class="btn btn-brand">Search</button><a class="btn btn-light" href="?<?= $tab ? 'tab=' . e($tab) : '' ?>">Reset</a></form>
<?php }
function task_table($ts, $emp = false) {
  if (!$ts) { echo '<div class="empty"><i class="fa-regular fa-folder-open"></i>No tasks match. Adjust the filters or create a task.</div>'; return; } ?>
<div class="table-responsive"><table class="table align-middle tbl"><thead><tr><th>Task</th><th>Project</th><?php if (!$emp): ?><th>Assignee</th><?php endif; ?><th>Deadline</th><th>Status</th></tr></thead><tbody>
<?php foreach ($ts as $t): ?><tr><td class="fw-semibold"><?= e($t['title']) ?></td><td><?= e($t['pn']) ?></td><?php if (!$emp): ?><td><?= e($t['un']) ?></td><?php endif; ?>
<td class="text-nowrap"><?= e($t['due_date']) ?> <?= due($t) ?></td><td>
<?php if ($emp): ?><form method="post"><?= csrf() ?><input type="hidden" name="task_id" value="<?= $t['id'] ?>"><select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
<?php foreach (['Pending','In Progress','Completed'] as $s): ?><option <?= $s === $t['status'] ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></form>
<?php else: echo stb($t['status']); endif; ?></td></tr><?php endforeach; ?></tbody></table></div>
<?php }
function head($title, $active = '') {
  $u = $_SESSION['user'] ?? null; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e($title) ?> · Taskyard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet"></head><body>
<?php if ($u):
  $nav = $u['role'] === 'manager' ? ['dashboard'=>['Dashboard','gauge-high'],'projects'=>['Projects','folder-open'],'tasks'=>['Tasks','list-check'],'employees'=>['Employees','users'],'activity'=>['Activity log','clock-rotate-left']] : ['work'=>['My work','briefcase']];
  $page = $u['role'] === 'manager' ? 'manager.php' : 'employee.php'; ?>
<div class="app"><header class="mtop d-lg-none"><span class="brand"><i class="fa-solid fa-layer-group"></i> Taskyard</span>
  <button class="btn btn-sm btn-light" data-bs-toggle="collapse" data-bs-target="#sd" aria-label="Menu"><i class="fa-solid fa-bars"></i></button></header>
<aside class="side collapse d-lg-flex" id="sd"><div class="brand d-none d-lg-block"><i class="fa-solid fa-layer-group"></i> Taskyard</div>
  <nav><?php foreach ($nav as $k => [$l, $i]): ?><a class="<?= $active === $k ? 'on' : '' ?>" href="<?= $page ?>?tab=<?= $k ?>"><i class="fa-solid fa-<?= $i ?>"></i><?= $l ?></a><?php endforeach; ?></nav>
  <div class="me"><div class="av"><?= e(mb_strtoupper(mb_substr($u['name'], 0, 1))) ?></div><div class="flex-grow-1"><strong><?= e($u['name']) ?></strong><small><?= e($u['role']) ?></small></div>
  <a href="logout.php" title="Log out" aria-label="Log out"><i class="fa-solid fa-right-from-bracket"></i></a></div></aside>
<main class="content">
<?php if (!empty($_SESSION['flash'])): [$t, $m] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="alert alert-<?= $t ?> alert-dismissible"><?= e($m) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<h1 class="pt"><?= e($title) ?></h1>
<?php else: echo '<main>'; endif; }
function foot($extra = '') { ?></main><?= isset($_SESSION['user']) ? '</div>' : '' ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><?= $extra ?></body></html>
<?php }
