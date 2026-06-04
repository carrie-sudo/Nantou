<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($lang)) { $lang = 'zh-TW'; }
$username = '';
if (isset($_SESSION['user_id'])) {
    if (!isset($_SESSION['username'])) {
        $link = mysqli_connect("localhost", "root", "", "nantou");
        mysqli_query($link, 'SET NAMES utf8');
        $uid = intval($_SESSION['user_id']);
        $q = mysqli_query($link, "SELECT username FROM user WHERE id='$uid' LIMIT 1");
        if ($u = mysqli_fetch_assoc($q)) {
            $_SESSION['username'] = $u['username'];
            $username = $u['username'];
        }
        mysqli_close($link);
    } else {
        $username = $_SESSION['username'];
    }
}
?>
<!-- Google Material Icons（icon必須） -->
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">

<div class="navbar">
    <div class="nav-title">
        <a href="nantou.php" style="color:inherit;text-decoration:none;display:inline-block;">
            <?= $t['site_title'] ?? '南投觀光平台' ?>
        </a>
    </div>

    <!-- 登入/使用者顯示，置中於title與nav-links之間 -->
    <div class="nav-usercenter">
        <div class="dropdown">
        <?php if ($username): ?>
            <button class="dropbtn user-btn" style="display:inline-flex;align-items:center;gap:6px;">
                <span class="material-icons" style="font-size:20px;margin-right:3px;">account_circle</span>
                <span><?= htmlspecialchars($username) ?></span>
                <span style="margin-left:4px;font-size:15px;">&#9662;</span>
            </button>
            <div class="dropdown-content" style="min-width:110px;">
                <form method="post" action="logout.php" style="margin:0;">
                    <button type="submit" style="background:none;border:none;width:100%;text-align:left;cursor:pointer;font-family:inherit;font-size:14px;border-radius:0.6em;">
                        <?= $lang=='zh-TW' ? '登出' : 'Logout' ?>
                    </button>
                </form>
            </div>
        <?php else: ?>
            <a href="login01.php" class="dropbtn user-btn login-link-btn" style="display:inline-flex;align-items:center;justify-content:center;text-decoration:none;">
                <span class="material-icons" style="font-size:20px;margin-right:4px;">login</span>
                <span><?= $lang=='zh-TW' ? '登入' : 'Login' ?></span>
            </a>
        <?php endif; ?>
        </div>
    </div>

    <div class="nav-links" id="nav-links">
        <a href="nearby_attractions.php"><?= $lang=='zh-TW' ? "景點介紹" : "Attractions" ?></a>
        <a href="南投文化探索之旅.php"><?= $lang=='zh-TW' ? "南投文化" : "About Nantou" ?></a>
        <a href="南投永續旅遊行程規劃.php"><?= $lang=='zh-TW' ? "永續旅遊" : "Sustainable Travel" ?></a>
        <a href="interactive.php"><?= $lang=='zh-TW' ? "集點任務" : "Mission" ?></a>
        <a href="redeem.php"><?= $lang=='zh-TW' ? "點數兌換" : "Redeem Points" ?></a>
        <a href="my-rewards.php"><?= $lang=='zh-TW' ? "我的獎勵" : "My Rewards" ?></a>

        <!-- 語言切換下拉 -->
        <div class="dropdown">
            <button class="dropbtn">
                <span>🌐</span>
                <?= $lang=='zh-TW' ? '繁體中文' : 'English' ?>
                <span style="margin-left:4px;">&#9662;</span>
            </button>
            <div class="dropdown-content">
                <a href="?lang=zh-TW" <?= $lang=='zh-TW'?'style="font-weight:700;font-size:14px;color:#758bfd;"':'' ?>>繁體中文</a>
                <a href="?lang=en" <?= $lang=='en'?'style="font-weight:700;font-size:14px;color:#758bfd;"':'' ?>>English</a>
            </div>
        </div>
    </div>

    <!-- 漢堡選單按鈕（手機版） -->
    <button class="hamburger" id="hamburger-btn" aria-label="開啟選單" aria-expanded="false">
        <span class="ham-bar"></span>
        <span class="ham-bar"></span>
        <span class="ham-bar"></span>
    </button>
