<?php
require_once __DIR__ . '/../config/db.php';
if (isset($_SESSION['admin_id'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT id, full_name, password_hash FROM admins WHERE username = ?");
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($_POST['password'] ?? '', $admin['password_hash'])) {
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid credentials.';
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>HELIOS 3D Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;700&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body class="admin-auth-body">
  <div class="helios-card" style="width:100%; max-width:420px; text-align:center;">
    <h2>HELIOS 3D ADMIN</h2>
    <p>Manage hero showcase slides and grid simulation telemetry</p>
    <?php if ($error): ?><div class="alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST" style="text-align:left; margin-top:1.25rem;">
      <div class="form-group"><label>Username</label><input type="text" name="username" value="admin" required /></div>
      <div class="form-group"><label>Password</label><input type="password" name="password" value="admin123" required /></div>
      <button type="submit" class="btn btn-primary btn-block btn-lg">Enter Admin</button>
    </form>
    <div style="margin-top:1rem; font-size:0.84rem; color:#94a3b8;">Default: <strong>admin</strong> / <strong>admin123</strong></div>
    <a href="../index.php" class="card-link" style="margin-top:1rem;">Return to Platform</a>
  </div>
</body>
</html>
