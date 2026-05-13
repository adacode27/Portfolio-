<?php
require_once __DIR__ . '/../php/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
requireAdmin();
$db = getDB();
$projects = $db->query("SELECT * FROM projects ORDER BY sort_order ASC, created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Projects | Admin Panel</title>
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
      <h1><i class="fa-solid fa-folder-open"></i> Projects</h1>
      <button class="btn-primary-sm" onclick="openProjectModal()">
        <i class="fa-solid fa-plus"></i> Add Project
      </button>
    </div>
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Cover</th><th>Title</th><th>Category</th><th>Tech Stack</th>
            <th>Featured</th><th>Visible</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($projects)): ?>
          <tr><td colspan="7" class="empty-td">No projects yet. Add your first project!</td></tr>
          <?php else: ?>
          <?php foreach ($projects as $p): ?>
          <tr>
            <td>
              <?php if (!empty($p['cover_image'])): ?>
              <img src="../<?= htmlspecialchars($p['cover_image']) ?>" class="table-thumb" alt=""/>
              <?php else: ?>
              <div class="table-thumb-placeholder"><i class="fa-solid fa-image"></i></div>
              <?php endif; ?>
            </td>
            <td><strong><?= htmlspecialchars($p['title']) ?></strong></td>
            <td><span class="cat-badge"><?= htmlspecialchars(ucfirst($p['category'])) ?></span></td>
            <td><small><?= htmlspecialchars($p['tech_stack'] ?? '—') ?></small></td>
            <td><?= $p['is_featured'] ? '<i class="fa-solid fa-star text-yellow"></i>' : '—' ?></td>
            <td>
              <button class="toggle-btn <?= $p['is_visible'] ? 'on' : 'off' ?>"
                      onclick="toggleProject(<?= $p['id'] ?>, this)">
                <?= $p['is_visible'] ? 'Visible' : 'Hidden' ?>
              </button>
            </td>
            <td class="action-btns">
              <button class="btn-icon" onclick='editProject(<?= json_encode($p) ?>)' title="Edit">
                <i class="fa-solid fa-pen"></i>
              </button>
              <button class="btn-icon danger" onclick="deleteProject(<?= $p['id'] ?>)" title="Delete">
                <i class="fa-solid fa-trash"></i>
              </button>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- PROJECT MODAL -->
<div class="modal-overlay" id="projectModal">
  <div class="modal">
    <div class="modal-header">
      <h3 id="modalTitle">Add Project</h3>
      <button class="modal-close" onclick="closeProjectModal()"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <form id="projectForm" enctype="multipart/form-data">
      <input type="hidden" name="action" value="save_project"/>
      <input type="hidden" name="id" id="pId" value="0"/>
      <input type="hidden" name="existing_cover" id="pExistingCover"/>
      <input type="hidden" name="existing_file" id="pExistingFile"/>
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group">
            <label>Title *</label>
            <input type="text" name="title" id="pTitle" required/>
          </div>
          <div class="form-group">
            <label>Category</label>
            <select name="category" id="pCategory">
              <option value="web">Web App</option>
              <option value="design">Design</option>
              <option value="video">Video</option>
              <option value="other">Other</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label>Description</label>
          <textarea name="description" id="pDesc" rows="3"></textarea>
        </div>
        <div class="form-group">
          <label>Tech Stack (comma separated)</label>
          <input type="text" name="tech_stack" id="pTech" placeholder="HTML, CSS, JavaScript, PHP"/>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Demo URL</label>
            <input type="url" name="demo_url" id="pDemo" placeholder="https://..."/>
          </div>
          <div class="form-group">
            <label>GitHub URL</label>
            <input type="url" name="github_url" id="pGithub" placeholder="https://github.com/..."/>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Video URL</label>
            <input type="url" name="video_url" id="pVideo" placeholder="https://youtube.com/..."/>
          </div>
          <div class="form-group">
            <label>Sort Order</label>
            <input type="number" name="sort_order" id="pSort" value="0"/>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Cover Image</label>
            <input type="file" name="cover_image" accept="image/*"/>
            <div id="pCoverPreview" class="file-preview"></div>
          </div>
          <div class="form-group">
            <label>Project File (PDF/ZIP)</label>
            <input type="file" name="project_file" accept=".pdf,.zip"/>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group checkbox-group">
            <label><input type="checkbox" name="is_featured" id="pFeatured" value="1"/> Featured Project</label>
          </div>
          <div class="form-group checkbox-group">
            <label><input type="checkbox" name="is_visible" id="pVisible" value="1" checked/> Visible on Portfolio</label>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-outline-sm" onclick="closeProjectModal()">Cancel</button>
        <button type="submit" class="btn-primary-sm">
          <i class="fa-solid fa-save"></i> Save Project
        </button>
      </div>
      <div id="projectFormMsg" class="form-msg"></div>
    </form>
  </div>
