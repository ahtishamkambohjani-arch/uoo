<?php
$pageTitle = 'Social Media';
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) { $msg = 'error:Invalid request.'; }
    else {
        $fields = ['facebook_url','twitter_url','instagram_url','linkedin_url','youtube_url','tiktok_url','whatsapp'];
        foreach ($fields as $f) updateSetting($f, sanitize($_POST[$f] ?? ''));
        logActivity('update','social','Updated social media links');
        $msg = 'success:Social media links updated!';
    }
}
$s    = getAllSettings('social');
$wa   = getSetting('whatsapp');
$csrf = generateCsrf();
require_once 'includes/header.php';
?>
<?php if ($msg): ?>
<div class="admin-toast show alert-auto <?= str_starts_with($msg,'success')?'success':'error' ?>" style="position:relative;transform:none;opacity:1;margin-bottom:16px"><?= htmlspecialchars(substr($msg,strpos($msg,':')+1)) ?></div>
<?php endif; ?>
<div class="card">
  <div class="card-header"><span class="card-title">Social Media Links</span></div>
  <form method="POST">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <div class="form-row">
      <div class="form-group"><label class="form-label">Facebook URL</label><input type="url" name="facebook_url" class="form-control" placeholder="https://facebook.com/..." value="<?= htmlspecialchars($s['facebook_url']??'') ?>"></div>
      <div class="form-group"><label class="form-label">Twitter / X URL</label><input type="url" name="twitter_url" class="form-control" placeholder="https://twitter.com/..." value="<?= htmlspecialchars($s['twitter_url']??'') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Instagram URL</label><input type="url" name="instagram_url" class="form-control" placeholder="https://instagram.com/..." value="<?= htmlspecialchars($s['instagram_url']??'') ?>"></div>
      <div class="form-group"><label class="form-label">LinkedIn URL</label><input type="url" name="linkedin_url" class="form-control" placeholder="https://linkedin.com/..." value="<?= htmlspecialchars($s['linkedin_url']??'') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">YouTube URL</label><input type="url" name="youtube_url" class="form-control" placeholder="https://youtube.com/..." value="<?= htmlspecialchars($s['youtube_url']??'') ?>"></div>
      <div class="form-group"><label class="form-label">TikTok URL</label><input type="url" name="tiktok_url" class="form-control" placeholder="https://tiktok.com/..." value="<?= htmlspecialchars($s['tiktok_url']??'') ?>"></div>
    </div>
    <div class="form-group"><label class="form-label">WhatsApp Number</label><input type="text" name="whatsapp" class="form-control" placeholder="+923001234567" value="<?= htmlspecialchars($wa) ?>"></div>
    <button type="submit" class="btn btn-primary">Save Social Links</button>
  </form>
</div>
<?php require_once 'includes/footer.php'; ?>
