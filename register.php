<?php
// 启用错误报告（开发环境）
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 数据库连接（使用新数据库名）
try {
    $conn = new mysqli('localhost', 'root', '', 'blackgold_auth');
    if ($conn->connect_error) {
        throw new Exception("Database connection failed: " . $conn->connect_error);
    }
    // 检查表是否存在，不存在则创建
    $result = $conn->query("SHOW TABLES LIKE 'users'");
    if ($result->num_rows == 0) {
        $create_table = $conn->query("CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        if (!$create_table) {
            throw new Exception("Failed to create table: " . $conn->error);
        }
    }
} catch (Exception $e) {
    displayError($e->getMessage(), "register.html");
    exit();
}

// 检查请求方法
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    displayError("Invalid request method", "register.html");
    exit();
}

// 获取并验证表单数据
$username = trim($conn->real_escape_string($_POST['username'] ?? ''));
$email = trim($conn->real_escape_string($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// 输入验证
if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
    displayError("All fields are required", "register.html");
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    displayError("Invalid email format", "register.html");
    exit();
}

if (strlen($password) < 8) {
    displayError("Password must be at least 8 characters", "register.html");
    exit();
}

if ($password !== $confirm_password) {
    displayError("Passwords do not match", "register.html");
    exit();
}

// 检查用户名和邮箱是否已存在
try {
    $check = $conn->prepare("SELECT username, email FROM users WHERE username = ? OR email = ?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        $check->bind_result($exist_username, $exist_email);
        $check->fetch();
        if ($exist_username === $username) {
            displayUsernameExists($username);
        } else {
            displayError("Email already registered", "register.html");
        }
        $check->close();
        $conn->close();
        exit();
    }
    $check->close();
} catch (Exception $e) {
    displayError("Database error: " . $e->getMessage(), "register.html");
    $conn->close();
    exit();
}

// 哈希密码
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// 插入新用户
try {
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashed_password);
    if ($stmt->execute()) {
        // 注册成功后3秒自动跳转到登录页
        echo '<meta http-equiv="refresh" content="3;url=login.html">';
        displayRegistrationSuccess($username);
    } else {
        displayError("Registration failed, please try again.", "register.html");
    }
    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    displayError($e->getMessage(), "register.html");
    $conn->close();
    exit();
}

// ===== 显示函数 ===== //

function displayRegistrationSuccess($username) {
    $html = <<<HTML
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registration Successful</title>
        <style>
            body {
                background-color: #121212;
                color: #FFD700;
                font-family: 'Arial', sans-serif;
                margin: 0;
                padding: 0;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                background-image: radial-gradient(circle, #2a2a2a 1px, transparent 1px);
                background-size: 20px 20px;
            }
            .success-container {
                background-color: #1E1E1E;
                border: 2px solid #FFD700;
                border-radius: 10px;
                padding: 30px;
                width: 90%;
                max-width: 500px;
                text-align: center;
                box-shadow: 0 0 30px rgba(255, 215, 0, 0.4);
                animation: fadeIn 0.5s ease-out;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            h1 {
                color: #FFD700;
                margin-top: 0;
                font-size: 2rem;
                margin-bottom: 1rem;
            }
            .icon {
                font-size: 4rem;
                color: #FFD700;
                margin-bottom: 1.5rem;
                text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
            }
            .username {
                color: #FFFFFF;
                font-weight: bold;
                font-size: 1.3rem;
                margin: 1rem 0;
                padding: 0.5rem;
                background-color: rgba(255, 215, 0, 0.1);
                border-radius: 5px;
                display: inline-block;
            }
            p {
                color: #DDD;
                line-height: 1.6;
                margin: 1rem 0;
            }
            .btn {
                display: inline-block;
                background-color: #FFD700;
                color: #121212;
                padding: 12px 25px;
                text-decoration: none;
                border-radius: 5px;
                font-weight: bold;
                margin-top: 1.5rem;
                transition: all 0.3s ease;
                border: none;
                cursor: pointer;
                font-size: 1rem;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            }
            .btn:hover {
                background-color: #FFC000;
                transform: translateY(-3px);
                box-shadow: 0 6px 12px rgba(255, 215, 0, 0.3);
            }
            .footer {
                margin-top: 2rem;
                font-size: 0.8rem;
                color: #777;
            }
        </style>
    </head>
    <body>
        <div class="success-container">
            <div class="icon">✓</div>
            <h1>Registration Successful</h1>
            <p>Welcome to the exclusive</p>
            <div class="username">BlackGold Community</div>
            <p>Your account <strong>{$username}</strong> has been created successfully.</p>
            <a href="login.html" class="btn">Continue to Login</a>
            <div class="footer">
                © <span id="year"></span> BlackGold Auth | Premium Membership
            </div>
        </div>
        <script>
            document.getElementById('year').textContent = new Date().getFullYear();
        </script>
    </body>
    </html>
HTML;
    echo $html;
}

function displayUsernameExists($username) {
    $html = <<<HTML
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Username Exists</title>
        <style>
            body { background: #121212; color: #FFD700; font-family: Arial, sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; }
            .container { background: #1E1E1E; border: 2px solid #FFD700; border-radius: 10px; padding: 30px; text-align: center; }
            .btn { background: #FFD700; color: #121212; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold; border: none; margin-top: 1rem; display: inline-block; }
            .btn:hover { background: #FFC000; }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Username Already Exists</h1>
            <p>The username <strong>{$username}</strong> is already taken. Please choose another one.</p>
            <a href="register.html" class="btn">Back to Register</a>
        </div>
    </body>
    </html>
HTML;
    echo $html;
}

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
}
?>