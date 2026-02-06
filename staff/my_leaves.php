<?php
require_once __DIR__ . '/../config.php';
require_role('staff');

$user_id = $_SESSION['user']['id'];

$stmt = db()->prepare("SELECT id, leave_type, start_date, end_date, days, reason, status, admin_note, created_at, updated_at FROM leaves WHERE user_id=? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$rows = $stmt->fetchAll();
?>
<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
  <div>
    <h2 class="fw-bold mb-0">My Leave Requests</h2>
    <div class="text-muted">Track your requests and their status.</div>
  </div>
  <a class="btn btn-primary" href="/staff/apply_leave.php"><i class="bi bi-calendar-plus me-1"></i>Apply Leave</a>
</div>

<div class="card shadow-sm border-0">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Type</th><th>From</th><th>To</th><th>Days</th><th>Status</th><th>Reason</th><th>Admin Note</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="7" class="text-muted">No requests yet.</td></tr>
          <?php else: foreach($rows as $r): ?>
            <tr>
              <td><?php echo htmlspecialchars($r['leave_type']); ?></td>
              <td><?php echo htmlspecialchars($r['start_date']); ?></td>
              <td><?php echo htmlspecialchars($r['end_date']); ?></td>
              <td><?php echo htmlspecialchars($r['days']); ?></td>
              <td>
                <?php
                  $st = $r['status'];
                  $cls = $st==='approved'?'text-bg-success':($st==='rejected'?'text-bg-danger':'text-bg-warning');
                ?>
                <span class="badge <?php echo $cls; ?>"><?php echo htmlspecialchars(ucfirst($st)); ?></span>
              </td>
              <td class="text-muted small"><?php echo htmlspecialchars(mb_strimwidth($r['reason'], 0, 60, '…')); ?></td>
              <td class="text-muted small"><?php echo htmlspecialchars($r['admin_note'] ?? ''); ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
