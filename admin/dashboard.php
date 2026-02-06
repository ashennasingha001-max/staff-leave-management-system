<?php
require_once __DIR__ . '/../config.php';
require_role('admin');

$counts = db()->query("
  SELECT 
    SUM(status='pending') AS pending,
    SUM(status='approved') AS approved,
    SUM(status='rejected') AS rejected,
    COUNT(*) AS total
  FROM leaves
")->fetch();

$pendingRows = db()->query("
  SELECT l.id, u.name, u.department, l.leave_type, l.start_date, l.end_date, l.days, l.reason, l.status, l.created_at
  FROM leaves l
  JOIN users u ON u.id = l.user_id
  WHERE l.status='pending'
  ORDER BY l.created_at DESC
  LIMIT 8
")->fetchAll();
?>
<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
  <div>
    <h2 class="fw-bold mb-0">Admin Dashboard</h2>
    <div class="text-muted">Manage approvals and view overview.</div>
  </div>
  <a class="btn btn-primary" href="/admin/requests.php"><i class="bi bi-inboxes me-1"></i>View All Requests</a>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-3">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <div class="text-muted small">Pending</div>
        <div class="display-6 fw-bold text-warning"><?php echo intval($counts['pending'] ?? 0); ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <div class="text-muted small">Approved</div>
        <div class="display-6 fw-bold text-success"><?php echo intval($counts['approved'] ?? 0); ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <div class="text-muted small">Rejected</div>
        <div class="display-6 fw-bold text-danger"><?php echo intval($counts['rejected'] ?? 0); ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <div class="text-muted small">Total Requests</div>
        <div class="display-6 fw-bold"><?php echo intval($counts['total'] ?? 0); ?></div>
      </div>
    </div>
  </div>
</div>

<div class="card shadow-sm border-0">
  <div class="card-body">
    <h5 class="fw-semibold mb-3">Latest Pending Requests</h5>
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr><th>Staff</th><th>Dept</th><th>Type</th><th>From</th><th>To</th><th>Days</th><th></th></tr>
        </thead>
        <tbody>
          <?php if (!$pendingRows): ?>
            <tr><td colspan="7" class="text-muted">No pending requests.</td></tr>
          <?php else: foreach($pendingRows as $r): ?>
            <tr>
              <td class="fw-semibold"><?php echo htmlspecialchars($r['name']); ?></td>
              <td class="text-muted"><?php echo htmlspecialchars($r['department']); ?></td>
              <td><?php echo htmlspecialchars($r['leave_type']); ?></td>
              <td><?php echo htmlspecialchars($r['start_date']); ?></td>
              <td><?php echo htmlspecialchars($r['end_date']); ?></td>
              <td><?php echo htmlspecialchars($r['days']); ?></td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary" href="/admin/request_view.php?id=<?php echo intval($r['id']); ?>">
                  Review <i class="bi bi-arrow-right"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
