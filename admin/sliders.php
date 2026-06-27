<?php
$pageTitle = 'Sliders';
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
            'subtitle'      => sanitize($_POST['subtitle'] ?? ''),
            'button_text'   => sanitize($_POST['button_text'] ?? ''),
            'button_link'   => sanitize($_POST['button_link'] ?? ''),
            'button2_text'  => sanitize($_POST['button2_text'] ?? ''),
            'button2_link'  => sanitize($_POST['button2_link'] ?? ''),
            'display_order' => (int)($_POST['display_order'] ?? 0),
            'is_active'     => (int)($_POST['is_active'] ?? 0),
        ];
        if (!empty($_FILES['image']['tmp_name'])) {
            $up = uploadFile($_FILES['image'], ALLOWED_IMAGES, 'sliders');
            if (is_array($up)) $msg = 'error:'.$up['error'];
            else $data['image'] = $up;
        } elseif ($id) {
            // keep existing
        }
        if (!$msg) {
            if ($id) { db()->update('sliders', $data, 'id=?', [$id]); logActivity('update','sliders',"Updated slider: {$data['title']}"); $msg = 'success:Slider updated!'; }
            else     { db()->insert('sliders', $data); logActivity('create','sliders',"Created slider: {$data['title']}"); $msg = 'success:Slider added!'; }
            $action = 'list';
        }
    }
}

$row  = $id ? db()->fetchOne('SELECT * FROM sliders WHERE id=?', [$id]) : null;
$list = db()->fetchAll('SELECT * FROM sliders ORDER BY display_order ASC');
$csrf = generateCsrf();
require_once 'includes/header.php';
?>
<?php if ($msg): ?>
<div class="admin-toast show alert-auto <?= str_starts_with($msg,'success')?'success':'error' ?>" style="position:relative;transform:none;opacity:1;margin-bottom:16px"><?= htmlspecialchars(substr($msg,strpos($msg,':')+1)) ?></div>
<?php endif; ?>

<?php if ($action==='add'||$action==='edit'): ?>
<div class="card">
  <div class="card-header"><span class="card-title"><?= $id?'Edit':'Add' ?> Slider</span><a href="sliders.php" class="btn btn-secondary btn-sm">← Back</a></div>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <div class="form-group"><label class="form-label">Hero Title</label><input type="text" name="title" class="form-control" value="<?= htmlspecialchars($row['title']??'') ?>"></div>
    <div class="form-group"><label class="form-label">Hero Subtitle</label><textarea name="subtitle" class="form-control" rows="3"><?= htmlspecialchars($row['subtitle']??'') ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Button 1 Text</label><input type="text" name="button_text" class="form-control" value="<?= htmlspecialchars($row['button_text']??'') ?>"></div>
      <div class="form-group"><label class="form-label">Button 1 Link</label><input type="text" name="button_link" class="form-control" value="<?= htmlspecialchars($row['button_link']??'') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Button 2 Text</label><input type="text" name="button2_text" class="form-control" value="<?= htmlspecialchars($row['button2_text']??'') ?>"></div>
      <div class="form-group"><label class="form-label">Button 2 Link</label><input type="text" name="button2_link" class="form-control" value="<?= htmlspecialchars($row['button2_link']??'') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Display Order</label><input type="number" name="display_order" class="form-control" value="<?= $row['display_order']??0 ?>"></div>
      <div class="form-group"><label class="form-label">Background Image</label>
        <input type="file" name="image" class="form-control" accept="image/*" data-preview="slidePrev">
        <?php if (!empty($row['image'])): ?><img src="<?= SITE_URL.$row['image'] ?>" class="img-preview-lg" id="slidePrev" style="margin-top:8px"><?php else: ?><img id="slidePrev" class="img-preview-lg" style="display:none;margin-top:8px"><?php endif; ?>
      </div>
    </div>
    <label class="form-check"><input type="checkbox" name="is_active" value="1" <?= ($row['is_active']??1)?'checked':'' ?>> Enable Slider</label>
    <br><br><button type="submit" class="btn btn-primary"><?= $id?'Update':'Add' ?> Slider</button>
  </form>
</div>
<?php else: ?>
<div class="card">
  <div class="card-header"><span class="card-title">Hero Sliders (<?= count($list) ?>)</span><a href="sliders.php?action=add" class="btn btn-primary btn-sm">+ Add Slider</a></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Order</th><th>Image</th><th>Title</th><th>Buttons</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($list as $s): ?>
    <tr>
      <td><input type="number" value="<?= $s['display_order'] ?>" style="width:60px" class="form-control" onchange="updateOrder(<?= $s['id'] ?>,'sliders',this.value)"></td>
      <td><?php if ($s['image']): ?><img src="<?= SITE_URL.$s['image'] ?>" class="img-preview"><?php else: ?>-<?php endif; ?></td>
      <td><strong><?= htmlspecialchars($s['title']) ?></strong><br><small style="color:var(--text-muted)"><?= htmlspecialchars(substr($s['subtitle']??'',0,60)) ?></small></td>
      <td><small><?= htmlspecialchars($s['button_text']??'') ?> | <?= htmlspecialchars($s['button2_text']??'') ?></small></td>
      <td><?= $s['is_active']?'<span class="badge badge-success">Active</span>':'<span class="badge badge-danger">Disabled</span>' ?></td>
      <td>
        <a href="sliders.php?action=edit&id=<?= $s['id'] ?>" class="btn btn-sm btn-secondary">Edit</a>
        <button onclick="deleteRecord(<?= $s['id'] ?>,'sliders')" class="btn btn-sm btn-danger">Delete</button>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($list)): ?><tr><td colspan="6" style="text-align:center;color:var(--text-muted);padding:30px">No sliders yet.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
