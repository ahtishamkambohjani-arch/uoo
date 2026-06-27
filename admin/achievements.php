<?php
$pageTitle = 'Achievements';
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
            'description'  => sanitizeHtml($_POST['description'] ?? ''),
            'date'         => $_POST['date'] ?? null,
            'is_published' => (int)($_POST['is_published'] ?? 0),
        ];
        if (!empty($_FILES['image']['tmp_name'])) {
            $up = uploadFile($_FILES['image'], ALLOWED_IMAGES, 'achievements');
            if (is_array($up)) $msg = 'error:'.$up['error']; else $data['image'] = $up;
        }
        if (!$msg) {
            if ($id) { db()->update('achievements', $data, 'id=?', [$id]); logActivity('update','achievements',"Updated: {$data['title']}"); $msg = 'success:Achievement updated!'; }
            else     { db()->insert('achievements', $data); logActivity('create','achievements',"Created: {$data['title']}"); $msg = 'success:Achievement added!'; }
            $action = 'list';
        }
    }
}

$row  = $id ? db()->fetchOne('SELECT * FROM achievements WHERE id=?', [$id]) : null;
$list = db()->fetchAll('SELECT * FROM achievements ORDER BY date DESC, created_at DESC');
$csrf = generateCsrf();
require_once 'includes/header.php';
?>
<?php if ($msg): ?>
<div class="admin-toast show alert-auto <?= str_starts_with($msg,'success')?'success':'error' ?>" style="position:relative;transform:none;opacity:1;margin-bottom:16px"><?= htmlspecialchars(substr($msg,strpos($msg,':')+1)) ?></div>
<?php endif; ?>

<?php if ($action==='add'||$action==='edit'): ?>
<div class="card">
  <div class="card-header"><span class="card-title"><?= $id?'Edit':'Add' ?> Achievement</span><a href="achievements.php" class="btn btn-secondary btn-sm">← Back</a></div>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <div class="form-group"><label class="form-label">Title *</label><input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($row['title']??'') ?>"></div>
    <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="5"><?= htmlspecialchars($row['description']??'') ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Date</label><input type="date" name="date" class="form-control" value="<?= $row['date']??'' ?>"></div>
      <div class="form-group"><label class="form-label">Image</label><input type="file" name="image" class="form-control" accept="image/*" data-preview="achPrev"><?php if (!empty($row['image'])): ?><img src="<?= SITE_URL.$row['image'] ?>" class="img-preview" id="achPrev" style="margin-top:6px"><?php else: ?><img id="achPrev" class="img-preview" style="display:none;margin-top:6px"><?php endif; ?></div>
    </div>
    <label class="form-check"><input type="checkbox" name="is_published" value="1" <?= ($row['is_published']??1)?'checked':'' ?>> Publish</label>
    <br><br><button type="submit" class="btn btn-primary"><?= $id?'Update':'Add' ?> Achievement</button>
  </form>
</div>
<?php else: ?>
<div class="card">
  <div class="card-header"><span class="card-title">Achievements (<?= count($list) ?>)</span><a href="achievements.php?action=add" class="btn btn-primary btn-sm">+ Add Achievement</a></div>
  <div class="toolbar"><div class="search-box"><svg viewBox="0 0 24 24" fill="none" width="16" height="16"><circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/><path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg><input type="text" id="tableSearch" placeholder="Search achievements..."></div></div>
  <div class="table-wrap"><table>
    <thead><tr><th>#</th><th>Image</th><th>Title</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($list as $i=>$a): ?>
    <tr>
      <td><?= $i+1 ?></td>
      <td><?php if ($a['image']): ?><img src="<?= SITE_URL.$a['image'] ?>" class="img-preview"><?php else: ?>-<?php endif; ?></td>
      <td><strong><?= htmlspecialchars($a['title']) ?></strong></td>
      <td><?= $a['date'] ? date('d M Y',strtotime($a['date'])) : '-' ?></td>
      <td><?= $a['is_published']?'<span class="badge badge-success">Published</span>':'<span class="badge badge-danger">Draft</span>' ?></td>
      <td>
        <a href="achievements.php?action=edit&id=<?= $a['id'] ?>" class="btn btn-sm btn-secondary">Edit</a>
        <button onclick="toggleStatus(<?= $a['id'] ?>,'achievements',<?= $a['is_published'] ?>)" class="btn btn-sm <?= $a['is_published']?'btn-warning':'btn-success' ?>"><?= $a['is_published']?'Unpublish':'Publish' ?></button>
        <button onclick="deleteRecord(<?= $a['id'] ?>,'achievements')" class="btn btn-sm btn-danger">Delete</button>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($list)): ?><tr><td colspan="6" style="text-align:center;color:var(--text-muted);padding:30px">No achievements yet.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