</div>

<script src="js/admin.js"></script>
<script>
function openProjectModal(data) {
  document.getElementById('projectModal').classList.add('open');
  document.getElementById('modalTitle').textContent = data ? 'Edit Project' : 'Add Project';
}
function closeProjectModal() {
  document.getElementById('projectModal').classList.remove('open');
  document.getElementById('projectForm').reset();
  document.getElementById('pId').value = 0;
  document.getElementById('pCoverPreview').innerHTML = '';
}
function editProject(p) {
  openProjectModal(p);
  document.getElementById('pId').value = p.id;
  document.getElementById('pTitle').value = p.title || '';
  document.getElementById('pCategory').value = p.category || 'web';
  document.getElementById('pDesc').value = p.description || '';
  document.getElementById('pTech').value = p.tech_stack || '';
  document.getElementById('pDemo').value = p.demo_url || '';
  document.getElementById('pGithub').value = p.github_url || '';
  document.getElementById('pVideo').value = p.video_url || '';
  document.getElementById('pSort').value = p.sort_order || 0;
  document.getElementById('pFeatured').checked = p.is_featured == 1;
  document.getElementById('pVisible').checked = p.is_visible == 1;
  document.getElementById('pExistingCover').value = p.cover_image || '';
  document.getElementById('pExistingFile').value = p.file_path || '';
  if (p.cover_image) {
    document.getElementById('pCoverPreview').innerHTML = `<img src="../${p.cover_image}" style="max-height:80px;border-radius:6px;margin-top:6px;"/>`;
  }
}
function deleteProject(id) {
  if (!confirm('Delete this project permanently?')) return;
  fetch('../php/admin_actions.php', {
    method: 'POST',
    body: new URLSearchParams({ action: 'delete_project', id })
  }).then(r => r.json()).then(d => { if (d.success) location.reload(); });
}
function toggleProject(id, btn) {
  fetch('../php/admin_actions.php', {
    method: 'POST',
    body: new URLSearchParams({ action: 'toggle_project', id })
  }).then(r => r.json()).then(d => {
    if (d.success) {
      btn.classList.toggle('on'); btn.classList.toggle('off');
      btn.textContent = btn.classList.contains('on') ? 'Visible' : 'Hidden';
    }
  });
}
document.getElementById('projectForm').addEventListener('submit', async e => {
  e.preventDefault();
  const msg = document.getElementById('projectFormMsg');
  const btn = e.target.querySelector('button[type="submit"]');
  btn.disabled = true;
  const fd = new FormData(e.target);
  if (!document.getElementById('pFeatured').checked) fd.set('is_featured', '0');
  if (!document.getElementById('pVisible').checked) fd.set('is_visible', '0');
  const res = await fetch('../php/admin_actions.php', { method: 'POST', body: fd });
  const data = await res.json();
  msg.className = 'form-msg ' + (data.success ? 'success' : 'error');
  msg.textContent = data.message;
  btn.disabled = false;
  if (data.success) setTimeout(() => { closeProjectModal(); location.reload(); }, 1000);
});
</script>
</body>
</html>
