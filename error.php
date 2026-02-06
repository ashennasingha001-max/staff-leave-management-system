<?php require_once __DIR__ . '/config.php'; ?>
<?php include __DIR__ . '/partials/header.php'; ?>
<?php
$code = intval($_GET['code'] ?? 404);
$title = 'Something went wrong';
$msg = 'Please go back and try again.';
if ($code === 403) { $title = 'Access denied'; $msg='You do not have permission to view this page.'; }
if ($code === 419) { $title = 'Session expired'; $msg='Security token mismatch. Please try again.'; }
if ($code === 404) { $title = 'Not found'; $msg='The page you requested could not be found.'; }
?>
<div class="card shadow-sm border-0">
  <div class="card-body p-4">
    <h3 class="fw-bold mb-1"><?php echo htmlspecialchars($title); ?></h3>
    <p class="text-muted mb-3"><?php echo htmlspecialchars($msg); ?></p>
    <a class="btn btn-primary" href="/"><i class="bi bi-house me-1"></i>Go Home</a>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
