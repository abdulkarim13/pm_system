<?php // Run once in the browser, then delete this file.
require 'config.php';
if (!$pdo->query("SELECT COUNT(*) FROM users WHERE role='manager'")->fetchColumn()) {
  $pdo->prepare("INSERT INTO users(name,email,password,role) VALUES('Admin','admin@example.com',?,'manager')")
      ->execute([password_hash('admin123', PASSWORD_DEFAULT)]);
  echo 'Manager created: admin@example.com / admin123. Delete install.php now.';
} else echo 'A manager already exists. Delete install.php.';
