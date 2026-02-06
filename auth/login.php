<?php
require_once __DIR__ . '/../config.php';

if (is_logged_in()) {
  $r = $_SESSION['user']['role'];
  header('Location: ' . ($r === 'admin' ? '/admin/dashboard.php' : '/staff/dashboard.php'));
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  if (!$email || !$password) {
    flash_set('error', 'Please enter email and password.');
    header('Location: /auth/login.php');
    exit;
  }

  $stmt = db()->prepare("SELECT id, name, email, role, department, password_hash, annual_leave_total FROM users WHERE email = ? AND is_active = 1 LIMIT 1");
  $stmt->execute([$email]);
  $user = $stmt->fetch();

  if (!$user || !password_verify($password, $user['password_hash'])) {
    flash_set('error', 'Invalid credentials.');
    header('Location: /auth/login.php');
    exit;
  }

  unset($user['password_hash']);
  $_SESSION['user'] = $user;
  flash_set('success', 'Welcome back, ' . $user['name'] . '!');

  header('Location: ' . ($user['role'] === 'admin' ? '/admin/dashboard.php' : '/staff/dashboard.php'));
  exit;
}
?>
<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow border-0">
      <div class="card-body p-4">
        <h3 class="fw-bold mb-1">Login</h3>
        <p class="text-muted mb-4">Sign in as Staff or Admin.</p>

        <form method="post" class="vstack gap-3">
          <div>
            <label class="form-label">Email</label>
            <input class="form-control" name="email" type="email" placeholder="name@uov.lk" required>
          </div>
          <div>
            <label class="form-label">Password</label>
            <input class="form-control" name="password" type="password" placeholder="••••••••" required>
          </div>
          <button class="btn btn-primary btn-lg w-100"><i class="bi bi-box-arrow-in-right me-1"></i>Login</button>
          <div class="small text-muted">
            Demo: <code>admin@uov.lk / admin123</code> • <code>staff1@uov.lk / staff123</code>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
