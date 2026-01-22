
<?php
require_once __DIR__ . '/../config.php';
require_admin();

try {
  $pdo = db();
  $rows = $pdo->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll();

  foreach ($rows as &$r) {
    $r["items"] = json_decode($r["items_json"], true) ?: [];
    unset($r["items_json"]);
  }

  json_response(["ok"=>true, "orders"=>$rows]);
} catch (Exception $e) {
  error_log("ADMIN_ORDERS_ERROR: ".$e->getMessage());
  json_response(["ok"=>false, "msg"=>"Server error"], 500);
}
