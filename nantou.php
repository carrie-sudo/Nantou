<?php
include 'text.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (isset($_GET['lang']) && in_array($_GET['lang'], ['zh-TW', 'en'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'zh-TW';
$t = $TEXT[$lang];

// 建議行程資料
$tourismData = [
    '南投市' => [
        'attractions' => ['Zhongxing', 'NantouDistillery'],
        'activities' => ['OldStreetWalk', 'CulturalMarket'],
        'specialties' => ['JapaneseHistory', 'SakeCulture']
    ],
    '草屯鎮' => [
        'attractions' => ['JiouJiouPeak', 'TaiwanEraVillage'],
        'activities' => ['MountainHiking', 'CraftExperience'],
        'specialties' => ['WoodCraft', 'TraditionalSnack']
    ],
    '埔里鎮' => [
        'attractions' => ['PuliDistillery', 'PaperChurch'],
        'activities' => ['PaperDIY', 'SakeExperience'],
        'specialties' => ['PaperIndustry', 'HotSpring', 'SightseeingDistillery']
    ],
    '竹山鎮' => [
        'attractions' => ['XitouForest', 'ZinanTemple'],
        'activities' => ['ForestBath', 'Wishing'],
        'specialties' => ['Forestry', 'Religion']
    ],
    '名間鄉' => [
        'attractions' => ['SongbolingTemple'],
        'activities' => ['TempleVisit', 'TeaTasting'],
        'specialties' => ['OolongTea', 'ReligiousCulture']
    ],
    '集集鎮' => [
        'attractions' => ['JijiStation', 'GreenTunnel'],
        'activities' => ['Cycling', 'RailwayTour'],
        'specialties' => ['RailwayCulture', 'BananaIndustry']
    ],
    '水里鄉' => [
        'attractions' => ['ChechengOldStreet', 'ShueiliKiln'],
        'activities' => ['PotteryDIY', 'OldStreetWalk2'],
        'specialties' => ['Pottery', 'OldStreet', 'WoodIndustry']
    ],
    '魚池鄉' => [
        'attractions' => ['SunMoonLake', 'WenwuTemple'],
        'activities' => ['LakeCycling', 'TeaExperience'],
        'specialties' => ['SunMoonLake', 'BlackTea', 'ThaoCulture']
    ],
    '國姓鄉' => [
        'attractions' => ['GuoxingOldStreet', 'BeigangHotSpring'],
        'activities' => ['HotSpringSoak', 'CoffeeTasting'],
        'specialties' => ['Coffee', 'HotSpring', 'HakkaCulture']
    ],
    '仁愛鄉' => [
        'attractions' => ['CingjingFarm', 'HehuanMountain'],
        'activities' => ['Stargazing', 'SheepFeeding', 'CherryBlossom'],
        'specialties' => ['HighlandFarm', 'IndigenousCulture']
    ],
    '信義鄉' => [
        'attractions' => ['DongpuHotSpring', 'ShuanglongWaterfall'],
        'activities' => ['HotSpringSoak2', 'PlumPicking'],
        'specialties' => ['Plum', 'Grape', 'BununCulture']
    ]
];

