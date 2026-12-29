<?php
// ============================================================
// includes/task_query.php
// Loads tasks from the database, using the filters in the URL
// (?q=...&status=...&project=...&emp=...&due=alert).
//
// Expects:  $task_user_id  - an employee's id to show only THEIR tasks,
//                            or null to show everybody's tasks (manager)
// Creates:  $tasks         - the list of matching tasks
// ============================================================

$task_conditions = [];   // pieces of the WHERE part of the query
$task_params     = [];   // the values for the ? placeholders

// Employees only see their own tasks
if ($task_user_id) {
    $task_conditions[] = 't.assigned_to=?';
    $task_params[]     = $task_user_id;
}

// Search box: matches the task title or the project name
$task_search = trim($_GET['q'] ?? '');
if ($task_search !== '') {
    $task_conditions[] = '(t.title LIKE ? OR p.name LIKE ?)';
    $task_params[]     = "%$task_search%";
    $task_params[]     = "%$task_search%";
}

// Status filter
if (!empty($_GET['status'])) {
    $task_conditions[] = 't.status=?';
    $task_params[]     = $_GET['status'];
}

// Project filter
if (!empty($_GET['project'])) {
    $task_conditions[] = 't.project_id=?';
    $task_params[]     = (int)$_GET['project'];
}

// Employee filter (managers only)
if (!$task_user_id && !empty($_GET['emp'])) {
    $task_conditions[] = 't.assigned_to=?';
    $task_params[]     = (int)$_GET['emp'];
}

// "Due soon or overdue" filter
if (($_GET['due'] ?? '') === 'alert') {
    $task_conditions[] = "t.status<>'Completed' AND t.due_date<=DATE_ADD(CURDATE(),INTERVAL 3 DAY)";
}

// Build the final query
$task_sql = 'SELECT t.*, p.name AS project_name, u.name AS assignee_name
             FROM tasks t
             JOIN projects p ON p.id = t.project_id
             JOIN users u ON u.id = t.assigned_to';

if ($task_conditions) {
    $task_sql .= ' WHERE ' . implode(' AND ', $task_conditions);
}

$task_sql .= ' ORDER BY t.due_date';

$task_stmt = $pdo->prepare($task_sql);
$task_stmt->execute($task_params);
$tasks = $task_stmt->fetchAll();
