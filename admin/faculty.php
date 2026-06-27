<?php
$pageTitle = 'Faculty Members';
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
            'name'          => sanitize($_POST['name'] ?? ''),
            'designation'   => sanitize($_POST['designation'] ?? ''),
            'department_id' => (int)($_POST['department_id'] ?? 0) ?: null,
            'qualification' => sanitize($_POST['qualification'] ?? ''),
            'experience'    => sanitize($_POST['experience'] ?? ''),
            'email'         => sanitize($_POST['email'] ?? ''),
            'phone'         => sanitize($_POST['phone'] ?? ''),
            'office'        => sanitize($_POST['office'] ?? ''),
            'facebook'      => sanitize($_POST['facebook'] ?? ''),
            'linkedin'      => sanitize($_POST['linkedin'] ?? ''),
            'display_order' => (int)($_POST['display_order'] ?? 0),
            'is_active'     => (int)($_POST['is_active'] ?? 0),
        ];
        if (!empty($_FILES['photo']['tmp_name'])) {
            $up = uploadFile($_FILES['photo'], ALLOWED_IMAGES, 'faculty');
            if (is_array($up)) $msg = 'error:'.$up['error']; else $data['photo'] = $up;
        }
        if (!$msg) {
            if ($id) { db()->update('faculty_members', $data, 'id=?', [$id]); logActivity('update','faculty',"Updated: {$data['name']}"); $msg = 'success:Faculty updated!'; }
            else     { db()->insert('faculty_members', $data); logActivity('create','faculty',"Created: {$data['name']}"); $msg = 'success:Faculty added!'; }
            $action = 'list';
        }
    }
}

$row   = $id ? db()->fetchOne('SELECT * FROM faculty_members WHERE id=?', [$id]) : null;
$list  = db()->fetchAll('SELECT f.*,d.name dept_name FROM faculty_members f LEFT JOIN departments d ON f.department_id=d.id ORDER BY f.display_order ASC, f.name ASC');
$depts = db()->fetchAll('SELECT id,name FROM departments WHERE is_active=1 ORDER BY name ASC');
$csrf  = generateCsrf();
require_once 'includes/header.php';
?>
<?php if ($msg): ?>
<div class="admin-toast show alert-auto <?= str_starts_with($msg,'success')?'success':'error' ?>" style="position:relative;transform:none;opacity:1;margin-bottom:16px"><?= htmlspecialchars(substr($msg,strpos($msg,':')+1)) ?></div>
<?php endif; ?>

<?php if ($action==='add'||$action==='edit'): ?>
<div class="card">
  <div class="card-header"><span class="card-title"><?= $id?'Edit':'Add' ?> Faculty Member</span><a href="faculty.php" class="btn btn-secondary btn-sm">← Back</a></div>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <div class="form-row">
      <div class="form-group"><label class="form-label">Full Name *</label><input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($row['name']??'') ?>"></div>
      <div class="form-group"><label class="form-label">Designation</label><input type="text" name="designation" class="form-control" value="<?= htmlspecialchars($row['designation']??'') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Department</label>
        <select name="department_id" class="form-control filter-select" style="width:100%">
          <option value="">-- Select Department --</option>
          <?php foreach ($depts as $d): ?>
          <option value="<?= $d['id'] ?>" <?= ($row['department_id']??'')==$d['id']?'selected':'' ?>><?= htmlspecialchars($d['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Qualification</label><input type="text" name="qualification" class="form-control" value="<?= htmlspecialchars($row['qualification']??'') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Experience</label><input type="text" name="experience" class="form-control" placeholder="e.g. 10 years" value="<?= htmlspecialchars($row['experience']??'') ?>"></div>
      <div class="form-group"><label class="form-label">Office</label><input type="text" name="office" class="form-control" value="<?= htmlspecialchars($row['office']??'') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($row['email']??'') ?>"></div>
      <div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($row['phone']??'') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Facebook URL</label><input type="url" name="facebook" class="form-control" value="<?= htmlspecialchars($row['facebook']??'') ?>"></div>
      <div class="form-group"><label class="form-label">LinkedIn URL</label><input type="url" name="linkedin" class="form-control" value="<?= htmlspecialchars($row['linkedin']??'') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Photo</label><input type="file" name="photo" class="form-control" accept="image/*" data-preview="photoPrev"><?php if (!empty($row['photo'])): ?><img src="<?= SITE_URL.$row['photo'] ?>" class="img-preview" id="photoPrev" style="margin-top:6px"><?php else: ?><img id="photoPrev" class="img-preview" style="display:none;margin-top:6px"><?php endif; ?></div>
      <div class="form-group"><label class="form-label">Display Order</label><input type="number" name="display_order" class="form-control" value="<?= $row['display_order']??0 ?>"></div>
    </div>
    <label class="form-check"><input type="checkbox" name="is_active" value="1" <?= ($row['is_active']??1)?'checked':'' ?>> Active</label>
    <br><br><button type="submit" class="btn btn-primary"><?= $id?'Update':'Add' ?> Faculty</button>
  </form>
</div>
<?php else: ?>
<div class="card">
  <div class="card-header"><span class="card-title">Faculty Members (<?= count($list) ?>)</span><a href="faculty.php?action=add" class="btn btn-primary btn-sm">+ Add Faculty</a></div>
  <div class="toolbar"><div class="search-box"><svg viewBox="0 0 24 24" fill="none" width="16" height="16"><circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/><path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg><input type="text" id="tableSearch" placeholder="Search faculty..."></div></div>
  <div class="table-wrap"><table>
    <thead><tr><th>#</th><th>Photo</th><th>Name</th><th>Designation</th><th>Department</th><th>Email</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($list as $i=>$f): ?>
    <tr>
      <td><?= $i+1 ?></td>
      <td><?php if ($f['photo']): ?><img src="<?= SITE_URL.$f['photo'] ?>" class="img-preview"><?php else: ?>-<?php endif; ?></td>
      <td><strong><?= htmlspecialchars($f['name']) ?></strong></td>
      <td><?= htmlspecialchars($f['designation']??'-') ?></td>
      <td><?= htmlspecialchars($f['dept_name']??'-') ?></td>
      <td><?= htmlspecialchars($f['email']??'-') ?></td>
      <td><?= $f['is_active']?'<span class="badge badge-success">Active</span>':'<span class="badge badge-danger">Inactive</span>' ?></td>
      <td>
        <a href="faculty.php?action=edit&id=<?= $f['id'] ?>" class="btn btn-sm btn-secondary">Edit</a>
        <button onclick="deleteRecord(<?= $f['id'] ?>,'faculty')" class="btn btn-sm btn-danger">Delete</button>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($list)): ?><tr><td colspan="8" style="text-align:center;color:var(--text-muted);padding:30px">No faculty members yet.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
