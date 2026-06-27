<?php
$pageTitle = 'User Management';
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

// Only super_admin can manage users
if (currentAdmin()['role'] !== 'super_admin') {
    echo '<div class="card"><p style="color:var(--danger)">Access denied. Super Admin only.</p></div>';
    require_once 'includes/footer.php'; exit;
}

$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);
$msg    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) { $msg = 'error:Invalid request.'; }
    else {
        $act = $_POST['form_action'] ?? '';
        if ($act === 'create') {
            $uname = sanitize($_POST['username'] ?? '');
            $pass  = $_POST['password'] ?? '';
            $role  = $_POST['role'] ?? 'editor';
            $fname = sanitize($_POST['full_name'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            if (strlen($pass) < 6) { $msg = 'error:Password must be at least 6 characters.'; }
            else {
                $exists = db()->fetchOne('SELECT id FROM admin_users WHERE username=?', [$uname]);
                if ($exists) { $msg = 'error:Username already exists.'; }
                else {
                    db()->insert('admin_users', ['username'=>$uname,'password'=>password_hash($pass,PASSWORD_BCRYPT),'full_name'=>$fname,'email'=>$email,'role'=>$role,'is_active'=>1]);
                    logActivity('create','users',"Created user: $uname");
                    $msg = 'success:User created successfully!';
                    $action = 'list';
                }
            }
        } elseif ($act === 'change_password') {
            $pass = $_POST['password'] ?? '';
            if (strlen($pass) < 6) { $msg = 'error:Password must be at least 6 characters.'; }
            else {
                db()->update('admin_users', ['password'=>password_hash($pass,PASSWORD_BCRYPT)], 'id=?', [$id]);
                logActivity('update','users',"Changed password for user ID: $id");
                $msg = 'success:Password changed!';
                $action = 'list';
            }
        } elseif ($act === 'toggle_active') {
            $status = (int)($_POST['status'] ?? 0);
            db()->update('admin_users', ['is_active'=>$status], 'id=?', [$id]);
            logActivity('update','users',"Toggled user ID: $id status: $status");
            $msg = 'success:User status updated!';
        } elseif ($act === 'delete') {
            if ($id == currentAdmin()['id']) { $msg = 'error:Cannot delete your own account.'; }
            else { db()->delete('admin_users', 'id=?', [$id]); logActivity('delete','users',"Deleted user ID: $id"); $msg = 'success:User deleted!'; }
        }
    }
}

$list = db()->fetchAll('SELECT * FROM admin_users ORDER BY created_at DESC');
$row  = $id ? db()->fetchOne('SELECT * FROM admin_users WHERE id=?', [$id]) : null;
$csrf = generateCsrf();
require_once 'includes/header.php';
?>
<?php if ($msg): ?>
<div class="admin-toast show alert-auto <?= str_starts_with($msg,'success')?'success':'error' ?>" style="position:relative;transform:none;opacity:1;margin-bottom:16px"><?= htmlspecialchars(substr($msg,strpos($msg,':')+1)) ?></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
<!-- Create User -->
<div class="card">
  <div class="card-header"><span class="card-title">Create New User</span></div>
  <form method="POST">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <input type="hidden" name="form_action" value="create">
    <div class="form-group"><label class="form-label">Full Name</label><input type="text" name="full_name" class="form-control" required></div>
    <div class="form-group"><label class="form-label">Username *</label><input type="text" name="username" class="form-control" required></div>
    <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
    <div class="form-group"><label class="form-label">Password *</label><input type="password" name="password" class="form-control" required minlength="6"></div>
    <div class="form-group"><label class="form-label">Role</label>
      <select name="role" class="form-control filter-select" style="width:100%">
        <option value="editor">Editor</option>
        <option value="moderator">Moderator</option>
        <option value="super_admin">Super Admin</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary">Create User</button>
  </form>
</div>

<!-- Change Password -->
<?php if ($row): ?>
<div class="card">
  <div class="card-header"><span class="card-title">Change Password: <?= htmlspecialchars($row['username']) ?></span></div>
  <form method="POST">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
    <input type="hidden" name="form_action" value="change_password">
    <div class="form-group"><label class="form-label">New Password</label><input type="password" name="password" class="form-control" required minlength="6"></div>
    <button type="submit" class="btn btn-gold">Change Password</button>
    <a href="users.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>
<?php endif; ?>
</div>

<!-- Users List -->
<div class="card" style="margin-top:24px">
  <div class="card-header"><span class="card-title">All Admin Users (<?= count($list) ?>)</span></div>
  <div class="table-wrap"><table>
    <thead><tr><th>#</th><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Last Login</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($list as $i=>$u): ?>
    <tr>
      <td><?= $i+1 ?></td>
      <td><?= htmlspecialchars($u['full_name']??'-') ?></td>
      <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
      <td><?= htmlspecialchars($u['email']??'-') ?></td>
      <td><span class="badge <?= $u['role']==='super_admin'?'badge-danger':($u['role']==='editor'?'badge-info':'badge-warning') ?>"><?= ucfirst(str_replace('_',' ',$u['role'])) ?></span></td>
      <td><?= $u['last_login'] ? date('d M Y H:i',strtotime($u['last_login'])) : 'Never' ?></td>
      <td><?= $u['is_active']?'<span class="badge badge-success">Active</span>':'<span class="badge badge-danger">Inactive</span>' ?></td>
      <td>
        <a href="users.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-secondary">Change Pass</a>
        <?php if ($u['id'] != currentAdmin()['id']): ?>
        <form method="POST" style="display:inline">
          <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
          <input type="hidden" name="form_action" value="delete">
          <button type="submit" onclick="return confirm('Delete this user?')" class="btn btn-sm btn-danger">Delete</button>
        </form>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<?php require_once 'includes/footer.php'; ?>
