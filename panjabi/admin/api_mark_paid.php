
<?php
require_once __DIR__ . '/../config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  json_response(["ok"=>false, "msg"=>"Method not allowed"], 405);
}

$data = json_decode(file_get_contents("php://input"), true);
$id = (int)($data["id"] ?? 0);

if ($id <= 0) json_response(["ok"=>false, "msg"=>"Invalid id"], 422);

try {
  $pdo = db();
  // mark received = total, due = 0
  $stmt = $pdo->prepare("UPDATE orders SET amount_received = total, due_amount = 0, status='delivered' WHERE id = :id");
  $stmt->execute([":id"=>$id]);

  json_response(["ok"=>true]);
} catch (Exception $e) {
  error_log("MARK_PAID_ERROR: ".$e->getMessage());
  json_response(["ok"=>false, "msg"=>"Server error"], 500);
}
