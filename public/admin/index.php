
<?php require_once 'auth.php'; ?>

<!DOCTYPE html>
<html lang="zh-TW">
<head>
  <meta charset="UTF-8">
  <title>後台管理系統</title>
  <link rel="stylesheet" href="../assets/css/admin-style.css?v=<?= time() ?>">
</head>
<body>
  <div class="layout">
    <aside class="sidebar">
      <div>
        <h2>🛠 後台管理系統</h2>
        <ul>
          <li onclick="showPage('prizes')">🎁 獎品管理</li>
          <li onclick="showPage('missions')">📌 任務管理</li>
          <li onclick="showPage('users')">👥 使用者管理</li>
          <li onclick="showPage('redemptions')">📄 兌換記錄</li>
        </ul>
      </div>
      <a class="logout-link" href="logout.php">🚪 登出</a>
    </aside>

    <main class="main-content">
      <section id="page-prizes" class="page active">
        <div class="page-wrapper">
          <div class="wrapper-card">
            <h2>🎁 獎品管理</h2>
            <p>這裡會放入獎品管理表單與資料...</p>
          </div>
        </div>
      </section>

      <section id="page-missions" class="page">
        <div class="page-wrapper">
          <div class="wrapper-card">
            <h2>📌 任務管理</h2>
            <p>任務資料將顯示於此區...</p>
          </div>
        </div>
      </section>

      <section id="page-users" class="page">
        <div class="page-wrapper">
          <div class="wrapper-card">
            <h2>👥 使用者管理</h2>
            <p>這裡是管理使用者的介面...</p>
          </div>
        </div>
      </section>

      <section id="page-redemptions" class="page">
        <div class="page-wrapper">
          <div class="wrapper-card">
            <h2>📄 兌換記錄</h2>
            <p>顯示使用者獎勵兌換歷史紀錄</p>
          </div>
        </div>
      </section>
    </main>
  </div>

  <script>
    function showPage(id) {
      document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
      document.getElementById('page-' + id).classList.add('active');
    }
  </script>
</body>
</html>
