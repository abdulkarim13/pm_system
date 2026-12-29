<?php require 'config.php';
if (isset($_SESSION['user'])) { header('Location: ' . ($_SESSION['user']['role'] === 'manager' ? 'manager.php' : 'employee.php')); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $s = $pdo->prepare('SELECT * FROM users WHERE email=?'); $s->execute([trim($_POST['email'] ?? '')]); $u = $s->fetch();
  if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
    session_regenerate_id(true); $_SESSION['user'] = ['id'=>$u['id'], 'name'=>$u['name'], 'role'=>$u['role']];
    header('Location: index.php'); exit;
  }
  $err = 'Email or password is incorrect.';
}
head('Log in'); ?>
<div class="login"><section class="login-art"><div class="brand"><i class="fa-solid fa-layer-group"></i> Taskyard</div>
  <h2>Every project, every task, one clear view.</h2><p>Plan work, assign it, and see what is due before it slips.</p></section>
<section class="login-form"><form method="post"><?= csrf() ?><h1 class="h3 mb-1">Welcome back</h1><p class="text-muted mb-4">Log in to continue.</p>
  <?php if ($err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endif; ?>
  <label class="form-label">Email</label><div class="input-group mb-3"><span class="input-group-text"><i class="fa-regular fa-envelope"></i></span><input class="form-control" type="email" name="email" required autofocus></div>
  <label class="form-label">Password</label><div class="input-group mb-4"><span class="input-group-text"><i class="fa-solid fa-lock"></i></span><input class="form-control" type="password" name="password" required></div>
  <button class="btn btn-brand w-100 py-2">Log in</button></form></section></div>
<?php foot();
