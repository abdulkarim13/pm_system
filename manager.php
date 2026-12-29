<?php require 'config.php'; need('manager');
$tab = in_array($_GET['tab'] ?? '', ['projects','tasks','employees','activity']) ? $_GET['tab'] : 'dashboard';
$me = $_SESSION['user']['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $a = $_POST['action'] ?? ''; $back = $_POST['back'] ?? 'dashboard';
  try {
    if ($a === 'employee') {
      $n = trim($_POST['name'] ?? ''); $em = trim($_POST['email'] ?? ''); $pw = $_POST['password'] ?? '';
      $r = ($_POST['role'] ?? '') === 'manager' ? 'manager' : 'employee';
      if (!$n || !filter_var($em, FILTER_VALIDATE_EMAIL) || strlen($pw) < 6) flash('danger', 'Enter a name, a valid email and a password of at least 6 characters.');
      else { $pdo->prepare('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)')->execute([$n,$em,password_hash($pw,PASSWORD_DEFAULT),$r]);
        logact("added $r account for $n"); flash('success', "Account created for $n."); }
    } elseif ($a === 'project') {
      $n = trim($_POST['name'] ?? ''); $s = $_POST['start_date'] ?? ''; $en = $_POST['end_date'] ?? '';
      if (!$n || !$s || $en < $s) flash('danger', 'Enter a name and an end date on or after the start date.');
      else {
        $pdo->prepare('INSERT INTO projects(name,lead_id,start_date,end_date) VALUES(?,?,?,?)')->execute([$n,$me,$s,$en]);
        $pid = $pdo->lastInsertId(); $ins = $pdo->prepare('INSERT IGNORE INTO project_members VALUES(?,?)');
        foreach ((array)($_POST['members'] ?? []) as $m) $ins->execute([$pid, (int)$m]);
        logact("created project “$n”"); flash('success', "Project “$n” created.");
      }
    } elseif ($a === 'task') {
      $t = trim($_POST['title'] ?? ''); $s = $_POST['start_date'] ?? ''; $d = $_POST['due_date'] ?? '';
      if (!$t || !$s || $d < $s) flash('danger', 'Enter a title and a due date on or after the start date.');
      else { $pdo->prepare('INSERT INTO tasks(project_id,title,assigned_to,start_date,due_date) VALUES(?,?,?,?,?)')
        ->execute([(int)$_POST['project_id'], $t, (int)$_POST['assigned_to'], $s, $d]);
        $q = $pdo->prepare('SELECT name FROM users WHERE id=?'); $q->execute([(int)$_POST['assigned_to']]);
        logact("assigned “$t” to " . $q->fetchColumn()); flash('success', 'Task assigned.'); }
    }
  } catch (PDOException $x) { flash('danger', $x->getCode() == 23000 ? 'That email is already registered, or a selection is invalid.' : 'Database error.'); }
  header("Location: manager.php?tab=" . urlencode($back)); exit;
}
$staff = $pdo->query('SELECT id,name,email,role FROM users ORDER BY name')->fetchAll();
$emps = array_values(array_filter($staff, fn($u) => $u['role'] === 'employee'));
$projects = $pdo->query("SELECT p.*, u.name lead, (SELECT COUNT(*) FROM tasks WHERE project_id=p.id) nt,
  (SELECT COUNT(*) FROM tasks WHERE project_id=p.id AND status='Completed') nd FROM projects p JOIN users u ON u.id=p.lead_id ORDER BY p.end_date")->fetchAll();
$logs = $pdo->query('SELECT l.*, u.name FROM activity_log l JOIN users u ON u.id=l.user_id ORDER BY l.id DESC LIMIT ' . ($tab === 'activity' ? 60 : 7))->fetchAll();
function feed($logs) { if (!$logs) echo '<div class="empty">No activity yet.</div>'; foreach ($logs as $l): ?>
  <div class="feed"><i class="fa-solid fa-circle-dot"></i><div><strong><?= e($l['name']) ?></strong> <?= e($l['message']) ?><small><?= ago($l['created_at']) ?></small></div></div><?php endforeach; }
function newform($id, $a, $back, $body, $btn) { ?><form method="post" id="<?= $id ?>"><?= csrf() ?><input type="hidden" name="action" value="<?= $a ?>"><input type="hidden" name="back" value="<?= $back ?>"><?= $body ?><button class="btn btn-brand"><?= $btn ?></button></form><?php }
head(['dashboard'=>'Dashboard','projects'=>'Projects','tasks'=>'Tasks','employees'=>'Employees','activity'=>'Activity log'][$tab], $tab);
$popt = ''; foreach ($projects as $p) $popt .= '<option value="' . $p['id'] . '">' . e($p['name']) . '</option>';
$eopt = ''; foreach ($emps as $u) $eopt .= '<option value="' . $u['id'] . '">' . e($u['name']) . '</option>';

if ($tab === 'dashboard'):
  $c = $pdo->query("SELECT (SELECT COUNT(*) FROM projects WHERE end_date>=CURDATE()) ap,(SELECT COUNT(*) FROM tasks WHERE status='Pending') pt,
   (SELECT COUNT(*) FROM tasks WHERE status='In Progress') ip,(SELECT COUNT(*) FROM tasks WHERE status='Completed') dn,
   (SELECT COUNT(*) FROM users WHERE role='employee') em,(SELECT COUNT(*) FROM tasks WHERE status<>'Completed' AND due_date<CURDATE()) od")->fetch();
  $tot = max(1, $c['pt'] + $c['ip'] + $c['dn']);
  $alert = array_slice(task_query_alert(), 0, 6); ?>
<div class="row g-3 mb-4">
<?php foreach ([['Active projects',$c['ap'],'folder-open','a'],['Pending tasks',$c['pt'],'hourglass-half','b'],['Completed tasks',$c['dn'],'circle-check','c'],['Employees',$c['em'],'users','d']] as [$l,$n,$i,$k]): ?>
  <div class="col-6 col-xl-3"><div class="metric m-<?= $k ?>"><i class="fa-solid fa-<?= $i ?>"></i><div class="n"><?= $n ?></div><span><?= $l ?></span></div></div><?php endforeach; ?></div>
<?php if ($c['od']): ?><div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation me-2"></i><?= $c['od'] ?> task<?= $c['od'] > 1 ? 's are' : ' is' ?> overdue. <a href="?tab=tasks&due=alert" class="alert-link">Review them</a></div><?php endif; ?>
<div class="row g-4"><div class="col-xl-8"><div class="card-x mb-4"><h2>Task progress</h2>
  <div class="stack"><i class="s1" style="width:<?= $c['pt']/$tot*100 ?>%"></i><i class="s2" style="width:<?= $c['ip']/$tot*100 ?>%"></i><i class="s3" style="width:<?= $c['dn']/$tot*100 ?>%"></i></div>
  <div class="legend"><span><i class="s1"></i>Pending <?= $c['pt'] ?></span><span><i class="s2"></i>In progress <?= $c['ip'] ?></span><span><i class="s3"></i>Completed <?= $c['dn'] ?></span></div></div>
  <div class="card-x"><h2>Needs attention</h2><?php task_table($alert); ?></div></div>
<div class="col-xl-4"><div class="card-x"><h2>Recent activity</h2><?php feed($logs); ?></div></div></div>
<?php elseif ($tab === 'projects'): ?>
<div class="row g-4"><div class="col-xl-4"><div class="card-x"><h2>New project</h2>
<?php newform('fp', 'project', 'projects', '<label class="form-label">Project name</label><input class="form-control mb-3" name="name" required>
  <div class="row"><div class="col"><label class="form-label">Start date</label><input type="date" class="form-control mb-3" name="start_date" required></div>
  <div class="col"><label class="form-label">End date</label><input type="date" class="form-control mb-3" name="end_date" required></div></div>
  <label class="form-label">Team members</label><select class="form-select mb-3" name="members[]" multiple size="5">' . $eopt . '</select>', 'Create project'); ?></div></div>
<div class="col-xl-8"><?php if (!$projects): ?><div class="empty"><i class="fa-regular fa-folder-open"></i>No projects yet. Create one here or ask the assistant.</div><?php endif;
 foreach ($projects as $p): $pc = $p['nt'] ? round($p['nd'] / $p['nt'] * 100) : 0; ?>
  <div class="card-x mb-3"><div class="d-flex justify-content-between flex-wrap"><strong><?= e($p['name']) ?></strong><small class="text-muted"><?= e($p['start_date']) ?> → <?= e($p['end_date']) ?></small></div>
  <small class="text-muted">Lead: <?= e($p['lead']) ?> · <?= $p['nd'] ?> of <?= $p['nt'] ?> tasks done</small>
  <div class="progress mt-2"><div class="progress-bar" style="width:<?= $pc ?>%"></div></div></div><?php endforeach; ?></div></div>
<?php elseif ($tab === 'tasks'): $tasks = task_query(); ?>
<div class="card-x mb-4"><button class="btn btn-brand" data-bs-toggle="collapse" data-bs-target="#nt"><i class="fa-solid fa-plus me-1"></i>Assign a task</button>
<div class="collapse mt-3" id="nt"><?php if (!$projects || !$emps): ?><p class="text-muted mb-0">Create a project and an employee account first.</p><?php else:
newform('ft', 'task', 'tasks', '<div class="row g-3 mb-3"><div class="col-md-4"><label class="form-label">Project</label><select class="form-select" name="project_id">' . $popt . '</select></div>
  <div class="col-md-4"><label class="form-label">Task title</label><input class="form-control" name="title" required></div>
  <div class="col-md-4"><label class="form-label">Assign to</label><select class="form-select" name="assigned_to">' . $eopt . '</select></div>
  <div class="col-md-3"><label class="form-label">Start date</label><input type="date" class="form-control" name="start_date" required></div>
  <div class="col-md-3"><label class="form-label">Due date</label><input type="date" class="form-control" name="due_date" required></div></div>', 'Assign task'); endif; ?></div></div>
<div class="card-x"><?php filter_bar($projects, $emps); task_table($tasks); ?></div>
<?php elseif ($tab === 'employees'): ?>
<div class="row g-4"><div class="col-xl-4"><div class="card-x"><h2>Add an account</h2>
<?php newform('fe', 'employee', 'employees', '<label class="form-label">Full name</label><input class="form-control mb-3" name="name" required>
  <label class="form-label">Email</label><input type="email" class="form-control mb-3" name="email" required>
  <label class="form-label">Password</label><input type="password" class="form-control mb-3" name="password" minlength="6" required>
  <label class="form-label">Role</label><select class="form-select mb-3" name="role"><option value="employee">Employee</option><option value="manager">Manager</option></select>', 'Create account'); ?></div></div>
<div class="col-xl-8"><div class="card-x"><div class="table-responsive"><table class="table align-middle tbl"><thead><tr><th>Name</th><th>Email</th><th>Role</th></tr></thead><tbody>
<?php foreach ($staff as $u): ?><tr><td class="fw-semibold"><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td><td><span class="st st-<?= $u['role'] === 'manager' ? 'inprogress' : 'pending' ?>"><?= e($u['role']) ?></span></td></tr><?php endforeach; ?></tbody></table></div></div></div></div>
<?php else: ?><div class="card-x"><?php feed($logs); ?></div><?php endif;
foot('<script>const CSRF=' . json_encode($_SESSION['csrf']) . ';</script><script src="assets/chat.js"></script>');
function task_query_alert() { $_GET['due'] = 'alert'; return task_query(); }
