<?php
include 'text.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// 語言切換
if (isset($_GET['lang']) && in_array($_GET['lang'], ['zh-TW', 'en'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'zh-TW';
$t = $TEXT[$lang];

// 錯誤訊息
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['error']);

// 註冊成功提示
$registerSuccessMsg = '';
if (isset($_GET['register']) && $_GET['register'] === 'success') {
    $registerSuccessMsg = $lang == 'zh-TW' ? "註冊成功，請登入！" : "Registration successful. Please log in!";
}

// 登入邏輯
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $link = mysqli_connect("localhost", "root", "", "nantou");
        mysqli_query($link, 'SET NAMES utf8');
        // 查帳號
        $stmt = mysqli_prepare($link, "SELECT * FROM user WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($user = $result->fetch_assoc()) {
            // 檢查密碼
            if ($user['password'] === $password) { // 或用 password_verify() 若有雜湊
                $_SESSION['user_id'] = $user['id'];
                header("Location: nantou.php");
                exit;
            } else {
                $error = $lang == 'zh-TW' ? '密碼錯誤，請再試一次' : 'Incorrect password, please try again.';
            }
        } else {
            $error = $lang == 'zh-TW' ? '查無此帳號，請先完成註冊' : 'Account not found, please register first.';
        }
        $stmt->close();
        mysqli_close($link);
    } else {
        $error = $lang == 'zh-TW' ? '請輸入帳號和密碼' : 'Please enter username and password';
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <title><?= ($t['login_title'] ?? '登入') . ' | ' . ($t['site_title'] ?? '南投觀光平台') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+TC:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Noto Sans TC', sans-serif;
            background: linear-gradient(135deg, #758bfd 0%, #a3bcf7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            background: #fff;
            border-radius: 2rem;
            box-shadow: 0 8px 32px rgba(54,84,134,0.18);
            padding: 3rem 2.5rem;
            width: 360px;
            max-width: 90vw;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 90px;
        }
        .login-title {
            font-size: 2rem;
            font-weight: 700;
            color: #5665c6;
            margin-bottom: 0.5rem;
            letter-spacing: 1px;
        }
        .login-subtitle {
            font-size: 1rem;
            color: #6e7aa1;
            margin-bottom: 1rem;
        }
        .login-form {
            width: 100%;
            display: flex;
            flex-direction: column;
        }
        .login-form label {
            font-size: 1rem;
            color: #5665c6;
            margin-bottom: 0.5rem;
            margin-top: 1rem;
        }
        .login-form input {
            width: 92%;
            padding: 0.8rem;
            border: 1px solid #dde2ef;
            border-radius: 1.2rem;
            font-size: 1rem;
            outline: none;
            margin-bottom: 0.5rem;
            background: #f7f9fd;
            transition: border 0.2s;
        }
        .login-form input:focus {
            border: 1.5px solid #758bfd;
        }
        .login-btn {
            margin-top: 1.5rem;
            padding: 0.8rem 0;
            background: linear-gradient(90deg, #758bfd 0%, #8b8dfa 100%);
            color: #fff;
            font-size: 1.1rem;
            font-weight: 700;
            border: none;
            border-radius: 1.2rem;
            box-shadow: 0 3px 12px rgba(94,114,228,0.1);
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }
        .login-btn:hover {
            background: linear-gradient(90deg, #5665c6 0%, #758bfd 100%);
            transform: translateY(-2px) scale(1.03);
        }
        .divider {
            width: 100%;
            height: 1px;
            background: #e9eefa;
            margin: 2.5rem 0 1.5rem 0;
            border-radius: 2px;
        }
        .google-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            width: 100%;
            padding: 0.8rem 0;
            border: none;
            border-radius: 1.2rem;
            font-size: 1.05rem;
            font-weight: 600;
            background: #fff;
            color: #5665c6;
            box-shadow: 0 2px 12px rgba(134,180,255,0.08);
            cursor: pointer;
            transition: background 0.2s, box-shadow 0.2s;
            outline: 1.5px solid #e9eefa;
            margin-bottom: 1.5rem;
        }
        .google-btn:hover {
            background: #f2f4fb;
            box-shadow: 0 6px 24px rgba(134,180,255,0.15);
        }
        .error-msg {
            color: #e04747;
            background: #fbeaea;
            border-radius: 0.6rem;
            font-size: 1rem;
            padding: 0.7rem 1rem;
            width: 100%;
            margin-bottom: 1rem;
            text-align: center;
        }
        .register-link {
            margin-top: 1.5rem;
            font-size: 1rem;
            color: #7a88ad;
        }
        .register-link a {
            color: #758bfd;
            text-decoration: underline;
            margin-left: 4px;
        }
        @media (max-width: 450px) {
            .login-container {
                padding: 2rem 0.8rem;
                width: 97vw;
                margin-top: 70px;
            }
        }
    </style>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="login-container">
        <div class="login-title"><?= $t['login_title'] ?? '登入南投觀光平台' ?></div>
        <div class="login-subtitle"><?= $t['login_subtitle'] ?? '體驗在地文化與美景，立即登入開始旅程！' ?></div>
        <?php if($error): ?>
            <div class="error-msg"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($registerSuccessMsg): ?>
        <div style="text-align:center;color:#356800;background:#e8ffd8;border-radius:10px;padding:12px;font-size:14px;">
            <?= htmlspecialchars($registerSuccessMsg) ?>
        </div>
        <?php endif; ?>
        <form class="login-form" method="post" action="">
            <label for="username"><?= $t['username'] ?></label>
            <input type="text" name="username" id="username" placeholder="<?= $t['placeholder_username'] ?>" required autofocus>
            <label for="password"><?= $t['password'] ?></label>
            <input type="password" name="password" id="password" placeholder="<?= $t['placeholder_password'] ?>" required>
            <button class="login-btn" type="submit"><?= $t['login_btn'] ?? '登入' ?></button>
        </form>
        <div class="divider"></div>
        <button class="google-btn" id="googleSignUp">
            <img src="img/google.png" style="width:22px;height:22px;vertical-align:middle;">
            <?= $t['google_btn'] ?>
        </button>
        <div class="register-link">
            <?= $t['no_account'] ?? '還沒有帳號？' ?>
            <a href="register01.php"><?= $t['register_now'] ?? '立即註冊' ?></a>
        </div>
    </div>

<script>
    document.getElementById('googleSignUp').onclick = function() {
        google.accounts.id.initialize({
            client_id: "628650203576-q9bc3bn37c3483sun24b49b09o5t85f3.apps.googleusercontent.com",
            callback: handleCredentialResponse
        });
        google.accounts.id.prompt();
    };
    function handleCredentialResponse(response) {
        if (!response || !response.credential) {
            alert('Google 沒有正確回傳 token，請確認同意畫面/用戶/瀏覽器設定');
            return;
        }
        fetch('google_login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ credential: response.credential })
        })
        .then(r => r.json())
        .then(data => {
            if(data.success){
                window.location = 'nantou.php';
            } else {
                alert(data.msg || 'Google註冊失敗');
            }
        })
        .catch(err => {
            alert("Fetch 失敗：" + err);
        });
    }
</script>
</body>
</html>
