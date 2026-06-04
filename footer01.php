<?php
if (!isset($t)) {
    include_once 'text.php';
    $lang = $_SESSION['lang'] ?? 'zh-TW';
    $t = $TEXT[$lang];
}
?>
<footer class="my-sticky-footer" id="myStickyFooter" style="display:none;">
    <div class="my-sticky-footer-inner">
        © 2025 <?= $t['site_title'] ?? '南投觀光平台' ?>
    </div>
</footer>

<style>
.my-sticky-footer {
    position: fixed;
    left: 0;
    bottom: 0;
    width: 100%;
    background: linear-gradient(90deg, #6a71c8 0%, #7a63bc 100%);
    color: #fff;
    z-index: 1000;
    text-align: center;
    font-size: 12px;
    line-height: 10px;
    font-family: inherit;
    box-shadow: 0 -2px 12px 0 rgba(100,80,200,0.07);
    margin: 0;
    padding: 0;
    border: none;
    pointer-events: auto;
    margin-top: 2rem;
}
.my-sticky-footer-inner {
    padding: 1rem 0 0.5rem 0;
    width: 100%;
}
</style>
<script>
function checkFooterVisible() {
    // 計算頁面是否滑到底
    const scrollY = window.scrollY || window.pageYOffset;
    const vh = window.innerHeight || document.documentElement.clientHeight;
    const docH = Math.max(document.body.scrollHeight, document.documentElement.scrollHeight);
    const footer = document.getElementById("myStickyFooter");
    if (scrollY + vh >= docH - 5) {
        // 到底部
        footer.style.display = "block";
    } else {
        footer.style.display = "none";
    }
}
// 頁面載入與滑動時判斷
window.addEventListener("scroll", checkFooterVisible);
window.addEventListener("resize", checkFooterVisible);
window.addEventListener("DOMContentLoaded", checkFooterVisible);
</script>
