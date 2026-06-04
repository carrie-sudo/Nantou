<?php
include 'text.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (isset($_GET['lang']) && in_array($_GET['lang'], ['zh-TW', 'en'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'zh-TW';
$t = $TEXT[$lang];

$attractionsData = [
    [
        'id' => 1,
        'name' => '清境農場',
        'area' => '仁愛鄉',
        'category' => '文化景點',
        'image' => 'img/清境農場.jpg',
        'description' => '青青草原是清境農場內最受歡迎的景點，以寬廣的綠色草原和悠閒自在的綿羊群聞名，被譽為「霧上桃源」。',
        'tags' => ['高山農場', '綿羊秀', '避暑', '觀星']
    ],
    [
        'id' => 2,
        'name' => '合歡山',
        'area' => '仁愛鄉',
        'category' => '自然景觀',
        'image' => 'img/合歡山.jpg',
        'description' => '合歡山位於南投縣仁愛鄉與花蓮縣交界，是台灣著名的高山旅遊勝地，也是台灣公路最高點所在地（武嶺海拔3275公尺）。',
        'tags' => ['高山農場', '綿羊秀', '避暑', '觀星']
    ],
    [
        'id' => 3,
        'name' => '雙龍瀑布',
        'area' => '信義鄉',
        'category' => '自然景觀',
        'image' => 'img/雙龍瀑布.jpg',
        'description' => '全台最長最深的吊橋，橫跨山谷，可欣賞壯觀的雙龍瀑布和七彩彩虹。',
        'tags' => ['吊橋', '瀑布', '彩虹', '刺激']
    ],
    [
        'id' => 4,
        'name' => '東埔溫泉',
        'area' => '信義鄉',
        'category' => '文化景點',
        'image' => 'img/東埔溫泉.jpg',
        'description' => '東埔溫泉位於南投縣信義鄉陳有蘭溪畔，海拔約1,120至1,200公尺，是台灣中部著名的溫泉聖地和布農族部落。',
        'tags' => ['梅子', '葡萄', '布農族文化']
    ],
    [
        'id' => 5,
        'name' => '中興新村',
        'area' => '南投市',
        'category' => '文化景點',
        'image' => 'img/中興新村.jpg',
        'description' => '中興新村佔地約200公頃，結合辦公與住宅，打造田園式行政社區，強調「花園城市」理念。',
        'tags' => ['日式歷史建築', '酒文化', '老街散步', '文創市集']
    ],
    [
        'id' => 6,
        'name' => '南投酒廠',
        'area' => '南投市',
        'category' => '文化景點',
        'image' => 'img/南投酒廠.jpg',
        'description' => '酒廠結合傳統與現代釀酒技術，生產葡萄酒、威士忌、白蘭地、蘭姆酒及多種水果酒，提供品酒體驗與酒文化介紹，是南投知名的觀光工廠與旅遊景點。',
        'tags' => ['日式歷史建築', '酒文化', '老街散步', '文創市集']
    ],
    [
        'id' => 7,
        'name' => '九九峰',
        'area' => '草屯鎮',
        'category' => '文化景點',
        'image' => 'img/九九峰動物樂園.jpg',
        'description' => '九九峰動物樂園位於南投縣草屯鎮，是亞洲規模最大的鳥類主題動物園，園區占地約4000坪，擁有數十種珍奇鳥類與多種可愛動物。',
        'tags' => ['樂園', '傳統工藝體驗', '木工藝', '傳統小吃']
    ],
    [
        'id' => 8,
        'name' => '寶島時代村',
        'area' => '草屯鎮',
        'category' => '文化景點',
        'image' => 'img/寶島時代村.jpg',
        'description' => '園區以台灣夜市文化為主軸，融合復古街景、地方小吃、鄉土民情與傳統生活元素，打造全台最大的室內復古主題文化村。',
        'tags' => ['樂園', '傳統工藝體驗', '木工藝', '傳統小吃']
    ],
    [
        'id' => 9,
        'name' => '埔里酒廠',
        'area' => '埔里鎮',
        'category' => '文化景點',
        'image' => 'img/埔里酒廠.jpg',
        'description' => '埔里酒廠位於南投縣埔里鎮，是台灣菸酒股份有限公司旗下的觀光酒廠，擁有超過百年歷史。',
        'tags' => ['造紙DIY', '酒文化體驗', '觀光酒廠']
    ],
    [
        'id' => 10,
        'name' => '紙教堂',
        'area' => '埔里鎮',
        'category' => '文化景點',
        'image' => 'img/紙教堂.jpg',
        'description' => '紙教堂（Paper Dome）原址位於日本神戶，由著名建築師坂茂於1995年阪神大地震後設計建造，作為臨時的教會聚會所。',
        'tags' => ['造紙DIY', '酒文化體驗', '觀光酒廠']
    ],
    [
        'id' => 11,
        'name' => '溪頭森林遊樂區',
        'area' => '竹山鎮',
        'category' => '文化景點',
        'image' => 'img/溪頭森林遊樂區.jpg',
        'description' => '溪頭森林遊樂區位於南投縣鹿谷鄉，是台灣著名的森林遊憩與自然教育園區。',
        'tags' => ['森林', '空中走廊', '宗教信仰', '芬多精']
    ],
    [
        'id' => 12,
        'name' => '紫南宮',
        'area' => '竹山鎮',
        'category' => '文化景點',
        'image' => 'img/竹山紫南宮.jpg',
        'description' => '廟方為扶助居民，於農曆正月十五、十六兩天開放信眾向土地公借取「福德金」，成為台灣獨特的「神明銀行」文化。',
        'tags' => ['森林', '空中走廊', '宗教信仰', '芬多精']
    ],
    [
        'id' => 13,
        'name' => '松柏嶺受天宮',
        'area' => '名間鄉',
        'category' => '文化景點',
        'image' => 'img/松柏嶺天受宮.jpg',
        'description' => '靈山聖地天受宮，俗稱松柏嶺受天宮，是南投縣名間鄉松柏嶺地區的重要信仰中心，主祀北極玄天上帝。',
        'tags' => ['宮廟參拜', '烏龍茶', '宗教文化']
    ],
    [
        'id' => 14,
        'name' => '集集火車站',
        'area' => '集集鎮',
        'category' => '文化景點',
        'image' => 'img/集集火車站.jpg',
        'description' => '集集車站位於南投縣集集鎮，是臺灣鐵路公司集集線的鐵路車站，也是集集鎮的交通門戶與重要地標。',
        'tags' => ['騎單車', '鐵道旅遊', '香蕉產業']
    ],
    [
        'id' => 15,
        'name' => '綠色隧道',
        'area' => '集集鎮',
        'category' => '文化景點',
        'image' => 'img/綠色隧道.jpg',
        'description' => '集集綠色隧道位於南投縣名間鄉與集集鎮交界，全長約4.5公里，是一條由日治時期（約1931年）種植的老樟樹所形成的綠蔭大道。',
        'tags' => ['騎單車', '鐵道旅遊', '香蕉產業']
    ],
    [
        'id' => 16,
        'name' => '車埕老街',
        'area' => '水里鄉',
        'category' => '文化景點',
        'image' => 'img/車埕老街.jpg',
        'description' => '車埕位於南投縣水里鄉明潭壩下方，昔日因興建大觀發電廠及伐木業而繁榮，是南投重要的木材集散地，曾被稱為「小台北」。',
        'tags' => ['陶藝DIY', '老街', '木業']
    ],
    [
        'id' => 17,
        'name' => '水里蛇窯',
        'area' => '水里鄉',
        'category' => '文化景點',
        'image' => 'img/水里蛇窯陶藝文化園區.jpg',
        'description' => '水里蛇窯位於南投縣水里鄉頂崁村，鄰近日月潭，是台灣現存年代最久遠且仍正常運作的蛇窯之一，創立於1927年。',
        'tags' => ['陶藝DIY', '老街', '木業']
    ],
    [
        'id' => 18,
        'name' => '日月潭',
        'area' => '魚池鄉',
        'category' => '自然景觀',
        'image' => 'img/日月潭.jpg',
        'description' => '全台最大淡水湖泊「日月潭」位於南投魚池鄉，潭面碧綠加上群山圍繞，像一幅壯麗的山水畫。',
        'tags' => ['環湖自行車', '紅茶', '日月潭', '邵族文化']
    ],
    [
        'id' => 19,
        'name' => '文武廟',
        'area' => '魚池鄉',
        'category' => '文化景點',
        'image' => 'img/文武廟.jpg',
        'description' => '日月潭文武廟位於南投縣魚池鄉日月潭北邊山腰，背山面湖，風景秀麗，為台灣著名的宗教與文化景點。',
        'tags' => ['環湖自行車', '紅茶', '日月潭', '邵族文化']
    ],
    [
        'id' => 20,
        'name' => '國姓老街',
        'area' => '國姓鄉',
        'category' => '文化景點',
        'image' => 'img/國姓老街.jpg',
        'description' => '國姓老街位於南投縣國姓鄉國姓村，是國姓鄉的歷史文化核心區。老街以「國姓爺」鄭成功雕像為地標起點，延伸至紅磚鋪成的步道。',
        'tags' => ['溫泉泡湯', '咖啡品嚐', '客家文化']
    ],
    [
        'id' => 21,
        'name' => '北港溪溫泉',
        'area' => '國姓鄉',
        'category' => '自然景觀',
        'image' => 'img/北港溪溫泉.jpg',
        'description' => ' 北港溪溫泉位於南投縣國姓鄉，是南投新開發的溫泉區，鄰近惠蓀林場與泰雅渡假村。',
        'tags' => ['溫泉泡湯', '咖啡品嚐', '客家文化']
    ]
];

