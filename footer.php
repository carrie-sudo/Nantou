<?php
if (!isset($t)) {
    include_once 'text.php';
    $lang = $_SESSION['lang'] ?? 'zh-TW';
    $t = $TEXT[$lang];
}
?>
<footer class="rwd-footer">
    <div class="footer-inner">
        © 2025 <?= $t['site_title'] ?? '南投觀光平台' ?>
    </div>
</footer>

<style>
html, body {
    height: 100%;
    min-height: 100vh;
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}
body {
    /* 這是自動推 footer 吸底的重點！ */
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}
.rwd-footer {
    background: linear-gradient(90deg, #6a71c8 0%, #7a63bc 100%);
    color: #fff;
    width: 100%;
    min-width: 100%;
    text-align: center;
    font-size: 12px;
    line-height: 10px;
    font-family: inherit;
    margin: 0;
    border: none;
    margin-top: 2rem;
    /* RWD自適應 */
    position: relative;
    bottom: 0;
    left: 0;
    flex-shrink: 0;
    z-index: 100;
    box-shadow: 0 -2px 12px 0 rgba(100,80,200,0.07);
}
.footer-inner {
    padding: 1rem 0 0.5rem 0;
    width: 100%;
}

/* 讓內容不被壓住 */
.main-content {
    flex: 1 0 auto;
}

/* 手機RWD */
@media (max-width: 700px) {
    .rwd-footer {
        font-size: 1.1rem;
        line-height: 1.8rem;
    }
    .footer-inner {
        padding: 0.6rem 0 0.4rem 0;
    }
}
</style>