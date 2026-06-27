<?php
$pageTitle = 'News Management';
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
        $title = sanitize($_POST['title'] ?? '');
        $data  = [
            'title'        => $title,
            'slug'         => slugify($_POST['slug'] ?? $title),
            'category'     => sanitize($_POST['category'] ?? ''),
            'content'      => sanitizeHtml($_POST['content'] ?? ''),
            'author'       => sanitize($_POST['author'] ?? ''),
            'is_featured'  => (int)($_POST['is_featured'] ?? 0),
            'is_published' => (int)($_POST['is_published'] ?? 0),
            'published_at' => !empty($_POST['published_at']) ? $_POST['published_at'] : date('Y-m-d H:i:s'),
        ];
        if (!empty($_FILES['thumbnail']['tmp_name'])) {
            $up = uploadFile($_FILES['thumbnail'], ALLOWED_IMAGES, 'news');
            if (is_array($up)) $msg = 'error:'.$up['error'];
            else $data['thumbnail'] = $up;
        }
        if (!$msg) {
            if ($id) { db()->update('news', $data, 'id=?', [$id]); logActivity('update','news',"Updated: $title"); $msg = 'success:News updated!'; }
            else     { db()->insert('news', $data); logActivity('create','news',"Created: $title"); $msg = 'success:News added!'; }
            $action = 'list';
        }
    }
}

$row  = $id ? db()->fetchOne('SELECT * FROM news WHERE id=?', [$id]) : null;
$list = db()->fetchAll('SELECT * FROM news ORDER BY created_at DESC');
$csrf = generateCsrf();
require_once 'includes/header.php';
?>
<?php if ($msg): ?>
<div class="admin-toast show alert-auto <?= str_starts_with($msg,'success')?'success':'error' ?>" style="position:relative;transform:none;opacity:1;margin-bottom:16px"><?= htmlspecialchars(substr($msg,strpos($msg,':')+1)) ?></div>
<?php endif; ?>

<?php if ($action==='add'||$action==='edit'): ?>
<div class="card">
  <div class="card-header"><span class="card-title"><?= $id?'Edit':'Add' ?> News</span><a href="news.php" class="btn btn-secondary btn-sm">← Back</a></div>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <div class="form-group"><label class="form-label">Title *</label><input type="text" name="title" id="titleInput" class="form-control" required value="<?= htmlspecialchars($row['title']??'') ?>"></div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">SEO Slug</label><input type="text" name="slug" id="slugInput" class="form-control" value="<?= htmlspecialchars($row['slug']??'') ?>"></div>
      <div class="form-group"><label class="form-label">Category</label><input type="text" name="category" class="form-control" placeholder="e.g. Academic, Sports" value="<?= htmlspecialchars($row['category']??'') ?>"></div>
    </div>
    <div class="form-group"><label class="form-label">Content</label><textarea name="content" class="form-control" rows="8"><?= htmlspecialchars($row['content']??'') ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Author</label><input type="text" name="author" class="form-control" value="<?= htmlspecialchars($row['author']??'') ?>"></div>
      <div class="form-group"><label class="form-label">Publish Date</label><input type="datetime-local" name="published_at" class="form-control" value="<?= $row['published_at']??'' ?>"></div>
    </div>
    <div class="form-group"><label class="form-label">Thumbnail</label><input type="file" name="thumbnail" class="form-control" accept="image/*" data-preview="thumbPrev">
      <?php if (!empty($row['thumbnail'])): ?><img src="<?= SITE_URL.$row['thumbnail'] ?>" class="img-preview-lg" id="thumbPrev" style="margin-top:8px"><?php else: ?><img id="thumbPrev" class="img-preview-lg" style="display:none;margin-top:8px"><?php endif; ?>
    </div>
    <div class="form-row">
      <label class="form-check"><input type="checkbox" name="is_published" value="1" <?= ($row['is_published']??1)?'checked':'' ?>> Publish</label>
      <label class="form-check"><input type="checkbox" name="is_featured" value="1" <?= !empty($row['is_featured'])?'checked':'' ?>> Featured News</label>
    </div>
    <br><button type="submit" class="btn btn-primary"><?= $id?'Update':'Add' ?> News</button>
  </form>
</div>
<?php else: ?>
<div class="card">
  <div class="card-header"><span class="card-title">All News (<?= count($list) ?>)</span><a href="news.php?action=add" class="btn btn-primary btn-sm">+ Add News</a></div>
  <div class="toolbar"><div class="search-box"><svg viewBox="0 0 24 24" fill="none" width="16" height="16"><circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/><path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg><input type="text" id="tableSearch" placeholder="Search news..."></div></div>
  <div class="table-wrap"><table>
    <thead><tr><th>#</th><th>Thumbnail</th><th>Title</th><th>Category</th><th>Author</th><th>Featured</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($list as $i=>$n): ?>
    <tr>
      <td><?= $i+1 ?></td>
      <td><?php if ($n['thumbnail']): ?><img src="<?= SITE_URL.$n['thumbnail'] ?>" class="img-preview"><?php else: ?>-<?php endif; ?></td>
      <td><strong><?= htmlspecialchars($n['title']) ?></strong></td>
      <td><?= htmlspecialchars($n['category']??'-') ?></td>
      <td><?= htmlspecialchars($n['author']??'-') ?></td>
      <td><?= $n['is_featured']?'<span class="badge badge-warning">Featured</span>':'-' ?></td>
      <td><?= $n['is_published']?'<span class="badge badge-success">Published</span>':'<span class="badge badge-danger">Draft</span>' ?></td>
      <td><?= date('d M Y',strtotime($n['created_at'])) ?></td>
      <td>
        <a href="news.php?action=edit&id=<?= $n['id'] ?>" class="btn btn-sm btn-secondary">Edit</a>
        <button onclick="toggleStatus(<?= $n['id'] ?>,'news',<?= $n['is_published'] ?>)" class="btn btn-sm <?= $n['is_published']?'btn-warning':'btn-success' ?>"><?= $n['is_published']?'Unpublish':'Publish' ?></button>
        <button onclick="deleteRecord(<?= $n['id'] ?>,'news')" class="btn btn-sm btn-danger">Delete</button>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($list)): ?><tr><td colspan="9" style="text-align:center;color:var(--text-muted);padding:30px">No news yet.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
