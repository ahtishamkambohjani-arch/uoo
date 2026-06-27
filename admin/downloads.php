<?php
$pageTitle = 'Downloads';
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
            'title'     => sanitize($_POST['title'] ?? ''),
            'category'  => $_POST['category'] ?? 'other',
            'is_active' => (int)($_POST['is_active'] ?? 0),
        ];
        if (!empty($_FILES['file_path']['tmp_name'])) {
            $up = uploadFile($_FILES['file_path'], array_merge(ALLOWED_IMAGES, ALLOWED_DOCS), 'downloads');
            if (is_array($up)) $msg = 'error:'.$up['error']; else $data['file_path'] = $up;
        }
        if (!$msg) {
            if ($id) { db()->update('downloads', $data, 'id=?', [$id]); logActivity('update','downloads',"Updated: {$data['title']}"); $msg = 'success:Download updated!'; }
            else     { db()->insert('downloads', $data); logActivity('create','downloads',"Created: {$data['title']}"); $msg = 'success:Download added!'; }
            $action = 'list';
        }
    }
}

$row  = $id ? db()->fetchOne('SELECT * FROM downloads WHERE id=?', [$id]) : null;
$list = db()->fetchAll('SELECT * FROM downloads ORDER BY category ASC, created_at DESC');
$csrf = generateCsrf();
$cats = ['prospectus'=>'Prospectus','form'=>'Forms','timetable'=>'Timetable','admission_form'=>'Admission Forms','rules'=>'Rules','regulations'=>'Regulations','other'=>'Other'];
require_once 'includes/header.php';
?>
<?php if ($msg): ?>
<div class="admin-toast show alert-auto <?= str_starts_with($msg,'success')?'success':'error' ?>" style="position:relative;transform:none;opacity:1;margin-bottom:16px"><?= htmlspecialchars(substr($msg,strpos($msg,':')+1)) ?></div>
<?php endif; ?>

<?php if ($action==='add'||$action==='edit'): ?>
<div class="card">
  <div class="card-header"><span class="card-title"><?= $id?'Edit':'Add' ?> Download</span><a href="downloads.php" class="btn btn-secondary btn-sm">← Back</a></div>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <div class="form-group"><label class="form-label">Title *</label><input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($row['title']??'') ?>"></div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Category</label>
        <select name="category" class="form-control filter-select" style="width:100%">
          <?php foreach ($cats as $k=>$v): ?><option value="<?= $k ?>" <?= ($row['category']??'other')===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label class="form-label">File (PDF/Doc/Image)</label>
        <input type="file" name="file_path" class="form-control">
        <?php if (!empty($row['file_path'])): ?><a href="<?= SITE_URL.$row['file_path'] ?>" target="_blank" class="btn btn-sm btn-secondary" style="margin-top:6px">View Current File</a><?php endif; ?>
      </div>
    </div>
    <label class="form-check"><input type="checkbox" name="is_active" value="1" <?= ($row['is_active']??1)?'checked':'' ?>> Active</label>
    <br><br><button type="submit" class="btn btn-primary"><?= $id?'Update':'Add' ?> Download</button>
  </form>
</div>
<?php else: ?>
<div class="card">
  <div class="card-header"><span class="card-title">Downloads (<?= count($list) ?>)</span><a href="downloads.php?action=add" class="btn btn-primary btn-sm">+ Add Download</a></div>
  <div class="toolbar"><div class="search-box"><svg viewBox="0 0 24 24" fill="none" width="16" height="16"><circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/><path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg><input type="text" id="tableSearch" placeholder="Search downloads..."></div></div>
  <div class="table-wrap"><table>
    <thead><tr><th>#</th><th>Title</th><th>Category</th><th>File</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($list as $i=>$d): ?>
    <tr>
      <td><?= $i+1 ?></td>
      <td><strong><?= htmlspecialchars($d['title']) ?></strong></td>
      <td><span class="badge badge-info"><?= $cats[$d['category']]??$d['category'] ?></span></td>
      <td><?php if ($d['file_path']): ?><a href="<?= SITE_URL.$d['file_path'] ?>" target="_blank" class="btn btn-sm btn-secondary">Download</a><?php else: ?>-<?php endif; ?></td>
      <td><?= $d['is_active']?'<span class="badge badge-success">Active</span>':'<span class="badge badge-danger">Inactive</span>' ?></td>
      <td><?= date('d M Y',strtotime($d['created_at'])) ?></td>
      <td>
        <a href="downloads.php?action=edit&id=<?= $d['id'] ?>" class="btn btn-sm btn-secondary">Edit</a>
        <button onclick="deleteRecord(<?= $d['id'] ?>,'downloads')" class="btn btn-sm btn-danger">Delete</button>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($list)): ?><tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:30px">No downloads yet.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
