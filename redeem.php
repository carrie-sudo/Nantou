<?php
session_start();

// 多語 robust 處理
if (isset($_GET['lang'])) $_SESSION['lang'] = $_GET['lang'];
$lang = $_SESSION['lang'] ?? 'zh-TW';

include_once 'text.php';
$t = $TEXT[$lang];

require_once __DIR__ . '/includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login01.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 使用者目前點數
$stmt = $pdo->prepare("SELECT points FROM user WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
$points = $user['points'] ?? 0;

// 所有可兌換獎品
$stmt = $pdo->query("SELECT * FROM prizes ORDER BY points_required");
$rewards = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
  <meta charset="UTF-8">
  <title><?= $t['redeem_title'] ?? '點數兌換' ?></title>
  <link rel="stylesheet" href="assets/css/style-redeem.css?v=<?= time() ?>">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="title-bar">
  <h1 class="title">🎁 <?= $t['redeem_title'] ?? '點數兌換' ?></h1>
  <div class="point-display">⭐ <?= $t['current_points'] ?? '目前點數' ?>：<?= htmlspecialchars($points) ?> <?= $t['unit_point'] ?? '點' ?></div>
</div>

<div class="reward-grid">
  <?php foreach ($rewards as $reward): ?>
    <div class="reward-card">
      <div class="icon"><?= htmlspecialchars($reward['icon']) ?></div>
      <h3><?= htmlspecialchars($reward['name']) ?></h3>
      <div class="requirement"><?= $t['need_points'] ?? '需要' ?> <strong><?= $reward['points_required'] ?></strong> <?= $t['unit_point'] ?? '點數' ?></div>
      <div class="progress-bar">
        <div class="fill" style="width: <?= min(100, round($points / $reward['points_required'] * 100)) ?>%"></div>
      </div>
      <?php if ($points >= $reward['points_required']): ?>
        <button class="action-button" onclick='openRewardModal({
          id: <?= $reward['id'] ?>,
          name: "<?= htmlspecialchars($reward['name']) ?>",
          icon: "<?= htmlspecialchars($reward['icon']) ?>",
          description: "<?= htmlspecialchars($reward['description']) ?>",
          points: <?= $reward['points_required'] ?>,
          userPoints: <?= $points ?>
        })'><?= $t['btn_redeem'] ?? '兌換' ?></button>
      <?php else: ?>
        <div class="redeemed-tag"><?= $t['not_enough'] ?? '點數不足' ?></div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>

<!-- 彈出視窗 -->
<div class="modal-overlay" id="reward-modal">
  <div class="modal">
    <button class="close-btn" onclick="closeModal()">&times;</button>
    <div class="modal-title"><?= $t['modal_title'] ?? '兌換獎勵' ?></div>
    <div class="reward-name" id="modal-reward-name"></div>
    <div class="icon" id="modal-reward-icon" style="font-size: 2rem; margin: 10px 0;"></div>
    <div class="desc" id="modal-reward-desc"></div>
    <div class="points-info">
      <?= $t['modal_need_points'] ?? '需要點數：' ?><span id="modal-required"></span> <?= $t['unit_point'] ?? '點' ?><br>
      <?= $t['modal_your_points'] ?? '您的點數：' ?><span id="modal-userpoints"></span> <?= $t['unit_point'] ?? '點' ?>
    </div>
    <form method="POST" action="redeem-confirm.php">
      <input type="hidden" name="reward_id" id="rewardIdInput">
      <button id="modal-confirm-btn" class="action-button" type="submit"><?= $t['modal_btn_redeem'] ?? '立即兌換' ?></button>
    </form>
  </div>
</div>

<script>
function openRewardModal(data) {
  document.getElementById("modal-reward-name").innerText = data.name;
  document.getElementById("modal-reward-icon").innerText = data.icon;
  document.getElementById("modal-reward-desc").innerText = data.description;
  document.getElementById("modal-required").innerText = data.points;
  document.getElementById("modal-userpoints").innerText = data.userPoints;
  document.getElementById("rewardIdInput").value = data.id;
  document.getElementById("reward-modal").style.display = "flex";
}
function closeModal() {
  document.getElementById("reward-modal").style.display = "none";
}
</script>

<?php include 'footer01.php'; ?>
</body>
</html>
