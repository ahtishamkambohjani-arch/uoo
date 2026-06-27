<?php
/**
 * Database Configuration for Main Website
 * Connects to Admin Panel Database
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'uo_admin');
define('DB_CHARSET', 'utf8mb4');

// Create database connection
function getDBConnection() {
    static $conn = null;
    
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($conn->connect_error) {
            error_log("Database connection failed: " . $conn->connect_error);
            return null;
        }
        
        $conn->set_charset(DB_CHARSET);
    }
    
    return $conn;
}

// Fetch all records from a table with optional conditions
function fetchAll($table, $where = '1=1', $orderBy = 'id DESC', $limit = null) {
    $conn = getDBConnection();
    if (!$conn) return [];
    
    $sql = "SELECT * FROM `$table` WHERE $where ORDER BY $orderBy";
    if ($limit) $sql .= " LIMIT $limit";
    
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// Fetch single record
function fetchOne($table, $where, $orderBy = 'id DESC') {
    $conn = getDBConnection();
    if (!$conn) return null;
    
    $sql = "SELECT * FROM `$table` WHERE $where ORDER BY $orderBy LIMIT 1";
    $result = $conn->query($sql);
    return $result ? $result->fetch_assoc() : null;
}

// Get setting value
function getSetting($key, $default = '') {
    $conn = getDBConnection();
    if (!$conn) return $default;
    
    $key = $conn->real_escape_string($key);
    $result = $conn->query("SELECT setting_value FROM settings WHERE setting_key='$key' LIMIT 1");
    
    if ($result && $row = $result->fetch_assoc()) {
        return $row['setting_value'];
    }
    
    return $default;
}

// Safely escape output
function esc($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

// Format date
function formatDate($date, $format = 'd M Y') {
    return $date ? date($format, strtotime($date)) : '';
}

// Truncate text
function truncate($text, $length = 150) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}
?>
