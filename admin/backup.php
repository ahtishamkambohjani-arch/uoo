<?php
$pageTitle = 'Backup & Restore';
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

if (currentAdmin()['role'] !== 'super_admin') {
    echo '<div class="card"><p style="color:var(--danger)">Access denied. Super Admin only.</p></div>';
    require_once 'includes/footer.php'; exit;
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $act = $_POST['action'] ?? '';
    if ($act === 'backup') {
        // Generate SQL dump
        $tables = ['admin_users','settings','sliders','announcements','news','research','departments','faculty_members','gallery','events','notices','downloads','achievements','activity_logs','visitors','feature_boxes'];
        $sql = "-- UO Admin Backup\n-- Date: ".date('Y-m-d H:i:s')."\n\n";
        foreach ($tables as $table) {
            $rows = db()->fetchAll("SELECT * FROM `$table`");
            if (empty($rows)) continue;
            $cols = implode('`,`', array_keys($rows[0]));
            $sql .= "-- Table: $table\n";
            foreach ($rows as $row) {
                $vals = implode("','", array_map(fn($v) => addslashes($v??''), array_values($row)));
                $sql .= "INSERT INTO `$table` (`$cols`) VALUES ('$vals');\n";
            }
            $sql .= "\n";
        }
        $filename = 'uo_backup_'.date('Y-m-d_H-i-s').'.sql';
        $path = UPLOAD_DIR.'backups/';
        if (!is_dir($path)) mkdir($path, 0755, true);
        file_put_contents($path.$filename, $sql);
        logActivity('backup','backup',"Database backup created: $filename");
        // Download
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="'.$filename.'"');
        header('Content-Length: '.strlen($sql));
        echo $sql; exit;
    }
}

// List existing backups
$backupDir = UPLOAD_DIR.'backups/';
$backups   = [];
if (is_dir($backupDir)) {
    $files = glob($backupDir.'*.sql');
    foreach ($files as $f) $backups[] = ['name'=>basename($f),'size'=>round(filesize($f)/1024,1),'date'=>date('d M Y H:i',filemtime($f))];
    rsort($backups);
}
$csrf = generateCsrf();
require_once 'includes/header.php';
?>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
<div class="card">
  <div class="card-header"><span class="card-title">Database Backup</span></div>
  <p style="color:var(--text-muted);font-size:13px;margin-bottom:20px">Create a full backup of all database tables. The backup file will be downloaded automatically.</p>
  <form method="POST">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <input type="hidden" name="action" value="backup">
    <button type="submit" class="btn btn-primary">Download Database Backup</button>
  </form>
</div>
<div class="card">
  <div class="card-header"><span class="card-title">Backup Info</span></div>
  <table style="width:100%;font-size:13px">
    <tr><td style="padding:6px 0;color:var(--text-muted)">Total Backups</td><td><strong><?= count($backups) ?></strong></td></tr>
    <tr><td style="padding:6px 0;color:var(--text-muted)">Backup Location</td><td><code style="font-size:11px"><?= UPLOAD_URL ?>backups/</code></td></tr>
    <tr><td style="padding:6px 0;color:var(--text-muted)">Last Backup</td><td><strong><?= !empty($backups) ? $backups[0]['date'] : 'Never' ?></strong></td></tr>
  </table>
</div>
</div>
<?php if (!empty($backups)): ?>
<div class="card" style="margin-top:24px">
  <div class="card-header"><span class="card-title">Backup History</span></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Filename</th><th>Size</th><th>Date</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($backups as $b): ?>
    <tr>
      <td><?= htmlspecialchars($b['name']) ?></td>
      <td><?= $b['size'] ?> KB</td>
      <td><?= $b['date'] ?></td>
      <td><a href="<?= SITE_URL.UPLOAD_URL ?>backups/<?= urlencode($b['name']) ?>" class="btn btn-sm btn-secondary" download>Download</a></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
