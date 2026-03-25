<?php
/**
 * AJAX API endpoint — returns JSON
 * Used by admin panel for dynamic subcategory loading
 */
header('Content-Type: application/json');
require_once __DIR__ . '/helpers.php';
require_login();

$action = $_GET['action'] ?? '';

switch ($action) {
    // GET /admin/api.php?action=subcategories&parent_id=2
    case 'subcategories':
        $parent_id = (int)($_GET['parent_id'] ?? 0);
        if ($parent_id <= 0) { echo json_encode([]); exit; }
        echo json_encode(get_subcategories($parent_id));
        break;

    // GET /admin/api.php?action=toggle_featured&id=5
    case 'toggle_featured':
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) { echo json_encode(['ok' => false]); exit; }
        toggle_featured($id);
        echo json_encode(['ok' => true]);
        break;

    // GET /admin/api.php?action=toggle_publish&id=3
    case 'toggle_publish':
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) { echo json_encode(['ok' => false]); exit; }
        toggle_publish($id);
        echo json_encode(['ok' => true]);
        break;

    default:
        http_response_code(400);
        echo json_encode(['error' => 'Unknown action']);
}
