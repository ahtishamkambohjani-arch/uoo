<?php
require_once 'config.php';
require_once 'includes/auth.php';

if (isLoggedIn()) { header('Location: ' . ADMIN_URL . 'index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $result = adminLogin(trim($_POST['username'] ?? ''), $_POST['password'] ?? '');
        if ($result['success']) {
            header('Location: ' . ADMIN_URL . 'index.php'); exit;
        } else {
            $error = $result['message'];
        }
    }
}
$csrf = generateCsrf();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - University of Okara</title>
<link rel="icon" href="<?= SITE_URL ?>assets/images/favicon-32.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= ADMIN_URL ?>assets/admin.css">
<meta name="robots" content="noindex,nofollow">
</head>
<body class="login-page">
<div class="login-box">
  <div class="login-logo">
    <img src="<?= SITE_URL ?>assets/images/logo-crest.png" alt="UO">
    <h2>University of Okara</h2>
    <p>Admin Control Panel</p>
  </div>
  <?php if ($error): ?>
  <div class="login-error show"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <form method="POST" autocomplete="off">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <div class="form-group">
      <label class="form-label">Username</label>
      <input type="text" name="username" class="form-control" placeholder="Enter username" required autofocus value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" placeholder="Enter password" required>
    </div>
    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px">Login to Admin Panel</button>
  </form>
  <p style="text-align:center;margin-top:20px;font-size:12px;color:#94A3B8">University of Okara &copy; <?= date('Y') ?></p>
</div>
</body>
</html>
