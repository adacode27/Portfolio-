<?php
require_once __DIR__ . '/php/config.php';
$db = getDB();
$row = $db->query("SELECT password FROM admin_users WHERE username='admin'")->fetch();
$ok  = password_verify('Admin@1234', $row['password']);
echo $ok ? '<h2 style="color:green;font-family:sans-serif;padding:40px">✅ Password is CORRECT — go to <a href="admin/login.php">Admin Login</a></h2>'
         : '<h2 style="color:red;font-family:sans-serif;padding:40px">❌ Password mismatch. Hash: ' . htmlspecialchars($row['password']) . '</h2>';
