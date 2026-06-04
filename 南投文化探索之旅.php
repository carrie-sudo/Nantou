<?php
include 'text.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (isset($_GET['lang']) && in_array($_GET['lang'], ['zh-TW', 'en'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'zh-TW';
$t = $TEXT[$lang];
// 初始化訪問計數器
if (!isset($_SESSION['visit_count'])) {
    $_SESSION['visit_count'] = 0;
}
$_SESSION['visit_count']++;
unset($_SESSION['quiz_results']);
unset($_SESSION['quiz_submitted']);
// quiz 題目 key 化
$quiz_questions = [
    [
        'question' => $t['quiz_q1'] ?? '南投縣最著名的觀光景點是什麼？',
        'options' => [
            'sun_moon_lake' => '🌊 ' . ($t['quiz_q1_a1'] ?? '日月潭'),
            'taroko' => '🏔️ ' . ($t['quiz_q1_a2'] ?? '太魯閣'),
            'alishan' => '🌸 ' . ($t['quiz_q1_a3'] ?? '阿里山')
        ],
        'correct' => 'sun_moon_lake',
        'explanation' => $t['quiz_q1_exp'] ?? '日月潭確實是南投最著名的景點！'
    ],
    [
        'question' => $t['quiz_q2'] ?? '清境農場最著名的活動是什麼？',
        'options' => [
            'sheep_show' => '🐑 ' . ($t['quiz_q2_a1'] ?? '綿羊秀'),
            'hot_spring' => '♨️ ' . ($t['quiz_q2_a2'] ?? '溫泉'),
            'night_market' => '🌃 ' . ($t['quiz_q2_a3'] ?? '夜市')
        ],
        'correct' => 'sheep_show',
        'explanation' => $t['quiz_q2_exp'] ?? '清境農場以綿羊秀最為著名！'
    ],
    [
        'question' => $t['quiz_q3'] ?? '集集小鎮最具代表性的交通工具是什麼？',
        'options' => [
            'train' => '🚂 ' . ($t['quiz_q3_a1'] ?? '小火車'),
            'bus' => '🚌 ' . ($t['quiz_q3_a2'] ?? '公車'),
            'bicycle' => '🚲 ' . ($t['quiz_q3_a3'] ?? '腳踏車')
        ],
        'correct' => 'train',
        'explanation' => $t['quiz_q3_exp'] ?? '集集線小火車是最具代表性的！'
    ],
    [
        'question' => $t['quiz_q4'] ?? '日月潭的原住民族是哪一族？',
        'options' => [
            'thao' => '🏘️ ' . ($t['quiz_q4_a1'] ?? '邵族'),
            'bunun' => '🏔️ ' . ($t['quiz_q4_a2'] ?? '布農族'),
            'atayal' => '🌲 ' . ($t['quiz_q4_a3'] ?? '泰雅族')
        ],
        'correct' => 'thao',
        'explanation' => $t['quiz_q4_exp'] ?? '邵族是日月潭地區的原住民！'
    ]
];

$quiz_results = [];
if ($_POST['action'] ?? '' === 'submit_quiz') {
    foreach ($quiz_questions as $index => $question) {
        $user_answer = $_POST["quiz_answer_$index"] ?? '';
        if ($user_answer === $question['correct']) {
            $quiz_results[$index] = [
                'is_correct' => true,
                'user_answer' => $user_answer,
                'correct_answer' => $question['correct'],
                'explanation' => $t['quiz_correct'] ?? '🎉 恭喜答對！' . $question['explanation']
            ];
        } elseif (!empty($user_answer)) {
            $quiz_results[$index] = [
                'is_correct' => false,
                'user_answer' => $user_answer,
                'correct_answer' => $question['correct'],
                'explanation' => $t['quiz_wrong'] ?? '❌ ' . $question['explanation']
            ];
        } else {
            $quiz_results[$index] = [
                'is_correct' => false,
                'user_answer' => '',
                'correct_answer' => $question['correct'],
                'explanation' => $t['quiz_empty'] ?? '請選擇一個答案哦！'
            ];
        }
    }
}

