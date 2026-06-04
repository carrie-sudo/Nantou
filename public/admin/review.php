<?php
session_start();
require_once '../config/database.php';

// 管理用檢查（你可自定 admin 權限判斷）
if (!isset($_SESSION['user_id'])) {
    echo "僅限登入者檢視";
    exit;
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];
    if (in_array($action, ['approve', 'reject'])) {
        $stmt = $pdo->prepare("UPDATE task_completion SET status = ? WHERE id = ?");
        $stmt->execute([$action === 'approve' ? 'approved' : 'rejected', $id]);
        header("Location: review.php");
        exit;
    }
}

$stmt = $pdo->query("
    SELECT tc.id, tc.submit_text, tc.status, tc.submitted_at,
           m.title AS mission_title, u.email AS user_email
    FROM task_completion tc
    JOIN missions m ON tc.mission_id = m.id
    JOIN users u ON tc.user_id = u.id
    WHERE tc.status = 'pending'
    ORDER BY tc.submitted_at DESC
");
$submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../public/header.php'; ?>
<div class="container" style="max-width: 900px; margin: 50px auto; color:white;">
  <h2>📋 任務審核後台</h2>
  <?php if (count($submissions) === 0): ?>
    <p style="margin-top: 2rem;">目前沒有待審核的任務。</p>
  <?php else: ?>
    <table style="width:100%; margin-top:2rem; background:white; color:black; border-radius:10px; overflow:hidden;">
      <thead style="background:#f2f2f2;">
        <tr>
          <th style="padding:10px;">使用者</th>
          <th>任務</th>
          <th>提交內容</th>
          <th>提交時間</th>
          <th>動作</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($submissions as $s): ?>
        <tr>
          <td style="padding:10px;"><?= htmlspecialchars($s['user_email']) ?></td>
          <td><?= htmlspecialchars($s['mission_title']) ?></td>
          <td><?= nl2br(htmlspecialchars($s['submit_text'])) ?></td>
          <td><?= $s['submitted_at'] ?></td>
          <td>
            <a href="?action=approve&id=<?= $s['id'] ?>">✅ 通過</a> |
            <a href="?action=reject&id=<?= $s['id'] ?>">❌ 拒絕</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
<?php include '../public/footer.php'; ?>
