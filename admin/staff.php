<?php
require_once __DIR__ . '/../config.php';
require_role('admin');

// Create staff
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['mode'] ?? '') === 'create') {
  verify_csrf();
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $dept = trim($_POST['department'] ?? '');
  $pass = $_POST['password'] ?? '';
  $leaveTotal = intval($_POST['annual_leave_total'] ?? 30);

  if (!$name || !$email || !$dept || !$pass) {
    flash_set('error', 'All fields are required.');
    header('Location: /admin/staff.php');
    exit;
  }

  $hash = password_hash($pass, PASSWORD_DEFAULT);
  try {
    $ins = db()->prepare("INSERT INTO users (name, email, role, department, password_hash, annual_leave_total, is_active) VALUES (?,?,?,?,?,?,1)");
    $ins->execute([$name, $email, 'staff', $dept, $hash, $leaveTotal]);
    flash_set('success', 'Staff account created.');
  } catch (Exception $e) {
    flash_set('error', 'Could not create staff. Email may already exist.');
  }
  header('Location: /admin/staff.php'); exit;
}

// Toggle active
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['mode'] ?? '') === 'toggle') {
  verify_csrf();
  $uid = intval($_POST['user_id'] ?? 0);
  if ($uid) {
    db()->prepare("UPDATE users SET is_active = IF(is_active=1,0,1) WHERE id=? AND role='staff'")->execute([$uid]);
    flash_set('success', 'Staff status updated.');
  }
  header('Location: /admin/staff.php'); exit;
}

$rows = db()->query("SELECT id, name, email, department, annual_leave_total, is_active, created_at FROM users WHERE role='staff' ORDER BY created_at DESC")->fetchAll();
?>
<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
  <div>
    <h2 class="fw-bold mb-0">Staff Management</h2>
    <div class="text-muted">Create and manage staff accounts.</div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-5">
    <div class="card shadow-sm border-0">
      <div class="card-body p-4">
        <h5 class="fw-semibold mb-3">Add New Staff</h5>
        <form method="post" class="row g-3">
          <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
          <input type="hidden" name="mode" value="create">
          <div class="col-12">
            <label class="form-label">Full Name</label>
            <input class="form-control" name="name" required>
          </div>
          <div class="col-12">
            <label class="form-label">Email</label>
            <input class="form-control" type="email" name="email" required>
          </div>
          <div class="col-md-7">
            <label class="form-label">Department</label>
            <input class="form-control" name="department" required>
          </div>
          <div class="col-md-5">
            <label class="form-label">Annual Leave Total</label>
            <input class="form-control" type="number" min="0" name="annual_leave_total" value="30" required>
          </div>
          <div class="col-12">
            <label class="form-label">Temporary Password</label>
            <input class="form-control" type="text" name="password" placeholder="e.g. staff123" required>
          </div>
          <div class="col-12 d-grid">
            <button class="btn btn-primary"><i class="bi bi-person-plus me-1"></i>Create Staff</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h5 class="fw-semibold mb-3">Staff List</h5>
        <div class="table-responsive">
          <table class="table align-middle">
            <thead>
              <tr><th>Name</th><th>Department</th><th>Leave Total</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
              <?php if(!$rows): ?>
                <tr><td colspan="5" class="text-muted">No staff accounts yet.</td></tr>
              <?php else: foreach($rows as $u): ?>
                <tr>
                  <td>
                    <div class="fw-semibold"><?php echo htmlspecialchars($u['name']); ?></div>
                    <div class="small text-muted"><?php echo htmlspecialchars($u['email']); ?></div>
                  </td>
                  <td class="text-muted"><?php echo htmlspecialchars($u['department']); ?></td>
                  <td><?php echo intval($u['annual_leave_total']); ?></td>
                  <td>
                    <?php if (intval($u['is_active']) === 1): ?>
                      <span class="badge text-bg-success">Active</span>
                    <?php else: ?>
                      <span class="badge text-bg-secondary">Disabled</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-end">
                    <form method="post" class="d-inline" data-confirm="Change active status?">
                      <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
                      <input type="hidden" name="mode" value="toggle">
                      <input type="hidden" name="user_id" value="<?php echo intval($u['id']); ?>">
                      <button class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-toggle2-on me-1"></i>Toggle
                      </button>
                    </form>
                  </td>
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
