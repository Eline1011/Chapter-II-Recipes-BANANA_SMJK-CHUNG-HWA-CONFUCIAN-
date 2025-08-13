<?php
session_start();

// 数据库连接（使用新数据库名）
try {
    $conn = new mysqli('localhost', 'root', '', 'blackgold_auth');
    
    if ($conn->connect_error) {
        throw new Exception("Database connection failed: " . $conn->connect_error);
    }
} catch (Exception $e) {
    displayError($e->getMessage(), "login.html");
    exit();
}

// 检查请求方法
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    displayError("Invalid request method", "login.html");
    exit();
}

// 获取表单数据
$email = $conn->real_escape_string($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// 输入验证
if (empty($email) || empty($password)) {
    displayError("Email and password are required", "login.html");
    exit();
}

// 查询用户
try {
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
    if (!$stmt) {
        throw new Exception("Prepare statement failed: " . $conn->error);
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        // 验证密码
        if (password_verify($password, $user['password'])) {
            // 登录成功
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $email;
            $_SESSION['last_login'] = time();
            
            // 设置安全cookie
            setcookie('blackgold_session', session_id(), [
                'expires' => time() + 86400 * 30,
                'path' => '/',
            ]);
            // 2秒后重定向
            header("refresh:2;url=index1.html");
            displayLoginSuccess($user['username']);
            exit();
        } else {
            displayLoginError("Invalid password", "login.html");
        }
    } else {
        displayLoginError("Email not registered", "register.html");
    }
} catch (Exception $e) {
    displayError("Database error: " . $e->getMessage(), "login.html");
}

if (isset($stmt) && $stmt instanceof mysqli_stmt) {
    $stmt->close();
}
$conn->close();

// ===== 显示函数 ===== //

function displayLoginSuccess($username) {
    $html = <<<HTML
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Welcome Back</title>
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
            
            .welcome-container {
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
                animation: bounce 1s infinite alternate;
            }
            
            @keyframes bounce {
                from { transform: translateY(0); }
                to { transform: translateY(-10px); }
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
            
            .progress-container {
                width: 100%;
                background-color: #2a2a2a;
                border-radius: 5px;
                margin: 2rem 0;
                overflow: hidden;
                height: 6px;
            }
            
            .progress-bar {
                height: 100%;
                background: linear-gradient(90deg, #FFD700, #FFA500);
                width: 0;
                animation: progress 2s linear forwards;
            }
            
            @keyframes progress {
                from { width: 0; }
                to { width: 100%; }
            }
            
            .footer {
                margin-top: 2rem;
                font-size: 0.8rem;
                color: #777;
            }
        </style>
    </head>
    <body>
        <div class="welcome-container">
            <div class="icon">👑</div>
            <h1>Welcome Back, Elite Member</h1>
            <div class="username">{$username}</div>
            <p>You're being redirected to your exclusive dashboard</p>
            <div class="progress-container">
                <div class="progress-bar"></div>
            </div>
            <div class="footer">
                © <span id="year"></span> Chapter II | Recipes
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
function displayLoginError($message, $redirect) {
    echo "<script>alert('{$message}');window.location.href='{$redirect}';</script>";
    exit();
}

function displayError($message, $redirect) {
    echo "<script>alert('{$message}');window.location.href='{$redirect}';</script>";
    exit();
}
?>