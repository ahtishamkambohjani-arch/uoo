<?php
$pageTitle = 'Gallery';
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

$action = $_GET['action'] ?? 'list';
$msg    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) { $msg = 'error:Invalid request.'; }
    else {
        $album    = sanitize($_POST['album'] ?? 'General');
        $category = sanitize($_POST['category'] ?? '');
        $uploaded = 0;
        // Multiple upload
        if (!empty($_FILES['images']['tmp_name'][0])) {
            $files = $_FILES['images'];
            for ($i = 0; $i < count($files['tmp_name']); $i++) {
                if ($files['error'][$i] !== UPLOAD_ERR_OK) continue;
                $file = ['name'=>$files['name'][$i],'tmp_name'=>$files['tmp_name'][$i],'error'=>$files['error'][$i],'size'=>$files['size'][$i]];
                $up   = uploadFile($file, ALLOWED_IMAGES, 'gallery');
                if (!is_array($up)) {
                    db()->insert('gallery', ['title'=>sanitize($_POST['title']??''),'image'=>$up,'album'=>$album,'category'=>$category,'display_order'=>0,'is_active'=>1]);
                    $uploaded++;
                }
            }
            logActivity('create','gallery',"Uploaded $uploaded images");
            $msg = "success:$uploaded image(s) uploaded successfully!";
        }
        $action = 'list';
    }
}

$list  = db()->fetchAll('SELECT * FROM gallery ORDER BY display_order ASC, created_at DESC');
$albums = array_unique(array_column($list, 'album'));
$csrf  = generateCsrf();
require_once 'includes/header.php';
?>
<?php if ($msg): ?>
<div class="admin-toast show alert-auto <?= str_starts_with($msg,'success')?'success':'error' ?>" style="position:relative;transform:none;opacity:1;margin-bottom:16px"><?= htmlspecialchars(substr($msg,strpos($msg,':')+1)) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-header"><span class="card-title">Upload Images</span></div>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <div class="form-row">
      <div class="form-group"><label class="form-label">Album Name</label><input type="text" name="album" class="form-control" placeholder="e.g. Convocation 2024" value="General"></div>
      <div class="form-group"><label class="form-label">Category</label><input type="text" name="category" class="form-control" placeholder="e.g. Events, Campus"></div>
    </div>
    <div class="form-group"><label class="form-label">Caption (optional)</label><input type="text" name="title" class="form-control" placeholder="Image caption"></div>
    <div class="upload-zone">
      <input type="file" name="images[]" multiple accept="image/*" style="display:none">
      <svg viewBox="0 0 24 24" fill="none" width="40" height="40"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
      <p><strong>Click or drag & drop images here</strong></p>
      <p>Supports JPG, PNG, GIF, WebP &middot; Multiple files allowed</p>
    </div>
    <br><button type="submit" class="btn btn-primary">Upload Images</button>
  </form>
</div>

<div class="card">
  <div class="card-header"><span class="card-title">Gallery (<?= count($list) ?> images)</span></div>
  <div class="toolbar">
    <div class="search-box"><svg viewBox="0 0 24 24" fill="none" width="16" height="16"><circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/><path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg><input type="text" id="tableSearch" placeholder="Search gallery..."></div>
    <select class="filter-select" onchange="filterAlbum(this.value)">
      <option value="">All Albums</option>
      <?php foreach ($albums as $a): ?><option value="<?= htmlspecialchars($a) ?>"><?= htmlspecialchars($a) ?></option><?php endforeach; ?>
    </select>
  </div>
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:16px" id="galleryGrid">
    <?php foreach ($list as $g): ?>
    <div class="gallery-item" data-album="<?= htmlspecialchars($g['album']) ?>" style="position:relative;border-radius:8px;overflow:hidden;border:1px solid var(--border)">
      <img src="<?= SITE_URL.$g['image'] ?>" style="width:100%;height:130px;object-fit:cover;display:block">
      <div style="padding:8px;background:#fff">
        <div style="font-size:11px;color:var(--text-muted);margin-bottom:6px"><?= htmlspecialchars($g['album']) ?></div>
        <div style="display:flex;gap:4px">
          <button onclick="toggleStatus(<?= $g['id'] ?>,'gallery',<?= $g['is_active'] ?>)" class="btn btn-sm <?= $g['is_active']?'btn-success':'btn-secondary' ?>" style="flex:1;font-size:10px"><?= $g['is_active']?'Active':'Hidden' ?></button>
          <button onclick="deleteRecord(<?= $g['id'] ?>,'gallery')" class="btn btn-sm btn-danger" style="font-size:10px">Del</button>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php if (empty($list)): ?><p style="color:var(--text-muted);grid-column:1/-1;text-align:center;padding:30px">No images yet.</p><?php endif; ?>
  </div>
</div>
<script>
function filterAlbum(album) {
  document.querySelectorAll('.gallery-item').forEach(el => {
    el.style.display = (!album || el.dataset.album === album) ? '' : 'none';
  });
}
</script>
<?php require_once 'includes/footer.php'; ?>
