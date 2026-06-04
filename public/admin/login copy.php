
<?php require_once 'auth.php'; ?>

<!DOCTYPE html>
<html lang="zh-TW">
<head>
  <meta charset="UTF-8">
  <title>後台管理系統</title>
  <link rel="stylesheet" href="../assets/css/admin-style.css?v=<?= time() ?>">
  <style>
    * {
      box-sizing: border-box;
    }
    body {
      margin: 0;
      font-family: 'Noto Sans TC', sans-serif;
      background: linear-gradient(135deg, #6a83d3, #8f6ed5);
      height: 100vh;
      display: flex;
    }

    .layout {
      display: flex;
      width: 100%;
      height: 100%;
    }

    .sidebar {
      width: 240px;
      background: linear-gradient(180deg, #4e54c8, #8f6ed5);
      padding: 1rem;
      display: flex;
      flex-direction: column;
      color: #fff;
    }

    .sidebar h2 {
      margin: 0 0 1rem;
      font-size: 1.2rem;
      border-bottom: 1px solid rgba(255,255,255,0.2);
      padding-bottom: 0.5rem;
    }

    .sidebar ul {
      list-style: none;
      padding: 0;
      margin: 1rem 0;
    }

    .sidebar li {
      margin: 0.5rem 0;
      padding: 0.5rem 1rem;
      border-radius: 6px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .sidebar li:hover {
      background-color: rgba(255, 255, 255, 0.2);
    }

    .sidebar a.logout-link {
      margin-top: auto;
      color: #fff;
      font-size: 0.9rem;
      text-decoration: underline;
      padding-top: 1rem;
    }

    .main-content {
      flex: 1;
      padding: 2rem;
      overflow-y: auto;
      color: #fff;
    }

    .header-bar h1 {
      margin-top: 0;
      font-size: 1.5rem;
      margin-bottom: 2rem;
    }

    .page {
      display: none;
    }

    .page.active {
      display: block;
    }

    .card {
      background: rgba(255,255,255,0.08);
      padding: 1.5rem;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .page h2 {
      margin-top: 0;
      font-size: 1.3rem;
      margin-bottom: 1rem;
    }
  </style>
</head>
<body>
  <div class="layout">
    <aside class="sidebar">
      <h2>📁 管理選單</h2>
      <ul>
        <li onclick="showPage('prizes')">🎁 獎品管理</li>
        <li onclick="showPage('missions')">📌 任務管理</li>
        <li onclick="showPage('users')">👥 使用者管理</li>
        <li onclick="showPage('redemptions')">📄 兌換記錄</li>
      </ul>
      <a class="logout-link" href="logout.php">🚪 登出</a>
    </aside>

    <main class="main-content">
      <div class="header-bar">
        <h1>🛠️ 後台管理系統</h1>
      </div>

      <section id="page-prizes" class="page active">
        <h2>🎁 獎品管理</h2>
        <div class="card">
          <p>這裡會放入獎品管理表單與資料...</p>
        </div>
      </section>

      <section id="page-missions" class="page">
        <h2>📌 任務管理</h2>
        <?php include 'missions.php'; ?>
      </section>

      <section id="page-users" class="page">
        <h2>👥 使用者管理</h2>
        <div class="card">
          <p>這裡是管理使用者的介面...</p>
        </div>
      </section>

      <section id="page-redemptions" class="page">
        <h2>📄 兌換記錄</h2>
        <div class="card">
          <p>查詢與管理使用者兌換紀錄...</p>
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
