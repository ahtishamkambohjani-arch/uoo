<?php
$pageTitle = 'Announcements';
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);
$msg    = '';

// Save
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) { $msg = 'error:Invalid request.'; }
    else {
        $data = [
            'title'        => sanitize($_POST['title'] ?? ''),
            'content'      => sanitizeHtml($_POST['content'] ?? ''),
            'is_published' => (int)($_POST['is_published'] ?? 0),
            'is_pinned'    => (int)($_POST['is_pinned'] ?? 0),
            'scheduled_at' => !empty($_POST['scheduled_at']) ? $_POST['scheduled_at'] : null,
            'expires_at'   => !empty($_POST['expires_at'])   ? $_POST['expires_at']   : null,
            'created_by'   => currentAdmin()['id'],
        ];
        // PDF upload
        if (!empty($_FILES['pdf_file']['tmp_name'])) {
            $up = uploadFile($_FILES['pdf_file'], ALLOWED_DOCS, 'announcements');
            if (is_array($up)) $msg = 'error:'.$up['error'];
            else $data['pdf_file'] = $up;
        }
        // Image upload
        if (!empty($_FILES['image']['tmp_name'])) {
            $up = uploadFile($_FILES['image'], ALLOWED_IMAGES, 'announcements');
            if (is_array($up)) $msg = 'error:'.$up['error'];
            else $data['image'] = $up;
        }
        if (!$msg) {
            if ($id) {
                db()->update('announcements', $data, 'id=?', [$id]);
                logActivity('update','announcements',"Updated: {$data['title']}");
                $msg = 'success:Announcement updated successfully!';
            } else {
                db()->insert('announcements', $data);
                logActivity('create','announcements',"Created: {$data['title']}");
                $msg = 'success:Announcement added successfully!';
            }
            $action = 'list';
        }
    }
}

$row = $id ? db()->fetchOne('SELECT * FROM announcements WHERE id=?', [$id]) : null;
$list = db()->fetchAll('SELECT * FROM announcements ORDER BY is_pinned DESC, created_at DESC');
$csrf = generateCsrf();
require_once 'includes/header.php';
?>

<?php if ($msg): ?>
<div class="admin-toast show alert-auto <?= str_starts_with($msg,'success') ? 'success' : 'error' ?>" style="position:relative;transform:none;opacity:1;margin-bottom:16px">
  <?= htmlspecialchars(substr($msg, strpos($msg,':')+1)) ?>
</div>
<?php endif; ?>

<?php if ($action === 'add' || $action === 'edit'): ?>
<div class="card">
  <div class="card-header">
    <span class="card-title"><?= $id ? 'Edit' : 'Add' ?> Announcement</span>
    <a href="announcements.php" class="btn btn-secondary btn-sm">← Back</a>
  </div>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <div class="form-group">
      <label class="form-label">Title *</label>
      <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($row['title'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label class="form-label">Content</label>
      <textarea name="content" class="form-control" rows="5"><?= htmlspecialchars($row['content'] ?? '') ?></textarea>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Schedule Date (optional)</label>
        <input type="datetime-local" name="scheduled_at" class="form-control" value="<?= $row['scheduled_at'] ?? '' ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Expiry Date (optional)</label>
        <input type="datetime-local" name="expires_at" class="form-control" value="<?= $row['expires_at'] ?? '' ?>">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Attach PDF</label>
        <input type="file" name="pdf_file" class="form-control" accept=".pdf,.doc,.docx">
        <?php if (!empty($row['pdf_file'])): ?><a href="<?= SITE_URL.$row['pdf_file'] ?>" target="_blank" class="btn btn-sm btn-secondary" style="margin-top:6px">View Current PDF</a><?php endif; ?>
      </div>
      <div class="form-group">
        <label class="form-label">Attach Image</label>
        <input type="file" name="image" class="form-control" accept="image/*" data-preview="imgPrev">
        <?php if (!empty($row['image'])): ?><img src="<?= SITE_URL.$row['image'] ?>" class="img-preview" id="imgPrev"><?php else: ?><img id="imgPrev" class="img-preview" style="display:none"><?php endif; ?>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-check"><input type="checkbox" name="is_published" value="1" <?= ($row['is_published'] ?? 1) ? 'checked' : '' ?>> Publish</label>
      </div>
      <div class="form-group">
        <label class="form-check"><input type="checkbox" name="is_pinned" value="1" <?= !empty($row['is_pinned']) ? 'checked' : '' ?>> Pin Announcement</label>
      </div>
    </div>
    <button type="submit" class="btn btn-primary"><?= $id ? 'Update' : 'Add' ?> Announcement</button>
  </form>
</div>
<?php else: ?>
<div class="card">
  <div class="card-header">
    <span class="card-title">All Announcements (<?= count($list) ?>)</span>
    <a href="announcements.php?action=add" class="btn btn-primary btn-sm">+ Add New</a>
  </div>
  <div class="toolbar">
    <div class="search-box">
      <svg viewBox="0 0 24 24" fill="none" width="16" height="16"><circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/><path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
      <input type="text" id="tableSearch" placeholder="Search announcements...">
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>#</th><th>Title</th><th>Pinned</th><th>Status</th><th>Scheduled</th><th>Expires</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($list as $i => $a): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td><strong><?= htmlspecialchars($a['title']) ?></strong><?php if ($a['pdf_file']): ?> <span class="badge badge-info">PDF</span><?php endif; ?></td>
        <td><?= $a['is_pinned'] ? '<span class="badge badge-warning">Pinned</span>' : '-' ?></td>
        <td><?= $a['is_published'] ? '<span class="badge badge-success">Published</span>' : '<span class="badge badge-danger">Draft</span>' ?></td>
        <td><?= $a['scheduled_at'] ? date('d M Y', strtotime($a['scheduled_at'])) : '-' ?></td>
        <td><?= $a['expires_at'] ? date('d M Y', strtotime($a['expires_at'])) : '-' ?></td>
        <td><?= date('d M Y', strtotime($a['created_at'])) ?></td>
        <td>
          <a href="announcements.php?action=edit&id=<?= $a['id'] ?>" class="btn btn-sm btn-secondary">Edit</a>
          <button onclick="toggleStatus(<?= $a['id'] ?>,'announcements',<?= $a['is_published'] ?>)" class="btn btn-sm <?= $a['is_published'] ? 'btn-warning' : 'btn-success' ?>"><?= $a['is_published'] ? 'Unpublish' : 'Publish' ?></button>
          <button onclick="deleteRecord(<?= $a['id'] ?>,'announcements')" class="btn btn-sm btn-danger">Delete</button>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($list)): ?><tr><td colspan="8" style="text-align:center;color:var(--text-muted);padding:30px">No announcements yet.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
