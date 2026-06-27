<?php
$pageTitle = 'Homepage Management';
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) { $msg = 'error:Invalid request.'; }
    else {
        $fields = ['welcome_text','about_text','vc_name','vc_message','stat_students','stat_faculty','stat_departments','stat_years'];
        foreach ($fields as $f) updateSetting($f, sanitize($_POST[$f] ?? ''));
        // VC Photo
        if (!empty($_FILES['vc_photo']['tmp_name'])) {
            $up = uploadFile($_FILES['vc_photo'], ALLOWED_IMAGES, 'homepage');
            if (!is_array($up)) updateSetting('vc_photo', $up);
            else $msg = 'error:'.$up['error'];
        }
        if (!$msg) {
            logActivity('update','homepage','Updated homepage content');
            $msg = 'success:Homepage content updated!';
        }
    }
}
$s    = getAllSettings('homepage');
$csrf = generateCsrf();
require_once 'includes/header.php';
?>
<?php if ($msg): ?>
<div class="admin-toast show alert-auto <?= str_starts_with($msg,'success')?'success':'error' ?>" style="position:relative;transform:none;opacity:1;margin-bottom:16px"><?= htmlspecialchars(substr($msg,strpos($msg,':')+1)) ?></div>
<?php endif; ?>

<!-- Tabs -->
<div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap">
  <button class="btn btn-primary tab-btn" onclick="showTab('hero')">Hero / Sliders</button>
  <button class="btn btn-secondary tab-btn" onclick="showTab('about')">About & Welcome</button>
  <button class="btn btn-secondary tab-btn" onclick="showTab('stats')">Statistics</button>
  <button class="btn btn-secondary tab-btn" onclick="showTab('vc')">VC Message</button>
</div>

<form method="POST" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= $csrf ?>">

<!-- Hero Tab -->
<div id="tab-hero" class="tab-pane">
  <div class="card">
    <div class="card-header"><span class="card-title">Hero Sliders</span><a href="sliders.php" class="btn btn-gold btn-sm">Manage Sliders →</a></div>
    <p style="color:var(--text-muted);font-size:13px">Manage hero sliders from the <a href="sliders.php" style="color:var(--primary)">Sliders page</a>. You can add, edit, reorder and enable/disable sliders there.</p>
    <?php
    $sliders = db()->fetchAll('SELECT * FROM sliders ORDER BY display_order ASC LIMIT 5');
    foreach ($sliders as $sl):
    ?>
    <div style="display:flex;align-items:center;gap:12px;padding:12px;border:1px solid var(--border);border-radius:8px;margin-bottom:10px">
      <?php if ($sl['image']): ?><img src="<?= SITE_URL.$sl['image'] ?>" style="width:80px;height:50px;object-fit:cover;border-radius:6px"><?php endif; ?>
      <div style="flex:1">
        <strong><?= htmlspecialchars($sl['title']) ?></strong>
        <div style="font-size:12px;color:var(--text-muted)"><?= htmlspecialchars(substr($sl['subtitle']??'',0,60)) ?></div>
      </div>
      <span class="badge <?= $sl['is_active']?'badge-success':'badge-danger' ?>"><?= $sl['is_active']?'Active':'Disabled' ?></span>
      <a href="sliders.php?action=edit&id=<?= $sl['id'] ?>" class="btn btn-sm btn-secondary">Edit</a>
    </div>
    <?php endforeach; ?>
    <a href="sliders.php?action=add" class="btn btn-primary" style="margin-top:8px">+ Add New Slider</a>
  </div>
</div>

<!-- About Tab -->
<div id="tab-about" class="tab-pane" style="display:none">
  <div class="card">
    <div class="card-header"><span class="card-title">About & Welcome Section</span></div>
    <div class="form-group"><label class="form-label">Welcome Text (Hero heading)</label><input type="text" name="welcome_text" class="form-control" value="<?= htmlspecialchars($s['welcome_text']??'') ?>"></div>
    <div class="form-group"><label class="form-label">About Section Text</label><textarea name="about_text" class="form-control" rows="6"><?= htmlspecialchars($s['about_text']??'') ?></textarea></div>
    <button type="submit" class="btn btn-primary">Save Changes</button>
  </div>
</div>

<!-- Stats Tab -->
<div id="tab-stats" class="tab-pane" style="display:none">
  <div class="card">
    <div class="card-header"><span class="card-title">Statistics / Counters</span></div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Total Students</label><input type="text" name="stat_students" class="form-control" value="<?= htmlspecialchars($s['stat_students']??'') ?>"></div>
      <div class="form-group"><label class="form-label">Total Faculty</label><input type="text" name="stat_faculty" class="form-control" value="<?= htmlspecialchars($s['stat_faculty']??'') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Total Departments</label><input type="text" name="stat_departments" class="form-control" value="<?= htmlspecialchars($s['stat_departments']??'') ?>"></div>
      <div class="form-group"><label class="form-label">Years of Excellence</label><input type="text" name="stat_years" class="form-control" value="<?= htmlspecialchars($s['stat_years']??'') ?>"></div>
    </div>
    <button type="submit" class="btn btn-primary">Save Statistics</button>
  </div>
</div>

<!-- VC Tab -->
<div id="tab-vc" class="tab-pane" style="display:none">
  <div class="card">
    <div class="card-header"><span class="card-title">Vice Chancellor Message</span></div>
    <div class="form-group"><label class="form-label">VC Name / Title</label><input type="text" name="vc_name" class="form-control" value="<?= htmlspecialchars($s['vc_name']??'') ?>"></div>
    <div class="form-group"><label class="form-label">VC Message</label><textarea name="vc_message" class="form-control" rows="8"><?= htmlspecialchars($s['vc_message']??'') ?></textarea></div>
    <div class="form-group"><label class="form-label">VC Photo</label>
      <input type="file" name="vc_photo" class="form-control" accept="image/*" data-preview="vcPrev">
      <?php if (!empty($s['vc_photo'])): ?><img src="<?= SITE_URL.$s['vc_photo'] ?>" style="width:120px;height:150px;object-fit:cover;border-radius:8px;margin-top:8px;border:1px solid var(--border)" id="vcPrev"><?php else: ?><img id="vcPrev" style="display:none;width:120px;height:150px;object-fit:cover;border-radius:8px;margin-top:8px"><?php endif; ?>
    </div>
    <button type="submit" class="btn btn-primary">Save VC Message</button>
  </div>
</div>

</form>

<script>
function showTab(name) {
  document.querySelectorAll('.tab-pane').forEach(p => p.style.display='none');
  document.getElementById('tab-'+name).style.display='block';
  document.querySelectorAll('.tab-btn').forEach((b,i) => b.className='btn btn-secondary tab-btn');
  event.target.className='btn btn-primary tab-btn';
}
</script>
<?php require_once 'includes/footer.php'; ?>
