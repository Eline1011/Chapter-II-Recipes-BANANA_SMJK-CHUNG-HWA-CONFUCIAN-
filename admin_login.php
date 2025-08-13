<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ===== 错误提示函数 =====
function displayError($message, $redirect = null) {
    $html = <<<HTML
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Error</title>
        <style>
            body { background: #121212; color: #FFD700; font-family: Arial, sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; }
            .container { background: #1E1E1E; border: 2px solid #FFD700; border-radius: 10px; padding: 30px; text-align: center; }
            .btn { background: #FFD700; color: #121212; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold; border: none; margin-top: 1rem; display: inline-block; }
            .btn:hover { background: #FFC000; }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Error</h1>
            <p>{$message}</p>
HTML;
    if ($redirect) {
        $html .= '<a href="' . htmlspecialchars($redirect) . '" class="btn">Back</a>';
    }
    $html .= <<<HTML
        </div>
    </body>
    </html>
HTML;
    echo $html;
    exit();
}

// ===== 管理员信息 =====
$admins = [
    [
        'user' => 'Eline(Admin)',
        'email' => 'laueynnxuan@gmail.com',
        'password' => password_hash('xuanxuan1011', PASSWORD_DEFAULT)
    ],
    [
        'user' => 'Dexion(Admin)',
        'email' => 'yeohdexion1@gmail.com',
        'password' => password_hash('yeoh1234', PASSWORD_DEFAULT)
    ],
    [
        'user' => 'Bryan(Admin)',
        'email' => 'bryanchuayuanjun@gmail.com',
        'password' => password_hash('UnknownBryan096', PASSWORD_DEFAULT)
    ]
];

// ===== 获取表单数据 =====
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// ===== 查找管理员 =====
$found = false;
foreach ($admins as $admin) {
    if ($admin['email'] === $email) {
        $found = true;
        if (password_verify($password, $admin['password'])) {
            // 登录成功，跳转到 admin_index.html
            header("Location: admin_index.html");
            exit();
        } else {
            displayError('Wrong Password', 'admin_login.html');
        }
    }
}
if (!$found) {
    displayError('🚫 U are not an Admin 😢', 'admin_login.html');
}
?>
