
<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  json_response(["ok"=>false, "msg"=>"Method not allowed"], 405);
}

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data || !is_array($data)) {
  json_response(["ok"=>false, "msg"=>"Invalid JSON"], 400);
}

$need = ["customerName","customerPhone","customerAddress","items","total","paymentMethod"];
foreach ($need as $k) {
  if (!isset($data[$k]) || $data[$k] === "" || $data[$k] === null) {
    json_response(["ok"=>false, "msg"=>"Missing: $k"], 422);
  }
}

if (!is_array($data["items"]) || count($data["items"]) < 1) {
  json_response(["ok"=>false, "msg"=>"Cart empty"], 422);
}

$orderCode = "ORD" . date("YmdHis") . rand(100,999);

$paymentMethod = $data["paymentMethod"] ?? "cod";
$paymentInfo = $data["paymentInfo"] ?? [];
$paidFrom = $paymentInfo["paidFrom"] ?? null;
$trxId    = $paymentInfo["trxId"] ?? null;

$total = (float)$data["total"];

// Money received rule:
// COD: received=0 (you collect later)
// bKash/Nagad: received=total (assume paid)
$amountReceived = 0;
if ($paymentMethod === "bkash" || $paymentMethod === "nagad") {
  $amountReceived = $total;
}
$dueAmount = max(0, $total - $amountReceived);

try {
  $pdo = db();
  $stmt = $pdo->prepare("
    INSERT INTO orders (
      order_code,
      customer_name, customer_phone, customer_email,
      customer_address, delivery_note,
      payment_method, payment_paid_from, payment_trx_id,
      total, amount_received, due_amount,
      items_json, status
    ) VALUES (
      :order_code,
      :customer_name, :customer_phone, :customer_email,
      :customer_address, :delivery_note,
      :payment_method, :payment_paid_from, :payment_trx_id,
      :total, :amount_received, :due_amount,
      :items_json, 'pending'
    )
  ");

  $stmt->execute([
    ":order_code" => $orderCode,
    ":customer_name" => $data["customerName"],
    ":customer_phone" => $data["customerPhone"],
    ":customer_email" => $data["customerEmail"] ?? null,
    ":customer_address" => $data["customerAddress"],
    ":delivery_note" => $data["deliveryNote"] ?? null,

    ":payment_method" => $paymentMethod,
    ":payment_paid_from" => $paidFrom,
    ":payment_trx_id" => $trxId,

    ":total" => $total,
    ":amount_received" => $amountReceived,
    ":due_amount" => $dueAmount,

    ":items_json" => json_encode($data["items"], JSON_UNESCAPED_UNICODE),
  ]);

  json_response(["ok"=>true, "orderId"=>$orderCode]);
} catch (Exception $e) {
  error_log("ORDER_ERROR: " . $e->getMessage());
  json_response(["ok"=>false, "msg"=>"Server error"], 500);
}
