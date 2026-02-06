<?php
require_once __DIR__ . '/../config.php';
require_role('staff');

$user_id = $_SESSION['user']['id'];

$stmt = db()->prepare("
  SELECT 
    SUM(CASE WHEN status='approved' THEN days ELSE 0 END) AS used_days,
    SUM(CASE WHEN status='pending' THEN days ELSE 0 END) AS pending_days
  FROM leaves
  WHERE user_id = ?
");
$stmt->execute([$user_id]);
$sum = $stmt->fetch() ?: ['used_days'=>0,'pending_days'=>0];

$total = intval($_SESSION['user']['annual_leave_total'] ?? 30);
$used = intval($sum['used_days'] ?? 0);
$pending = intval($sum['pending_days'] ?? 0);
$remaining = max($total - $used, 0);

$recent = db()->prepare("SELECT id, leave_type, start_date, end_date, days, status, created_at FROM leaves WHERE user_id=? ORDER BY created_at DESC LIMIT 5");
$recent->execute([$user_id]);
$rows = $recent->fetchAll();
?>
<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
  <div>
    <h2 class="fw-bold mb-0">Staff Dashboard</h2>
    <div class="text-muted">Hello, <?php echo htmlspecialchars($_SESSION['user']['name']); ?> • <?php echo htmlspecialchars($_SESSION['user']['department']); ?></div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-primary" href="/staff/apply_leave.php"><i class="bi bi-calendar-plus me-1"></i>Apply Leave</a>
    <a class="btn btn-outline-primary" href="/staff/my_leaves.php"><i class="bi bi-clock-history me-1"></i>My Leaves</a>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-4">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <div class="text-muted small">Annual Leave Total</div>
        <div class="display-6 fw-bold"><?php echo $total; ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <div class="text-muted small">Used (Approved)</div>
        <div class="display-6 fw-bold"><?php echo $used; ?></div>
        <div class="small text-muted">Pending: <?php echo $pending; ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <div class="text-muted small">Remaining</div>
        <div class="display-6 fw-bold text-success"><?php echo $remaining; ?></div>
      </div>
    </div>
  </div>
</div>

<div class="card shadow-sm border-0">
  <div class="card-body">
    <h5 class="fw-semibold mb-3">Recent Requests</h5>
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Type</th><th>From</th><th>To</th><th>Days</th><th>Status</th><th>Applied</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="6" class="text-muted">No leave requests yet.</td></tr>
          <?php else: foreach ($rows as $r): ?>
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
              <td class="text-muted small"><?php echo htmlspecialchars($r['created_at']); ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
