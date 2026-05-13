<?php
require_once __DIR__ . '/../php/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
requireAdmin();
$db = getDB();
$skills = $db->query("SELECT * FROM skills ORDER BY sort_order ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Skills | Admin Panel</title>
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
      <h1><i class="fa-solid fa-code"></i> Skills</h1>
      <button class="btn-primary-sm" onclick="openSkillModal()">
        <i class="fa-solid fa-plus"></i> Add Skill
      </button>
    </div>
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr><th>Icon</th><th>Skill</th><th>Category</th><th>Level</th><th>Visible</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($skills as $sk): ?>
          <tr>
            <td><i class="fa-solid <?= htmlspecialchars($sk['icon'] ?: 'fa-star') ?>" style="color:var(--primary);font-size:1.2rem;"></i></td>
            <td><strong><?= htmlspecialchars($sk['name']) ?></strong></td>
            <td><span class="cat-badge"><?= htmlspecialchars(ucfirst($sk['category'])) ?></span></td>
            <td>
              <div style="display:flex;align-items:center;gap:0.5rem;">
                <div style="flex:1;height:6px;background:rgba(255,255,255,0.1);border-radius:3px;overflow:hidden;">
                  <div style="width:<?= $sk['level'] ?>%;height:100%;background:var(--primary);border-radius:3px;"></div>
                </div>
                <span style="font-size:0.8rem;color:var(--primary);"><?= $sk['level'] ?>%</span>
              </div>
            </td>
            <td><?= $sk['is_visible'] ? '<span class="status-badge approved">Yes</span>' : '<span class="status-badge pending">No</span>' ?></td>
            <td class="action-btns">
              <button class="btn-icon" onclick='editSkill(<?= json_encode($sk) ?>)'><i class="fa-solid fa-pen"></i></button>
              <button class="btn-icon danger" onclick="deleteSkill(<?= $sk['id'] ?>)"><i class="fa-solid fa-trash"></i></button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- SKILL MODAL -->
<div class="modal-overlay" id="skillModal">
  <div class="modal" style="max-width:500px;">
    <div class="modal-header">
      <h3 id="skillModalTitle">Add Skill</h3>
      <button class="modal-close" onclick="closeSkillModal()"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <form id="skillForm">
      <input type="hidden" name="action" value="save_skill"/>
      <input type="hidden" name="id" id="skId" value="0"/>
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group">
            <label>Skill Name *</label>
            <input type="text" name="name" id="skName" required/>
          </div>
          <div class="form-group">
            <label>Category</label>
            <select name="category" id="skCat">
              <option value="frontend">Frontend</option>
              <option value="backend">Backend</option>
              <option value="creative">Creative</option>
              <option value="technical">Technical</option>
              <option value="soft">Soft Skills</option>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Level (0-100)</label>
            <input type="number" name="level" id="skLevel" min="0" max="100" value="50"/>
          </div>
          <div class="form-group">
            <label>Font Awesome Icon</label>
            <input type="text" name="icon" id="skIcon" placeholder="fa-html5"/>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Sort Order</label>
            <input type="number" name="sort_order" id="skSort" value="0"/>
          </div>
          <div class="form-group checkbox-group" style="justify-content:flex-end;padding-top:1.5rem;">
            <label><input type="checkbox" name="is_visible" id="skVisible" value="1" checked/> Visible</label>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-outline-sm" onclick="closeSkillModal()">Cancel</button>
        <button type="submit" class="btn-primary-sm"><i class="fa-solid fa-save"></i> Save</button>
      </div>
      <div id="skillFormMsg" class="form-msg"></div>
    </form>
  </div>
</div>

<script src="js/admin.js"></script>
<script>
function openSkillModal() { document.getElementById('skillModal').classList.add('open'); }
function closeSkillModal() {
  document.getElementById('skillModal').classList.remove('open');
  document.getElementById('skillForm').reset();
  document.getElementById('skId').value = 0;
}
function editSkill(sk) {
  openSkillModal();
  document.getElementById('skillModalTitle').textContent = 'Edit Skill';
  document.getElementById('skId').value = sk.id;
  document.getElementById('skName').value = sk.name;
  document.getElementById('skCat').value = sk.category;
  document.getElementById('skLevel').value = sk.level;
  document.getElementById('skIcon').value = sk.icon || '';
  document.getElementById('skSort').value = sk.sort_order;
  document.getElementById('skVisible').checked = sk.is_visible == 1;
}
function deleteSkill(id) {
  if (!confirm('Delete this skill?')) return;
  fetch('../php/admin_actions.php', {
    method: 'POST',
    body: new URLSearchParams({ action: 'delete_skill', id })
  }).then(r => r.json()).then(d => { if (d.success) location.reload(); });
}
document.getElementById('skillForm').addEventListener('submit', async e => {
  e.preventDefault();
  const msg = document.getElementById('skillFormMsg');
  const fd = new FormData(e.target);
  if (!document.getElementById('skVisible').checked) fd.set('is_visible', '0');
  const res = await fetch('../php/admin_actions.php', { method: 'POST', body: fd });
  const data = await res.json();
  msg.className = 'form-msg ' + (data.success ? 'success' : 'error');
  msg.textContent = data.message;
  if (data.success) setTimeout(() => { closeSkillModal(); location.reload(); }, 800);
});
</script>
</body>
</html>
