<?php
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

// Handle AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) jsonResponse(['success'=>false,'message'=>'Invalid CSRF token']);
    $action = $_POST['action'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);
    $module = $_POST['module'] ?? '';

    $tables = [
        'announcements'=>'announcements','news'=>'news','research'=>'research',
        'departments'=>'departments','faculty'=>'faculty_members','gallery'=>'gallery',
        'events'=>'events','notices'=>'notices','downloads'=>'downloads',
        'achievements'=>'achievements','sliders'=>'sliders','users'=>'admin_users',
        'feature_boxes'=>'feature_boxes',
    ];

    if ($action === 'delete' && $id && isset($tables[$module])) {
        db()->delete($tables[$module], 'id=?', [$id]);
        logActivity('delete', $module, "Deleted ID: $id");
        jsonResponse(['success'=>true]);
    }

    if ($action === 'toggle_status' && $id && isset($tables[$module])) {
        $status = (int)($_POST['status'] ?? 0);
        $col    = in_array($module, ['gallery','departments','faculty']) ? 'is_active' : 'is_published';
        db()->update($tables[$module], [$col=>$status], 'id=?', [$id]);
        logActivity('toggle_status', $module, "ID: $id status: $status");
        jsonResponse(['success'=>true]);
    }

    if ($action === 'update_order' && $id && isset($tables[$module])) {
        $order = (int)($_POST['order'] ?? 0);
        db()->update($tables[$module], ['display_order'=>$order], 'id=?', [$id]);
        jsonResponse(['success'=>true]);
    }

    if ($action === 'toggle_pin' && $id) {
        $pin = (int)($_POST['pin'] ?? 0);
        $tbl = $module === 'notices' ? 'notices' : 'announcements';
        db()->update($tbl, ['is_pinned'=>$pin], 'id=?', [$id]);
        jsonResponse(['success'=>true]);
    }

    jsonResponse(['success'=>false,'message'=>'Unknown action']);
}
