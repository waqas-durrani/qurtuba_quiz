<?php
// api.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';

// CORS (optional if same origin)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

$action = $_GET['action'] ?? 'list';

// Utility: shuffle associative array list consistently in PHP
function shuffle_assoc_list(&$arr) {
  if (!is_array($arr)) return;
  shuffle($arr);
}

if ($action === 'list') {
  // Return ALL questions (shuffled). Frontend will paginate locally.
  $stmt = $pdo->query("SELECT id, question_text, option_a, option_b, option_c, option_d, answer FROM questions ORDER BY id ASC");
  $rows = $stmt->fetchAll();
  shuffle_assoc_list($rows);
  echo json_encode(['questions' => $rows, 'count' => count($rows)]);
  exit;
}

if ($action === 'count') {
  $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM questions");
  $row = $stmt->fetch();
  echo json_encode(['count' => (int)$row['cnt']]);
  exit;
}

// Basic single question by index (after shuffle) could be added, but we keep it simple.
// Unknown action:
http_response_code(400);
echo json_encode(['error' => 'Unknown action']);
