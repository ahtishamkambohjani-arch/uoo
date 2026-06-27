<?php
/**
 * Dynamic API for Frontend
 * Returns JSON data from database for frontend pages
 */
require_once __DIR__ . '/admin/config.php';
require_once __DIR__ . '/admin/includes/db.php';
require_once __DIR__ . '/admin/includes/functions.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$type = $_GET['type'] ?? '';

switch ($type) {
    case 'settings':
        echo json_encode(getAllSettings());
        break;
    case 'sliders':
        echo json_encode(db()->fetchAll('SELECT * FROM sliders WHERE is_active=1 ORDER BY display_order ASC'));
        break;
    case 'announcements':
        $now = date('Y-m-d H:i:s');
        echo json_encode(db()->fetchAll("SELECT * FROM announcements WHERE is_published=1 AND (scheduled_at IS NULL OR scheduled_at<=?) AND (expires_at IS NULL OR expires_at>=?) ORDER BY is_pinned DESC, created_at DESC LIMIT 10", [$now,$now]));
        break;
    case 'news':
        echo json_encode(db()->fetchAll('SELECT * FROM news WHERE is_published=1 ORDER BY published_at DESC LIMIT 10'));
        break;
    case 'events':
        echo json_encode(db()->fetchAll('SELECT * FROM events WHERE is_published=1 ORDER BY event_date ASC'));
        break;
    case 'notices':
        $now = date('Y-m-d H:i:s');
        echo json_encode(db()->fetchAll("SELECT * FROM notices WHERE is_published=1 AND (expires_at IS NULL OR expires_at>=?) ORDER BY is_pinned DESC, created_at DESC LIMIT 10", [$now]));
        break;
    case 'gallery':
        echo json_encode(db()->fetchAll('SELECT * FROM gallery WHERE is_active=1 ORDER BY display_order ASC, created_at DESC'));
        break;
    case 'research':
        echo json_encode(db()->fetchAll('SELECT * FROM research WHERE is_published=1 ORDER BY created_at DESC LIMIT 10'));
        break;
    case 'faculty':
        echo json_encode(db()->fetchAll('SELECT f.*,d.name dept_name FROM faculty_members f LEFT JOIN departments d ON f.department_id=d.id WHERE f.is_active=1 ORDER BY f.display_order ASC'));
        break;
    case 'departments':
        echo json_encode(db()->fetchAll('SELECT * FROM departments WHERE is_active=1 ORDER BY display_order ASC'));
        break;
    case 'achievements':
        echo json_encode(db()->fetchAll('SELECT * FROM achievements WHERE is_published=1 ORDER BY date DESC LIMIT 10'));
        break;
    case 'downloads':
        echo json_encode(db()->fetchAll('SELECT * FROM downloads WHERE is_active=1 ORDER BY category ASC, created_at DESC'));
        break;
    case 'track':
        trackVisitor();
        echo json_encode(['success'=>true]);
        break;
    default:
        echo json_encode(['error'=>'Invalid type']);
}
