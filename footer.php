  </main>
</div>

<?php if ($_SESSION['user']['role'] === 'manager'): ?>
  <!-- Assistant chat button and panel (managers only) -->
  <?php include __DIR__ . '/chat_widget.php'; ?>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if ($_SESSION['user']['role'] === 'manager'): ?>
  <script>const CSRF = <?= json_encode($_SESSION['csrf']) ?>;</script>
  <script src="assets/chat.js"></script>
<?php endif; ?>
</body>
</html>
