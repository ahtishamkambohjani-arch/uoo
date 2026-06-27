<?php
$pageTitle = 'Departments';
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
        $name = sanitize($_POST['name'] ?? '');
        $data = [
            'name'         => $name,
            'faculty'      => sanitize($_POST['faculty'] ?? ''),
            'description'  => sanitizeHtml($_POST['description'] ?? ''),
            'head_of_dept' => sanitize($_POST['head_of_dept'] ?? ''),
            'courses'      => sanitize($_POST['courses'] ?? ''),
            'programs'     => sanitize($_POST['programs'] ?? ''),
            'slug'         => slugify($_POST['slug'] ?? $name),
            'display_order'=> (int)($_POST['display_order'] ?? 0),
            'is_active'    => (int)($_POST['is_active'] ?? 0),
        ];
        if (!empty($_FILES['logo']['tmp_name'])) {
            $up = uploadFile($_FILES['logo'], ALLOWED_IMAGES, 'departments');
            if (is_array($up)) $msg = 'error:'.$up['error']; else $data['logo'] = $up;
        }
        if (!$msg) {
            if ($id) { db()->update('departments', $data, 'id=?', [$id]); logActivity('update','departments',"Updated: $name"); $msg = 'success:Department updated!'; }
            else     { db()->insert('departments', $data); logActivity('create','departments',"Created: $name"); $msg = 'success:Department added!'; }
            $action = 'list';
        }
    }
}

$row  = $id ? db()->fetchOne('SELECT * FROM departments WHERE id=?', [$id]) : null;
$list = db()->fetchAll('SELECT * FROM departments ORDER BY display_order ASC, name ASC');
$csrf = generateCsrf();
require_once 'includes/header.php';
?>
<?php if ($msg): ?>
<div class="admin-toast show alert-auto <?= str_starts_with($msg,'success')?'success':'error' ?>" style="position:relative;transform:none;opacity:1;margin-bottom:16px"><?= htmlspecialchars(substr($msg,strpos($msg,':')+1)) ?></div>
<?php endif; ?>

<?php if ($action==='add'||$action==='edit'): ?>
<div class="card">
  <div class="card-header"><span class="card-title"><?= $id?'Edit':'Add' ?> Department</span><a href="departments.php" class="btn btn-secondary btn-sm">← Back</a></div>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <div class="form-row">
      <div class="form-group"><label class="form-label">Department Name *</label><input type="text" name="name" id="titleInput" class="form-control" required value="<?= htmlspecialchars($row['name']??'') ?>"></div>
      <div class="form-group"><label class="form-label">Faculty</label><input type="text" name="faculty" class="form-control" placeholder="e.g. Faculty of Computing" value="<?= htmlspecialchars($row['faculty']??'') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Slug</label><input type="text" name="slug" id="slugInput" class="form-control" value="<?= htmlspecialchars($row['slug']??'') ?>"></div>
      <div class="form-group"><label class="form-label">Head of Department</label><input type="text" name="head_of_dept" class="form-control" value="<?= htmlspecialchars($row['head_of_dept']??'') ?>"></div>
    </div>
    <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="5"><?= htmlspecialchars($row['description']??'') ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Courses (comma separated)</label><textarea name="courses" class="form-control" rows="3"><?= htmlspecialchars($row['courses']??'') ?></textarea></div>
      <div class="form-group"><label class="form-label">Programs (comma separated)</label><textarea name="programs" class="form-control" rows="3"><?= htmlspecialchars($row['programs']??'') ?></textarea></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Logo</label><input type="file" name="logo" class="form-control" accept="image/*" data-preview="logoPrev"><?php if (!empty($row['logo'])): ?><img src="<?= SITE_URL.$row['logo'] ?>" class="img-preview" id="logoPrev" style="margin-top:6px"><?php else: ?><img id="logoPrev" class="img-preview" style="display:none;margin-top:6px"><?php endif; ?></div>
      <div class="form-group"><label class="form-label">Display Order</label><input type="number" name="display_order" class="form-control" value="<?= $row['display_order']??0 ?>"></div>
    </div>
    <label class="form-check"><input type="checkbox" name="is_active" value="1" <?= ($row['is_active']??1)?'checked':'' ?>> Active</label>
    <br><br><button type="submit" class="btn btn-primary"><?= $id?'Update':'Add' ?> Department</button>
  </form>
</div>
<?php else: ?>
<div class="card">
  <div class="card-header"><span class="card-title">All Departments (<?= count($list) ?>)</span><a href="departments.php?action=add" class="btn btn-primary btn-sm">+ Add Department</a></div>
  <div class="toolbar"><div class="search-box"><svg viewBox="0 0 24 24" fill="none" width="16" height="16"><circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/><path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg><input type="text" id="tableSearch" placeholder="Search departments..."></div></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Order</th><th>Logo</th><th>Name</th><th>Faculty</th><th>HOD</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($list as $d): ?>
    <tr>
      <td><input type="number" value="<?= $d['display_order'] ?>" style="width:60px" class="form-control" onchange="updateOrder(<?= $d['id'] ?>,'departments',this.value)"></td>
      <td><?php if ($d['logo']): ?><img src="<?= SITE_URL.$d['logo'] ?>" class="img-preview"><?php else: ?>-<?php endif; ?></td>
      <td><strong><?= htmlspecialchars($d['name']) ?></strong></td>
      <td><?= htmlspecialchars($d['faculty']??'-') ?></td>
      <td><?= htmlspecialchars($d['head_of_dept']??'-') ?></td>
      <td><?= $d['is_active']?'<span class="badge badge-success">Active</span>':'<span class="badge badge-danger">Inactive</span>' ?></td>
      <td>
        <a href="departments.php?action=edit&id=<?= $d['id'] ?>" class="btn btn-sm btn-secondary">Edit</a>
        <button onclick="deleteRecord(<?= $d['id'] ?>,'departments')" class="btn btn-sm btn-danger">Delete</button>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($list)): ?><tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:30px">No departments yet.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
