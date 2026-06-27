<?php
require_once __DIR__ . '/auth.php';
requireLogin();
$admin = currentAdmin();
$csrf  = generateCsrf();
$cur   = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? htmlspecialchars($pageTitle).' - ' : '' ?>UO Admin</title>
<link rel="icon" href="<?= SITE_URL ?>assets/images/favicon-32.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= ADMIN_URL ?>assets/admin.css">
<meta name="robots" content="noindex,nofollow">
</head>
<body class="admin-body">
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <img src="<?= SITE_URL ?>assets/images/logo-crest.png" alt="UO" width="36" height="34">
    <div><strong>UO Admin</strong><span>Control Panel</span></div>
  </div>
  <nav class="sidebar-nav">
    <?php
    $nav = [
      ['index',        'Dashboard',      'M3 3h7v7H3V3zm11 0h7v7h-7V3zM3 14h7v7H3v-7zm11 0h7v7h-7v-7z'],
      ['homepage',     'Home Page',      'M3 11l9-8 9 8M5 10v10h14V10'],
      ['sliders',      'Sliders',        'M2 5h20v14H2V5zm9 3v8m-4-4h8'],
      ['announcements','Announcements',  'M22 8s-4-4-10-4S2 8 2 8v8a2 2 0 002 2h16a2 2 0 002-2V8z'],
      ['news',         'News',           'M4 4h16v16H4V4zM4 9h16M9 4v16'],
      ['research',     'Research',       'M9 2v6.5L4.5 17a2 2 0 001.8 3h11.4a2 2 0 001.8-3L15 8.5V2'],
      ['departments',  'Departments',    'M3 21h18M3 7h18M3 14h18M6 3v4M12 3v4M18 3v4'],
      ['faculty',      'Faculty',        'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zm8 0a3 3 0 100-6 3 3 0 000 6zm4 10v-2a3 3 0 00-3-3'],
      ['gallery',      'Gallery',        'M3 3h18v18H3V3zm0 13l5-5 4 4 3-3 6 6M8.5 8.5a1.5 1.5 0 100-3 1.5 1.5 0 000 3z'],
      ['events',       'Events',         'M3 4h18v18H3V4zm0 6h18M8 2v4M16 2v4'],
      ['notices',      'Notices',        'M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8zM14 2v6h6M16 13H8M16 17H8'],
      ['downloads',    'Downloads',      'M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3'],
      ['achievements', 'Achievements',   'M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z'],
      ['contact',      'Contact Info',   'M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6'],
      ['social',       'Social Media',   'M18 2a3 3 0 100 6 3 3 0 000-6zM6 9a3 3 0 100 6 3 3 0 000-6zm12 7a3 3 0 100 6 3 3 0 000-6zM8.59 13.51l6.83 3.98M15.41 6.51l-6.82 3.98'],
      ['seo',          'SEO Settings',   'M21 21l-4.35-4.35M11 19A8 8 0 1011 3a8 8 0 000 16z'],
      ['settings',     'Website Settings','M12 15a3 3 0 100-6 3 3 0 000 6zm7.07-1.07a7 7 0 00.43-1.93h2a9 9 0 01-.6 2.7l-1.83-0.77zM12 3a9 9 0 019 9'],
      ['users',        'Users',          'M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2M12 11a4 4 0 100-8 4 4 0 000 8z'],
      ['backup',       'Backup',         'M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12'],
    ];
    foreach ($nav as [$page, $label, $path]):
      $active = $cur === $page ? ' active' : '';
    ?>
    <a href="<?= ADMIN_URL ?><?= $page ?>.php" class="nav-item<?= $active ?>">
      <svg viewBox="0 0 24 24" fill="none" width="18" height="18"><path d="<?= $path ?>" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
      <?= $label ?>
    </a>
    <?php endforeach; ?>
    <a href="<?= ADMIN_URL ?>logout.php" class="nav-item nav-logout">
      <svg viewBox="0 0 24 24" fill="none" width="18" height="18"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
      Logout
    </a>
  </nav>
</aside>
<div class="admin-main">
  <header class="admin-topbar">
    <button class="sidebar-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">
      <svg viewBox="0 0 24 24" fill="none" width="22" height="22"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
    </button>
    <div class="topbar-title"><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Dashboard' ?></div>
    <div class="topbar-right">
      <a href="<?= SITE_URL ?>" target="_blank" class="preview-btn">
        <svg viewBox="0 0 24 24" fill="none" width="15" height="15"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6M15 3h6v6M10 14L21 3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        Live Preview
      </a>
      <div class="admin-user">
        <svg viewBox="0 0 24 24" fill="none" width="16" height="16"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        <?= htmlspecialchars($admin['name'] ?: $admin['username']) ?>
        <span class="role-badge"><?= htmlspecialchars($admin['role']) ?></span>
      </div>
    </div>
  </header>
  <div class="admin-content">
