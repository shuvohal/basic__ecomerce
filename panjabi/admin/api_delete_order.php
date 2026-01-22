
<?php
require_once __DIR__ . '/../config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  json_response(["ok" => false, "msg" => "Method not allowed"], 405);
}

$data = json_decode(file_get_contents("php://input"), true);
$id = (int)($data["id"] ?? 0);

if ($id <= 0) {
  json_response(["ok" => false, "msg" => "Invalid id"], 422);
}

try {
  $pdo = db();

  // Optional: confirm order exists first
  $check = $pdo->prepare("SELECT id FROM orders WHERE id = :id LIMIT 1");
  $check->execute([":id" => $id]);
  if (!$check->fetch()) {
    json_response(["ok" => false, "msg" => "Order not found"], 404);
  }

  // Delete order
  $del = $pdo->prepare("DELETE FROM orders WHERE id = :id");
  $del->execute([":id" => $id]);

  json_response(["ok" => true, "msg" => "Order deleted"]);
} catch (Exception $e) {
  error_log("DELETE_ORDER_ERROR: " . $e->getMessage());
  json_response(["ok" => false, "msg" => "Server error"], 500);
}
