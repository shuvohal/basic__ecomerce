
<?php
// ====== DB SETTINGS (XAMPP default) ======
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'panjjabhi_store');
define('DB_USER', 'root');
define('DB_PASS', '');

// ====== ADMIN LOGIN (CHANGE PASSWORD) ======
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'ChangeThisStrongPassword123!');

function db() {
  static $pdo = null;
  if ($pdo) return $pdo;

  $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
  $pdo = new PDO($dsn, DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
  return $pdo;
}

function json_response($arr, $code = 200) {
  http_response_code($code);
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($arr, JSON_UNESCAPED_UNICODE);
  exit;
}

function require_admin() {
  session_start();
  if (empty($_SESSION['is_admin'])) {
    json_response(["ok"=>false, "msg"=>"Unauthorized"], 401);
  }
}
