<?php
session_start();
require_once __DIR__ . '/includes/db.php';

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
  echo "尚未登入";
  exit;
}

$mission_id = $_POST['mission_id'] ?? null;
$code_input = strtolower(trim($_POST['code_input'] ?? ''));

if (!$mission_id || !$code_input) {
  echo "缺少任務編號或驗證碼";
  exit;
}

// 取得該任務的正確 staff_code
$stmt = $pdo->prepare("SELECT staff_code, reward_points FROM missions WHERE id = ?");
$stmt->execute([$mission_id]);
$mission = $stmt->fetch();

if (!$mission) {
  echo "任務不存在";
  exit;
}

$expected = strtolower(trim($mission['staff_code']));

if ($code_input !== $expected) {
  echo "驗證碼錯誤，請重新輸入";
  exit;
}

// ✅ 驗證成功：寫入 task_completion（避免重複寫入）
$stmt = $pdo->prepare("SELECT id FROM task_completion WHERE user_id = ? AND mission_id = ?");
$stmt->execute([$user_id, $mission_id]);
if ($stmt->fetch()) {
  echo "此任務已完成，請勿重複提交";
  exit;
}

// ✅ 執行交易：完成任務紀錄 + 加點
$pdo->beginTransaction();

$stmt = $pdo->prepare("INSERT INTO task_completion (user_id, mission_id, completed_at) VALUES (?, ?, NOW())");
$stmt->execute([$user_id, $mission_id]);

$stmt = $pdo->prepare("UPDATE user SET points = points + ? WHERE id = ?");
$stmt->execute([$mission['reward_points'], $user_id]);

$pdo->commit();

// ✅ 處理徽章發放條件
$badge_conditions = [
  '妖怪學徒' => [4],
  '相片征服者' => [1, 3, 7, 9],
  '商圈達人' => [2, 5, 6],
];

foreach ($badge_conditions as $badge_name => $required_missions) {
  $placeholders = implode(',', $required_missions);
  $stmt = $pdo->prepare("SELECT COUNT(DISTINCT mission_id) FROM task_completion WHERE user_id = ? AND mission_id IN ($placeholders)");
  $stmt->execute([$user_id]);
  $count = $stmt->fetchColumn();

  if ($count >= count($required_missions)) {
    // 若尚未擁有該徽章，則發放
    $stmt = $pdo->prepare("SELECT 1 FROM user_badges WHERE user_id = ? AND badge_name = ?");
    $stmt->execute([$user_id, $badge_name]);
    if (!$stmt->fetch()) {
      $stmt = $pdo->prepare("INSERT INTO user_badges (user_id, badge_name, awarded_at) VALUES (?, ?, NOW())");
      $stmt->execute([$user_id, $badge_name]);
    }
  }
}

echo "success";
?>
