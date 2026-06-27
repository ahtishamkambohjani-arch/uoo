<?php
$pageTitle = 'Dashboard';
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

$stats = [
  ['label'=>'Announcements', 'val'=>countTable('announcements'),          'color'=>'gold',  'icon'=>'M22 8s-4-4-10-4S2 8 2 8v8a2 2 0 002 2h16a2 2 0 002-2V8z'],
  ['label'=>'News',          'val'=>countTable('news'),                   'color'=>'blue',  'icon'=>'M4 4h16v16H4V4zM4 9h16M9 4v16'],
  ['label'=>'Research',      'val'=>countTable('research'),               'color'=>'green', 'icon'=>'M9 2v6.5L4.5 17a2 2 0 001.8 3h11.4a2 2 0 001.8-3L15 8.5V2'],
  ['label'=>'Faculty',       'val'=>countTable('faculty_members'),        'color'=>'',      'icon'=>'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8z'],
  ['label'=>'Departments',   'val'=>countTable('departments'),            'color'=>'gold',  'icon'=>'M3 21h18M3 7h18M3 14h18'],
  ['label'=>'Gallery Images','val'=>countTable('gallery'),                'color'=>'blue',  'icon'=>'M3 3h18v18H3V3zm0 13l5-5 4 4 3-3 6 6'],
  ['label'=>'Sliders',       'val'=>countTable('sliders'),                'color'=>'green', 'icon'=>'M2 5h20v14H2V5z'],
  ['label'=>'Events',        'val'=>countTable('events'),                 'color'=>'',      'icon'=>'M3 4h18v18H3V4zm0 6h18M8 2v4M16 2v4'],
  ['label'=>'Notices',       'val'=>countTable('notices'),                'color'=>'gold',  'icon'=>'M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z'],
  ['label'=>'Total Visitors','val'=>getSetting('visitors_count','0'),     'color'=>'blue',  'icon'=>'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zm8 0a3 3 0 100-6 3 3 0 000 6zm4 10v-2a3 3 0 00-3-3'],
];

$activities = db()->fetchAll('SELECT l.*,u.username FROM activity_logs l LEFT JOIN admin_users u ON l.user_id=u.id ORDER BY l.created_at DESC LIMIT 15');

require_once 'includes/header.php';
?>

<div class="stats-grid">
<?php foreach ($stats as $s): ?>
  <div class="stat-card <?= $s['color'] ?>">
    <div class="stat-icon">
      <svg viewBox="0 0 24 24" fill="none" width="22" height="22"><path d="<?= $s['icon'] ?>" stroke="<?= $s['color']==='gold'?'#D9A52B':($s['color']==='green'?'#38A169':($s['color']==='blue'?'#3182CE':'#0B2547')) ?>" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </div>
    <div class="stat-info">
      <strong><?= htmlspecialchars($s['val']) ?></strong>
      <span><?= $s['label'] ?></span>
    </div>
  </div>
<?php endforeach; ?>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
  <!-- Recent Activity -->
  <div class="card">
    <div class="card-header"><span class="card-title">Recent Activity</span></div>
    <?php if (empty($activities)): ?>
      <p style="color:var(--text-muted);font-size:13px">No activity yet.</p>
    <?php else: ?>
      <?php foreach ($activities as $a): ?>
      <div class="activity-item">
        <div class="activity-dot"></div>
        <div>
          <strong><?= htmlspecialchars(ucfirst($a['action']).' in '.ucfirst($a['module'])) ?></strong>
          <span><?= htmlspecialchars($a['details']) ?> &middot; by <?= htmlspecialchars($a['username']??'system') ?> &middot; <?= timeAgo($a['created_at']) ?></span>
        </div>
      </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <!-- Quick Actions -->
  <div class="card">
    <div class="card-header"><span class="card-title">Quick Actions</span></div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
      <a href="announcements.php?action=add" class="btn btn-primary">+ Announcement</a>
      <a href="news.php?action=add" class="btn btn-gold">+ News</a>
      <a href="sliders.php?action=add" class="btn btn-primary">+ Slider</a>
      <a href="gallery.php?action=add" class="btn btn-gold">+ Gallery</a>
      <a href="events.php?action=add" class="btn btn-primary">+ Event</a>
      <a href="notices.php?action=add" class="btn btn-gold">+ Notice</a>
      <a href="faculty.php?action=add" class="btn btn-primary">+ Faculty</a>
      <a href="research.php?action=add" class="btn btn-gold">+ Research</a>
    </div>
    <hr style="margin:20px 0;border:none;border-top:1px solid var(--border)">
    <div class="card-header" style="margin-bottom:12px"><span class="card-title" style="font-size:14px">Website Info</span></div>
    <table style="width:100%;font-size:13px">
      <tr><td style="padding:5px 0;color:var(--text-muted)">Site Name</td><td><strong><?= htmlspecialchars(getSetting('site_name')) ?></strong></td></tr>
      <tr><td style="padding:5px 0;color:var(--text-muted)">Maintenance</td><td><?= getSetting('maintenance_mode')=='1' ? '<span class="badge badge-danger">ON</span>' : '<span class="badge badge-success">OFF</span>' ?></td></tr>
      <tr><td style="padding:5px 0;color:var(--text-muted)">Total Visitors</td><td><strong><?= getSetting('visitors_count','0') ?></strong></td></tr>
      <tr><td style="padding:5px 0;color:var(--text-muted)">Admin Users</td><td><strong><?= countTable('admin_users') ?></strong></td></tr>
    </table>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
