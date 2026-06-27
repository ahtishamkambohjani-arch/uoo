<?php
$pageTitle = 'Events';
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
            'title'             => sanitize($_POST['title'] ?? ''),
            'description'       => sanitizeHtml($_POST['description'] ?? ''),
            'venue'             => sanitize($_POST['venue'] ?? ''),
            'event_date'        => $_POST['event_date'] ?? null,
            'event_time'        => $_POST['event_time'] ?? null,
            'registration_link' => sanitize($_POST['registration_link'] ?? ''),
            'is_published'      => (int)($_POST['is_published'] ?? 0),
        ];
        if (!empty($_FILES['banner']['tmp_name'])) {
            $up = uploadFile($_FILES['banner'], ALLOWED_IMAGES, 'events');
            if (is_array($up)) $msg = 'error:'.$up['error']; else $data['banner'] = $up;
        }
        if (!$msg) {
            if ($id) { db()->update('events', $data, 'id=?', [$id]); logActivity('update','events',"Updated: {$data['title']}"); $msg = 'success:Event updated!'; }
            else     { db()->insert('events', $data); logActivity('create','events',"Created: {$data['title']}"); $msg = 'success:Event added!'; }
            $action = 'list';
        }
    }
}

$row  = $id ? db()->fetchOne('SELECT * FROM events WHERE id=?', [$id]) : null;
$list = db()->fetchAll('SELECT * FROM events ORDER BY event_date DESC');
$csrf = generateCsrf();
require_once 'includes/header.php';
?>
<?php if ($msg): ?>
<div class="admin-toast show alert-auto <?= str_starts_with($msg,'success')?'success':'error' ?>" style="position:relative;transform:none;opacity:1;margin-bottom:16px"><?= htmlspecialchars(substr($msg,strpos($msg,':')+1)) ?></div>
<?php endif; ?>

<?php if ($action==='add'||$action==='edit'): ?>
<div class="card">
  <div class="card-header"><span class="card-title"><?= $id?'Edit':'Add' ?> Event</span><a href="events.php" class="btn btn-secondary btn-sm">← Back</a></div>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <div class="form-group"><label class="form-label">Event Title *</label><input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($row['title']??'') ?>"></div>
    <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="5"><?= htmlspecialchars($row['description']??'') ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Venue</label><input type="text" name="venue" class="form-control" value="<?= htmlspecialchars($row['venue']??'') ?>"></div>
      <div class="form-group"><label class="form-label">Registration Link</label><input type="url" name="registration_link" class="form-control" value="<?= htmlspecialchars($row['registration_link']??'') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Event Date</label><input type="date" name="event_date" class="form-control" value="<?= $row['event_date']??'' ?>"></div>
      <div class="form-group"><label class="form-label">Event Time</label><input type="time" name="event_time" class="form-control" value="<?= $row['event_time']??'' ?>"></div>
    </div>
    <div class="form-group"><label class="form-label">Event Banner</label><input type="file" name="banner" class="form-control" accept="image/*" data-preview="bannerPrev"><?php if (!empty($row['banner'])): ?><img src="<?= SITE_URL.$row['banner'] ?>" class="img-preview-lg" id="bannerPrev" style="margin-top:8px"><?php else: ?><img id="bannerPrev" class="img-preview-lg" style="display:none;margin-top:8px"><?php endif; ?></div>
    <label class="form-check"><input type="checkbox" name="is_published" value="1" <?= ($row['is_published']??1)?'checked':'' ?>> Publish</label>
    <br><br><button type="submit" class="btn btn-primary"><?= $id?'Update':'Add' ?> Event</button>
  </form>
</div>
<?php else: ?>
<div class="card">
  <div class="card-header"><span class="card-title">All Events (<?= count($list) ?>)</span><a href="events.php?action=add" class="btn btn-primary btn-sm">+ Add Event</a></div>
  <div class="toolbar"><div class="search-box"><svg viewBox="0 0 24 24" fill="none" width="16" height="16"><circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/><path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg><input type="text" id="tableSearch" placeholder="Search events..."></div></div>
  <div class="table-wrap"><table>
    <thead><tr><th>#</th><th>Banner</th><th>Title</th><th>Venue</th><th>Date</th><th>Time</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($list as $i=>$e): ?>
    <tr>
      <td><?= $i+1 ?></td>
      <td><?php if ($e['banner']): ?><img src="<?= SITE_URL.$e['banner'] ?>" class="img-preview"><?php else: ?>-<?php endif; ?></td>
      <td><strong><?= htmlspecialchars($e['title']) ?></strong></td>
      <td><?= htmlspecialchars($e['venue']??'-') ?></td>
      <td><?= $e['event_date'] ? date('d M Y',strtotime($e['event_date'])) : '-' ?></td>
      <td><?= $e['event_time'] ? date('h:i A',strtotime($e['event_time'])) : '-' ?></td>
      <td><?= $e['is_published']?'<span class="badge badge-success">Published</span>':'<span class="badge badge-danger">Draft</span>' ?></td>
      <td>
        <a href="events.php?action=edit&id=<?= $e['id'] ?>" class="btn btn-sm btn-secondary">Edit</a>
        <button onclick="toggleStatus(<?= $e['id'] ?>,'events',<?= $e['is_published'] ?>)" class="btn btn-sm <?= $e['is_published']?'btn-warning':'btn-success' ?>"><?= $e['is_published']?'Unpublish':'Publish' ?></button>
        <button onclick="deleteRecord(<?= $e['id'] ?>,'events')" class="btn btn-sm btn-danger">Delete</button>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($list)): ?><tr><td colspan="8" style="text-align:center;color:var(--text-muted);padding:30px">No events yet.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
