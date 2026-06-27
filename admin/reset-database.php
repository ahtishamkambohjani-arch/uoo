<?php
/**
 * Database Reset Script - Clean and Fresh Setup
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'uo_admin');

echo '<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Database Reset - UO Admin Panel</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { 
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.container {
    background: white;
    border-radius: 12px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    max-width: 600px;
    width: 100%;
    padding: 40px;
}
h1 { color: #0B2547; margin-bottom: 10px; font-size: 28px; }
.subtitle { color: #64748b; margin-bottom: 30px; font-size: 14px; }
.step {
    padding: 15px;
    margin: 10px 0;
    border-radius: 8px;
    border-left: 4px solid #e2e8f0;
    background: #f8fafc;
}
.step.success { background: #ecfdf5; border-color: #10b981; color: #065f46; }
.step.error { background: #fef2f2; border-color: #ef4444; color: #991b1b; }
.step.info { background: #eff6ff; border-color: #3b82f6; color: #1e40af; }
.btn {
    display: inline-block;
    padding: 12px 24px;
    background: #0B2547;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    margin-top: 20px;
    font-weight: 600;
}
.btn:hover { background: #1e3a5f; }
</style>
</head>
<body>
<div class="container">
    <h1>🔄 Database Reset</h1>
    <p class="subtitle">Clean and Fresh Setup</p>';

$success = true;
$messages = [];

try {
    $messages[] = ['type' => 'info', 'text' => '📡 Connecting to MySQL server...'];
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    $messages[] = ['type' => 'success', 'text' => '✅ Connected to MySQL successfully!'];

    // Drop existing database
    $messages[] = ['type' => 'info', 'text' => '🗑️ Dropping old database if exists...'];
    $conn->query("DROP DATABASE IF EXISTS " . DB_NAME);
    $messages[] = ['type' => 'success', 'text' => '✅ Old database removed!'];

    // Create fresh database
    $messages[] = ['type' => 'info', 'text' => '🗄️ Creating fresh database...'];
    $conn->query("CREATE DATABASE " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $conn->select_db(DB_NAME);
    $messages[] = ['type' => 'success', 'text' => '✅ Fresh database created!'];

    // Read and execute SQL file
    $messages[] = ['type' => 'info', 'text' => '📂 Reading database schema...'];
    $sqlFile = __DIR__ . '/db/database.sql';
    
    if (!file_exists($sqlFile)) {
        throw new Exception("SQL file not found: " . $sqlFile);
    }
    
    $sql = file_get_contents($sqlFile);
    $messages[] = ['type' => 'success', 'text' => '✅ Schema file loaded!'];

    // Execute SQL
    $messages[] = ['type' => 'info', 'text' => '⚙️ Creating tables and importing data...'];
    $conn->multi_query($sql);
    do {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->more_results() && $conn->next_result());
    
    $messages[] = ['type' => 'success', 'text' => '✅ Tables and default data created!'];

    // Create admin user with proper password hash
    $messages[] = ['type' => 'info', 'text' => '👤 Creating admin user...'];
    $username = '3killers';
    $password = 'patnership';
    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
    
    $conn->query("DELETE FROM admin_users WHERE username='$username'");
    $conn->query("INSERT INTO admin_users (username, password, full_name, role, is_active) VALUES ('$username', '$passwordHash', 'Super Admin', 'super_admin', 1)");
    $messages[] = ['type' => 'success', 'text' => '✅ Admin user created successfully!'];

    // Verify
    $messages[] = ['type' => 'info', 'text' => '🔍 Verifying installation...'];
    $result = $conn->query("SELECT * FROM admin_users WHERE username='$username'");
    
    if ($result && $result->num_rows > 0) {
        $messages[] = ['type' => 'success', 'text' => '✅ Admin user verified! Setup complete!'];
    } else {
        throw new Exception('Admin user verification failed!');
    }
    
    $conn->close();

} catch (Exception $e) {
    $success = false;
    $messages[] = ['type' => 'error', 'text' => '❌ Error: ' . $e->getMessage()];
}

foreach ($messages as $msg) {
    echo '<div class="step ' . $msg['type'] . '">' . $msg['text'] . '</div>';
}

if ($success) {
    echo '
    <div class="step success" style="margin-top: 20px;">
        <strong>🎉 Fresh Installation Complete!</strong><br>
        Database has been reset and admin user is ready.
        <br><br>
        <strong>Username:</strong> 3killers<br>
        <strong>Password:</strong> patnership
    </div>
    
    <a href="login.php" class="btn">Go to Login Page →</a>
    ';
} else {
    echo '
    <div class="step error" style="margin-top: 20px;">
        <strong>❌ Reset Failed</strong><br>
        Please check the error messages above.
    </div>
    
    <a href="reset-database.php" class="btn" style="background: #ef4444;">Retry Reset</a>
    ';
}

echo '
</div>
</body>
</html>';
?>
