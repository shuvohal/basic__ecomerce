
<?php
require_once __DIR__ . '/../config.php';
session_start();

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = trim($_POST['username'] ?? '');
  $p = trim($_POST['password'] ?? '');

  if ($u === ADMIN_USER && $p === ADMIN_PASS) {
    $_SESSION['is_admin'] = true;
    header("Location: index.php");
    exit;
  } else {
    $error = "Wrong username or password";
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Admin Login</title>
  <style>
    body{font-family:Arial;background:#f5f6fb;margin:0;padding:40px}
    .box{max-width:420px;margin:auto;background:#fff;padding:24px;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.12)}
    input{width:100%;padding:12px;border:1px solid #ddd;border-radius:10px;margin:8px 0}
    button{width:100%;padding:12px;border:0;border-radius:10px;background:#0f172a;color:#fff;font-weight:700;cursor:pointer}
    .err{background:#fee2e2;color:#991b1b;padding:10px;border-radius:10px;margin:10px 0}
  </style>
</head>
<body>
  <div class="box">
    <h2>Admin Login</h2>
    <?php if($error): ?><div class="err"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="post">
      <input name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>
