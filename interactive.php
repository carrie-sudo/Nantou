<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// Robust 多語切換
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'zh-TW';

include_once 'text.php';
$t = $TEXT[$lang];

require_once __DIR__ . '/includes/db.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    header('Location: login01.php');
}

$points = 0;
if ($user_id) {
  $stmt = $pdo->prepare("SELECT points FROM user WHERE id = ?");
  $stmt->execute([$user_id]);
  $points = $stmt->fetchColumn() ?? 0;
}

// 撈出所有任務
$missions = $pdo->query("SELECT * FROM missions")->fetchAll(PDO::FETCH_ASSOC);

// 撈完成的任務 id
$stmt = $pdo->prepare("SELECT mission_id FROM task_completion WHERE user_id = ?");
$stmt->execute([$user_id]);
$completed_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

// 將任務分類
$pending = [];
$done = [];

foreach ($missions as $m) {
  if (in_array($m['id'], $completed_ids)) {
    $done[] = $m;
  } else {
    $pending[] = $m;
  }
}

$sortedMissions = array_merge($pending, $done);

function getIcon($title) {
    $icons = [
        '攝影' => '📷',
        '茶' => '🍵',
        '星空' => '🌌',
        '妖怪' => '👹',
        '騎行' => '🚴',
        '手工藝' => '🎨',
        '參拜' => '🙏',
        '紙教堂' => '⛪',
        '森林' => '🌲'
    ];
    foreach ($icons as $keyword => $icon) {
        if (mb_strpos($title, $keyword) !== false) return $icon;
    }
    return '📌';
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
  <meta charset="UTF-8">
  <title><?= $t['interactive_title'] ?? '互動集點任務' ?></title>
  <link rel="stylesheet" href="assets/css/style-interactive.css?v=<?= time() ?>">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="main-content">
  <div class="container">
    <div class="title-bar">
      <h1 class="title"><?= $t['interactive_title'] ?? '互動集點任務' ?></h1>
      <div class="points-badge1">⭐ <?= $t['current_points'] ?? '目前點數' ?>：<?= $points ?> <?= $t['unit_point'] ?? '點' ?></div>
    </div>
    <div class="task-grid">
      <?php foreach ($sortedMissions as $m):
        $is_done = in_array($m['id'], $completed_ids); ?>
        <div class="task-card-wrapper">
        <div class="task-card <?= $is_done ? 'done' : '' ?>">
          <div class="points-badge"><?= htmlspecialchars($m['reward_points']) ?> <?= $t['unit_point'] ?? '點數' ?></div>
          <div class="task-title"><?= getIcon($m['title']) ?> <?= htmlspecialchars($m['title']) ?></div>
          <div class="task-requirements">
            <h4><?= $t['mission_requirements'] ?? '任務要求：' ?></h4>
            <div class="requirement-item">📍 <?= $t['location'] ?? '地點' ?>：<?= htmlspecialchars($m['location']) ?></div>
            <div class="requirement-item">✅<?= nl2br(htmlspecialchars($m['description'])) ?></div>
          </div>
          <div class="reward-section">
            <?php
              if ($m['verify_type'] === 'code') echo '🔐 ' . ($t['verify_code'] ?? '請向合作店家索取 6 位驗證碼');
              elseif ($m['verify_type'] === 'staff') echo '🧍 ' . ($t['verify_staff'] ?? '請洽現場工作人員協助驗證');
            ?>
          </div><br>
          <?php if ($is_done): ?>
            <button class="action-button done-btn" disabled><?= $t['done'] ?? '已完成' ?></button>
          <?php else: ?>
            <button class="action-button" onclick="openModal(<?= htmlspecialchars(json_encode($m), ENT_QUOTES, 'UTF-8') ?>)"><?= $t['start_mission'] ?? '開始任務' ?></button>
          <?php endif; ?><br>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- 彈出框 -->
  <div class="modal-overlay" id="modalOverlay">
    <div class="modal">
      <button class="modal-close" onclick="closeModal()">×</button>
      <div class="modal-title" id="modalTitle"></div>
      <div class="modal-subtitle" id="modalSubtitle"></div>
      <div class="modal-points" id="modalPoints"></div>
      <div class="modal-location" id="modalLocation"></div>
      
      <div class="modal-requirements">
        <h4><?= $t['mission_requirements'] ?? '任務要求：' ?></h4>
        <ul id="modalRequirementsList"></ul>
      </div>
      
      <div class="modal-code-instruction" id="modalCodeInstruction"></div>
      
      <input type="text" class="modal-input" id="verificationCode" placeholder="<?= $t['input_code_placeholder'] ?? '請輸入代碼' ?>" title="<?= $t['input_code_title'] ?? '請輸入3個英文字母+3個數字' ?>">
      
      <button class="modal-submit" onclick="submitTask()"><?= $t['modal_submit'] ?? '確認完成任務' ?></button>
    </div>
  </div>
  </div>
  <script>
    function openModal(mission) {
      document.getElementById('modalTitle').textContent = mission.title;
      document.getElementById('modalSubtitle').textContent = '<?= $t['mission_desc'] ?? '任務描述：' ?>' + mission.description;
      document.getElementById('modalPoints').textContent = '<?= $t['reward_points'] ?? '獎勵點數：' ?>' + mission.reward_points + ' <?= $t['unit_point'] ?? '點' ?>';
      document.getElementById('modalLocation').textContent = '<?= $t['location'] ?? '位置：' ?>' + mission.location;
      const requirementsList = document.getElementById('modalRequirementsList');
      requirementsList.innerHTML = '';
      const descriptions = mission.description.split('\n');
      descriptions.forEach(desc => {
        if (desc.trim()) {
          const li = document.createElement('li');
          li.textContent = '✅' + desc.trim();
          requirementsList.appendChild(li);
        }
      });
      const codeInstruction = document.getElementById('modalCodeInstruction');
      codeInstruction.textContent = '<?= $t['enter_staff_code'] ?? '請輸入工作人員提供的6位元代碼：' ?>';
      document.getElementById('verificationCode').style.display = 'block';
      window.currentMissionId = mission.id;
      document.getElementById('modalOverlay').style.display = 'block';
    }

    function closeModal() {
      document.getElementById('modalOverlay').style.display = 'none';
      document.getElementById('verificationCode').value = '';
    }

    function submitTask() {
      const code = document.getElementById('verificationCode').value.trim();
      const missionId = window.currentMissionId;
      const codePattern = /^[A-Za-z]{3}[0-9]{3}$/;
      if (!codePattern.test(code)) {
        alert('<?= $t['code_format_alert'] ?? '請工作人員/店家輸入正確格式的驗證碼' ?>');
      return;
      }
      fetch('interactive-submit.php', {
        method: 'POST',
        body: new URLSearchParams({
        mission_id: missionId,
        code_input: code
      })
    }).then(res => res.text())
      .then(response => {
        if (response.trim() === 'success') {
          alert('✅ <?= $t['verify_success'] ?? '任務驗證成功！已完成任務。' ?>');
          closeModal();
          location.reload();
        } else {
          alert('❌ ' + response); // 顯示後端傳回的錯誤訊息
        }
      });
  }

    document.getElementById('modalOverlay').addEventListener('click', function(e) {
      if (e.target === this) {
        closeModal();
      }
    });
  </script>
<?php include 'footer01.php'; ?>
</body>
</html>
