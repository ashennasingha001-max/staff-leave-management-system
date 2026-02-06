<?php
require_once __DIR__ . '/../config.php';
require_role('admin');

$status = $_GET['status'] ?? '';
$q = trim($_GET['q'] ?? '');

$where = "1=1";
$params = [];

if (in_array($status, ['pending','approved','rejected'], true)) {
  $where .= " AND l.status = ?";
  $params[] = $status;
}

if ($q) {
  $where .= " AND (u.name LIKE ? OR u.email LIKE ? OR u.department LIKE ? OR l.leave_type LIKE ?)";
  $like = "%$q%";
  array_push($params, $like, $like, $like, $like);
}

$stmt = db()->prepare("
  SELECT l.id, u.name, u.email, u.department, l.leave_type, l.start_date, l.end_date, l.days, l.status, l.created_at
  FROM leaves l
  JOIN users u ON u.id = l.user_id
  WHERE $where
  ORDER BY l.created_at DESC
  LIMIT 500
");
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>
<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
  <div>
    <h2 class="fw-bold mb-0">Leave Requests</h2>
    <div class="text-muted">Filter, review, approve or reject.</div>
  </div>
</div>

<form class="row g-2 mb-3">
  <div class="col-md-3">
    <select class="form-select" name="status">
      <option value="">All Status</option>
      <option value="pending" <?php if($status==='pending') echo 'selected'; ?>>Pending</option>
      <option value="approved" <?php if($status==='approved') echo 'selected'; ?>>Approved</option>
      <option value="rejected" <?php if($status==='rejected') echo 'selected'; ?>>Rejected</option>
    </select>
  </div>
  <div class="col-md-6">
    <input class="form-control" name="q" placeholder="Search by name, email, department, type..." value="<?php echo htmlspecialchars($q); ?>">
  </div>
  <div class="col-md-3 d-grid">
    <button class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Apply</button>
  </div>
</form>

<div class="card shadow-sm border-0">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr><th>Staff</th><th>Dept</th><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
          <?php if(!$rows): ?>
            <tr><td colspan="8" class="text-muted">No records found.</td></tr>
          <?php else: foreach($rows as $r): ?>
            <tr>
              <td>
                <div class="fw-semibold"><?php echo htmlspecialchars($r['name']); ?></div>
                <div class="small text-muted"><?php echo htmlspecialchars($r['email']); ?></div>
              </td>
              <td class="text-muted"><?php echo htmlspecialchars($r['department']); ?></td>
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
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary" href="/admin/request_view.php?id=<?php echo intval($r['id']); ?>">Open</a>
              </td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
