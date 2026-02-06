<?php require_once __DIR__ . '/config.php'; ?>
<?php include __DIR__ . '/partials/header.php'; ?>
<div class="p-4 p-md-5 hero shadow-sm mb-4">
  <div class="row align-items-center g-4">
    <div class="col-lg-7">
      <h1 class="display-6 fw-bold mb-2">Leave Requests, Simplified.</h1>
      <p class="lead mb-4">Apply, track, and approve staff leave requests with a clean dashboard, automatic leave balance calculations, and instant status updates.</p>
      <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-light btn-lg" href="/auth/login.php"><i class="bi bi-box-arrow-in-right me-1"></i>Login</a>
        <a class="btn btn-outline-light btn-lg" href="#features"><i class="bi bi-stars me-1"></i>Features</a>
      </div>
      <div class="mt-3 small opacity-75">Advanced Web Technology • University of Vavuniya</div>
    </div>
    <div class="col-lg-5">
      <div class="card shadow border-0">
        <div class="card-body">
          <div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge rounded-pill text-bg-primary"><i class="bi bi-shield-lock me-1"></i>Secure</span>
            <span class="badge rounded-pill text-bg-success"><i class="bi bi-lightning me-1"></i>Fast</span>
            <span class="badge rounded-pill text-bg-dark"><i class="bi bi-graph-up me-1"></i>Reports</span>
          </div>
          <h5 class="fw-semibold">Demo accounts</h5>
          <div class="small text-muted">Use these after importing the database.</div>
          <div class="mt-3">
            <div class="d-flex justify-content-between"><span>Admin</span><code>admin@uov.lk</code></div>
            <div class="d-flex justify-content-between"><span>Password</span><code>admin123</code></div>
            <hr>
            <div class="d-flex justify-content-between"><span>Staff</span><code>staff1@uov.lk</code></div>
            <div class="d-flex justify-content-between"><span>Password</span><code>staff123</code></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div id="features" class="row g-3">
  <div class="col-md-4">
    <div class="card h-100 shadow-sm">
      <div class="card-body">
        <h5 class="fw-semibold"><i class="bi bi-person-badge me-1"></i>Staff Portal</h5>
        <div class="text-muted">Apply leave online, see remaining balance, and track approvals in real-time.</div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 shadow-sm">
      <div class="card-body">
        <h5 class="fw-semibold"><i class="bi bi-check2-square me-1"></i>Admin Approval</h5>
        <div class="text-muted">Approve or reject requests with a single click. Notes and status history included.</div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 shadow-sm">
      <div class="card-body">
        <h5 class="fw-semibold"><i class="bi bi-file-earmark-text me-1"></i>Reports</h5>
        <div class="text-muted">Generate simple reports by month, status, and department.</div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
