<?php
// ============================================================
// includes/task_table.php
// Prints a table of tasks.
//
// Expects:  $table_tasks        - the list of tasks to show
//           $table_is_employee  - true  = employee view (status dropdown, no assignee column)
//                                 false = manager view  (status badge, assignee column)
// ============================================================
?>
<?php if (empty($table_tasks)): ?>

  <div class="empty"><i class="fa-regular fa-folder-open"></i>No tasks match. Adjust the filters or create a task.</div>

<?php else: ?>

<div class="table-responsive">
  <table class="table align-middle tbl">
    <thead>
      <tr>
        <th>Task</th>
        <th>Project</th>
        <?php if (!$table_is_employee): ?>
          <th>Assignee</th>
        <?php endif; ?>
        <th>Deadline</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>

      <?php foreach ($table_tasks as $task): ?>
        <?php
          // Work out the deadline warning for this task.
          // Completed tasks never show a warning.
          $deadline_warning = '';
          $days_left = 0;

          if ($task['status'] !== 'Completed') {
              $days_left = (int)round((strtotime($task['due_date']) - strtotime(date('Y-m-d'))) / 86400);

              if ($days_left < 0) {
                  $deadline_warning = 'overdue';
              } elseif ($days_left <= 3) {
                  $deadline_warning = 'soon';
              }
          }
        ?>
        <tr>
          <td class="fw-semibold"><?= e($task['title']) ?></td>
          <td><?= e($task['project_name']) ?></td>

          <?php if (!$table_is_employee): ?>
            <td><?= e($task['assignee_name']) ?></td>
          <?php endif; ?>

          <td class="text-nowrap"><?= e($task['due_date']) ?>
            <?php if ($deadline_warning === 'overdue'): ?>
              <span class="dd dd-over"><i class="fa-solid fa-circle-exclamation"></i> Overdue <?= -$days_left ?>d</span>
            <?php elseif ($deadline_warning === 'soon'): ?>
              <span class="dd dd-soon"><i class="fa-regular fa-clock"></i> <?php if ($days_left == 0): ?>Due today<?php else: ?>Due in <?= $days_left ?>d<?php endif; ?></span>
            <?php endif; ?>
          </td>

          <td>
            <?php if ($table_is_employee): ?>
              <!-- Employee: dropdown to change the status -->
              <form method="post">
                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                  <option <?= $task['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                  <option <?= $task['status'] === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                  <option <?= $task['status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
                </select>
              </form>
            <?php else: ?>
              <!-- Manager: coloured status badge -->
              <span class="st st-<?= strtolower(str_replace(' ', '', $task['status'])) ?>"><?= e($task['status']) ?></span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>

    </tbody>
  </table>
</div>

<?php endif; ?>
