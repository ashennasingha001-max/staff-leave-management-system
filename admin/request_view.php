<?php
require_once __DIR__ . '/../config.php';
require_role('admin');

$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: /error.php?code=404'); exit; }

$stmt = db()->prepare("
  SELECT l.*, u.name, u.email, u.department, u.annual_leave_total
  FROM leaves l
  JOIN users u ON u.id = l.user_id
  WHERE l.id = ?
  LIMIT 1
");
$stmt->execute([$id]);
$r = $stmt->fetch();
if (!$r) { header('Location: /error.php?code=404'); exit; }

// calculate remaining after approved
$usedStmt = db()->prepare("SELECT SUM(days) AS used FROM leaves WHERE user_id=? AND status='approved'");
$usedStmt->execute([$r['user_id']]);
$used = intval(($usedStmt->fetch()['used'] ?? 0));
$remaining = max(intval($r['annual_leave_total']) - $used, 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $action = $_POST['action'] ?? '';
  $note = trim($_POST['admin_note'] ?? '');

  if (!in_array($action, ['approve','reject'], true)) {
    flash_set('error', 'Invalid action.');
    header('Location: /admin/request_view.php?id=' . $id);
    exit;
  }

  if ($r['status'] !== 'pending') {
    flash_set('error', 'Only pending requests can be updated.');
    header('Location: /admin/request_view.php?id=' . $id);
    exit;
  }

  if ($action === 'approve' && intval($r['days']) > $remaining) {
    flash_set('error', 'Cannot approve: not enough remaining leave. Remaining: ' . $remaining);
    header('Location: /admin/request_view.php?id=' . $id);
    exit;
  }

  $newStatus = $action === 'approve' ? 'approved' : 'rejected';
  $upd = db()->prepare("UPDATE leaves SET status=?, admin_note=?, reviewed_by=?, updated_at=NOW() WHERE id=?");
  $upd->execute([$newStatus, $note, $_SESSION['user']['id'], $id]);

  flash_set('success', 'Request ' . $newStatus . ' successfully.');
  header('Location: /admin/requests.php');
  exit;
}
?>
<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card shadow-sm border-0">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
          <div>
            <h2 class="fw-bold mb-0">Request #<?php echo intval($r['id']); ?></h2>
            <div class="text-muted small">Created: <?php echo htmlspecialchars($r['created_at']); ?></div>
          </div>
          <div>
            <?php
              $st = $r['status'];
              $cls = $st==='approved'?'text-bg-success':($st==='rejected'?'text-bg-danger':'text-bg-warning');
            ?>
            <span class="badge <?php echo $cls; ?> fs-6"><?php echo htmlspecialchars(ucfirst($st)); ?></span>
          </div>
        </div>

        <div class="row g-3 mt-1">
          <div class="col-md-6">
            <div class="text-muted small">Staff</div>
            <div class="fw-semibold"><?php echo htmlspecialchars($r['name']); ?></div>
            <div class="small text-muted"><?php echo htmlspecialchars($r['email']); ?></div>
          </div>
          <div class="col-md-6">
            <div class="text-muted small">Department</div>
            <div class="fw-semibold"><?php echo htmlspecialchars($r['department']); ?></div>
            <div class="small text-muted">Remaining leave (after approved): <span class="fw-semibold"><?php echo $remaining; ?></span></div>
          </div>
          <div class="col-md-4">
            <div class="text-muted small">Type</div>
            <div class="fw-semibold"><?php echo htmlspecialchars($r['leave_type']); ?></div>
          </div>
          <div class="col-md-4">
            <div class="text-muted small">From</div>
            <div class="fw-semibold"><?php echo htmlspecialchars($r['start_date']); ?></div>
          </div>
          <div class="col-md-4">
            <div class="text-muted small">To</div>
            <div class="fw-semibold"><?php echo htmlspecialchars($r['end_date']); ?></div>
          </div>
          <div class="col-md-4">
            <div class="text-muted small">Days</div>
            <div class="fw-semibold"><?php echo htmlspecialchars($r['days']); ?></div>
          </div>
          <div class="col-12">
            <div class="text-muted small">Reason</div>
            <div class="fw-semibold"><?php echo nl2br(htmlspecialchars($r['reason'])); ?></div>
          </div>
        </div>

        <hr class="my-4">

        <?php if ($r['status'] === 'pending'): ?>
          <form method="post" class="vstack gap-3" data-confirm="Confirm update?">
            <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
            <div>
              <label class="form-label">Admin Note (optional)</label>
              <textarea class="form-control" name="admin_note" rows="3" placeholder="Add a short note for staff..."></textarea>
            </div>
            <div class="d-flex gap-2 flex-wrap">
              <button name="action" value="approve" class="btn btn-success btn-lg"><i class="bi bi-check2-circle me-1"></i>Approve</button>
              <button name="action" value="reject" class="btn btn-danger btn-lg"><i class="bi bi-x-circle me-1"></i>Reject</button>
              <a class="btn btn-outline-secondary btn-lg" href="/admin/requests.php">Back</a>
            </div>
          </form>
        <?php else: ?>
          <div class="alert alert-info mb-0">
            This request has already been reviewed.
            <?php if (!empty($r['admin_note'])): ?>
              <div class="mt-2"><span class="fw-semibold">Admin note:</span> <?php echo htmlspecialchars($r['admin_note']); ?></div>
            <?php endif; ?>
          </div>
          <div class="mt-3">
            <a class="btn btn-outline-secondary" href="/admin/requests.php">Back</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h5 class="fw-semibold">Quick Tips</h5>
        <ul class="text-muted small mb-0">
          <li>Approve only if remaining leave is enough.</li>
          <li>Add a short note for clarity.</li>
          <li>Use Reports for monthly summaries.</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