</div>

<!-- 手機版展開選單 -->
<div class="mobile-menu" id="mobile-menu" aria-hidden="true">
    <a href="nearby_attractions.php"><?= $lang=='zh-TW' ? "景點介紹" : "Attractions" ?></a>
    <a href="南投文化探索之旅.php"><?= $lang=='zh-TW' ? "南投文化" : "About Nantou" ?></a>
    <a href="南投永續旅遊行程規劃.php"><?= $lang=='zh-TW' ? "永續旅遊" : "Sustainable Travel" ?></a>
    <a href="interactive.php"><?= $lang=='zh-TW' ? "集點任務" : "Mission" ?></a>
    <a href="redeem.php"><?= $lang=='zh-TW' ? "點數兌換" : "Redeem Points" ?></a>
    <a href="my-rewards.php"><?= $lang=='zh-TW' ? "我的獎勵" : "My Rewards" ?></a>
    <div class="mobile-lang">
        <a href="?lang=zh-TW" <?= $lang=='zh-TW'?'style="font-weight:700;color:#758bfd;"':'' ?>>🌐 繁體中文</a>
        <a href="?lang=en" <?= $lang=='en'?'style="font-weight:700;color:#758bfd;"':'' ?>>🌐 English</a>
    </div>
</div>

<style>
.navbar {
    width: 100%;
    background: #f8f9ff;
    padding: 0.5rem 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-sizing: border-box;
    min-height: 62px;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 99;
    box-shadow: 0 2px 12px 0 rgba(120,120,180,0.07);
}
.nav-title {
    font-family: 'Noto Sans TC', sans-serif;
    font-weight: 700;
    color: #758bfd;
    font-size: 2rem;
    margin-left: 7vw;
    letter-spacing: 1px;
}
.nav-usercenter {
    flex: 1;
    display: flex;
    justify-content: center;
}
.user-btn {
    min-width: 110px;
    font-weight: 600;
    font-size: 1.1rem;
    justify-content: center;
    align-items: center;
    background: #fff;
    border: 1.5px solid #e5e6f0;
    border-radius: 1.1em;
    padding: 0.3em 1.1em 0.3em 0.8em;
    box-shadow: 0 1.5px 4px 0 rgba(120,120,180,0.07);
    cursor: pointer;
    transition: border 0.18s;
    outline: none;
    display: inline-flex;
    gap: 6px;
    text-decoration: none !important;
    color: #222;
}
.user-btn:hover, .user-btn:focus {
    border: 1.5px solid #758bfd;
    color: #5665c6;
}
.login-link-btn {
    text-decoration: none !important;
}
.nav-links {
    display: flex;
    gap: 2.8vw;
    margin-right: 7vw;
    align-items: center;
}
.nav-links a {
    text-decoration: none;
    color: #222;
    font-family: 'Noto Sans TC', sans-serif;
    font-size: 1.1rem;
    font-weight: 400;
    transition: color 0.18s;
    letter-spacing: 1px;
}
.nav-links a:hover {
    color: #758bfd;
    text-decoration: underline;
}
/* 下拉語言切換/使用者樣式 */
.dropdown {
    position: relative;
    display: inline-block;
}
.dropbtn {
    background: #fff;
    color: #222;
    font-family: 'Noto Sans TC', sans-serif;
    font-size: 15px;
    border: 1.5px solid #e5e6f0;
    border-radius: 1.1em;
    padding: 0.3em 1.1em 0.3em 0.8em;
    cursor: pointer;
    box-shadow: 0 1.5px 4px 0 rgba(120,120,180,0.07);
    min-width: 110px;
    outline: none;
    transition: border 0.18s;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    text-decoration: none !important;
}
.dropbtn:hover, .dropbtn:focus {
    border: 1.5px solid #758bfd;
    color: #5665c6;
}
.dropdown-content {
    display: none;
    position: absolute;
    right: 0;
    background-color: #fff;
    min-width: 130px;
    border-radius: 0.8em;
    box-shadow: 0 6px 22px 0 rgba(120,120,180,0.18);
    z-index: 9999;
    margin-top: 6px;
    padding: 0.4em 0;
}
.dropdown-content a,
.dropdown-content button {
    color: #222;
    padding: 5px 18px;
    text-decoration: none;
    display: block;
    border-radius: 0.6em;
    background: none;
    border: none;
    width: 100%;
    transition: background 0.15s, color 0.18s;
    font-family: inherit;
    font-size: 1rem;
    cursor: pointer;
    text-align: left;
}
.dropdown-content a:hover, .dropdown-content button:hover {
    background: #f2f4fb;
    color: #758bfd;
}
.dropdown:hover .dropdown-content,
.dropdown:focus-within .dropdown-content {
    display: block;
}

