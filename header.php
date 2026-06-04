<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header style="background: white; padding: 1rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <nav style="max-width: 1200px; margin: auto; display: flex; justify-content: space-between; align-items: center;">
        <a href="index.php" style="font-size: 1.5rem; font-weight: bold; color: #667eea; text-decoration: none;">南投觀光</a>
        <div style="display: flex; gap: 1rem;">
            <a href="index.php">首頁</a>
            <a href="interactive.php">任務</a>
            <a href="redeem.php">點數</a>
            <a href="my-rewards.php">獎勵</a>
            <a href="cms.php">新增任務</a>
            <a href="weather.php">天氣</a>

            <!-- 判斷使用者是否登入 -->
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php">登出</a>
            <?php else: ?>
                <a href="login.php">登入</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
