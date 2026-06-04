
<?php
session_start();
require_once 'config.php';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
  header("Location: index.php");
  exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === ADMIN_USERNAME && $password === ADMIN_PASSWORD) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: index.php");
        exit();
    } else {
        $error = "帳號或密碼錯誤";
    }
}
?>

<!DOCTYPE html>
<html lang="zh-TW">
<head>
  <meta charset="UTF-8">
  <title>後台登入</title>
  <link rel="stylesheet" href="../assets/css/admin-style.css?v=<?= time() ?>">
</head>
<body>
  <div class="admin-container">
    <h1>🔐 後台登入</h1>
    <?php if ($error): ?>
      <p style="color: #ffcccb;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="POST">
      <div class="input-group">
        <span class="icon">👤</span>
        <input type="text" name="username" placeholder="帳號" required>
      </div>
      <div class="input-group">
        <span class="icon">🔒</span>
        <input type="password" name="password" placeholder="密碼" required>
      </div>
      <button type="submit">登入</button>
    </form>
  </div>
</body>
</html>
