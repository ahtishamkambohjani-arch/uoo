<?php
$pageTitle = 'Notices';
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);
$msg    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) { $msg = 'error:Invalid request.'; }
    else {
        $data = [
            'title'        => sanitize($_POST['title'] ?? ''),
            'content'      => sanitizeHtml($_POST['content'] ?? ''),
            'is_published' => (int)($_POST['is_published'] ?? 0),
            'is_pinned'    => (int)($_POST['is_pinned'] ?? 0),
            'expires_at'   => !empty($_POST['expires_at']) ? $_POST['expires_at'] : null,
        ];
        if (!empty($_FILES['attachment']['tmp_name'])) {
            $up = uploadFile($_FILES['attachment'], array_merge(ALLOWED_IMAGES, ALLOWED_DOCS), 'notices');
            if (is_array($up)) $msg = 'error:'.$up['error']; else $data['attachment'] = $up;
        }
        if (!$msg) {
            if ($id) { db()->update('notices', $data, 'id=?', [$id]); logActivity('update','notices',"Updated: {$data['title']}"); $msg = 'success:Notice updated!'; }
            else     { db()->insert('notices', $data); logActivity('create','notices',"Created: {$data['title']}"); $msg = 'success:Notice added!'; }
            $action = 'list';
        }
    }
}

$row  = $id ? db()->fetchOne('SELECT * FROM notices WHERE id=?', [$id]) : null;
$list = db()->fetchAll('SELECT * FROM notices ORDER BY is_pinned DESC, created_at DESC');
$csrf = generateCsrf();
require_once 'includes/header.php';
?>
<?php if ($msg): ?>
<div class="admin-toast show alert-auto <?= str_starts_with($msg,'success')?'success':'error' ?>" style="position:relative;transform:none;opacity:1;margin-bottom:16px"><?= htmlspecialchars(substr($msg,strpos($msg,':')+1)) ?></div>
<?php endif; ?>

<?php if ($action==='add'||$action==='edit'): ?>
<div class="card">
  <div class="card-header"><span class="card-title"><?= $id?'Edit':'Add' ?> Notice</span><a href="notices.php" class="btn btn-secondary btn-sm">← Back</a></div>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <div class="form-group"><label class="form-label">Notice Title *</label><input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($row['title']??'') ?>"></div>
    <div class="form-group"><label class="form-label">Content</label><textarea name="content" class="form-control" rows="5"><?= htmlspecialchars($row['content']??'') ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Expiry Date (auto-expire)</label><input type="datetime-local" name="expires_at" class="form-control" value="<?= $row['expires_at']??'' ?>"></div>
      <div class="form-group"><label class="form-label">Attachment (PDF/Image)</label><input type="file" name="attachment" class="form-control"><?php if (!empty($row['attachment'])): ?><a href="<?= SITE_URL.$row['attachment'] ?>" target="_blank" class="btn btn-sm btn-secondary" style="margin-top:6px">View Attachment</a><?php endif; ?></div>
    </div>
    <div class="form-row">
      <label class="form-check"><input type="checkbox" name="is_published" value="1" <?= ($row['is_published']??1)?'checked':'' ?>> Publish</label>
      <label class="form-check"><input type="checkbox" name="is_pinned" value="1" <?= !empty($row['is_pinned'])?'checked':'' ?>> Pin Notice</label>
    </div>
    <br><button type="submit" class="btn btn-primary"><?= $id?'Update':'Add' ?> Notice</button>
  </form>
</div>
<?php else: ?>
<div class="card">
  <div class="card-header"><span class="card-title">Notice Board (<?= count($list) ?>)</span><a href="notices.php?action=add" class="btn btn-primary btn-sm">+ Add Notice</a></div>
  <div class="toolbar"><div class="search-box"><svg viewBox="0 0 24 24" fill="none" width="16" height="16"><circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/><path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg><input type="text" id="tableSearch" placeholder="Search notices..."></div></div>
  <div class="table-wrap"><table>
    <thead><tr><th>#</th><th>Title</th><th>Pinned</th><th>Attachment</th><th>Expires</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($list as $i=>$n): ?>
    <tr>
      <td><?= $i+1 ?></td>
      <td><strong><?= htmlspecialchars($n['title']) ?></strong></td>
      <td><?= $n['is_pinned']?'<span class="badge badge-warning">Pinned</span>':'-' ?></td>
      <td><?php if ($n['attachment']): ?><a href="<?= SITE_URL.$n['attachment'] ?>" target="_blank" class="btn btn-sm btn-secondary">View</a><?php else: ?>-<?php endif; ?></td>
      <td><?= $n['expires_at'] ? date('d M Y',strtotime($n['expires_at'])) : 'Never' ?></td>
      <td><?= $n['is_published']?'<span class="badge badge-success">Published</span>':'<span class="badge badge-danger">Draft</span>' ?></td>
      <td><?= date('d M Y',strtotime($n['created_at'])) ?></td>
      <td>
        <a href="notices.php?action=edit&id=<?= $n['id'] ?>" class="btn btn-sm btn-secondary">Edit</a>
        <button onclick="toggleStatus(<?= $n['id'] ?>,'notices',<?= $n['is_published'] ?>)" class="btn btn-sm <?= $n['is_published']?'btn-warning':'btn-success' ?>"><?= $n['is_published']?'Unpublish':'Publish' ?></button>
        <button onclick="deleteRecord(<?= $n['id'] ?>,'notices')" class="btn btn-sm btn-danger">Delete</button>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($list)): ?><tr><td colspan="8" style="text-align:center;color:var(--text-muted);padding:30px">No notices yet.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
