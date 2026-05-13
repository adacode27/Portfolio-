<?php
require_once __DIR__ . '/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');
requireAdmin();

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$db = getDB();

try {
    switch ($action) {

        // ---- MESSAGES ----
        case 'get_messages':
            $filter = $_GET['filter'] ?? 'all';
            $sql = "SELECT * FROM messages";
            if ($filter === 'unread') $sql .= " WHERE is_read=0";
            elseif ($filter === 'replied') $sql .= " WHERE is_replied=1";
            $sql .= " ORDER BY created_at DESC";
            $stmt = $db->query($sql);
            $rows = $stmt->fetchAll();
            foreach ($rows as &$r) $r['time_ago'] = timeAgo($r['created_at']);
            echo json_encode(['success' => true, 'data' => $rows]);
            break;

        case 'get_message':
            $id = (int)($_GET['id'] ?? 0);
            $stmt = $db->prepare("SELECT * FROM messages WHERE id=?");
            $stmt->execute([$id]);
            $msg = $stmt->fetch();
            if ($msg) {
                $db->prepare("UPDATE messages SET is_read=1 WHERE id=?")->execute([$id]);
                $db->prepare("UPDATE notifications SET is_read=1 WHERE type='message' AND reference_id=?")->execute([$id]);
                $msg['time_ago'] = timeAgo($msg['created_at']);
                echo json_encode(['success' => true, 'data' => $msg]);
            } else {
                jsonResponse(false, 'Message not found.');
            }
            break;

        case 'reply_message':
            $id    = (int)($_POST['id'] ?? 0);
            $reply = sanitize($_POST['reply'] ?? '');
            if (!$id || !$reply) jsonResponse(false, 'Missing data.');
            $stmt = $db->prepare("UPDATE messages SET reply_text=?, is_replied=1, replied_at=NOW() WHERE id=?");
            $stmt->execute([$reply, $id]);
            jsonResponse(true, 'Reply saved successfully.');
            break;

        case 'delete_message':
            $id = (int)($_POST['id'] ?? 0);
            $db->prepare("DELETE FROM messages WHERE id=?")->execute([$id]);
            $db->prepare("DELETE FROM notifications WHERE type='message' AND reference_id=?")->execute([$id]);
            jsonResponse(true, 'Message deleted.');
            break;

        case 'mark_read':
            $id = (int)($_POST['id'] ?? 0);
            $db->prepare("UPDATE messages SET is_read=1 WHERE id=?")->execute([$id]);
            jsonResponse(true, 'Marked as read.');
            break;

        // ---- REVIEWS ----
        case 'get_reviews':
            $filter = $_GET['filter'] ?? 'all';
            $sql = "SELECT * FROM reviews";
            if ($filter === 'pending') $sql .= " WHERE is_approved=0";
            elseif ($filter === 'approved') $sql .= " WHERE is_approved=1";
            $sql .= " ORDER BY created_at DESC";
            $stmt = $db->query($sql);
            $rows = $stmt->fetchAll();
            foreach ($rows as &$r) $r['time_ago'] = timeAgo($r['created_at']);
            echo json_encode(['success' => true, 'data' => $rows]);
            break;

        case 'approve_review':
            $id = (int)($_POST['id'] ?? 0);
            $db->prepare("UPDATE reviews SET is_approved=1, is_visible=1 WHERE id=?")->execute([$id]);
            $db->prepare("UPDATE notifications SET is_read=1 WHERE type='review' AND reference_id=?")->execute([$id]);
            jsonResponse(true, 'Review approved and published.');
            break;

        case 'reject_review':
            $id = (int)($_POST['id'] ?? 0);
            $db->prepare("UPDATE reviews SET is_approved=0, is_visible=0 WHERE id=?")->execute([$id]);
            jsonResponse(true, 'Review rejected.');
            break;

        case 'delete_review':
            $id = (int)($_POST['id'] ?? 0);
            $db->prepare("DELETE FROM reviews WHERE id=?")->execute([$id]);
            jsonResponse(true, 'Review deleted.');
            break;

        // ---- PROJECTS ----
        case 'get_projects_admin':
            $stmt = $db->query("SELECT * FROM projects ORDER BY sort_order ASC, created_at DESC");
            $rows = $stmt->fetchAll();
            foreach ($rows as &$r) $r['time_ago'] = timeAgo($r['created_at']);
            echo json_encode(['success' => true, 'data' => $rows]);
            break;

        case 'save_project':
            $id          = (int)($_POST['id'] ?? 0);
            $title       = sanitize($_POST['title'] ?? '');
            $description = sanitize($_POST['description'] ?? '');
            $category    = sanitize($_POST['category'] ?? 'web');
            $tech        = sanitize($_POST['tech_stack'] ?? '');
            $demo        = sanitize($_POST['demo_url'] ?? '');
            $github      = sanitize($_POST['github_url'] ?? '');
            $video       = sanitize($_POST['video_url'] ?? '');
            $featured    = (int)($_POST['is_featured'] ?? 0);
            $visible     = (int)($_POST['is_visible'] ?? 1);
            $sort        = (int)($_POST['sort_order'] ?? 0);

            if (!$title) jsonResponse(false, 'Title is required.');

            // Handle cover image upload
            $coverImage = sanitize($_POST['existing_cover'] ?? '');
            if (!empty($_FILES['cover_image']['name'])) {
                $file = $_FILES['cover_image'];
                if (!in_array($file['type'], ALLOWED_IMAGE_TYPES)) jsonResponse(false, 'Invalid image type.');
                if ($file['size'] > MAX_FILE_SIZE) jsonResponse(false, 'Image too large (max 10MB).');
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = 'project_' . time() . '_' . rand(100,999) . '.' . $ext;
                $dest = __DIR__ . '/../uploads/projects/' . $filename;
                if (move_uploaded_file($file['tmp_name'], $dest)) {
                    $coverImage = 'uploads/projects/' . $filename;
                }
            }

            // Handle file upload
            $filePath = sanitize($_POST['existing_file'] ?? '');
            if (!empty($_FILES['project_file']['name'])) {
                $file = $_FILES['project_file'];
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = 'file_' . time() . '_' . rand(100,999) . '.' . $ext;
                $dest = __DIR__ . '/../uploads/files/' . $filename;
                if (move_uploaded_file($file['tmp_name'], $dest)) {
                    $filePath = 'uploads/files/' . $filename;
                }
            }

            if ($id > 0) {
                $stmt = $db->prepare("UPDATE projects SET title=?,description=?,category=?,tech_stack=?,cover_image=?,demo_url=?,github_url=?,video_url=?,file_path=?,is_featured=?,is_visible=?,sort_order=? WHERE id=?");
                $stmt->execute([$title,$description,$category,$tech,$coverImage,$demo,$github,$video,$filePath,$featured,$visible,$sort,$id]);
                jsonResponse(true, 'Project updated successfully.');
            } else {
                $stmt = $db->prepare("INSERT INTO projects (title,description,category,tech_stack,cover_image,demo_url,github_url,video_url,file_path,is_featured,is_visible,sort_order) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
                $stmt->execute([$title,$description,$category,$tech,$coverImage,$demo,$github,$video,$filePath,$featured,$visible,$sort]);
                jsonResponse(true, 'Project added successfully.', ['id' => $db->lastInsertId()]);
            }
            break;

        case 'delete_project':
            $id = (int)($_POST['id'] ?? 0);
            $db->prepare("DELETE FROM projects WHERE id=?")->execute([$id]);
            jsonResponse(true, 'Project deleted.');
            break;

        case 'toggle_project':
            $id = (int)($_POST['id'] ?? 0);
            $db->prepare("UPDATE projects SET is_visible = 1 - is_visible WHERE id=?")->execute([$id]);
            jsonResponse(true, 'Project visibility toggled.');
            break;

        // ---- SETTINGS ----
        case 'save_settings':
            $allowed = ['site_name','tagline','hero_subtitle','about_text','location','phone','email',
                        'telegram','facebook','instagram','twitter','tiktok','youtube',
                        'years_experience','projects_count','clients_count','certificates_count'];
            $stmt = $db->prepare("UPDATE site_settings SET setting_value=? WHERE setting_key=?");
            foreach ($allowed as $key) {
                if (isset($_POST[$key])) {
                    $stmt->execute([sanitize($_POST[$key]), $key]);
                }
            }
            // Handle CV upload
            if (!empty($_FILES['cv_file']['name'])) {
                $file = $_FILES['cv_file'];
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = 'cv_addisu_' . time() . '.' . $ext;
                $dest = __DIR__ . '/../uploads/files/' . $filename;
                if (move_uploaded_file($file['tmp_name'], $dest)) {
                    $db->prepare("UPDATE site_settings SET setting_value=? WHERE setting_key='cv_file'")->execute(['uploads/files/' . $filename]);
                }
            }
            // Handle profile image upload
            if (!empty($_FILES['profile_image']['name'])) {
                $file = $_FILES['profile_image'];
                if (!in_array($file['type'], ALLOWED_IMAGE_TYPES)) jsonResponse(false, 'Invalid image type.');
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = 'profile_' . time() . '.' . $ext;
                $dest = __DIR__ . '/../uploads/images/' . $filename;
                if (move_uploaded_file($file['tmp_name'], $dest)) {
                    $db->prepare("UPDATE site_settings SET setting_value=? WHERE setting_key='profile_image'")->execute(['uploads/images/' . $filename]);
                }
            }
            jsonResponse(true, 'Settings saved successfully.');
            break;

        // ---- SKILLS ----
        case 'save_skill':
            $id      = (int)($_POST['id'] ?? 0);
            $name    = sanitize($_POST['name'] ?? '');
            $cat     = sanitize($_POST['category'] ?? 'technical');
            $level   = (int)($_POST['level'] ?? 50);
            $icon    = sanitize($_POST['icon'] ?? '');
            $sort    = (int)($_POST['sort_order'] ?? 0);
            $visible = (int)($_POST['is_visible'] ?? 1);
            if (!$name) jsonResponse(false, 'Skill name required.');
            if ($id > 0) {
                $db->prepare("UPDATE skills SET name=?,category=?,level=?,icon=?,sort_order=?,is_visible=? WHERE id=?")->execute([$name,$cat,$level,$icon,$sort,$visible,$id]);
            } else {
                $db->prepare("INSERT INTO skills (name,category,level,icon,sort_order,is_visible) VALUES (?,?,?,?,?,?)")->execute([$name,$cat,$level,$icon,$sort,$visible]);
            }
            jsonResponse(true, 'Skill saved.');
            break;

        case 'delete_skill':
            $id = (int)($_POST['id'] ?? 0);
            $db->prepare("DELETE FROM skills WHERE id=?")->execute([$id]);
            jsonResponse(true, 'Skill deleted.');
            break;

        // ---- NOTIFICATIONS ----
        case 'mark_notif_read':
            $id = (int)($_POST['id'] ?? 0);
            $db->prepare("UPDATE notifications SET is_read=1 WHERE id=?")->execute([$id]);
            jsonResponse(true, 'Marked read.');
            break;

        case 'mark_all_notif_read':
            $db->query("UPDATE notifications SET is_read=1");
            jsonResponse(true, 'All marked read.');
            break;

        // ---- AUTH ----
        case 'logout':
            session_destroy();
            jsonResponse(true, 'Logged out.');
            break;

        default:
            jsonResponse(false, 'Unknown action.');
    }
} catch (Exception $e) {
    jsonResponse(false, 'Server error: ' . $e->getMessage());
}
