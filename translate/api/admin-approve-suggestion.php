<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/auth.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
  http_response_code(405);
  echo json_encode(['error' => true, 'message' => 'POST required.']);
  exit;
}

require_admin();
require_csrf();

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$suggestionId = (int) ($input['suggestion_id'] ?? 0);

if ($suggestionId <= 0) {
  http_response_code(400);
  echo json_encode(['error' => true, 'message' => 'suggestion_id is required.']);
  exit;
}

$pdo = null;
try {
  $pdo = get_pdo();
  $pdo->beginTransaction();

  $lockStmt = $pdo->prepare('SELECT id, translation_key_id, locale_code, status FROM translation_suggestions WHERE id = ? FOR UPDATE');
  $lockStmt->execute([$suggestionId]);
  $suggestion = $lockStmt->fetch();

  if (!$suggestion) {
    $pdo->rollBack();
    http_response_code(404);
    echo json_encode(['error' => true, 'message' => 'Suggestion not found.']);
    exit;
  }
  if ($suggestion['status'] !== 'pending') {
    $pdo->rollBack();
    http_response_code(409);
    echo json_encode(['error' => true, 'message' => 'This suggestion has already been resolved.']);
    exit;
  }

  // Same outcome as crossing auto_accept_threshold in vote.php: the current
  // accepted translation (if any) is superseded, this one becomes accepted.
  // Other pending suggestions for the key/locale stay pending as follow-ups.
  $pdo->prepare("
    UPDATE translation_suggestions SET status = 'superseded', decided_at = now()
    WHERE translation_key_id = ? AND locale_code = ? AND status = 'accepted'
  ")->execute([$suggestion['translation_key_id'], $suggestion['locale_code']]);

  $pdo->prepare("UPDATE translation_suggestions SET status = 'accepted', decided_at = now() WHERE id = ?")
    ->execute([$suggestionId]);

  $pdo->commit();

  echo json_encode(['ok' => true, 'status' => 'accepted']);
} catch (Throwable $e) {
  if ($pdo && $pdo->inTransaction()) {
    $pdo->rollBack();
  }
  http_response_code(502);
  echo json_encode(['error' => true, 'message' => $e->getMessage()]);
}
