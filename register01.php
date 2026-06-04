<?php
include 'text.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// 處理語言
if(isset($_GET['lang']) && in_array($_GET['lang'], ['zh-TW', 'en'])){
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'zh-TW';
$t = $TEXT[$lang];

// 表單處理
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $link = mysqli_connect("localhost","root","");
    mysqli_select_db($link, "nantou");
    mysqli_query($link, 'SET NAMES utf8');

    $username = $_POST["username"] ?? '';
    $email = $_POST["email"] ?? '';
    $password = $_POST["password"] ?? '';
    $password2 = $_POST["password2"] ?? '';

    if ($username !== '' && $email !== '' && $password !== '') {
        if ($password === $password2) {
            $sql = "INSERT INTO `user` (username, email, password) VALUES (?,?,?)";
            if ($stmt = mysqli_prepare($link, $sql)) {
                $stmt->bind_param("sss", $username, $email, $password);
                if ($stmt->execute()) {
                    $user_id = mysqli_insert_id($link);
                    $stmt->close();
                    mysqli_close($link);
                    header("Location: login01.php?register=success");
                    exit;
                } else {
                    $error = $t['err_dbwrite'] . $stmt->error;
                    $stmt->close();
                }
            } else {
                $error = $t['err_sql'] . mysqli_error($link);
            }
        } else {
            $error = $t['err_notmatch'];
        }
    } else {
        $error = $t['err_incomplete'];
    }
    mysqli_close($link);
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <title><?= $t['register_title'] ?> | <?= $t['site_title'] ?></title>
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
    .register-container {
        background: #fff;
        border-radius: 2rem;
        box-shadow: 0 8px 32px rgba(54,84,134,0.18);
        padding: 3rem 2.5rem;
        width: 400px;
        max-width: 95vw;
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-top: 90px;
    }
    .register-title {
        font-size: 2rem;
        font-weight: 700;
        color: #5665c6;
        margin-bottom: 0.5rem;
        letter-spacing: 1px;
    }
    .register-subtitle {
        font-size: 1rem;
        color: #6e7aa1;
        margin-bottom: 2.2rem;
    }
    .register-form {
        width: 100%;
        display: flex;
        flex-direction: column;
    }
    .register-form label {
        font-size: 1rem;
        color: #5665c6;
        margin-bottom: 0.5rem;
        margin-top: 1rem;
    }
    .register-form input {
        width: 93%;
        padding: 0.8rem;
        border: 1px solid #dde2ef;
        border-radius: 1.2rem;
        font-size: 1rem;
        outline: none;
        margin-bottom: 0.5rem;
        background: #f7f9fd;
        transition: border 0.2s;
    }
    .register-form input:focus {
        border: 1.5px solid #758bfd;
    }
    .register-btn {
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
    .register-btn:hover {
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
    .login-link {
        margin-top: 1.5rem;
        font-size: 1rem;
        color: #7a88ad;
    }
    .login-link a {
        color: #758bfd;
        text-decoration: underline;
        margin-left: 4px;
    }
    @media (max-width: 450px) {
        .register-container {
            padding: 2rem 0.8rem;
            width: 98vw;
            margin-top: 70px;
        }
    }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="register-container">
        <div class="register-title"><?= $t['register_title'] ?></div>
        <div class="register-subtitle"><?= $t['register_subtitle'] ?></div>
        <?php if($error): ?>
            <div class="error-msg"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form class="register-form" method="post" action="register01.php">
            <label for="username"><?= $t['username'] ?></label>
            <input type="text" name="username" id="username" placeholder="<?= $t['placeholder_username'] ?>" required autofocus>
            <label for="email"><?= $t['email'] ?></label>
            <input type="email" name="email" id="email" placeholder="<?= $t['placeholder_email'] ?>" required>
            <label for="password"><?= $t['password'] ?></label>
            <input type="password" name="password" id="password" placeholder="<?= $t['placeholder_password'] ?>" required>
            <label for="confirm_password"><?= $t['password2'] ?></label>
            <input type="password" name="password2" id="confirm_password" placeholder="<?= $t['placeholder_password2'] ?>" required>
            <button class="register-btn" type="submit" name="Insert"><?= $t['register_btn'] ?></button>
        </form>
        <div class="divider"></div>
        <!-- Google 註冊按鈕 -->
        <button class="google-btn" id="googleSignUp">
            <img src="img/google.png" style="width:22px;height:22px;vertical-align:middle;">
            <?= $t['google_btn'] ?>
        </button>
        <div class="login-link">
            <?= $t['already_have'] ?><a href="login01.php"><?= $t['login_now'] ?></a>
        </div>
    </div>
</body>
</html>