$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';
$selectedArea = isset($_GET['area']) ? $_GET['area'] : '';

$filteredAttractions = $attractionsData;
if (!empty($searchTerm) || !empty($selectedArea)) {
    $filteredAttractions = array_filter($attractionsData, function($attraction) use ($searchTerm, $selectedArea) {
        $matchesSearch = empty($searchTerm) ||
            stripos($attraction['name'], $searchTerm) !== false ||
            stripos($attraction['description'], $searchTerm) !== false ||
            array_filter($attraction['tags'], function($tag) use ($searchTerm) {
                return stripos($tag, $searchTerm) !== false;
            });
        $matchesArea = empty($selectedArea) || $attraction['area'] === $selectedArea;
        return $matchesSearch && $matchesArea;
    });
}
$filteredAttractions = array_values($filteredAttractions);
$totalCount = count($filteredAttractions);
?>

<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $t['search_page_title'] ?? '南投縣景點搜尋' ?> - <?= $t['site_title'] ?? '智慧觀光導覽系統' ?></title>
    <link rel="stylesheet" href="css/nearby_attractions.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="main-content">
    <div class="container">
        <!-- 標題區域 -->
        <div class="header">
            <h1 class="header-title">🏞️ <?= $t['attractions_title'] ?? '南投景點' ?></h1>
            <p class="header-subtitle"><?= $t['attractions_subtitle'] ?? '探索南投之美 • 發現在地魅力' ?></p>
        </div>

        <!-- 搜尋區域 -->
        <div class="search-section">
            <form method="GET" action="">
                <div class="search-container">
                    <input type="text" class="search-input" name="search"
                        placeholder="<?= $t['search_placeholder'] ?? '搜尋景點名稱、活動或特色...' ?>"
                        value="<?= htmlspecialchars($searchTerm); ?>">
                    <select class="area-select" name="area" onchange="this.form.submit()">
                        <option value=""><?= $t['all_area'] ?? '所有地區' ?></option>
                        <?php
                        $areas = ['南投市','草屯鎮','埔里鎮','竹山鎮','名間鄉','集集鎮','水里鄉','魚池鄉','國姓鄉','仁愛鄉','信義鄉'];
                        foreach ($areas as $area) {
                            $selected = $selectedArea === $area ? 'selected' : '';
                            echo '<option value="'.htmlspecialchars($area).'" '.$selected.'>' . ($t['area_'.$area] ?? $area) . '</option>';
                        }
                        ?>
                    </select>
                    <button type="submit" class="search-btn">🔍 <?= $t['search_btn'] ?? '搜尋' ?></button>
                </div>
            </form>

            <div class="controls">
                <div class="result-count"><?= $t['total_count'] ?? '總共' ?> <?= $totalCount ?> <?= $t['records'] ?? '筆記錄' ?></div>
                <div class="view-controls">
                    <div class="view-toggle">
                        <button class="view-btn active" onclick="switchView('grid')" type="button">🔳</button>
                        <button class="view-btn" onclick="switchView('list')" type="button">📋</button>
                    </div>
                </div>
            </div>

            <div class="attractions-grid" id="attractionsGrid">
                <?php if (empty($filteredAttractions)): ?>
                    <div class="no-results" style="grid-column: 1 / -1;">
                        <div class="no-results-icon">🔍</div>
                        <div class="no-results-text"><?= $t['no_result'] ?? '沒有找到符合條件的景點' ?></div>
                    </div>
                <?php else: ?>
                    <?php foreach (array_slice($filteredAttractions, 0, 8) as $attraction): ?>
                        <a href="attraction_<?= urlencode($attraction['name']); ?>.html" class="attraction-card" target="_blank">
                            <div class="card-image" style="background-image: url('<?= $attraction['image']; ?>')">
                                <div class="card-category"><?= $t['category_' . $attraction['category']] ?? $attraction['category']; ?></div>
                            </div>
                            <div class="card-content">
                                <h3 class="card-title"><?= $t['attraction_' . $attraction['name']] ?? $attraction['name']; ?></h3>
                                <div class="card-location">
                                    <span>📍</span>
                                    <span><?= $t['area_' . $attraction['area']] ?? $attraction['area']; ?></span>
                                </div>
                                <p class="card-description"><?= $t['desc_' . $attraction['name']] ?? $attraction['description']; ?></p>
                                <div class="card-tags">
                                    <?php foreach ($attraction['tags'] as $tag): ?>
                                        <span class="tag"><?= $t['tag_' . $tag] ?? $tag; ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="attractions-list" id="attractionsList" style="display: none;">
                <!-- 列表視圖由 JavaScript 控制 -->
            </div>

            <?php if (count($filteredAttractions) > 8): ?>
                <div class="load-more">
                    <button class="load-more-btn" onclick="loadMore()" id="loadMoreBtn"><?= $t['load_more'] ?? '載入更多景點' ?></button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