// 旅遊新聞資料（key為多語）
$tourismNews = [
    [
        'title' => $t['news_title_4'] ?? '南投意麵嘉年華讓人食指大動 2千碗麵1小時一掃而空',
        'source' => $t['news_source_聯合新聞網'] ?? '聯合新聞網',
        'date' => '2025-06-07',
        'url' => 'https://udn.com/news/story/7325/8791586'
    ],
    [
        'title' => $t['news_title_3'] ?? '南投鹿谷「竹醉日文化祭」揭幕　茶香引路走入山城文化深處',
        'source' => $t['news_source_女子樣'] ?? '女子樣',
        'date' => '2025-06-06',
        'url' => 'https://woman.udn.com/woman/story/123162/8788680'
    ],
    [
        'title' => $t['news_title_2'] ?? '集集火車站迎復駛！充氣大石虎坐鎮 改造特色候車亭',
        'source' => $t['news_source_自由時報'] ?? '自由時報',
        'date' => '2025-06-05',
        'url' => 'https://news.ltn.com.tw/news/life/breakingnews/5065576'
    ],
    [
        'title' => $t['news_title_1'] ?? '南投巧咖節人氣旺 端午連假破10萬人潮',
        'source' => $t['news_source_奇摩新聞'] ?? '奇摩新聞',
        'date' => '2025-06-02',
        'url' => 'https://tw.news.yahoo.com/%E5%8D%97%E6%8A%95%E5%B7%A7%E5%92%96%E7%AF%80%E4%BA%BA%E6%B0%A3%E6%97%BA-%E7%AB%AF%E5%8D%88%E9%80%A3%E5%81%87%E7%A0%B410%E8%90%AC%E4%BA%BA%E6%BD%AE-002607780.html'
    ]
];

// 天氣 API
function fetchCWAData($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        echo "cURL 錯誤：" . curl_error($ch);
        return null;
    }
    curl_close($ch);
    echo "<!-- CWA Raw: "; var_dump($response); echo " -->";
    return json_decode($response, true);
}
$url = "https://opendata.cwa.gov.tw/api/v1/rest/datastore/O-A0001-001?Authorization=CWA-1DB22D0D-8267-4A7B-BBE9-8D8E8F2E4FE2";
$data = fetchCWAData($url);

