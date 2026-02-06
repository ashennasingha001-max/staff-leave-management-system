<?php
require_once __DIR__ . '/../config.php';
require_role('admin');

$month = $_GET['month'] ?? date('Y-m');
$status = $_GET['status'] ?? '';

$where = "DATE_FORMAT(l.start_date,'%Y-%m') = ?";
$params = [$month];

if (in_array($status, ['pending','approved','rejected'], true)) {
  $where .= " AND l.status = ?";
  $params[] = $status;
}

$stmt = db()->prepare("
  SELECT u.department, l.status, COUNT(*) AS cnt, SUM(l.days) AS total_days
  FROM leaves l
  JOIN users u ON u.id = l.user_id
  WHERE $where
  GROUP BY u.department, l.status
  ORDER BY u.department, l.status
");
$stmt->execute($params);
$summary = $stmt->fetchAll();

$list = db()->prepare("
  SELECT l.id, u.name, u.department, l.leave_type, l.start_date, l.end_date, l.days, l.status
  FROM leaves l JOIN users u ON u.id=l.user_id
  WHERE $where
  ORDER BY l.start_date DESC
  LIMIT 500
");
$list->execute($params);
$rows = $list->fetchAll();
?>
<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
  <div>
    <h2 class="fw-bold mb-0">Reports</h2>
    <div class="text-muted">Monthly summary and detailed list.</div>
  </div>
</div>

<form class="row g-2 mb-3">
  <div class="col-md-4">
    <label class="form-label">Month</label>
    <input class="form-control" type="month" name="month" value="<?php echo htmlspecialchars($month); ?>">
  </div>
  <div class="col-md-4">
    <label class="form-label">Status</label>
    <select class="form-select" name="status">
      <option value="">All</option>
      <option value="pending" <?php if($status==='pending') echo 'selected'; ?>>Pending</option>
      <option value="approved" <?php if($status==='approved') echo 'selected'; ?>>Approved</option>
      <option value="rejected" <?php if($status==='rejected') echo 'selected'; ?>>Rejected</option>
    </select>
  </div>
  <div class="col-md-4 d-grid align-items-end">
    <button class="btn btn-primary mt-md-4"><i class="bi bi-bar-chart me-1"></i>Generate</button>
  </div>
</form>

<div class="row g-3">
  <div class="col-lg-5">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h5 class="fw-semibold mb-3">Summary</h5>
        <div class="table-responsive">
          <table class="table align-middle">
            <thead><tr><th>Department</th><th>Status</th><th>Count</th><th>Days</th></tr></thead>
            <tbody>
              <?php if(!$summary): ?>
                <tr><td colspan="4" class="text-muted">No data for this filter.</td></tr>
              <?php else: foreach($summary as $s): ?>
                <tr>
                  <td><?php echo htmlspecialchars($s['department']); ?></td>
                  <td><?php echo htmlspecialchars(ucfirst($s['status'])); ?></td>
                  <td><?php echo intval($s['cnt']); ?></td>
                  <td><?php echo intval($s['total_days']); ?></td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h5 class="fw-semibold mb-3">Detailed List</h5>
        <div class="table-responsive">
          <table class="table align-middle">
            <thead><tr><th>Staff</th><th>Dept</th><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Status</th></tr></thead>
            <tbody>
              <?php if(!$rows): ?>
                <tr><td colspan="7" class="text-muted">No records.</td></tr>
              <?php else: foreach($rows as $r): ?>
                <tr>
                  <td class="fw-semibold"><?php echo htmlspecialchars($r['name']); ?></td>
                  <td class="text-muted"><?php echo htmlspecialchars($r['department']); ?></td>
                  <td><?php echo htmlspecialchars($r['leave_type']); ?></td>
                  <td><?php echo htmlspecialchars($r['start_date']); ?></td>
                  <td><?php echo htmlspecialchars($r['end_date']); ?></td>
                  <td><?php echo htmlspecialchars($r['days']); ?></td>
                  <td><?php echo htmlspecialchars(ucfirst($r['status'])); ?></td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