// 南投文化資料 key 化
$cultural_spots = [
    [
        'name' => $t['spot_sun_moon_lake'] ?? '日月潭',
        'description' => $t['desc_sun_moon_lake'] ?? '全台最大淡水湖泊「日月潭」位於南投魚池鄉，潭面碧綠加上群山圍繞，像一幅壯麗的山水畫',
        'features' => [
            $t['feature_lake_tour'] ?? '遊湖',
            $t['feature_cable_car'] ?? '纜車',
            $t['feature_thao'] ?? '邵族文化',
            $t['feature_food'] ?? '美食'
        ],
        'color' => 'bg-blue-gradient',
        'filename' => 'attraction_日月潭.html'
    ],
    [
        'name' => $t['spot_cingjing'] ?? '清境農場',
        'description' => $t['desc_cingjing'] ?? '青青草原是清境農場內最受歡迎的景點，以寬廣的綠色草原和悠閒自在的綿羊群聞名，被譽為「霧上桃源」',
        'features' => [
            $t['feature_sheep_show'] ?? '綿羊秀',
            $t['feature_highland'] ?? '高山景觀',
            $t['feature_bnb'] ?? '民宿',
            $t['feature_cloud_sea'] ?? '雲海'
        ],
        'color' => 'bg-green-gradient',
        'filename' => 'attraction_清境農場.html'
    ],
    [
        'name' => $t['spot_xitou'] ?? '溪頭森林遊樂區',
        'description' => $t['desc_xitou'] ?? '溪頭森林遊樂區位於南投縣鹿谷鄉，是台灣著名的森林遊憩與自然教育園區',
        'features' => [
            $t['feature_forest_bath'] ?? '森林浴',
            $t['feature_bamboo_house'] ?? '竹廬',
            $t['feature_giant_tree'] ?? '神木',
            $t['feature_ecotour'] ?? '生態導覽'
        ],
        'color' => 'bg-emerald-gradient',
        'filename' => 'attraction_溪頭森林遊樂區.html'
    ],
    [
        'name' => $t['spot_green_tunnel'] ?? '綠色隧道',
        'description' => $t['desc_green_tunnel'] ?? '集集綠色隧道位於南投縣名間鄉與集集鎮交界，全長約4.5公里',
        'features' => [
            $t['feature_cycling'] ?? '騎單車',
            $t['feature_railway'] ?? '鐵道旅遊',
            $t['feature_banana'] ?? '香蕉產業'
        ],
        'color' => 'bg-blue-gradient',
        'filename' => 'attraction_綠色隧道.html'
    ],
    [
        'name' => $t['spot_paper_church'] ?? '紙教堂',
        'description' => $t['desc_paper_church'] ?? '紙教堂原址位於日本神戶，由著名建築師坂茂於1995年阪神大地震後設計建造',
        'features' => [
            $t['feature_paper_diy'] ?? '造紙DIY',
            $t['feature_sake_experience'] ?? '酒文化體驗',
            $t['feature_distillery'] ?? '觀光酒廠'
        ],
        'color' => 'bg-green-gradient',
        'filename' => 'attraction_紙教堂.html'
    ],
    [
        'name' => $t['spot_jiji'] ?? '集集小鎮',
        'description' => $t['desc_jiji'] ?? '集集車站位於南投縣集集鎮，是臺灣鐵路公司集集線的鐵路車站',
        'features' => [
            $t['feature_train'] ?? '小火車',
            $t['feature_old_street'] ?? '老街',
            $t['feature_banana2'] ?? '香蕉',
            $t['feature_wuchanggong'] ?? '武昌宮'
        ],
        'color' => 'bg-emerald-gradient',
        'filename' => 'attraction_集集火車站.html'
    ]
];

$traditional_foods = [
    $t['food_thao'] ?? '邵族料理' => $t['food_thao_desc'] ?? '日月潭特有的原住民美食',
    $t['food_puli_rice_noodles'] ?? '埔里米粉' => $t['food_puli_rice_noodles_desc'] ?? 'Q彈有勁的手工米粉',
    $t['food_cuotun_mochi'] ?? '草屯麻糬' => $t['food_cuotun_mochi_desc'] ?? '軟糯香甜的傳統點心',
    $t['food_zhushan_yam'] ?? '竹山番薯' => $t['food_zhushan_yam_desc'] ?? '香甜綿密的地瓜'
];
?>

<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $t['culture_title'] ?? '南投文化探索之旅' ?></title>
    <link rel="stylesheet" href="css/南投文化探索之旅.css">
