
<?php
require_once 'auth.php';
require_once __DIR__ . '/../includes/db.php';

// 獲取使用者列表
$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>

<div class="wrapper-card">
  <h2>👥 使用者管理</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>名稱</th>
        <th>Email</th>
        <th>點數</th>
        <th>建立時間</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= $u['id'] ?></td>
          <td><?= htmlspecialchars($u['name']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><?= $u['points'] ?></td>
          <td><?= $u['created_at'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
