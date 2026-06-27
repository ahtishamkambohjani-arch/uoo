<?php
$pageTitle = 'Research';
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
            'title'         => sanitize($_POST['title'] ?? ''),
            'category'      => sanitize($_POST['category'] ?? ''),
            'description'   => sanitizeHtml($_POST['description'] ?? ''),
            'authors'       => sanitize($_POST['authors'] ?? ''),
            'external_link' => sanitize($_POST['external_link'] ?? ''),
            'research_date' => $_POST['research_date'] ?? null,
            'is_published'  => (int)($_POST['is_published'] ?? 0),
        ];
        if (!empty($_FILES['image']['tmp_name'])) {
            $up = uploadFile($_FILES['image'], ALLOWED_IMAGES, 'research');
            if (is_array($up)) $msg = 'error:'.$up['error']; else $data['image'] = $up;
        }
        if (!empty($_FILES['pdf_file']['tmp_name'])) {
            $up = uploadFile($_FILES['pdf_file'], ALLOWED_DOCS, 'research');
            if (is_array($up)) $msg = 'error:'.$up['error']; else $data['pdf_file'] = $up;
        }
        if (!$msg) {
            if ($id) { db()->update('research', $data, 'id=?', [$id]); logActivity('update','research',"Updated: {$data['title']}"); $msg = 'success:Research updated!'; }
            else     { db()->insert('research', $data); logActivity('create','research',"Created: {$data['title']}"); $msg = 'success:Research added!'; }
            $action = 'list';
        }
    }
}

$row  = $id ? db()->fetchOne('SELECT * FROM research WHERE id=?', [$id]) : null;
$list = db()->fetchAll('SELECT * FROM research ORDER BY created_at DESC');
$csrf = generateCsrf();
require_once 'includes/header.php';
?>
<?php if ($msg): ?>
<div class="admin-toast show alert-auto <?= str_starts_with($msg,'success')?'success':'error' ?>" style="position:relative;transform:none;opacity:1;margin-bottom:16px"><?= htmlspecialchars(substr($msg,strpos($msg,':')+1)) ?></div>
<?php endif; ?>

<?php if ($action==='add'||$action==='edit'): ?>
<div class="card">
  <div class="card-header"><span class="card-title"><?= $id?'Edit':'Add' ?> Research</span><a href="research.php" class="btn btn-secondary btn-sm">← Back</a></div>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <div class="form-group"><label class="form-label">Research Title *</label><input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($row['title']??'') ?>"></div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Category</label><input type="text" name="category" class="form-control" value="<?= htmlspecialchars($row['category']??'') ?>"></div>
      <div class="form-group"><label class="form-label">Authors</label><input type="text" name="authors" class="form-control" value="<?= htmlspecialchars($row['authors']??'') ?>"></div>
    </div>
    <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="6"><?= htmlspecialchars($row['description']??'') ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Research Date</label><input type="date" name="research_date" class="form-control" value="<?= $row['research_date']??'' ?>"></div>
      <div class="form-group"><label class="form-label">External Link</label><input type="url" name="external_link" class="form-control" value="<?= htmlspecialchars($row['external_link']??'') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Research Image</label><input type="file" name="image" class="form-control" accept="image/*" data-preview="resPrev"><?php if (!empty($row['image'])): ?><img src="<?= SITE_URL.$row['image'] ?>" class="img-preview" id="resPrev" style="margin-top:6px"><?php else: ?><img id="resPrev" class="img-preview" style="display:none;margin-top:6px"><?php endif; ?></div>
      <div class="form-group"><label class="form-label">Research PDF</label><input type="file" name="pdf_file" class="form-control" accept=".pdf"><?php if (!empty($row['pdf_file'])): ?><a href="<?= SITE_URL.$row['pdf_file'] ?>" target="_blank" class="btn btn-sm btn-secondary" style="margin-top:6px">View PDF</a><?php endif; ?></div>
    </div>
    <label class="form-check"><input type="checkbox" name="is_published" value="1" <?= ($row['is_published']??1)?'checked':'' ?>> Publish</label>
    <br><br><button type="submit" class="btn btn-primary"><?= $id?'Update':'Add' ?> Research</button>
  </form>
</div>
<?php else: ?>
<div class="card">
  <div class="card-header"><span class="card-title">All Research (<?= count($list) ?>)</span><a href="research.php?action=add" class="btn btn-primary btn-sm">+ Add Research</a></div>
  <div class="toolbar"><div class="search-box"><svg viewBox="0 0 24 24" fill="none" width="16" height="16"><circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/><path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg><input type="text" id="tableSearch" placeholder="Search research..."></div></div>
  <div class="table-wrap"><table>
    <thead><tr><th>#</th><th>Image</th><th>Title</th><th>Category</th><th>Authors</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($list as $i=>$r): ?>
    <tr>
      <td><?= $i+1 ?></td>
      <td><?php if ($r['image']): ?><img src="<?= SITE_URL.$r['image'] ?>" class="img-preview"><?php else: ?>-<?php endif; ?></td>
      <td><strong><?= htmlspecialchars($r['title']) ?></strong><?php if ($r['pdf_file']): ?> <span class="badge badge-info">PDF</span><?php endif; ?></td>
      <td><?= htmlspecialchars($r['category']??'-') ?></td>
      <td><?= htmlspecialchars($r['authors']??'-') ?></td>
      <td><?= $r['research_date'] ? date('d M Y',strtotime($r['research_date'])) : '-' ?></td>
      <td><?= $r['is_published']?'<span class="badge badge-success">Published</span>':'<span class="badge badge-danger">Hidden</span>' ?></td>
      <td>
        <a href="research.php?action=edit&id=<?= $r['id'] ?>" class="btn btn-sm btn-secondary">Edit</a>
        <button onclick="toggleStatus(<?= $r['id'] ?>,'research',<?= $r['is_published'] ?>)" class="btn btn-sm <?= $r['is_published']?'btn-warning':'btn-success' ?>"><?= $r['is_published']?'Hide':'Publish' ?></button>
        <button onclick="deleteRecord(<?= $r['id'] ?>,'research')" class="btn btn-sm btn-danger">Delete</button>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($list)): ?><tr><td colspan="8" style="text-align:center;color:var(--text-muted);padding:30px">No research yet.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
