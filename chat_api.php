<?php require 'config.php'; need('manager'); header('Content-Type: application/json');
$m = trim($_POST['msg'] ?? ''); $w = $_SESSION['wiz'] ?? null;
function out($r, $o = []) { global $w; if ($w) $o[] = ['label'=>'Cancel','value'=>'cancel']; $_SESSION['wiz'] = $w;
  echo json_encode(['reply'=>$r, 'options'=>$o]); exit; }
function menu() { return [['label'=>'Create a project','value'=>'flow:project'], ['label'=>'Assign a task','value'=>'flow:task']]; }
function opts($pdo, $sql) { return array_map(fn($r) => ['label'=>$r['name'], 'value'=>(string)$r['id']], $pdo->query($sql)->fetchAll()); }
function okdate($d, $min = null) { $p = explode('-', $d); return count($p) === 3 && checkdate((int)$p[1], (int)$p[2], (int)$p[0]) && (!$min || $d >= $min); }
$today = [['label'=>'Today','value'=>date('Y-m-d')]];
if ($m === 'cancel') { $w = null; out('Cancelled. What next?', menu()); }
if ($m === 'flow:project') { $w = ['f'=>'project','s'=>'name','d'=>[]]; out('What is the project name?'); }
if ($m === 'flow:task') {
  $o = opts($pdo, 'SELECT id,name FROM projects ORDER BY name');
  if (!$o) out('There are no projects yet. Create one first.', menu());
  $w = ['f'=>'task','s'=>'project','d'=>[]]; out('Which project is the task for?', $o);
}
if (!$w) out('Hi! I can set up a project or assign a task. What would you like to do?', menu());
$d = &$w['d']; $step = $w['f'] . '.' . $w['s'];
switch ($step) {
  case 'project.name':
    if (mb_strlen($m) < 2) out('Please enter a project name.');
    $d['name'] = $m; $w['s'] = 'lead'; out('Who is the project lead?', opts($pdo, 'SELECT id,name FROM users ORDER BY name'));
  case 'project.lead':
    $q = $pdo->prepare('SELECT id,name FROM users WHERE id=?'); $q->execute([(int)$m]); $l = $q->fetch();
    if (!$l) out('Pick the lead from the list.', opts($pdo, 'SELECT id,name FROM users ORDER BY name'));
    $d['lead'] = $l['id']; $d['leadn'] = $l['name']; $w['s'] = 'start'; out('Start date? Use YYYY-MM-DD.', $today);
  case 'project.start':
    if (!okdate($m)) out('That date is not valid. Use YYYY-MM-DD.', $today);
    $d['start'] = $m; $w['s'] = 'end'; out('End date? Use YYYY-MM-DD.');
  case 'project.end':
    if (!okdate($m, $d['start'])) out('Enter a valid date on or after ' . $d['start'] . '.');
    $pdo->prepare('INSERT INTO projects(name,lead_id,start_date,end_date) VALUES(?,?,?,?)')->execute([$d['name'], $d['lead'], $d['start'], $m]);
    $pdo->prepare('INSERT IGNORE INTO project_members VALUES(?,?)')->execute([$pdo->lastInsertId(), $d['lead']]);
    logact("created project “{$d['name']}” via assistant"); $n = $d['name']; $ln = $d['leadn']; $w = null; out("Created “$n”, led by $ln, ending $m. Anything else?", menu());
  case 'task.project':
    $q = $pdo->prepare('SELECT id,name FROM projects WHERE id=?'); $q->execute([(int)$m]); $p = $q->fetch();
    if (!$p) out('Pick a project from the list.', opts($pdo, 'SELECT id,name FROM projects ORDER BY name'));
    $d['pid'] = $p['id']; $d['pn'] = $p['name']; $w['s'] = 'title'; out('What is the task?');
  case 'task.title':
    if (mb_strlen($m) < 2) out('Please describe the task.');
    $d['title'] = $m; $w['s'] = 'emp';
    $o = opts($pdo, "SELECT id,name FROM users WHERE role='employee' ORDER BY name");
    if (!$o) { $w = null; out('There are no employees yet. Add one from the Employees tab.', menu()); }
    out('Who should do it?', $o);
  case 'task.emp':
    $q = $pdo->prepare("SELECT id,name FROM users WHERE id=? AND role='employee'"); $q->execute([(int)$m]); $e = $q->fetch();
    if (!$e) out('Pick an employee from the list.', opts($pdo, "SELECT id,name FROM users WHERE role='employee' ORDER BY name"));
    $d['eid'] = $e['id']; $d['en'] = $e['name']; $w['s'] = 'start'; out('Start date? Use YYYY-MM-DD.', $today);
  case 'task.start':
    if (!okdate($m)) out('That date is not valid. Use YYYY-MM-DD.', $today);
    $d['start'] = $m; $w['s'] = 'due'; out('Due date? Use YYYY-MM-DD.');
  case 'task.due':
    if (!okdate($m, $d['start'])) out('Enter a valid date on or after ' . $d['start'] . '.');
    $pdo->prepare('INSERT INTO tasks(project_id,title,assigned_to,start_date,due_date) VALUES(?,?,?,?,?)')->execute([$d['pid'], $d['title'], $d['eid'], $d['start'], $m]);
    logact("assigned “{$d['title']}” to {$d['en']} via assistant"); $t = $d['title']; $en = $d['en']; $pn = $d['pn']; $w = null; out("Assigned “$t” to $en in $pn, due $m. Anything else?", menu());
}
$w = null; out('Let’s start over. What would you like to do?', menu());