// 只選出南投縣的鄉鎮觀測站
$townStations = [];
if ($data && $data['success'] === "true") {
    foreach ($data['records']['Station'] as $station) {
        if (!isset($station['GeoInfo']['CountyName']) || !isset($station['GeoInfo']['TownName'])) continue;
        $county = $station['GeoInfo']['CountyName'];
        $town = $station['GeoInfo']['TownName'];
        if ($county === '南投縣' && !isset($townStations[$town])) {
            $townStations[$town] = $station;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $t['site_title'] ?? '南投觀光平台' ?></title>
    <link rel="stylesheet" href="css/nantou.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="main-content">
    <div class="container">

        <!-- ======= 輪播圖區塊（頂部大 Banner）======= -->
        <div class="carousel-header">
            <div class="carousel-container">
                <a href="attraction_日月潭.html" target="_blank" class="carousel-slide" style="background-image: url('img/日月潭2.jpg');">
                    <div class="carousel-overlay">
                        <h1 class="carousel-title"><?= $t['carousel_title_1'] ?? '日月潭自行車旅遊' ?></h1>
                        <p class="carousel-subtitle"><?= $t['carousel_subtitle_1'] ?? '一起去旅行 • Travel with You' ?></p>
                    </div>
                </a>
                <a href="attraction_清境農場.html" target="_blank" class="carousel-slide" style="background-image: url('img/清境農場.jpg');">
                    <div class="carousel-overlay">
                        <h1 class="carousel-title"><?= $t['carousel_title_2'] ?? '清境農場之美' ?></h1>
                        <p class="carousel-subtitle"><?= $t['carousel_subtitle_2'] ?? '高山美景 • 自然生態' ?></p>
                    </div>
                </a>
                <a href="attraction_車埕老街.html" target="_blank" class="carousel-slide" style="background-image: url('img/車埕老街.jpg');">
                    <div class="carousel-overlay">
                        <h1 class="carousel-title"><?= $t['carousel_title_3'] ?? '車埕小鎮' ?></h1>
                        <p class="carousel-subtitle"><?= $t['carousel_subtitle_3'] ?? '懷舊氛圍 • DIY體驗工廠' ?></p>
                    </div>
                </a>
                <a href="nantou-scenery.html" target="_blank" class="carousel-slide">
                    <iframe width="100%" height="100%" src="https://www.youtube.com/embed/KNJ7NA4ONpo?si=ucsDPRUbQVkYe4qc&autoplay=1&mute=1&loop=1&playlist=KNJ7NA4ONpo&controls=0&showinfo=0&rel=0&modestbranding=1" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </a>
            </div>
            <button class="carousel-nav carousel-prev" onclick="changeSlide(-1); event.stopPropagation();">‹</button>
            <button class="carousel-nav carousel-next" onclick="changeSlide(1); event.stopPropagation();">›</button>
            <div class="carousel-indicators">
                <div class="indicator active" onclick="currentSlide(1); event.stopPropagation();"></div>
                <div class="indicator" onclick="currentSlide(2); event.stopPropagation();"></div>
                <div class="indicator" onclick="currentSlide(3); event.stopPropagation();"></div>
                <div class="indicator" onclick="currentSlide(4); event.stopPropagation();"></div>
            </div>
            <div class="carousel-controls">
                <button class="control-btn" id="photoBtn" onclick="switchMode('photo'); event.stopPropagation();">📷</button>
                <button class="control-btn" id="videoBtn" onclick="switchMode('video'); event.stopPropagation();">🎥</button>
            </div>
        </div>

        <!-- 鄉鎮選擇 -->
        <div class="controls">
            <form method="get" class="location-selector">
                <div class="selector-label"><?= $t['select_town'] ?? '選擇鄉鎮地區：' ?></div>
                <select name="town" class="town-select" onchange="this.form.submit()">
                    <option value=""><?= $t['option_all'] ?? '南投縣' ?></option>
                    <?php foreach ($townStations as $town => $station): ?>
                    <option value="<?= htmlspecialchars($town) ?>" <?= (isset($_GET['town']) && $_GET['town'] === $town) ? 'selected' : '' ?>>
                    <?= $t['town_' . $town] ?? htmlspecialchars($town) ?>
                    </option>
                    <?php endforeach; ?>
                </select>

                <?php if(isset($_GET['lang'])): ?>
                    <input type="hidden" name="lang" value="<?= htmlspecialchars($_GET['lang']) ?>">
                <?php endif; ?>
            </form>
        </div>

        <!-- 天氣區塊 -->
        <div class="weather-section">
            <div class="section-title"><?= $t['weather_now'] ?? '即時天氣資訊' ?></div>
            <div class="weather-display">
                <?php if (isset($_GET['town']) && isset($townStations[$_GET['town']])): 
                    $station = $townStations[$_GET['town']];
                    $weather = $station['WeatherElement']['Weather'] ?? ($t['no_data'] ?? '無資料');
                    $temp = $station['WeatherElement']['AirTemperature'] ?? ($t['no_data'] ?? '無資料');
                    $humid = $station['WeatherElement']['RelativeHumidity'] ?? ($t['no_data'] ?? '無資料');
                    $rain = $station['WeatherElement']['Now']['Precipitation'] ?? ($t['no_data'] ?? '無資料');
                ?>
                    <div class="weather-grid">
                        <div class="weather-card">
                            <span class="weather-icon">🌤️</span>
                            <div class="weather-label"><?= $t['weather'] ?? '天氣狀況' ?></div>
                            <div class="weather-value">
                                <?= $t[$weather] ?? htmlspecialchars($weather) ?>

                            </div>
                        </div>

                        <div class="weather-card">
                            <span class="weather-icon">🌡️</span>
                            <div class="weather-label"><?= $t['temperature'] ?? '氣溫' ?></div>
                            <div class="weather-value"><?= htmlspecialchars($temp) ?> °C</div>
                        </div>
                        <div class="weather-card">
                            <span class="weather-icon">💧</span>
                            <div class="weather-label"><?= $t['humidity'] ?? '濕度' ?></div>
                            <div class="weather-value"><?= htmlspecialchars($humid) ?> %</div>
                        </div>
                        <div class="weather-card">
                            <span class="weather-icon">🌧️</span>
                            <div class="weather-label"><?= $t['rain'] ?? '降雨量' ?></div>
                            <div class="weather-value"><?= htmlspecialchars($rain) ?> mm</div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="no-selection"><?= $t['please_select_town'] ?? '請選擇鄉鎮以查看即時天氣資訊' ?></div>
                <?php endif; ?>
            </div>
        </div>

        <!-- 建議行程 -->
            <div class="tourism-section">
        <div class="section-title tourism-title"><?= $t['suggest_title'] ?? '南投好好玩' ?></div>
        <?php if (isset($_GET['town']) && isset($tourismData[$_GET['town']])): 
            $tourism = $tourismData[$_GET['town']];
        ?>
            <div class="tourism-cards">
                <div class="tourism-card">
                    <div class="tourism-card-header">
                        <div class="tourism-icon">🏞️</div>
                        <div class="tourism-card-title"><?= $t['suggest_attraction'] ?? '推薦景點' ?></div>
                    </div>
                    <div class="tourism-items">
                        <?php foreach ($tourism['attractions'] as $key): ?>
                            <a href="attraction_<?= urlencode($key) ?>.html" class="tourism-button attraction-button" target="_blank">
                                <?= $t['attraction_' . $key] ?? $key ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="tourism-card">
                    <div class="tourism-card-header">
                        <div class="tourism-icon">🎯</div>
                        <div class="tourism-card-title"><?= $t['suggest_activity'] ?? '推薦活動' ?></div>
                    </div>
                    <div class="tourism-items">
                        <?php foreach ($tourism['activities'] as $key): ?>
                            <a href="activity_<?= urlencode($key) ?>.html" class="tourism-button activity-button" target="_blank">
                                <?= $t['activity_' . $key] ?? $key ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="tourism-card">
                    <div class="tourism-card-header">
                        <div class="tourism-icon">🍴</div>
                        <div class="tourism-card-title"><?= $t['suggest_specialty'] ?? '在地特色' ?></div>
                    </div>
                    <div class="tourism-items">
                        <?php foreach ($tourism['specialties'] as $key): ?>
                            <a href="specialty_<?= urlencode($key) ?>.html" class="tourism-button specialty-button" target="_blank">
                                <?= $t['specialty_' . $key] ?? $key ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="tourism-no-selection"><?= $t['please_select_town2'] ?? '請選擇鄉鎮以查看建議行程' ?></div>
        <?php endif; ?>

            <br><br>
            <div class="section-title news-title"><?= $t['news_title'] ?? '最新消息' ?></div>
            <div class="news-container">
                <div class="news-grid">
                    <?php foreach ($tourismNews as $news): ?>
                        <div class="news-card">
                            <a href="<?= htmlspecialchars($news['url']) ?>" target="_blank" class="news-link">
                                <h3 class="news-title-text"><?= $news['title'] ?></h3>
                                <div class="news-meta">
                                    <span class="news-source"><?= $news['source'] ?></span>
                                    <span class="news-date"><?= htmlspecialchars($news['date']) ?></span>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
               
            </div>
            <br><br><br>
            <div class="section-title tourism-title"><?= $t['fun_title'] ?? '南投玩透透' ?></div>
        </div>

        <!-- 推薦景點輪播 -->
        <div class="attraction-carousel-section">
            <div class="attraction-carousel-container">
                <button class="attraction-nav attraction-prev" onclick="changeAttractionSlide(-1)">‹</button>
                <div class="attraction-carousel-wrapper">
                    <div class="attraction-carousel-track" id="attractionTrack">
                        <!-- 拉魯島 -->
                        <div class="attraction-card">
                            <a href="attraction_拉魯島.html" target="_blank">
                                <div class="attraction-image" style="background-image: url('img/拉魯島.jpg');">
                                    <div class="attraction-overlay">
                                        <h3 class="attraction-title"><?= $t['attraction_拉魯島'] ?? '拉魯島' ?></h3>
                                        <p class="attraction-description"><?= $t['desc_拉魯島'] ?? '拉魯島是日月潭中最大的島嶼，島上自然景觀豐富，環境清幽，適合散步、觀賞湖光山色' ?></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- 雙龍瀑布七彩吊橋 -->
                        <div class="attraction-card">
                            <a href="attraction_雙龍瀑布.html" target="_blank">
                                <div class="attraction-image" style="background-image: url('img/雙龍瀑布.jpg');">
                                    <div class="attraction-overlay">
                                        <h3 class="attraction-title"><?= $t['attraction_雙龍瀑布'] ?? '雙龍瀑布七彩吊橋' ?></h3>
                                        <p class="attraction-description"><?= $t['desc_雙龍瀑布'] ?? '全台最長最深的吊橋，橫跨山谷，可欣賞壯觀的雙龍瀑布和七彩彩虹' ?></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- 九九峰 -->
                        <div class="attraction-card">
                            <a href="attraction_九九峰.html" target="_blank">
                                <div class="attraction-image" style="background-image: url('img/九九峰動物樂園.jpg');">
                                    <div class="attraction-overlay">
                                        <h3 class="attraction-title"><?= $t['attraction_九九峰'] ?? '九九峰動物樂園' ?></h3>
                                        <p class="attraction-description"><?= $t['desc_九九峰'] ?? '九九峰動物樂園位於南投縣草屯鎮，是亞洲規模最大的鳥類主題動物園，擁有數十種珍奇鳥類與多種可愛動物' ?></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- 合歡山 -->
                        <div class="attraction-card">
                            <a href="attraction_合歡山.html" target="_blank">
                                <div class="attraction-image" style="background-image: url('img/合歡山.jpg');">
                                    <div class="attraction-overlay">
                                        <h3 class="attraction-title"><?= $t['attraction_合歡山'] ?? '合歡山' ?></h3>
                                        <p class="attraction-description"><?= $t['desc_合歡山'] ?? '合歡山位於南投縣仁愛鄉與花蓮縣交界，是台灣著名的高山旅遊勝地，也是台灣公路最高點所在地（武嶺海拔3275公尺）' ?></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- 九族文化村 -->
                        <div class="attraction-card">
                            <a href="attraction_九族文化村.html" target="_blank">
                                <div class="attraction-image" style="background-image: url('img/九族文化村.jpg');">
                                    <div class="attraction-overlay">
                                        <h3 class="attraction-title"><?= $t['attraction_九族文化村'] ?? '九族文化村' ?></h3>
                                        <p class="attraction-description"><?= $t['desc_九族文化村'] ?? '九族文化村位於南投縣魚池鄉大林村，緊鄰著名的日月潭風景區，是結合台灣原住民文化與主題遊樂園的大型綜合旅遊景點' ?></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- 日月潭 -->
                        <div class="attraction-card">
                            <a href="attraction_日月潭.html" target="_blank">
                                <div class="attraction-image" style="background-image: url('img/日月潭.jpg');">
                                    <div class="attraction-overlay">
                                        <h3 class="attraction-title"><?= $t['attraction_日月潭'] ?? '日月潭' ?></h3>
                                        <p class="attraction-description"><?= $t['desc_日月潭'] ?? '全台最大淡水湖泊「日月潭」位於南投魚池鄉，潭面碧綠加上群山圍繞，像一幅壯麗的山水畫' ?></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- 更多景點如有直接補上 -->
                    </div>
                </div>
                <button class="attraction-nav attraction-next" onclick="changeAttractionSlide(1)">›</button>
            </div>
            <div class="attraction-more-btn-container">
                <a href="nearby_attractions.php" class="attraction-more-btn" target="_blank"><?= $t['more_attractions'] ?? '更多景點' ?></a>
            </div>
        </div>
    </div>
    </div>
<script>
// ======= 頂部大 Banner 輪播 =======
let currentSlideIndex = 0;
let currentMode = 'photo'; // 'photo' or 'video'
let autoSlideInterval;
const slides = document.querySelectorAll('.carousel-slide');
const indicators = document.querySelectorAll('.indicator');
const photoSlides = [0, 1, 2]; // 圖片
const videoSlides = [3]; // 影片

function showSlide(index) {
    slides.forEach((slide, i) => {
        slide.classList.toggle('active', i === index);
    });
    indicators.forEach((indicator, i) => {
        indicator.classList.toggle('active', i === index);
    });
    currentSlideIndex = index;
}
function changeSlide(direction) {
    const availableSlides = currentMode === 'photo' ? photoSlides : videoSlides;
    let currentIdxInMode = availableSlides.indexOf(currentSlideIndex);
    let newIndex = currentIdxInMode + direction;
    if (newIndex >= availableSlides.length) newIndex = 0;
    if (newIndex < 0) newIndex = availableSlides.length - 1;
    showSlide(availableSlides[newIndex]);
}
function currentSlide(n) {
    showSlide(n - 1);
}
function switchMode(mode) {
    currentMode = mode;
    document.getElementById('photoBtn').classList.toggle('active', mode === 'photo');
    document.getElementById('videoBtn').classList.toggle('active', mode === 'video');
    const availableSlides = mode === 'photo' ? photoSlides : videoSlides;
    showSlide(availableSlides[0]);
    startAutoSlide();
}
function startAutoSlide() {
    clearInterval(autoSlideInterval);
    autoSlideInterval = setInterval(() => { changeSlide(1); }, 4000);
}
function stopAutoSlide() { clearInterval(autoSlideInterval); }
document.addEventListener('DOMContentLoaded', function() {
    showSlide(0);
    switchMode('photo');
    document.querySelector('.carousel-header').addEventListener('mouseenter', stopAutoSlide);
    document.querySelector('.carousel-header').addEventListener('mouseleave', startAutoSlide);
    startAutoSlide();
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'ArrowLeft') changeSlide(-1);
    if (e.key === 'ArrowRight') changeSlide(1);
});

// ======= 景點輪播 =======
let attractionCurrentIndex = 0;
let attractionCardsPerView = 3;
let attractionTotalCards = document.querySelectorAll('.attraction-card').length;
let attractionMaxIndex = Math.max(0, attractionTotalCards - attractionCardsPerView);
function updateAttractionCarousel() {
    const track = document.getElementById('attractionTrack');
    if (!track) return;
    const cardWidth = 350;
    const gap = 20;
    const translateX = -(attractionCurrentIndex * (cardWidth + gap));
    track.style.transform = `translateX(${translateX}px)`;
}
function changeAttractionSlide(direction) {
    attractionCurrentIndex += direction;
    if (attractionCurrentIndex < 0) {
        attractionCurrentIndex = attractionMaxIndex;
    } else if (attractionCurrentIndex > attractionMaxIndex) {
        attractionCurrentIndex = 0;
    }
    updateAttractionCarousel();
}
function handleAttractionResize() {
    const container = document.querySelector('.attraction-carousel-container');
    if (!container) return;
    const containerWidth = container.offsetWidth;
    if (containerWidth <= 480) {
        attractionCardsPerView = 1;
    } else if (containerWidth <= 768) {
        attractionCardsPerView = 2;
    } else {
        attractionCardsPerView = 3;
    }
    attractionMaxIndex = Math.max(0, attractionTotalCards - attractionCardsPerView);
    if (attractionCurrentIndex > attractionMaxIndex) {
        attractionCurrentIndex = attractionMaxIndex;
    }
    updateAttractionCarousel();
}
document.addEventListener('DOMContentLoaded', function() {
    updateAttractionCarousel();
    window.addEventListener('resize', handleAttractionResize);
});
</script>
<?php include 'footer.php'; ?>
</body>
</html>
