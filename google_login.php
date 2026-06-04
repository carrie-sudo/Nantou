<?php
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    header("Access-Control-Allow-Origin: http://localhost:8080");
    header("Access-Control-Allow-Credentials: true");
    header("Access-Control-Allow-Headers: Content-Type");
    header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
    exit(0); // 預檢請求直接結束
}
header("Access-Control-Allow-Origin: http://localhost:8080");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
session_start();

// 預檢請求直接結束
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__.'/vendor/autoload.php'; // Composer

$CLIENT_ID = '628650203576-q9bc3bn37c3483sun24b49b09o5t85f3.apps.googleusercontent.com';

// 讀取前端傳來資料
$post = json_decode(file_get_contents('php://input'), true);
$token = $post['credential'] ?? '';


// 這裡先檢查 token 是否為空，如果是就直接結束，不要往下驗證
if (empty($token)) {
    echo json_encode(['success' => false, 'msg' => '未取得 Google Token']);
    exit;
}

// 驗證 token
$client = new Google_Client(['client_id' => $CLIENT_ID]);
$payload = $client->verifyIdToken($token);

if ($payload) {
    $email = $payload['email'];
    $name = $payload['name'];
    $oauth_id = $payload['sub'];

    // 連接你的資料庫
    $link = mysqli_connect("localhost","root","","nantou");
    mysqli_query($link, 'SET NAMES utf8');
    // 查找是否已經有此用戶
    $q = mysqli_query($link, "SELECT * FROM user WHERE oauth_provider='google' AND oauth_id='$oauth_id'");
    if ($user = mysqli_fetch_assoc($q)) {
        // 已有此用戶，登入
        $_SESSION['user_id'] = $user['id'];
        echo json_encode(['success'=>true, 'msg'=>'登入成功']);
    } else {
        // 沒有，先註冊
        $stmt = mysqli_prepare($link, "INSERT INTO user (username, email, oauth_provider, oauth_id) VALUES (?, ?, 'google', ?)");
        $stmt->bind_param("sss", $name, $email, $oauth_id);
        $stmt->execute();
        $_SESSION['user_id'] = mysqli_insert_id($link);
        echo json_encode(['success'=>true, 'msg'=>'註冊成功']);
    }
    exit;
} else {
    echo json_encode(['success'=>false, 'msg'=>'Google 驗證失敗']);
    exit;
}
?>
