<?php
$pageTitle = 'SEO Settings';
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) { $msg = 'error:Invalid request.'; }
    else {
        $fields = ['meta_title','meta_description','meta_keywords','analytics_code','facebook_pixel','robots_txt'];
        foreach ($fields as $f) updateSetting($f, $_POST[$f] ?? '');
        if (!empty($_FILES['og_image']['tmp_name'])) {
            $up = uploadFile($_FILES['og_image'], ALLOWED_IMAGES, 'seo');
            if (!is_array($up)) updateSetting('og_image', $up);
        }
        logActivity('update','seo','Updated SEO settings');
        $msg = 'success:SEO settings saved!';
    }
}
$s    = getAllSettings('seo');
$csrf = generateCsrf();
require_once 'includes/header.php';
?>
<?php if ($msg): ?>
<div class="admin-toast show alert-auto <?= str_starts_with($msg,'success')?'success':'error' ?>" style="position:relative;transform:none;opacity:1;margin-bottom:16px"><?= htmlspecialchars(substr($msg,strpos($msg,':')+1)) ?></div>
<?php endif; ?>
<div class="card">
  <div class="card-header"><span class="card-title">SEO Settings</span></div>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <div class="form-group"><label class="form-label">Meta Title</label><input type="text" name="meta_title" class="form-control" maxlength="70" value="<?= htmlspecialchars($s['meta_title']??'') ?>"><small style="color:var(--text-muted)">Recommended: 50-70 characters</small></div>
    <div class="form-group"><label class="form-label">Meta Description</label><textarea name="meta_description" class="form-control" rows="3" maxlength="160"><?= htmlspecialchars($s['meta_description']??'') ?></textarea><small style="color:var(--text-muted)">Recommended: 120-160 characters</small></div>
    <div class="form-group"><label class="form-label">Meta Keywords</label><input type="text" name="meta_keywords" class="form-control" placeholder="keyword1, keyword2, keyword3" value="<?= htmlspecialchars($s['meta_keywords']??'') ?>"></div>
    <div class="form-group"><label class="form-label">Open Graph / Social Share Image</label>
      <input type="file" name="og_image" class="form-control" accept="image/*" data-preview="ogPrev">
      <?php if (!empty($s['og_image'])): ?><img src="<?= SITE_URL.$s['og_image'] ?>" class="img-preview-lg" id="ogPrev" style="margin-top:8px"><?php else: ?><img id="ogPrev" class="img-preview-lg" style="display:none;margin-top:8px"><?php endif; ?>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Google Analytics Code</label><textarea name="analytics_code" class="form-control" rows="4" placeholder="<!-- Google tag (gtag.js) -->"><?= htmlspecialchars($s['analytics_code']??'') ?></textarea></div>
      <div class="form-group"><label class="form-label">Facebook Pixel Code</label><textarea name="facebook_pixel" class="form-control" rows="4" placeholder="<!-- Facebook Pixel Code -->"><?= htmlspecialchars($s['facebook_pixel']??'') ?></textarea></div>
    </div>
    <div class="form-group"><label class="form-label">robots.txt Content</label><textarea name="robots_txt" class="form-control" rows="5" style="font-family:monospace"><?= htmlspecialchars($s['robots_txt']??'') ?></textarea></div>
    <button type="submit" class="btn btn-primary">Save SEO Settings</button>
  </form>
</div>
<?php require_once 'includes/footer.php'; ?>
