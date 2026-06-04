<?php
include 'text.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (isset($_GET['lang']) && in_array($_GET['lang'], ['zh-TW', 'en'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'zh-TW';
$t = $TEXT[$lang];
// 處理行程選擇
$selected_trip = isset($_GET['trip']) ? $_GET['trip'] : '2day';
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $t['sustain_title'] ?? '南投永續旅遊行程規劃 - 綠色旅行指南' ?></title>
    <link rel="stylesheet" href="css/南投永續旅遊行程規劃.css">
</head>

<body>
<?php include 'navbar.php'; ?>
    <div class="container">
        <!-- 標題區域 -->
        <div class="header">
            <h1 class="header-title">🌿 <?= $t['sustain_title'] ?? '南投永續旅遊行程規劃' ?></h1>
            <p class="header-description">
                <?= $t['sustain_subtitle'] ?? '透過低碳交通、環境教育、在地文化體驗與綠色餐飲住宿，讓旅行既精彩又友善環境' ?>
            </p>
            <!-- 行程選擇器 -->
            <div class="trip-selector">
                <h3>🚴‍♀️ <?= $t['sustain_choose_days'] ?? '選擇您的旅行天數' ?></h3>
                <div class="trip-buttons">
                    <a href="?trip=2day" class="trip-btn <?php echo $selected_trip == '2day' ? 'active' : ''; ?>">
                        <?= $t['sustain_2day_btn'] ?? '2天1夜輕鬆遊' ?>
                    </a>
                    <a href="?trip=3day" class="trip-btn <?php echo $selected_trip == '3day' ? 'active' : ''; ?>">
                        <?= $t['sustain_3day_btn'] ?? '3天2夜深度遊' ?>
                    </a>
                </div>
            </div>
        </div>

        <!-- 內容區域 -->
        <div class="content">
            <!-- 行程理念 -->
            <div class="concept-card">
                <h2 class="concept-title">🎯 <?= $t['sustain_concept_title'] ?? '行程亮點與規劃理念' ?></h2>
                <ul class="concept-list">
                    <li><?= $t['sustain_concept1'] ?? '優先選擇環保標章旅館、綠色餐廳' ?></li>
                    <li><?= $t['sustain_concept2'] ?? '以大眾運輸、單車、步行等低碳方式移動' ?></li>
                    <li><?= $t['sustain_concept3'] ?? '深入環境教育設施與在地文化場域' ?></li>
                    <li><?= $t['sustain_concept4'] ?? '支持在地產業與社區共榮' ?></li>
                    <li><?= $t['sustain_concept5'] ?? '鼓勵自備環保餐具、盥洗用品，減少一次性用品' ?></li>
                </ul>
            </div>

            <?php if ($selected_trip == '2day'): ?>
            <!-- 2天1夜行程 -->
            <!-- Day 1 -->
            <div class="day-card">
                <div class="day-header">
                    🌅 <?= $t['sustain_2day1_title'] ?? 'Day 1：日月潭低碳體驗' ?>
                </div>
                <div class="day-content">
                    <div class="time-section">
                        <div class="time-header"><?= $t['morning'] ?? '上午' ?></div>
                        <ul class="activity-list">
                            <li><?= $t['sustain_2day1_morning1'] ?? '搭乘台灣好行或大眾運輸抵達' ?><a href="attraction_日月潭.html" class="clickable-location"><?= $t['sun_moon_lake'] ?? '日月潭' ?></a></li>
                            <li><?= $t['sustain_2day1_morning2'] ?? '參觀日月潭環境教育中心— 認識湖泊生態與永續管理' ?></li>
                            <li><?= $t['sustain_2day1_morning3'] ?? '騎乘自行車環湖，體驗世界級自行車道，欣賞「夕照九蛙」、「永結同心橋」等新八景' ?></li>
                        </ul>
                    </div>

                    <div class="time-section">
                        <div class="time-header"><?= $t['noon'] ?? '中午' ?></div>
                        <ul class="activity-list">
                            <li><?= $t['sustain_2day1_noon'] ?? '在日月潭選擇用餐' ?><a href="https://utpuli.com/page/html/about.php" class="clickable-location"><?= $t['eco_restaurant'] ?? '環保標章餐廳' ?></a><?= $t['sustain_2day1_noon2'] ?? '，品嚐在地食材' ?></li>
                        </ul>
                    </div>

                    <div class="time-section">
                        <div class="time-header"><?= $t['afternoon'] ?? '下午' ?></div>
                        <ul class="activity-list">
                            <li><?= $t['sustain_2day1_afternoon1'] ?? '參觀向山行政暨遊客中心 — 欣賞建築與自然融合之美' ?></li>
                            <li><?= $t['sustain_2day1_afternoon2'] ?? '可搭乘電動船或環湖巴士，低碳遊覽潭區' ?></li>
                            <li><?= $t['sustain_2day1_afternoon3'] ?? '選擇' ?><a href="attraction_九族文化村.html" class="clickable-location"><?= $t['aboriginal_village'] ?? '九族文化村' ?></a><?= $t['sustain_2day1_afternoon4'] ?? '體驗原住民文化（可搭纜車前往，減少交通碳排）' ?></li>
                        </ul>
                    </div>

                    <div class="time-section">
                        <div class="time-header"><?= $t['night'] ?? '晚上' ?></div>
                        <ul class="activity-list">
                            <li><?= $t['sustain_2day1_night'] ?? '入住日月潭' ?><a href="https://www.fleurdechinehotel.com/" class="clickable-location"><?= $t['eco_hotel'] ?? '環保旅館' ?></a><?= $t['sustain_2day1_night2'] ?? '，享受湖畔夜色' ?></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Day 2 -->
            <div class="day-card">
                <div class="day-header">
                    🏔️ <?= $t['sustain_2day2_title'] ?? 'Day 2：山林永續與生態教育' ?>
                </div>
                <div class="day-content">
                    <div class="time-section">
                        <div class="time-header"><?= $t['morning'] ?? '上午' ?></div>
                        <ul class="activity-list">
                            <li><?= $t['sustain_2day2_morning1'] ?? '前往' ?><a href="attraction_集集火車站.html" class="clickable-location"><?= $t['jiji_town'] ?? '集集小鎮' ?></a><?= $t['sustain_2day2_morning2'] ?? ' — 騎單車遊集集綠色隧道，感受鄉村慢活' ?></li>
                            <li><?= $t['sustain_2day2_morning3'] ?? '參觀特有生物研究保育中心 — 認識台灣特有動植物與保育行動' ?></li>
                        </ul>
                    </div>

                    <div class="time-section">
                        <div class="time-header"><?= $t['noon'] ?? '中午' ?></div>
                        <ul class="activity-list">
                            <li><?= $t['sustain_2day2_noon'] ?? '在集集鎮選擇在地綠色餐廳用餐' ?></li>
                        </ul>
                    </div>

                    <div class="time-section">
                        <div class="time-header"><?= $t['afternoon'] ?? '下午' ?></div>
                        <ul class="activity-list">
                            <li><?= $t['sustain_2day2_afternoon1'] ?? '可選擇前往' ?><a href="attraction_溪頭森林遊樂區.html" class="clickable-location"><?= $t['xitou'] ?? '溪頭自然教育園區' ?></a><?= $t['sustain_2day2_afternoon2'] ?? '或杉林溪森林生態渡假園區進行森林浴、步道健行，體驗環境教育設施' ?></li>
                            <li><?= $t['sustain_2day2_afternoon3'] ?? '若時間充裕，可參加園區導覽或生態工作坊，深化永續旅遊體驗' ?></li>
                        </ul>
                    </div>

                    <div class="time-section">
                        <div class="time-header"><?= $t['evening'] ?? '傍晚' ?></div>
                        <ul class="activity-list">
                            <li><?= $t['sustain_2day2_evening'] ?? '返回出發地' ?></li>
                        </ul>
                    </div>
                </div>
            </div>

            <?php else: ?>
            <!-- 3天2夜行程 -->
            <!-- Day 1 -->
            <div class="day-card">
                <div class="day-header">
                    🚲 <?= $t['sustain_3day1_title'] ?? 'Day 1：集集小鎮與永續步道' ?>
                </div>
                <div class="day-content">
                    <div class="time-section">
                        <div class="time-header"><?= $t['morning'] ?? '上午' ?></div>
                        <ul class="activity-list">
                            <li><?= $t['sustain_3day1_morning1'] ?? '搭乘大眾運輸抵達南投（建議高鐵台中站或彰化站轉乘）' ?></li>
                            <li><?= $t['sustain_3day1_morning2'] ?? '前往' ?><a href="attraction_集集火車站.html" class="clickable-location"><?= $t['jiji_town'] ?? '集集小鎮' ?></a><?= $t['sustain_3day1_morning3'] ?? '，租借自行車，騎行著名的綠色隧道，感受鄉村慢活與生態綠意' ?></li>
                        </ul>
                    </div>

                    <div class="time-section">
                        <div class="time-header"><?= $t['noon'] ?? '中午' ?></div>
                        <ul class="activity-list">
                            <li><?= $t['sustain_3day1_noon'] ?? '集集在地餐廳用餐，選擇強調在地食材與減塑的友善店家' ?></li>
                        </ul>
                    </div>

                    <div class="time-section">
                        <div class="time-header"><?= $t['afternoon'] ?? '下午' ?></div>
                        <ul class="activity-list">
                            <li><?= $t['sustain_3day1_afternoon1'] ?? '參觀特有生物研究保育中心，深入了解台灣特有動植物及保育行動' ?></li>
                            <li><?= $t['sustain_3day1_afternoon2'] ?? '探索長源圳生態步道或石井磯步道，欣賞竹林、壺穴地景與生態教育設施' ?></li>
                        </ul>
                    </div>

                    <div class="time-section">
                        <div class="time-header"><?= $t['night'] ?? '晚上' ?></div>
                        <ul class="activity-list">
                            <li><?= $t['sustain_3day1_night'] ?? '入住永續認證旅館，體驗低碳住宿' ?></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Day 2 -->
            <div class="day-card">
                <div class="day-header">
                    🌅 <?= $t['sustain_3day2_title'] ?? 'Day 2：日月潭低碳生態之旅' ?>
                </div>
                <div class="day-content">
                    <div class="time-section">
                        <div class="time-header"><?= $t['morning'] ?? '上午' ?></div>
                        <ul class="activity-list">
                            <li><?= $t['sustain_3day2_morning1'] ?? '前往' ?><a href="attraction_日月潭.html" class="clickable-location"><?= $t['sun_moon_lake'] ?? '日月潭' ?></a><?= $t['sustain_3day2_morning2'] ?? '環境教育中心，參與生態導覽，認識湖泊生態與永續管理' ?></li>
                            <li><?= $t['sustain_3day2_morning3'] ?? '漫步或騎乘自行車於環湖步道，欣賞「夕照九蛙」、「永結同心橋」等自然與人文景觀' ?></li>
                        </ul>
                    </div>

                    <div class="time-section">
                        <div class="time-header"><?= $t['noon'] ?? '中午' ?></div>
                        <ul class="activity-list">
                            <li><?= $t['sustain_3day2_noon'] ?? '日月潭在地餐廳用餐，支持' ?><a href="https://utpuli.com/page/html/about.php" class="clickable-location"><?= $t['eco_restaurant'] ?? '環保標章或綠色餐廳' ?></a></li>
                        </ul>
                    </div>

                    <div class="time-section">
                        <div class="time-header"><?= $t['afternoon'] ?? '下午' ?></div>
                        <ul class="activity-list">
                            <li><?= $t['sustain_3day2_afternoon1'] ?? '參觀向山行政暨遊客中心，體驗綠建築與節能減碳設施' ?></li>
                            <li><?= $t['sustain_3day2_afternoon2'] ?? '可搭乘電動船遊湖，或前往' ?><a href="attraction_文武廟.html" class="clickable-location"><?= $t['wenwu_temple'] ?? '文武廟' ?></a><?= $t['sustain_3day2_afternoon3'] ?? '、水蛙頭步道等景點，選擇步行或單車移動' ?></li>
                        </ul>
                    </div>

                    <div class="time-section">
                        <div class="time-header"><?= $t['night'] ?? '晚上' ?></div>
                        <ul class="activity-list">
                            <li><?= $t['sustain_3day2_night'] ?? '入住日月潭湖畔環保旅館，享受永續認證旅宿' ?></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Day 3 -->
            <div class="day-card">
                <div class="day-header">
                    🌲 <?= $t['sustain_3day3_title'] ?? 'Day 3：森林生態與在地文化' ?>
                </div>
                <div class="day-content">
                    <div class="time-section">
                        <div class="time-header"><?= $t['morning'] ?? '上午' ?></div>
                        <ul class="activity-list">
                            <li><?= $t['sustain_3day3_morning1'] ?? '可選擇前往' ?><a href="attraction_溪頭森林遊樂區.html" class="clickable-location"><?= $t['xitou'] ?? '溪頭自然教育園區' ?></a><?= $t['sustain_3day3_morning2'] ?? '或杉林溪森林生態渡假園區，參加森林步道健行，體驗自然教室與生態導覽' ?></li>
                        </ul>
                    </div>

                    <div class="time-section">
                        <div class="time-header"><?= $t['noon'] ?? '中午' ?></div>
                        <ul class="activity-list">
                            <li><?= $t['sustain_3day3_noon'] ?? '森林園區內或附近享用以在地食材為主的友善餐飲' ?></li>
                        </ul>
                    </div>

                    <div class="time-section">
                        <div class="time-header"><?= $t['afternoon'] ?? '下午' ?></div>
                        <ul class="activity-list">
                            <li><?= $t['sustain_3day3_afternoon1'] ?? '返回出發地前，可順道參觀埔里小鎮，體驗在地手作市集或環保文創店' ?></li>
                            <li><?= $t['sustain_3day3_afternoon2'] ?? '結束三天兩夜永續之旅' ?></li>
                        </ul>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- 景點表格 -->
            <div class="attractions-table">
                <div class="table-header">
                    🏞️ <?= $t['sustain_spot_table_title'] ?? '推薦永續旅遊景點與設施' ?>
                </div>
                <div class="table-content">
                    <table>
                        <thead>
                            <tr>
                                <th><?= $t['sustain_spot_table_col1'] ?? '景點/設施' ?></th>
                                <th><?= $t['sustain_spot_table_col2'] ?? '特色與永續亮點' ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($selected_trip == '3day'): ?>
                            <tr>
                                <td><?= $t['spot_jiji_tunnel'] ?? '集集綠色隧道' ?></td>
                                <td><?= $t['spot_jiji_tunnel_desc'] ?? '單車慢遊、百年樟樹、鄉村生態' ?></td>
                            </tr>
                            <tr>
                                <td><?= $t['spot_bio_research'] ?? '特有生物研究保育中心' ?></td>
                                <td><?= $t['spot_bio_research_desc'] ?? '生態教育、台灣特有種保育' ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <td><?= $t['spot_sml_ecocenter'] ?? '日月潭環境教育中心' ?></td>
                                <td><?= $t['spot_sml_ecocenter_desc'] ?? '湖泊生態、永續管理、低碳交通' ?></td>
                            </tr>
                            <tr>
                                <td><?= $t['spot_xiangshan'] ?? '向山行政暨遊客中心' ?></td>
                                <td><?= $t['spot_xiangshan_desc'] ?? '綠建築、自然景觀、藝術融合' ?></td>
                            </tr>
                            <tr>
                                <td><?= $t['spot_aboriginal_village'] ?? '九族文化村' ?></td>
                                <td><?= $t['spot_aboriginal_village_desc'] ?? '原民文化推廣、纜車低碳串聯' ?></td>
                            </tr>
                            <tr>
                                <td><?= $t['spot_forest_area'] ?? '溪頭/杉林溪森林園區' ?></td>
                                <td><?= $t['spot_forest_area_desc'] ?? '森林步道、環境教育、四季生態' ?></td>
                            </tr>
                            <tr>
                                <td><?= $t['spot_eco_hotel'] ?? '環保標章旅館與餐廳' ?></td>
                                <td><?= $t['spot_eco_hotel_desc'] ?? '支持綠色消費、減少環境負擔' ?></td>
                            </tr>
                            <?php if ($selected_trip == '3day'): ?>
                            <tr>
                                <td><?= $t['spot_puli_creative'] ?? '埔里在地文創' ?></td>
                                <td><?= $t['spot_puli_creative_desc'] ?? '手作市集、環保文創、社區共榮' ?></td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 永續旅遊提醒 -->
            <div class="tips-card">
                <h2 class="tips-title">♻️ <?= $t['sustain_tips_title'] ?? '永續旅遊小提醒' ?></h2>
                <ul class="tips-list">
                    <li><?= $t['tip_public_trans'] ?? '優先搭乘大眾運輸或使用單車、步行' ?></li>
                    <li><?= $t['tip_bring_cup'] ?? '自備環保水壺、餐具與盥洗用品' ?></li>
                    <li><?= $t['tip_support_local'] ?? '支持在地小農、手作市集' ?></li>
                    <li><?= $t['tip_respect_nature'] ?? '尊重自然生態與原住民文化' ?></li>
                    <li><?= $t['tip_sustain_cert'] ?? '選擇有永續認證的住宿與餐廳' ?></li>
                    <?php if ($selected_trip == '3day'): ?>
                    <li><?= $t['tip_deep_exp'] ?? '深度體驗在地文化，減少走馬看花式旅遊' ?></li>
                    <li><?= $t['tip_join_ecotour'] ?? '參與生態導覽與環境教育活動' ?></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
