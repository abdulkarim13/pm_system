<?php
// ============================================================
// includes/activity_feed.php
// Prints the list of activity log entries.
// Expects: $feed_logs  (array of rows from the activity_log query)
// ============================================================
?>
<?php if (empty($feed_logs)): ?>
  <div class="empty">No activity yet.</div>
<?php endif; ?>

<?php foreach ($feed_logs as $log): ?>
  <?php
    // Turn the saved time into a friendly text such as "5 min ago"
    $logged_at   = strtotime($log['created_at']);
    $seconds_ago = time() - $logged_at;

    if ($seconds_ago < 60) {
        $time_text = 'just now';
    } elseif ($seconds_ago < 3600) {
        $time_text = floor($seconds_ago / 60) . ' min ago';
    } elseif ($seconds_ago < 86400) {
        $time_text = floor($seconds_ago / 3600) . ' h ago';
    } else {
        $time_text = date('M j, H:i', $logged_at);
    }
  ?>
  <div class="feed"><i class="fa-solid fa-circle-dot"></i><div><strong><?= e($log['name']) ?></strong> <?= e($log['message']) ?><small><?= $time_text ?></small></div></div>
<?php endforeach; ?>
