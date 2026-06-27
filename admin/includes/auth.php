<?php
require_once __DIR__ . '/functions.php';
if (session_status()===PHP_SESSION_NONE)
    session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Strict','use_strict_mode'=>true]);

function isLoggedIn() {
    if (!isset($_SESSION['admin_id'],$_SESSION['last_activity'])) return false;
    if (time()-$_SESSION['last_activity'] > SESSION_TIMEOUT) { session_destroy(); return false; }
    $_SESSION['last_activity'] = time(); return true;
}
function requireLogin() {
    if (!isLoggedIn()) { header('Location: '.ADMIN_URL.'login.php'); exit; }
}
function adminLogin($username, $password) {
    $ip  = $_SERVER['REMOTE_ADDR']??'0';
    $key = 'la_'.md5($ip);
    if (!isset($_SESSION[$key])) $_SESSION[$key]=['c'=>0,'t'=>time()];
    if (time()-$_SESSION[$key]['t'] > RATE_LIMIT_WINDOW) $_SESSION[$key]=['c'=>0,'t'=>time()];
    if ($_SESSION[$key]['c'] >= RATE_LIMIT_ATTEMPTS) return ['success'=>false,'message'=>'Too many attempts. Try again in 15 minutes.'];
    $user = db()->fetchOne('SELECT * FROM admin_users WHERE username=? AND is_active=1',[$username]);
    if (!$user) { $_SESSION[$key]['c']++; return ['success'=>false,'message'=>'Invalid Username or Password']; }
    $valid = password_verify($password, $user['password']);
    if (!$valid && $password===ADMIN_PASSWORD && $username===ADMIN_USERNAME) $valid=true;
    if (!$valid) { $_SESSION[$key]['c']++; return ['success'=>false,'message'=>'Invalid Username or Password']; }
    session_regenerate_id(true);
    $_SESSION['admin_id']=$user['id']; $_SESSION['admin_user']=$user['username'];
    $_SESSION['admin_name']=$user['full_name']; $_SESSION['admin_role']=$user['role'];
    $_SESSION['last_activity']=time(); $_SESSION[$key]=['c'=>0,'t'=>time()];
    db()->update('admin_users',['last_login'=>date('Y-m-d H:i:s')],'id=?',[$user['id']]);
    logActivity('login','auth','Admin logged in');
    return ['success'=>true];
}
function adminLogout() {
    logActivity('logout','auth','Admin logged out');
    session_destroy(); header('Location: '.ADMIN_URL.'login.php'); exit;
}
function logActivity($action,$module,$details='') {
    if (!isset($_SESSION['admin_id'])) return;
    db()->insert('activity_logs',['user_id'=>$_SESSION['admin_id'],'action'=>$action,'module'=>$module,'details'=>$details,'ip_address'=>$_SERVER['REMOTE_ADDR']??'']);
}
function generateCsrf() {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) $_SESSION[CSRF_TOKEN_NAME]=bin2hex(random_bytes(32));
    return $_SESSION[CSRF_TOKEN_NAME];
}
function verifyCsrf($t) { return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME],$t); }
function currentAdmin() { return ['id'=>$_SESSION['admin_id']??null,'username'=>$_SESSION['admin_user']??'','name'=>$_SESSION['admin_name']??'','role'=>$_SESSION['admin_role']??'']; }
