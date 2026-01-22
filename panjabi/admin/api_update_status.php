
<?php
require_once __DIR__ . '/../config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  json_response(["ok"=>false, "msg"=>"Method not allowed"], 405);
}

$data = json_decode(file_get_contents("php://input"), true);
$id = (int)($data["id"] ?? 0);
$status = trim($data["status"] ?? "");

$allowed = ["pending","processing","shipped","delivered","cancelled"];
if ($id <= 0 || !in_array($status, $allowed, true)) {
  json_response(["ok"=>false, "msg"=>"Invalid input"], 422);
}

try {
  $pdo = db();
  $stmt = $pdo->prepare("UPDATE orders SET status=:s WHERE id=:id");
  $stmt->execute([":s"=>$status, ":id"=>$id]);
  json_response(["ok"=>true]);
} catch (Exception $e) {
  json_response(["ok"=>false, "msg"=>"Server error"], 500);
}
?>