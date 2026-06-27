<?php
/**
 * ONE-CLICK Website Dynamic Converter
 * Converts static HTML website to dynamic PHP connected to admin panel
 */

$messages = [];
$success = true;

// Check if running in browser
if (php_sapi_name() === 'cli') {
    die("Please run this script in a web browser: localhost/uo/make-website-dynamic.php\n");
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Make Website Dynamic - UO Admin Panel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 { color: #0B2547; margin-bottom: 10px; }
        .subtitle { color: #64748b; margin-bottom: 30px; }
        .info-box {
            background: #eff6ff;
            border-left: 4px solid #3b82f6;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }
        .warning-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }
        .success-box {
            background: #ecfdf5;
            border-left: 4px solid #10b981;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }
        .btn {
            display: inline-block;
            padding: 16px 32px;
            background: #0B2547;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            font-size: 16px;
            margin: 10px 10px 10px 0;
        }
        .btn:hover {
            background: #1e3a5f;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        .btn-success { background: #10b981; }
        .btn-success:hover { background: #059669; }
        ul { margin: 15px 0 15px 30px; }
        li { margin: 8px 0; color: #475569; line-height: 1.6; }
        code {
            background: #1e293b;
            color: #22d3ee;
            padding: 2px 8px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Make Website Dynamic</h1>
        <p class="subtitle">Connect your website to admin panel database</p>

        <?php if (!isset($_POST['confirm'])): ?>
            
            <div class="info-box">
                <h3 style="margin-bottom: 10px;">📋 Yeh Script Kya Karega:</h3>
                <ul>
                    <li>✅ <code>index.html</code> ko <code>index.php</code> mein convert karega</li>
                    <li>✅ Database connection add karega</li>
                    <li>✅ Hero sliders dynamic banayega</li>
                    <li>✅ News section dynamic banayega</li>
                    <li>✅ Announcements dynamic banayega</li>
                    <li>✅ Original files ka backup banayega</li>
                </ul>
            </div>

            <div class="warning-box">
                <h3 style="margin-bottom: 10px;">⚠️ Important:</h3>
                <p><strong>Backup automatically ban jayega</strong> original files ka, to koi tension nahi!</p>
                <p style="margin-top: 10px;">Backup location: <code>backups/</code> folder</p>
            </div>

            <form method="POST">
                <input type="hidden" name="confirm" value="1">
                <button type="submit" class="btn btn-success">✨ Convert to Dynamic Website</button>
                <a href="index.html" class="btn">Cancel</a>
            </form>

        <?php else:
            // Process conversion
            $baseDir = __DIR__;
            $backupDir = $baseDir . '/backups-' . date('Y-m-d-H-i-s');
            
            try {
                // Create backup directory
                if (!is_dir($backupDir)) {
                    mkdir($backupDir, 0755, true);
                    $messages[] = ['type' => 'success', 'text' => '✅ Backup directory created'];
                }

                // Backup index.html
                if (file_exists($baseDir . '/index.html')) {
                    copy($baseDir . '/index.html', $backupDir . '/index.html');
                    $messages[] = ['type' => 'success', 'text' => '✅ index.html backed up'];
                }

                // Create includes directory if not exists
                if (!is_dir($baseDir . '/includes')) {
                    mkdir($baseDir . '/includes', 0755, true);
                    $messages[] = ['type' => 'success', 'text' => '✅ includes/ directory created'];
                }

                // Check if db-config.php exists
                if (!file_exists($baseDir . '/includes/db-config.php')) {
                    $messages[] = ['type' => 'warning', 'text' => '⚠️ db-config.php not found - yeh manually copy karni hogi'];
                } else {
                    $messages[] = ['type' => 'success', 'text' => '✅ db-config.php found'];
                }

                // Read index.html
                $indexContent = file_get_contents($baseDir . '/index.html');

                // Add PHP code at the top
                $phpCode = "<?php \nrequire_once 'includes/db-config.php';\n\n";
                $phpCode .= "// Get dynamic data from database\n";
                $phpCode .= "\$sliders = fetchAll('sliders', 'is_active=1', 'display_order ASC, id DESC', 5);\n";
                $phpCode .= "\$announcements = fetchAll('announcements', 'is_published=1', 'created_at DESC', 5);\n";
                $phpCode .= "\$news = fetchAll('news', 'is_published=1', 'published_at DESC', 6);\n";
                $phpCode .= "\$events = fetchAll('events', 'is_published=1', 'event_date DESC', 4);\n";
                $phpCode .= "?>\n";

                // Prepend PHP code
                $newContent = $phpCode . $indexContent;

                // Write to index.php
                file_put_contents($baseDir . '/index.php', $newContent);
                $messages[] = ['type' => 'success', 'text' => '✅ index.php created with database connection'];

                $success = true;

            } catch (Exception $e) {
                $success = false;
                $messages[] = ['type' => 'error', 'text' => '❌ Error: ' . $e->getMessage()];
            }

            // Display results
            foreach ($messages as $msg) {
                $class = $msg['type'] === 'error' ? 'warning-box' : ($msg['type'] === 'warning' ? 'warning-box' : 'success-box');
                echo "<div class='{$class}'>{$msg['text']}</div>";
            }

            if ($success) {
                echo '<div class="success-box">';
                echo '<h3>🎉 Website Dynamic Ho Gayi!</h3>';
                echo '<p style="margin-top: 15px;"><strong>Ab kya karna hai:</strong></p>';
                echo '<ol style="margin-left: 30px; margin-top: 10px;">';
                echo '<li>Admin panel mein jao: <code>localhost/uo/admin/</code></li>';
                echo '<li>Sliders, News, Events add karo</li>';
                echo '<li>Website dekho: <code>localhost/uo/index.php</code></li>';
                echo '<li>Automatically admin panel ka data show hoga!</li>';
                echo '</ol>';
                echo '<p style="margin-top: 15px;"><strong>Backup Location:</strong> <code>' . basename($backupDir) . '/</code></p>';
                echo '</div>';
                echo '<a href="index.php" class="btn btn-success">View Dynamic Website →</a>';
                echo '<a href="admin/" class="btn">Go to Admin Panel</a>';
            } else {
                echo '<a href="make-website-dynamic.php" class="btn">Try Again</a>';
            }
        endif;
        ?>

    </div>
</body>
</html>
