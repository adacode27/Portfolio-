<?php
/**
 * ============================================================
 *  ADMIN PASSWORD RESET — ONE TIME USE
 * ============================================================
 *  HOW TO USE:
 *  1. Make sure XAMPP is running (Apache + MySQL)
 *  2. Open: http://localhost/addisu-portfolio/reset_admin.php
 *  3. It sets admin password to: Admin@1234
 *  4. Log in at: http://localhost/addisu-portfolio/admin/login.php
 *  5. DELETE this file after logging in!
 * ============================================================
 */

require_once __DIR__ . '/php/config.php';

// The password you want to set
$newPassword = 'Admin@1234';

// PHP generates the correct bcrypt hash — this is the ONLY correct way
$hash = password_hash($newPassword, PASSWORD_BCRYPT);

// Verify the hash works before saving
$verified = password_verify($newPassword, $hash);

if (!$verified) {
    die('<p style="color:red;font-family:sans-serif;padding:40px;">
        Hash verification failed. Your PHP installation may have an issue.
    </p>');
}

try {
    $db = getDB();

    // Check if admin user exists
    $existing = $db->query("SELECT COUNT(*) FROM admin_users WHERE username='admin'")->fetchColumn();

    if ($existing > 0) {
        $stmt = $db->prepare("UPDATE admin_users SET password=? WHERE username='admin'");
        $stmt->execute([$hash]);
        $action = 'Password updated';
    } else {
        $stmt = $db->prepare("INSERT INTO admin_users (username, password, email, full_name) VALUES ('admin', ?, 'aschaleadisu602@gmail.com', 'Addisu Aschale')");
        $stmt->execute([$hash]);
        $action = 'Admin account created';
    }

    // Double-check: read back and verify
    $row = $db->query("SELECT password FROM admin_users WHERE username='admin'")->fetch();
    $doubleCheck = password_verify($newPassword, $row['password']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <title>Password Reset</title>
  <style>
    *{margin:0;padding:0;box-sizing:border-box;}
    body{font-family:'Segoe UI',sans-serif;background:#050b14;color:#e2e8f0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}
    .card{background:#0d1b2e;border:1px solid #1a2d45;border-radius:16px;padding:40px;max-width:480px;width:100%;text-align:center;}
    .icon{font-size:3rem;margin-bottom:16px;}
    h2{color:#0ea5e9;font-size:1.4rem;margin-bottom:8px;}
    p{color:#94a3b8;font-size:0.9rem;margin-bottom:20px;line-height:1.6;}
    .cred-box{background:#0a1628;border:1px solid #0ea5e9;border-radius:10px;padding:20px;margin:20px 0;text-align:left;}
    .cred-row{display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid #1a2d45;}
    .cred-row:last-child{border-bottom:none;}
    .cred-label{font-size:0.8rem;color:#64748b;text-transform:uppercase;letter-spacing:1px;}
    .cred-value{font-size:1rem;color:#0ea5e9;font-weight:700;font-family:monospace;}
    .hash-box{background:#0a1628;border:1px solid #1a2d45;border-radius:8px;padding:12px;margin:16px 0;word-break:break-all;font-family:monospace;font-size:0.75rem;color:#64748b;text-align:left;}
    .hash-label{font-size:0.7rem;color:#475569;margin-bottom:6px;text-transform:uppercase;letter-spacing:1px;}
    .btn{display:inline-block;padding:12px 28px;background:#0ea5e9;color:#050b14;border-radius:8px;text-decoration:none;font-weight:700;font-size:0.95rem;margin-top:8px;transition:background 0.2s;}
    .btn:hover{background:#0284c7;}
    .warn{background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.3);border-radius:8px;padding:12px 16px;margin-top:20px;color:#f59e0b;font-size:0.82rem;line-height:1.5;}
    .check{color:#22c55e;}
    .fail{color:#ef4444;}
  </style>
</head>
<body>
  <div class="card">
    <div class="icon"><?= $doubleCheck ? '✅' : '❌' ?></div>
    <h2><?= htmlspecialchars($action) ?></h2>

    <?php if ($doubleCheck): ?>
    <p>Password set and verified successfully. Use these credentials to log in:</p>
    <div class="cred-box">
      <div class="cred-row">
        <span class="cred-label">Username</span>
        <span class="cred-value">admin</span>
      </div>
      <div class="cred-row">
        <span class="cred-label">Password</span>
        <span class="cred-value">Admin@1234</span>
      </div>
    </div>

    <div class="hash-box">
      <div class="hash-label">Generated hash (save this for your SQL file):</div>
      <?= htmlspecialchars($hash) ?>
    </div>

    <a href="admin/login.php" class="btn">Go to Admin Login →</a>

    <div class="warn">
      ⚠️ <strong>Delete this file after logging in!</strong><br/>
      Remove <code>reset_admin.php</code> from your server — it's a security risk.
    </div>

    <?php else: ?>
    <p class="fail">Hash saved but verification failed. Something is wrong with your PHP setup.</p>
    <?php endif; ?>
  </div>
</body>
</html>
<?php

} catch (Exception $e) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <title>Error</title>
  <style>
    body{font-family:'Segoe UI',sans-serif;background:#050b14;color:#e2e8f0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}
    .card{background:#1a0a0a;border:1px solid #ef4444;border-radius:16px;padding:40px;max-width:500px;width:100%;}
    h2{color:#ef4444;margin-bottom:16px;}
    p{color:#94a3b8;line-height:1.7;margin-bottom:12px;}
    code{background:#0d1b2e;padding:2px 8px;border-radius:4px;color:#0ea5e9;font-size:0.85rem;}
    .err{background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:8px;padding:12px;color:#f87171;font-family:monospace;font-size:0.85rem;word-break:break-all;}
  </style>
</head>
<body>
  <div class="card">
    <h2>❌ Database Error</h2>
    <div class="err"><?= htmlspecialchars($e->getMessage()) ?></div>
    <br/>
    <p><strong>Checklist:</strong></p>
    <p>1. Is XAMPP MySQL running? Open XAMPP Control Panel → click <strong>Start</strong> next to MySQL.</p>
    <p>2. Did you import the SQL file? Go to <code>http://localhost/phpmyadmin</code> → create database <code>addisu_portfolio</code> → Import the SQL file.</p>
    <p>3. Check your DB credentials in <code>php/config.php</code> — default XAMPP is <code>root</code> with empty password.</p>
  </div>
</body>
</html>
<?php
}
