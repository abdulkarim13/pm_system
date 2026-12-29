<?php require 'config.php'; need('employee'); $u = $_SESSION['user']['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (in_array($_POST['status'] ?? '', ['Pending','In Progress','Completed'])) {
    $q = $pdo->prepare('SELECT title FROM tasks WHERE id=? AND assigned_to=?'); $q->execute([(int)$_POST['task_id'], $u]);
    if ($t = $q->fetchColumn()) {
      $pdo->prepare('UPDATE tasks SET status=? WHERE id=? AND assigned_to=?')->execute([$_POST['status'], (int)$_POST['task_id'], $u]);
      logact("moved “$t” to " . $_POST['status']); flash('success', 'Status updated.');
    }
  }
  header('Location: employee.php?' . http_build_query(array_intersect_key($_GET, array_flip(['q','status','project','due'])))); exit;
}
$ps = $pdo->prepare('SELECT DISTINCT p.*, l.name lead FROM projects p JOIN users l ON l.id=p.lead_id
  WHERE p.id IN (SELECT project_id FROM project_members WHERE user_id=?) OR p.id IN (SELECT project_id FROM tasks WHERE assigned_to=?) ORDER BY p.end_date');
$ps->execute([$u, $u]); $projects = $ps->fetchAll();
$mine = $pdo->prepare("SELECT COUNT(*) total, SUM(status='Completed') done, SUM(status<>'Completed' AND due_date<CURDATE()) od,
  SUM(status<>'Completed' AND due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(),INTERVAL 3 DAY)) soon FROM tasks WHERE assigned_to=?");
$mine->execute([$u]); $c = $mine->fetch(); $tasks = task_query($u);
head('My work', 'work'); ?>
<div class="row g-3 mb-4">
<?php foreach ([['Assigned to me',(int)$c['total'],'list-check','a'],['Completed',(int)$c['done'],'circle-check','c'],['Due soon',(int)$c['soon'],'clock','b'],['Overdue',(int)$c['od'],'circle-exclamation','e']] as [$l,$n,$i,$k]): ?>
  <div class="col-6 col-xl-3"><div class="metric m-<?= $k ?>"><i class="fa-solid fa-<?= $i ?>"></i><div class="n"><?= $n ?></div><span><?= $l ?></span></div></div><?php endforeach; ?></div>
<div class="card-x mb-4"><h2>My tasks</h2><?php filter_bar($projects); task_table($tasks, true); ?></div>
<h2 class="h5 mb-3">My projects</h2><div class="row g-3">
<?php foreach ($projects as $p): ?><div class="col-md-6 col-xl-4"><div class="card-x"><strong><?= e($p['name']) ?></strong><br><small class="text-muted">Lead: <?= e($p['lead']) ?><br><?= e($p['start_date']) ?> → <?= e($p['end_date']) ?></small></div></div><?php endforeach;
if (!$projects): ?><div class="empty"><i class="fa-regular fa-folder-open"></i>You are not on any project yet.</div><?php endif; ?></div>
<?php foot();
