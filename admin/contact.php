<?php
$pageTitle = 'Contact Information';
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) { $msg = 'error:Invalid request.'; }
    else {
        $fields = ['phone','email','address','whatsapp','google_map','office_hours'];
        foreach ($fields as $f) updateSetting($f, sanitize($_POST[$f] ?? ''));
        logActivity('update','contact','Updated contact information');
        $msg = 'success:Contact information updated!';
    }
}
$s    = getAllSettings('contact');
$csrf = generateCsrf();
require_once 'includes/header.php';
?>
<?php if ($msg): ?>
<div class="admin-toast show alert-auto <?= str_starts_with($msg,'success')?'success':'error' ?>" style="position:relative;transform:none;opacity:1;margin-bottom:16px"><?= htmlspecialchars(substr($msg,strpos($msg,':')+1)) ?></div>
<?php endif; ?>
<div class="card">
  <div class="card-header"><span class="card-title">Contact Information</span></div>
  <form method="POST">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <div class="form-row">
      <div class="form-group"><label class="form-label">Phone Number</label><input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($s['phone']??'') ?>"></div>
      <div class="form-group"><label class="form-label">Email Address</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($s['email']??'') ?>"></div>
    </div>
    <div class="form-group"><label class="form-label">Office Address</label><textarea name="address" class="form-control" rows="3"><?= htmlspecialchars($s['address']??'') ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">WhatsApp Number</label><input type="text" name="whatsapp" class="form-control" placeholder="+92300xxxxxxx" value="<?= htmlspecialchars($s['whatsapp']??'') ?>"></div>
      <div class="form-group"><label class="form-label">Office Hours</label><input type="text" name="office_hours" class="form-control" value="<?= htmlspecialchars($s['office_hours']??'') ?>"></div>
    </div>
    <div class="form-group"><label class="form-label">Google Map Embed URL</label><input type="text" name="google_map" class="form-control" placeholder="https://maps.google.com/maps?..." value="<?= htmlspecialchars($s['google_map']??'') ?>"></div>
    <?php if (!empty($s['google_map'])): ?>
    <div class="form-group"><label class="form-label">Map Preview</label><iframe src="<?= htmlspecialchars($s['google_map']) ?>" width="100%" height="250" style="border:0;border-radius:8px" allowfullscreen loading="lazy"></iframe></div>
    <?php endif; ?>
    <button type="submit" class="btn btn-primary">Save Contact Info</button>
  </form>
</div>
<?php require_once 'includes/footer.php'; ?>