const attractionsData = <?php echo json_encode($filteredAttractions); ?>;
let filteredAttractions = [...attractionsData];
let currentView = 'grid';
let displayCount = 8;
const t = <?php echo json_encode($t, JSON_UNESCAPED_UNICODE); ?>;

function createAttractionCard(attraction) {
    const tagsHtml = attraction.tags.map(tag => `<span class="tag">${t['tag_' + tag] || tag}</span>`).join('');
    if (currentView === 'list') {
        return `
            <a href="attraction_${encodeURIComponent(attraction.name)}.html" class="attraction-card list-view" target="_blank">
                <div class="card-image list-image" style="background-image: url('${attraction.image}')">
                    <div class="card-category">${t['category_' + attraction.category] || attraction.category}</div>
                </div>
                <div class="card-content list-content">
                    <div class="card-header">
                        <h3 class="card-title">${t['attraction_' + attraction.name] || attraction.name}</h3>
                        <div class="card-location">
                            <span>📍</span>
                            <span>${t['area_' + attraction.area] || attraction.area}</span>
                        </div>
                    </div>
                    <p class="card-description">${t['desc_' + attraction.name] || attraction.description}</p>
                    <div class="card-tags">${tagsHtml}</div>
                </div>
            </a>
        `;
    } else {
        return `
            <a href="attraction_${encodeURIComponent(attraction.name)}.html" class="attraction-card" target="_blank">
                <div class="card-image" style="background-image: url('${attraction.image}')">
                    <div class="card-category">${t['category_' + attraction.category] || attraction.category}</div>
                </div>
                <div class="card-content">
                    <h3 class="card-title">${t['attraction_' + attraction.name] || attraction.name}</h3>
                    <div class="card-location">
                        <span>📍</span>
                        <span>${t['area_' + attraction.area] || attraction.area}</span>
                    </div>
                    <p class="card-description">${t['desc_' + attraction.name] || attraction.description}</p>
                    <div class="card-tags">${tagsHtml}</div>
                </div>
            </a>
        `;
    }
}
function displayAttractions() {
    const gridContainer = document.getElementById('attractionsGrid');
    const listContainer = document.getElementById('attractionsList');
    const attractionsToShow = filteredAttractions.slice(0, displayCount);
    if (attractionsToShow.length === 0) {
        showNoResults();
        return;
    }
    const html = attractionsToShow.map(attraction => createAttractionCard(attraction)).join('');
    if (currentView === 'grid') {
        gridContainer.innerHTML = html;
        gridContainer.style.display = 'grid';
        listContainer.style.display = 'none';
    } else {
        listContainer.innerHTML = html;
        listContainer.style.display = 'flex';
        listContainer.style.flexDirection = 'column';
        gridContainer.style.display = 'none';
    }
    updateLoadMoreButton();
}
function updateLoadMoreButton() {
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    const loadMoreContainer = document.querySelector('.load-more');
    if (loadMoreContainer) {
        if (displayCount >= filteredAttractions.length) {
            loadMoreContainer.style.display = 'none';
        } else {
            loadMoreContainer.style.display = 'block';
        }
    }
}
function loadMore() {
    displayCount += 8;
    displayAttractions();
}
function switchView(view) {
    currentView = view;
    document.querySelectorAll('.view-btn').forEach(btn => btn.classList.remove('active'));
    if (view === 'grid') {
        document.querySelector('.view-btn:first-child').classList.add('active');
    } else {
        document.querySelector('.view-btn:last-child').classList.add('active');
    }
    displayAttractions();
}
function showNoResults() {
    const gridContainer = document.getElementById('attractionsGrid');
    const listContainer = document.getElementById('attractionsList');
    const noResultsHtml = `
        <div class="no-results" style="grid-column: 1 / -1;">
            <div class="no-results-icon">🔍</div>
            <div class="no-results-text">${t['no_result'] || '沒有找到符合條件的景點'}</div>
        </div>
    `;
    if (currentView === 'grid') {
        gridContainer.innerHTML = noResultsHtml;
        gridContainer.style.display = 'grid';
        listContainer.style.display = 'none';
    } else {
        listContainer.innerHTML = noResultsHtml;
        listContainer.style.display = 'flex';
        gridContainer.style.display = 'none';
    }
    const loadMoreContainer = document.querySelector('.load-more');
    if (loadMoreContainer) {
        loadMoreContainer.style.display = 'none';
    }
}
document.addEventListener('DOMContentLoaded', function() {
    displayAttractions();
});
</script>
</body>
</html>