</head>
<body>
<?php include 'navbar.php'; ?>
    <div class="container">
        <div class="header">
            <div class="visit-counter"><?= $t['visit_count'] ?? '第' ?> <?= $_SESSION['visit_count'] ?> <?= $t['visit_count_times'] ?? '次造訪' ?></div>
            <h1 class="header-title"><?= $t['culture_title'] ?? '🏔️ 南投文化探索之旅' ?></h1>
            <p class="header-subtitle"><?= $t['culture_subtitle'] ?? '探索台灣心臟地帶的豐富文化與自然美景' ?></p>
        </div>
        
        <div class="content">
            <!-- 主要景點介紹 -->
            <div class="section">
                <h2 class="section-title"><?= $t['culture_spots_title'] ?? '🌟 南投文化景點' ?></h2>
                <div class="spots-grid">
                    <?php foreach ($cultural_spots as $spot): ?>
                        <a href="<?= $spot['filename'] ?>" class="spot-card-link">
                            <div class="spot-card">
                                <div class="spot-header <?= $spot['color'] ?>">
                                    <?= $spot['name'] ?>
                                </div>
                                <div class="spot-content">
                                    <p class="spot-description"><?= $spot['description'] ?></p>
                                    <div class="features">
                                        <?php foreach ($spot['features'] as $feature): ?>
                                            <span class="feature-tag"><?= $feature ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- 互動對話區 -->
            <div class="section">
                <div class="interactive-section">
                    <h2 class="interactive-title"><?= $t['culture_helper_title'] ?? '💬 南投文化小助手' ?></h2>
                    <div class="chat-box">
                        <p style="color: #2c3e50; margin-bottom: 15px;"><?= $t['helper_hello'] ?? '👋 您好！我是南投文化小助手，請選擇您想了解的內容：' ?></p>
                        <div style="text-align: center;">
                            <button class="chat-option" onclick="showChatResponse('history')"><?= $t['helper_btn_history'] ?? '🏛️ 南投歷史' ?></button>
                            <button class="chat-option" onclick="showChatResponse('culture')"><?= $t['helper_btn_culture'] ?? '🎭 原住民文化' ?></button>
                            <button class="chat-option" onclick="showChatResponse('nature')"><?= $t['helper_btn_nature'] ?? '🌲 自然生態' ?></button>
                            <button class="chat-option" onclick="showChatResponse('food')"><?= $t['helper_btn_food'] ?? '🍜 在地美食' ?></button>
                        </div>
                        <div id="chat-response" style="margin-top: 20px; padding: 20px; background: rgba(119, 206, 202, 0.1); border-radius: 10px; display: none; color: #2c3e50; border-left: 4px solid rgb(119, 206, 202);"></div>
                    </div>
                </div>
            </div>
            <!-- 傳統美食 -->
            <div class="section">
                <h2 class="section-title"><?= $t['culture_food_title'] ?? '🍽️ 南投傳統美食' ?></h2>
                <div class="foods-grid">
                    <?php foreach ($traditional_foods as $food => $description): ?>
                        <div class="food-item">
                            <div class="food-name"><?= $food ?></div>
                            <div class="food-description"><?= $description ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

           <!-- 文化問答 -->
