<?php
require_once __DIR__ . '/db.php';

function getSetting($key, $default = '') {
    $r = db()->fetchOne('SELECT setting_value FROM settings WHERE setting_key=?', [$key]);
    return $r ? $r['setting_value'] : $default;
}
function updateSetting($key, $value) {
    $e = db()->fetchOne('SELECT id FROM settings WHERE setting_key=?', [$key]);
    if ($e) db()->update('settings', ['setting_value'=>$value], 'setting_key=?', [$key]);
    else    db()->insert('settings', ['setting_key'=>$key,'setting_value'=>$value,'setting_group'=>'general']);
}
function getAllSettings($group = null) {
    $rows = $group
        ? db()->fetchAll('SELECT setting_key,setting_value FROM settings WHERE setting_group=?', [$group])
        : db()->fetchAll('SELECT setting_key,setting_value FROM settings');
    $out = []; foreach ($rows as $r) $out[$r['setting_key']] = $r['setting_value']; return $out;
}
function uploadFile($file, $types = null, $sub = '') {
    if (empty($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) return null;
    if ($file['size'] > MAX_FILE_SIZE) return ['error'=>'File too large (max 10MB)'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = $types ?? array_merge(ALLOWED_IMAGES, ALLOWED_DOCS);
    if (!in_array($ext, $allowed)) return ['error'=>'File type not allowed'];
    $dir = UPLOAD_DIR . ($sub ? rtrim($sub,'/').'/' : '');
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $fn = uniqid().'_'.preg_replace('/[^a-zA-Z0-9._-]/','_', basename($file['name']));
    if (!move_uploaded_file($file['tmp_name'], $dir.$fn)) return ['error'=>'Upload failed'];
    return UPLOAD_URL.($sub ? rtrim($sub,'/').'/' : '').$fn;
}
function sanitize($s)    { return htmlspecialchars(strip_tags(trim($s)), ENT_QUOTES, 'UTF-8'); }
function sanitizeHtml($s){ return strip_tags(trim($s),'<p><br><strong><em><ul><ol><li><h2><h3><h4><a><img><blockquote><span><div><table><tr><td><th>'); }
function slugify($s)     { return trim(preg_replace('/-+/','-',preg_replace('/[^a-z0-9-]/','_',strtolower(trim($s)))),'-'); }
function jsonResponse($d,$c=200){ http_response_code($c); header('Content-Type: application/json'); echo json_encode($d); exit; }
function redirect($u)    { header('Location: '.$u); exit; }
function timeAgo($dt)    { $d=time()-strtotime($dt); if($d<60) return 'just now'; if($d<3600) return floor($d/60).'m ago'; if($d<86400) return floor($d/3600).'h ago'; return date('d M Y',strtotime($dt)); }
function countTable($t,$w='1=1'){ $r=db()->fetchOne("SELECT COUNT(*) c FROM `$t` WHERE $w"); return $r?(int)$r['c']:0; }
function trackVisitor()  { db()->insert('visitors',['ip_address'=>$_SERVER['REMOTE_ADDR']??'','page'=>$_SERVER['REQUEST_URI']??'/']); db()->execute("UPDATE settings SET setting_value=setting_value+1 WHERE setting_key='visitors_count'"); }
