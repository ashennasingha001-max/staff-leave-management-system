<?php
require_once __DIR__ . '/../config.php';
require_role('staff');

$user_id = $_SESSION['user']['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();

  $type = trim($_POST['leave_type'] ?? '');
  $start = $_POST['start_date'] ?? '';
  $end = $_POST['end_date'] ?? '';
  $reason = trim($_POST['reason'] ?? '');

  if (!$type || !$start || !$end || !$reason) {
    flash_set('error', 'All fields are required.');
    header('Location: /staff/apply_leave.php');
    exit;
  }

  if ($end < $start) {
    flash_set('error', 'End date must be on/after start date.');
    header('Location: /staff/apply_leave.php');
    exit;
  }

  // Calculate days (inclusive)
  $d1 = new DateTime($start);
  $d2 = new DateTime($end);
  $days = (int)$d1->diff($d2)->format('%a') + 1;

  // Remaining check (only against approved)
  $stmt = db()->prepare("SELECT SUM(days) AS used FROM leaves WHERE user_id=? AND status='approved'");
  $stmt->execute([$user_id]);
  $used = intval(($stmt->fetch()['used'] ?? 0));
  $total = intval($_SESSION['user']['annual_leave_total'] ?? 30);
  $remaining = max($total - $used, 0);

  if ($days > $remaining) {
    flash_set('error', 'Not enough remaining leave days. Remaining: ' . $remaining);
    header('Location: /staff/apply_leave.php');
    exit;
  }

  $ins = db()->prepare("INSERT INTO leaves (user_id, leave_type, start_date, end_date, days, reason, status) VALUES (?,?,?,?,?,?, 'pending')");
  $ins->execute([$user_id, $type, $start, $end, $days, $reason]);

  flash_set('success', 'Leave request submitted successfully.');
  header('Location: /staff/my_leaves.php');
  exit;
}
?>
<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
      <div>
        <h2 class="fw-bold mb-0">Apply Leave</h2>
        <div class="text-muted">Fill the form to submit your leave request.</div>
      </div>
      <a class="btn btn-outline-primary" href="/staff/my_leaves.php"><i class="bi bi-clock-history me-1"></i>My Leaves</a>
    </div>

    <div class="card shadow border-0">
      <div class="card-body p-4">
        <form method="post" class="row g-3">
          <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
          <div class="col-md-6">
            <label class="form-label">Leave Type</label>
            <select class="form-select" name="leave_type" required>
              <option value="">Select...</option>
              <option>Annual</option>
              <option>Medical</option>
              <option>Casual</option>
              <option>Duty</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Start Date</label>
            <input class="form-control" type="date" name="start_date" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">End Date</label>
            <input class="form-control" type="date" name="end_date" required>
          </div>
          <div class="col-12">
            <label class="form-label">Reason</label>
            <textarea class="form-control" name="reason" rows="4" placeholder="Explain your reason..." required></textarea>
          </div>
          <div class="col-12 d-grid">
            <button class="btn btn-primary btn-lg"><i class="bi bi-send me-1"></i>Submit Request</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
