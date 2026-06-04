<?php
session_start();
require_once __DIR__ . '/includes/db.php';

if (!isset($_SESSION['user_id'])) {
  echo 'not_logged_in';
  exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $reward_id = $_POST['reward_id'] ?? null;

  if (!$reward_id) {
    echo 'invalid_request';
    exit;
  }

  // 取得使用者點數
  $stmt = $pdo->prepare("SELECT points FROM user WHERE id = ?");
  $stmt->execute([$user_id]);
  $user = $stmt->fetch();

  if (!$user) {
    echo 'user_not_found';
    exit;
  }

  $userPoints = (int)$user['points'];

  // 取得獎勵點數需求
  $stmt = $pdo->prepare("SELECT points_required FROM prizes WHERE id = ?");
  $stmt->execute([$reward_id]);
  $prize = $stmt->fetch();

  if (!$prize) {
    echo 'reward_not_found';
    exit;
  }

  $cost = (int)$prize['points_required'];

  if ($userPoints < $cost) {
    echo 'insufficient_points';
    exit;
  }

  // 扣點 & 寫入 redemptions
  $pdo->beginTransaction();

  try {
    // 扣點
    $stmt = $pdo->prepare("UPDATE user SET points = points - ? WHERE id = ?");
    $stmt->execute([$cost, $user_id]);

    // 建立兌換紀錄
    $stmt = $pdo->prepare("INSERT INTO redemptions (user_id, prize_id, redeemed_at, claimed) VALUES (?, ?, NOW(), 0)");
    $stmt->execute([$user_id, $reward_id]);

    $pdo->commit();
// echo 'success';
header("Location: redeem.php?success=1");
exit;
  } catch (Exception $e) {
    $pdo->rollBack();
    echo 'error';
  }
}
?>
