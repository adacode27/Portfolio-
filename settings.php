<?php
require_once __DIR__ . '/../php/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
requireAdmin();
$s = getSettings();
$saved = false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Settings | Admin Panel</title>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="css/admin.css"/>
</head>
<body>
<?php include 'partials/sidebar.php'; ?>
<div class="admin-main">
  <?php include 'partials/topbar.php'; ?>
  <div class="admin-content">
    <div class="page-header">
      <h1><i class="fa-solid fa-gear"></i> Settings</h1>
      <p>Update your portfolio information, contact details, and social links.</p>
    </div>
    <form id="settingsForm" enctype="multipart/form-data">
      <input type="hidden" name="action" value="save_settings"/>
      <div class="settings-grid">

        <!-- Personal Info -->
        <div class="settings-card">
          <h3><i class="fa-solid fa-user"></i> Personal Information</h3>
          <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="site_name" value="<?= htmlspecialchars($s['site_name'] ?? '') ?>"/>
          </div>
          <div class="form-group">
            <label>Tagline</label>
            <input type="text" name="tagline" value="<?= htmlspecialchars($s['tagline'] ?? '') ?>"/>
          </div>
          <div class="form-group">
            <label>Hero Subtitle (typed text)</label>
            <input type="text" name="hero_subtitle" value="<?= htmlspecialchars($s['hero_subtitle'] ?? '') ?>"/>
          </div>
          <div class="form-group">
            <label>About Text</label>
            <textarea name="about_text" rows="5"><?= htmlspecialchars($s['about_text'] ?? '') ?></textarea>
          </div>
          <div class="form-group">
            <label>Profile Photo</label>
            <input type="file" name="profile_image" accept="image/*"/>
            <?php if (!empty($s['profile_image'])): ?>
            <img src="../<?= htmlspecialchars($s['profile_image']) ?>" style="max-height:80px;margin-top:8px;border-radius:8px;"/>
            <?php endif; ?>
          </div>
          <div class="form-group">
            <label>CV / Resume (PDF)</label>
            <input type="file" name="cv_file" accept=".pdf"/>
            <?php if (!empty($s['cv_file'])): ?>
            <a href="../<?= htmlspecialchars($s['cv_file']) ?>" target="_blank" class="file-link">
              <i class="fa-solid fa-file-pdf"></i> Current CV
            </a>
            <?php endif; ?>
          </div>
        </div>

        <!-- Stats -->
        <div class="settings-card">
          <h3><i class="fa-solid fa-chart-bar"></i> Stats</h3>
          <div class="form-row">
            <div class="form-group">
              <label>Years Experience</label>
              <input type="number" name="years_experience" value="<?= htmlspecialchars($s['years_experience'] ?? '2') ?>"/>
            </div>
            <div class="form-group">
              <label>Projects Count</label>
              <input type="number" name="projects_count" value="<?= htmlspecialchars($s['projects_count'] ?? '5') ?>"/>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Clients Count</label>
              <input type="number" name="clients_count" value="<?= htmlspecialchars($s['clients_count'] ?? '20') ?>"/>
            </div>
            <div class="form-group">
              <label>Certificates</label>
              <input type="number" name="certificates_count" value="<?= htmlspecialchars($s['certificates_count'] ?? '1') ?>"/>
            </div>
          </div>
        </div>

        <!-- Contact -->
        <div class="settings-card">
          <h3><i class="fa-solid fa-address-book"></i> Contact Details</h3>
          <div class="form-group">
            <label>Location</label>
            <input type="text" name="location" value="<?= htmlspecialchars($s['location'] ?? '') ?>"/>
          </div>
          <div class="form-group">
            <label>Phone</label>
            <input type="tel" name="phone" value="<?= htmlspecialchars($s['phone'] ?? '') ?>"/>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($s['email'] ?? '') ?>"/>
          </div>
        </div>

        <!-- Social Media -->
        <div class="settings-card">
          <h3><i class="fa-solid fa-share-nodes"></i> Social Media</h3>
          <?php
          $socials = [
            'telegram'  => ['Telegram', 'fa-telegram'],
            'facebook'  => ['Facebook', 'fa-facebook'],
            'instagram' => ['Instagram', 'fa-instagram'],
            'twitter'   => ['Twitter/X', 'fa-x-twitter'],
            'tiktok'    => ['TikTok', 'fa-tiktok'],
            'youtube'   => ['YouTube', 'fa-youtube'],
            'github'    => ['GitHub', 'fa-github'],
          ];
          foreach ($socials as $key => [$label, $icon]):
          ?>
          <div class="form-group social-input">
            <label><i class="fa-brands <?= $icon ?>"></i> <?= $label ?></label>
            <input type="url" name="<?= $key ?>" value="<?= htmlspecialchars($s[$key] ?? '') ?>" placeholder="https://..."/>
          </div>
          <?php endforeach; ?>
        </div>

      </div>
      <div class="settings-footer">
        <button type="submit" class="btn-primary-sm">
          <i class="fa-solid fa-save"></i> Save All Settings
        </button>
        <div id="settingsMsg" class="form-msg"></div>
      </div>
    </form>
  </div>
</div>
<script src="js/admin.js"></script>
<script>
document.getElementById('settingsForm').addEventListener('submit', async e => {
  e.preventDefault();
  const msg = document.getElementById('settingsMsg');
  const btn = e.target.querySelector('button[type="submit"]');
  btn.disabled = true;
  const fd = new FormData(e.target);
  const res = await fetch('../php/admin_actions.php', { method: 'POST', body: fd });
  const data = await res.json();
  msg.className = 'form-msg ' + (data.success ? 'success' : 'error');
  msg.textContent = data.message;
  btn.disabled = false;
  setTimeout(() => { msg.className = 'form-msg'; msg.textContent = ''; }, 4000);
});
</script>
</body>
</html>