<div class="section">
    <div class="quiz-section">
        <h2 class="quiz-title"><?= $t['quiz_title'] ?? '🤔 南投文化小測驗' ?></h2>
        <form method="POST">
            <input type="hidden" name="action" value="submit_quiz">
            <?php foreach ($quiz_questions as $index => $question): ?>
                <div class="quiz-item" style="margin-bottom: 30px; padding: 20px; background: rgba(255, 255, 255, 0.1); border-radius: 15px;">
                    <p style="font-size: 1.1rem; margin-bottom: 20px; text-align: center;">
                        ❓ <?= $question['question'] ?>
                    </p>
                    <div class="quiz-options">
                        <?php foreach ($question['options'] as $value => $label): ?>
                            <label class="quiz-option">
                                <input type="radio" name="quiz_answer_<?= $index ?>" value="<?= $value ?>" style="margin-right: 8px;">
                                <?= $label ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
            <div style="text-align: center;">
                <button type="submit" class="btn"><?= $t['quiz_submit_btn'] ?? '提交答案' ?></button>
            </div>
        </form>
        <?php if (!empty($quiz_results)): ?>
            <div style="margin-top: 30px;">
                <h3 style="text-align: center; margin-bottom: 20px; font-size: 1.3rem;"><?= $t['quiz_result_title'] ?? '📊 測驗結果' ?></h3>
                <?php 
                $correct_count = 0;
                foreach ($quiz_results as $index => $result): 
                    if ($result['is_correct']) $correct_count++;
                ?>
                    <div class="quiz-result-item" style="margin-bottom: 15px; padding: 15px; background: rgba(255, 255, 255, 0.2); border-radius: 10px; border-left: 5px solid <?= $result['is_correct'] ? '#4CAF50' : '#f44336' ?>;">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 5px;">
                            <span style="font-size: 1.2rem;"><?= $result['is_correct'] ? '✅' : '❌' ?></span>
                            <span style="font-weight: bold;"><?= $t['quiz_question_no'] ?? '第' ?> <?= $index + 1 ?> <?= $t['quiz_question_index'] ?? '題' ?></span>
                        </div>
                        <p style="margin: 5px 0; opacity: 0.9;">
                            <?= $result['is_correct'] ? ($t['quiz_right_prefix'] ?? '🎉 ') . $quiz_questions[$index]['explanation'] : ($t['quiz_wrong_prefix'] ?? '💡 ') . $quiz_questions[$index]['explanation'] ?>
                        </p>
                    </div>
                <?php endforeach; ?>
                <div style="text-align: center; margin-top: 20px; padding: 20px; background: rgba(255, 255, 255, 0.2); border-radius: 15px;">
                    <h4 style="margin-bottom: 10px;"><?= $t['quiz_total'] ?? '🏆 總分數' ?></h4>
                    <p style="font-size: 1.5rem; font-weight: bold;">
                        <?= $correct_count ?> / <?= count($quiz_questions) ?> 
                        (<?= round(($correct_count / count($quiz_questions)) * 100) ?>%)
                    </p>
                    <?php if ($correct_count == count($quiz_questions)): ?>
                        <p style="margin-top: 10px; font-size: 1.1rem;"><?= $t['quiz_perfect'] ?? '🌟 太厲害了！全部答對！' ?></p>
                    <?php elseif ($correct_count >= count($quiz_questions) * 0.8): ?>
                        <p style="margin-top: 10px; font-size: 1.1rem;"><?= $t['quiz_good'] ?? '👏 很棒！對南投很了解呢！' ?></p>
                    <?php elseif ($correct_count >= count($quiz_questions) * 0.6): ?>
                        <p style="margin-top: 10px; font-size: 1.1rem;"><?= $t['quiz_pass'] ?? '👍 不錯！還可以更進步！' ?></p>
                    <?php else: ?>
                        <p style="margin-top: 10px; font-size: 1.1rem;"><?= $t['quiz_fail'] ?? '💪 加油！多了解南投的美好！' ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
        </div>
    </div>
    <script>
        function showChatResponse(topic) {
            const responses = {
                'history': <?= json_encode($t['helper_history'] ?? '🏛️ 南投縣歷史悠久，早期是原住民族的居住地，包括邵族、布農族、泰雅族等。日治時期開始大規模開發，成為台灣重要的農業和觀光區域。南投地處台灣地理中心，擁有豐富的自然資源與人文歷史，是了解台灣發展脈絡的重要據點。') ?>,
                'culture': <?= json_encode($t['helper_culture'] ?? '🎭 南投擁有豐富的原住民文化，特別是邵族文化。邵族是日月潭的原住民，有獨特的祭典、音樂和手工藝。每年的豐年祭是重要的文化活動，保存了珍貴的傳統技藝與文化記憶，展現台灣多元文化的美麗面貌。') ?>,
                'nature': <?= json_encode($t['helper_nature'] ?? '🌲 南投地處台灣中心，擁有豐富的自然生態。從高山到湖泊，從森林到溪流，生物多樣性極高。玉山國家公園的部分區域也在南投境內，孕育了許多珍稀動植物，是生態教育與環境保護的重要場域。') ?>,
                'food': <?= json_encode($t['helper_food'] ?? '🍜 南投美食融合了原住民、閩南、客家等不同文化。著名的有邵族料理、埔里米粉、草屯麻糬、竹山番薯等，每一道都有其獨特的故事和風味。在地食材豐富，造就了南投獨特的飲食文化與美食特色。') ?>
            };
            const responseDiv = document.getElementById('chat-response');
            responseDiv.innerHTML = responses[topic];
            responseDiv.style.display = 'block';
            // 打字機效果
            const text = responses[topic];
            responseDiv.innerHTML = '';
            let i = 0;
            const typeWriter = () => {
                if (i < text.length) {
                    responseDiv.innerHTML += text.charAt(i);
                    i++;
                    setTimeout(typeWriter, 30);
                }
            };
            typeWriter();
        }
        document.addEventListener('DOMContentLoaded', function() {
            const sections = document.querySelectorAll('.section');
            sections.forEach((section, index) => {
                setTimeout(() => {
                    section.style.opacity = '1';
                    section.style.transform = 'translateY(0)';
                }, index * 200);
            });
        });
        document.querySelectorAll('.spot-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(-5px)';
            });
        });
    </script>
</body>
</html>
