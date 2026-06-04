<?php
session_start();
// robust多語切換
if (isset($_GET['lang'])) $_SESSION['lang'] = $_GET['lang'];
$lang = $_SESSION['lang'] ?? 'zh-TW';
include_once 'text.php';
$t = $TEXT[$lang];

require_once __DIR__ . '/includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login01.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// 獲取使用者的兌換紀錄（含是否已領取）
$stmt = $pdo->prepare("
  SELECT r.id AS redemption_id, r.claimed, r.redeemed_at,
         p.name, p.description, p.icon
  FROM redemptions r
  JOIN prizes p ON r.prize_id = p.id
  WHERE r.user_id = ?
  ORDER BY r.redeemed_at DESC
");
$stmt->execute([$user_id]);
$rewards = $stmt->fetchAll();

// 取得使用者徽章
$stmt = $pdo->prepare("
  SELECT b.name, b.description, b.icon, ub.awarded_at
  FROM user_badges ub
  JOIN badges b ON ub.badge_name = b.name
  WHERE ub.user_id = ?
  ORDER BY ub.awarded_at DESC
");
$stmt->execute([$user_id]);
$badges = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
  <meta charset="UTF-8">
  <title><?= $t['my_rewards_title'] ?? '我的獎勵' ?></title>
  <link rel="stylesheet" href="assets/css/style-my-rewards.css">
</head>
<body>
  <?php include 'navbar.php'; ?>
  <div class="main-content">
  <div class="title-bar">
    <h1 class="title">🎖️ <?= $t['my_exchange_title'] ?? '我的兌換獎勵' ?></h1>
  </div>
  <div class="container">
    <?php if (count($rewards) === 0): ?>
      <p class="empty-msg"><?= $t['no_exchange'] ?? '尚未兌換任何獎勵' ?></p>
    <?php else: ?>
      <div class="card-grid">
        <?php foreach ($rewards as $reward): ?>
          <div class="card">
            <div class="icon"><?= htmlspecialchars($reward['icon']) ?></div>
            <div class="name"><?= htmlspecialchars($reward['name']) ?></div>
            <div class="desc"><?= htmlspecialchars($reward['description']) ?></div>
            <div class="time"><?= $t['exchange_expiry'] ?? '兌換期限：' ?><?= date('Y/m/t', strtotime($reward['redeemed_at'])) ?></div>
            <?php if ((int)$reward['claimed'] === 1): ?>
              <div class="status-tag">✅ <?= $t['reward_used'] ?? '已使用' ?></div>
            <?php else: ?>
              <button class="show-btn" onclick="showModal(<?= $reward['redemption_id'] ?>)"><?= $t['show_code'] ?? '出示兌換碼' ?></button>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
  <div class="container">
    <div class="section-title">🏅 <?= $t['my_badges_title'] ?? '我的徽章收藏' ?></div>
    <?php if (count($badges) === 0): ?>
      <div class="empty-msg"><?= $t['no_badge'] ?? '還沒有獲得任何徽章，完成任務來集徽章吧！' ?></div>
    <?php else: ?>
      <div class="card-grid">
        <?php foreach ($badges as $b): ?>
          <?php
            $desc = str_replace('，', '，<br>', htmlspecialchars_decode($b['description']));
          ?>
          <div class="card">
            <div class="icon"><?= htmlspecialchars($b['icon']) ?></div>
            <div class="name"><?= htmlspecialchars($b['name']) ?></div>
            <div class="desc"><?= $desc ?></div>
            <div class="time"><?= $t['badge_got_time'] ?? '獲得於' ?> <?= date('Y/m/d', strtotime($b['awarded_at'])) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
  </div>
  </div>

  <!-- 彈出視窗 -->
  <div class="modal-overlay" id="reward-modal">
    <div class="modal">
      <button class="close-btn" onclick="closeModal()">&times;</button>
      <div class="modal-title"><?= $t['voucher_title'] ?? '兌換憑證' ?></div>
      <div class="modal-desc"><?= $t['voucher_tip'] ?? '請於現場使用，<br>點下「確認使用」後此憑證將無法再次使用。' ?></div><br>
      <form method="POST" action="my-rewards-confirm.php">
        <input type="hidden" name="redemption_id" id="redemptionIdInput">
        <button class="action-button" type="submit">✅ <?= $t['voucher_confirm_btn'] ?? '確認使用此憑證' ?></button>
      </form>
    </div>
  </div>

  <script>
    function showModal(redemptionId) {
      document.getElementById("redemptionIdInput").value = redemptionId;
      document.getElementById("reward-modal").style.display = "flex";
    }
    function closeModal() {
      document.getElementById("reward-modal").style.display = "none";
    }
  </script>
  <?php include 'footer01.php'; ?>
</body>
</html>
