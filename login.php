<?php
require_once __DIR__ . '/../php/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (isAdminLoggedIn()) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username && $password) {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM admin_users WHERE username=? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION[ADMIN_SESSION] = true;
            $_SESSION['admin_name'] = $user['full_name'];
            header('Location: index.php'); exit;
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Admin Login | Addisu Portfolio</title>
  <script>
    // Apply saved theme before paint to avoid flash
    if (localStorage.getItem('adminTheme') === 'light') document.documentElement.classList.add('light-mode');
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="css/admin.css"/>
</head>
<body class="login-page">
  <div class="login-wrap">
    <div class="login-card">
      <div style="position:absolute;top:1.2rem;right:1.2rem;">
        <button class="admin-theme-toggle" id="adminThemeToggle" aria-label="Toggle theme">
          <i class="fa-solid fa-moon icon-moon"></i>
          <i class="fa-solid fa-sun icon-sun"></i>
        </button>
      </div>
      <div class="login-logo">
        <span class="logo-bracket">&lt;</span>AA<span class="logo-bracket">/&gt;</span>
      </div>
      <h1>Admin Panel</h1>
      <p>Sign in to manage your portfolio</p>
      <?php
      // Show DB connection status to help debug
      try { getDB(); } catch(Exception $e) {
        echo '<div class="alert alert-error"><i class="fa-solid fa-database"></i> Database error: ' . htmlspecialchars($e->getMessage()) . '</div>';
      }
      ?>
      <?php if ($error): ?>
      <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form method="POST" class="login-form">
        <div class="form-group">
          <i class="fa-solid fa-user"></i>
          <input type="text" name="username" placeholder="Username" required autofocus/>
        </div>
        <div class="form-group">
          <i class="fa-solid fa-lock"></i>
          <input type="password" name="password" placeholder="Password" required/>
        </div>
        <button type="submit" class="btn-login">
          <span>Sign In</span>
          <i class="fa-solid fa-arrow-right"></i>
        </button>
      </form>
      <a href="../index.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to Portfolio</a>
    </div>
  </div>
<script src="js/admin.js"></script>
</body>
</html>
