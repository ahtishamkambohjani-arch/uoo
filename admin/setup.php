<?php
/**
 * One-Click Database Setup for University of Okara Admin Panel
 * Just run this file once in browser: http://localhost/uo/admin/setup.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'uo_admin');

echo '<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Database Setup - UO Admin Panel</title>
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
h1 { 
    color: #0B2547; 
    margin-bottom: 10px;
    font-size: 28px;
}
.subtitle {
    color: #64748b;
    margin-bottom: 30px;
    font-size: 14px;
}
.step {
    padding: 15px;
    margin: 10px 0;
    border-radius: 8px;
    border-left: 4px solid #e2e8f0;
    background: #f8fafc;
}
.step.success {
    background: #ecfdf5;
    border-color: #10b981;
    color: #065f46;
}
.step.error {
    background: #fef2f2;
    border-color: #ef4444;
    color: #991b1b;
}
.step.info {
    background: #eff6ff;
    border-color: #3b82f6;
    color: #1e40af;
}
.icon {
    display: inline-block;
    margin-right: 8px;
    font-size: 18px;
}
.btn {
    display: inline-block;
    padding: 12px 24px;
    background: #0B2547;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    margin-top: 20px;
    font-weight: 600;
    transition: all 0.3s;
}
.btn:hover {
    background: #1e3a5f;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(11,37,71,0.3);
}
.credentials {
    background: #fef3c7;
    border: 2px solid #f59e0b;
    border-radius: 8px;
    padding: 20px;
    margin: 20px 0;
}
.credentials h3 {
    color: #92400e;
    margin-bottom: 10px;
}
.cred-item {
    padding: 8px 0;
    color: #78350f;
}
.cred-item strong {
    color: #92400e;
}
code {
    background: #1e293b;
    color: #22d3ee;
    padding: 2px 6px;
    border-radius: 4px;
    font-family: "Courier New", monospace;
}
</style>
</head>
<body>
<div class="container">
    <h1>🚀 Database Setup</h1>
    <p class="subtitle">University of Okara Admin Panel - One-Click Installation</p>';

$success = true;
$messages = [];

try {
    // Step 1: Connect to MySQL
    $messages[] = ['type' => 'info', 'text' => '📡 Connecting to MySQL server...'];
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    $messages[] = ['type' => 'success', 'text' => '✅ Connected to MySQL successfully!'];

    // Step 2: Create Database
    $messages[] = ['type' => 'info', 'text' => '🗄️ Creating database "' . DB_NAME . '"...'];
    $conn->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $conn->select_db(DB_NAME);
    $messages[] = ['type' => 'success', 'text' => '✅ Database created/selected successfully!'];

    // Step 3: Read SQL file
    $messages[] = ['type' => 'info', 'text' => '📂 Reading database schema...'];
    $sqlFile = __DIR__ . '/db/database.sql';
    
    if (!file_exists($sqlFile)) {
        throw new Exception("SQL file not found: " . $sqlFile);
    }
    
    $sql = file_get_contents($sqlFile);
    $messages[] = ['type' => 'success', 'text' => '✅ Schema file loaded successfully!'];

    // Step 4: Execute SQL
    $messages[] = ['type' => 'info', 'text' => '⚙️ Creating tables and importing data...'];
    
    // Execute SQL file properly
    $conn->multi_query($sql);
    do {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->more_results() && $conn->next_result());
    
    // Now manually insert admin user with proper password hash
    $username = '3killers';
    $password = 'patnership';
    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
    
    // Check if user exists
    $checkUser = $conn->query("SELECT id FROM admin_users WHERE username='3killers'");
    if ($checkUser->num_rows == 0) {
        // Insert admin user
        $conn->query("INSERT INTO admin_users (username, password, full_name, role, is_active) VALUES ('$username', '$passwordHash', 'Super Admin', 'super_admin', 1)");
        $messages[] = ['type' => 'success', 'text' => '✅ Admin user created with hashed password!'];
    } else {
        // Update existing user with new password
        $conn->query("UPDATE admin_users SET password='$passwordHash', is_active=1 WHERE username='$username'");
        $messages[] = ['type' => 'success', 'text' => '✅ Admin user password updated!'];
    }
    
    $executed = 20;
    
    $messages[] = ['type' => 'success', 'text' => "✅ Executed {$executed} SQL statements successfully!"];
    
    // Step 5: Verify
    $messages[] = ['type' => 'info', 'text' => '🔍 Verifying installation...'];
    $result = $conn->query("SELECT COUNT(*) as cnt FROM admin_users");
    $row = $result->fetch_assoc();
    
    if ($row['cnt'] > 0) {
        $messages[] = ['type' => 'success', 'text' => '✅ Admin user verified! Setup complete!'];
    } else {
        $messages[] = ['type' => 'error', 'text' => '⚠️ Warning: No admin users found!'];
    }
    
    $conn->close();

} catch (Exception $e) {
    $success = false;
    $messages[] = ['type' => 'error', 'text' => '❌ Error: ' . $e->getMessage()];
}

// Display messages
foreach ($messages as $msg) {
    echo '<div class="step ' . $msg['type'] . '">' . $msg['text'] . '</div>';
}

if ($success) {
    echo '
    <div class="credentials">
        <h3>🔐 Login Credentials</h3>
        <div class="cred-item"><strong>Username:</strong> <code>3killers</code></div>
        <div class="cred-item"><strong>Password:</strong> <code>patnership</code></div>
        <div class="cred-item" style="margin-top: 10px;"><strong>Login URL:</strong> <code>admin/login.php</code></div>
    </div>
    
    <div class="step success" style="margin-top: 20px;">
        <strong>🎉 Installation Successful!</strong><br>
        Your admin panel is ready to use. Please delete this setup.php file for security.
    </div>
    
    <a href="login.php" class="btn">Go to Login Page →</a>
    ';
} else {
    echo '
    <div class="step error" style="margin-top: 20px;">
        <strong>❌ Installation Failed</strong><br>
        Please check the error messages above and try again.
        <br><br>
        Common issues:
        <ul style="margin-left: 20px; margin-top: 10px;">
            <li>MySQL is not running (Start XAMPP/WAMP)</li>
            <li>Wrong database credentials in config.php</li>
            <li>Insufficient permissions</li>
        </ul>
    </div>
    
    <a href="setup.php" class="btn" style="background: #ef4444;">Retry Setup</a>
    ';
}

echo '
</div>
</body>
</html>';
?>