/* 漢堡按鈕 */
.hamburger {
    display: none;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 5px;
    width: 40px;
    height: 40px;
    background: none;
    border: 1.5px solid #e5e6f0;
    border-radius: 0.8em;
    cursor: pointer;
    margin-right: 4vw;
    padding: 6px;
    transition: border 0.18s;
    flex-shrink: 0;
}
.hamburger:hover { border-color: #758bfd; }
.ham-bar {
    display: block;
    width: 20px;
    height: 2px;
    background: #444;
    border-radius: 2px;
    transition: all 0.25s ease;
    transform-origin: center;
}
/* X動畫 */
.hamburger.open .ham-bar:nth-child(1) {
    transform: translateY(7px) rotate(45deg);
}
.hamburger.open .ham-bar:nth-child(2) {
    opacity: 0;
    transform: scaleX(0);
}
.hamburger.open .ham-bar:nth-child(3) {
    transform: translateY(-7px) rotate(-45deg);
}

/* 手機展開選單 */
.mobile-menu {
    display: none;
    flex-direction: column;
    background: #f8f9ff;
    box-shadow: 0 6px 18px rgba(120,120,180,0.13);
    position: fixed;
    top: 62px;
    left: 0;
    width: 100%;
    z-index: 98;
    padding: 0.5rem 0 1rem;
    border-top: 1px solid #e5e6f0;
}
.mobile-menu.open {
    display: flex;
}
.mobile-menu a {
    padding: 0.75rem 2rem;
    text-decoration: none;
    color: #222;
    font-family: 'Noto Sans TC', sans-serif;
    font-size: 1.05rem;
    font-weight: 400;
    letter-spacing: 1px;
    border-bottom: 1px solid #f0f1f8;
    transition: background 0.15s, color 0.15s;
}
.mobile-menu a:hover { background: #f2f4fb; color: #758bfd; }
.mobile-lang {
    display: flex;
    gap: 0;
    flex-direction: column;
}
.mobile-lang a {
    border-bottom: none;
    color: #555;
    font-size: 0.98rem;
}

@media (max-width: 820px) {
    .nav-links { display: none; }
    .nav-usercenter { flex: 1; justify-content: flex-end; margin-right: 0.5rem; }
    .hamburger { display: flex; }
    .nav-title { font-size: 1.3rem; margin-left: 4vw; }
}

@media (max-width: 480px) {
    .nav-title { font-size: 1.1rem; margin-left: 3vw; }
    .user-btn { min-width: auto; font-size: 0.95rem; padding: 0.3em 0.7em; }
}
</style>

<script>
(function(){
    var btn = document.getElementById('hamburger-btn');
    var menu = document.getElementById('mobile-menu');
    if (!btn || !menu) return;
    btn.addEventListener('click', function(){
        var isOpen = menu.classList.toggle('open');
        btn.classList.toggle('open', isOpen);
        btn.setAttribute('aria-expanded', isOpen);
        menu.setAttribute('aria-hidden', !isOpen);
    });
    // 點選選單連結後自動收合
    menu.querySelectorAll('a').forEach(function(a){
        a.addEventListener('click', function(){
            menu.classList.remove('open');
            btn.classList.remove('open');
            btn.setAttribute('aria-expanded', 'false');
            menu.setAttribute('aria-hidden', 'true');
        });
    });
})();
</script>