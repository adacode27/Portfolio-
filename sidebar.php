<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$unreadMsgs = getDB()->query("SELECT COUNT(*) FROM messages WHERE is_read=0")->fetchColumn();
$pendingRevs = getDB()->query("SELECT COUNT(*) FROM reviews WHERE is_approved=0")->fetchColumn();
?>
<aside class="admin-sidebar" id="sidebar">
  <div class="sidebar-logo">
    <span class="logo-bracket">&lt;</span>AA<span class="logo-bracket">/&gt;</span>
    <span class="sidebar-title">Admin</span>
  </div>
  <nav class="sidebar-nav">
    <a href="index.php" class="nav-item <?= $currentPage==='index.php'?'active':'' ?>">
      <i class="fa-solid fa-gauge"></i><span>Dashboard</span>
    </a>
    <a href="messages.php" class="nav-item <?= $currentPage==='messages.php'?'active':'' ?>">
      <i class="fa-solid fa-inbox"></i><span>Inbox</span>
      <?php if ($unreadMsgs > 0): ?><span class="nav-badge"><?= $unreadMsgs ?></span><?php endif; ?>
    </a>
    <a href="reviews.php" class="nav-item <?= $currentPage==='reviews.php'?'active':'' ?>">
      <i class="fa-solid fa-star"></i><span>Reviews</span>
      <?php if ($pendingRevs > 0): ?><span class="nav-badge orange"><?= $pendingRevs ?></span><?php endif; ?>
    </a>
    <a href="projects.php" class="nav-item <?= $currentPage==='projects.php'?'active':'' ?>">
      <i class="fa-solid fa-folder-open"></i><span>Projects</span>
    </a>
    <a href="skills.php" class="nav-item <?= $currentPage==='skills.php'?'active':'' ?>">
      <i class="fa-solid fa-code"></i><span>Skills</span>
    </a>
    <a href="settings.php" class="nav-item <?= $currentPage==='settings.php'?'active':'' ?>">
      <i class="fa-solid fa-gear"></i><span>Settings</span>
    </a>
    <div class="nav-divider"></div>
    <a href="../index.php" class="nav-item" target="_blank">
      <i class="fa-solid fa-eye"></i><span>View Portfolio</span>
    </a>
    <a href="logout.php" class="nav-item danger">
      <i class="fa-solid fa-right-from-bracket"></i><span>Logout</span>
    </a>
  </nav>
</aside>
