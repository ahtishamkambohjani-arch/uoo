<?php
$pageTitle = 'Website Settings';
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) { $msg = 'error:Invalid request.'; }
    else {
        $fields = ['site_name','site_tagline','primary_color','secondary_color','maintenance_mode','footer_description','footer_copyright','footer_developer'];
        foreach ($fields as $f) updateSetting($f, sanitize($_POST[$f] ?? ''));
        if (!empty($_FILES['site_logo']['tmp_name'])) {
            $up = uploadFile($_FILES['site_logo'], ALLOWED_IMAGES, 'settings');
            if (!is_array($up)) updateSetting('site_logo', $up);
        }
        if (!empty($_FILES['site_favicon']['tmp_name'])) {
            $up = uploadFile($_FILES['site_favicon'], ALLOWED_IMAGES, 'settings');
            if (!is_array($up)) updateSetting('site_favicon', $up);
        }
        logActivity('update','settings','Updated website settings');
        $msg = 'success:Website settings saved!';
    }
}
$s    = getAllSettings();
$csrf = generateCsrf();
require_once 'includes/header.php';
?>
<?php if ($msg): ?>
<div class="admin-toast show alert-auto <?= str_starts_with($msg,'success')?'success':'error' ?>" style="position:relative;transform:none;opacity:1;margin-bottom:16px"><?= htmlspecialchars(substr($msg,strpos($msg,':')+1)) ?></div>
<?php endif; ?>
<div class="card">
  <div class="card-header"><span class="card-title">General Settings</span></div>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <div class="form-row">
      <div class="form-group"><label class="form-label">Website Name</label><input type="text" name="site_name" class="form-control" value="<?= htmlspecialchars($s['site_name']??'') ?>"></div>
      <div class="form-group"><label class="form-label">Tagline</label><input type="text" name="site_tagline" class="form-control" value="<?= htmlspecialchars($s['site_tagline']??'') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Site Logo</label>
        <input type="file" name="site_logo" class="form-control" accept="image/*" data-preview="logoPrev">
        <?php if (!empty($s['site_logo'])): ?><img src="<?= SITE_URL.$s['site_logo'] ?>" class="img-preview" id="logoPrev" style="margin-top:6px"><?php else: ?><img id="logoPrev" class="img-preview" style="display:none;margin-top:6px"><?php endif; ?>
      </div>
      <div class="form-group"><label class="form-label">Favicon</label>
        <input type="file" name="site_favicon" class="form-control" accept="image/*" data-preview="favPrev">
        <?php if (!empty($s['site_favicon'])): ?><img src="<?= SITE_URL.$s['site_favicon'] ?>" class="img-preview" id="favPrev" style="margin-top:6px"><?php else: ?><img id="favPrev" class="img-preview" style="display:none;margin-top:6px"><?php endif; ?>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Primary Color</label><div style="display:flex;gap:10px;align-items:center"><input type="color" name="primary_color" value="<?= $s['primary_color']??'#0B2547' ?>" style="width:50px;height:40px;border:none;cursor:pointer"><input type="text" value="<?= $s['primary_color']??'#0B2547' ?>" class="form-control" style="flex:1" oninput="this.previousElementSibling.value=this.value"></div></div>
      <div class="form-group"><label class="form-label">Secondary Color</label><div style="display:flex;gap:10px;align-items:center"><input type="color" name="secondary_color" value="<?= $s['secondary_color']??'#D9A52B' ?>" style="width:50px;height:40px;border:none;cursor:pointer"><input type="text" value="<?= $s['secondary_color']??'#D9A52B' ?>" class="form-control" style="flex:1" oninput="this.previousElementSibling.value=this.value"></div></div>
    </div>
    <div class="form-group"><label class="form-check"><input type="checkbox" name="maintenance_mode" value="1" <?= ($s['maintenance_mode']??'0')==='1'?'checked':'' ?>> Enable Maintenance Mode</label><small style="display:block;color:var(--text-muted);margin-top:4px">When enabled, visitors will see a maintenance page.</small></div>
    <hr style="margin:20px 0;border:none;border-top:1px solid var(--border)">
    <h4 style="margin-bottom:16px;font-size:15px">Footer Settings</h4>
    <div class="form-group"><label class="form-label">Footer Description</label><textarea name="footer_description" class="form-control" rows="3"><?= htmlspecialchars($s['footer_description']??'') ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Copyright Text</label><input type="text" name="footer_copyright" class="form-control" value="<?= htmlspecialchars($s['footer_copyright']??'') ?>"></div>
      <div class="form-group"><label class="form-label">Developer Credit</label><input type="text" name="footer_developer" class="form-control" value="<?= htmlspecialchars($s['footer_developer']??'') ?>"></div>
    </div>
    <button type="submit" class="btn btn-primary">Save Settings</button>
  </form>
</div>
<?php require_once 'includes/footer.php'; ?>
