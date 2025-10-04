<?php
session_start();
include 'db_connect.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username)) {
        $errors[] = "اسم المستخدم مطلوب.";
    }
    if (empty($password)) {
        $errors[] = "كلمة المرور مطلوبة.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT user_id, username, password, role FROM Users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // تم التحقق من كلمة المرور بنجاح، قم بتسجيل دخول المستخدم وتحديد الدور
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; // تخزين الدور في الجلسة

            // إعادة توجيه المستخدم بناءً على الدور
            if ($_SESSION['role'] === 'admin') {
                header("Location: Dashboard/html/add_work.php"); // توجيه المسؤول إلى لوحة التحكم
            } else {
                header("Location: index.php"); // توجيه المستخدم العادي إلى الصفحة الرئيسية
            }
            exit();
        } else {
            $errors[] = "اسم المستخدم أو كلمة المرور غير صحيحة.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - منصة التبرعات</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        /* سيتم إضافة أنماط CSS هنا */
        /* الأساسيات */
:root {
    --primary-color: #8a6436;
    --primary-dark: #d8954e;
    --secondary-color: #ff7e5f;
    --text-color: #333;
    --light-gray: #ecf6f0;
    --medium-gray: #e1e5eb;
    --dark-gray: #6c757d;
    --error-color: #dc3545;
    --success-color: #28a745;
    --border-radius: 8px;
    --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Tajawal', sans-serif;
    background-color: var(--light-gray);
    color: var(--text-color);
    line-height: 1.6;
    direction: rtl;
}

/* هيكل الصفحة */
.auth-container {
    display: flex;
    min-height: 100vh;
}

.auth-card {
    flex: 1;
    max-width: 500px;
        margin: auto;
    padding: 2rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
    background-color: white;
        /* background-color: #F0E9D8; */
                    border-radius: 46px;

}

/* .auth-image {
    flex: 1;
    background: url('images/6.jpg') center/cover no-repeat;
    position: relative;
} */

/* .image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(78, 107, 255, 0.7);
} */

/* رأس البطاقة */
.auth-header {
    text-align: center;
    margin-bottom: 2rem;
}

.auth-header .logo {
    width: 40%;
    /* height: 80px;
    border-radius: 50%; */
    margin-bottom: 1rem;
    object-fit: cover;
    /* border: 3px solid var(--medium-gray); */
}

.auth-header h1 {
    font-size: 1.8rem;
    color:#2a5a3c;
    margin-bottom: 0.5rem;
}

.auth-header p {
    color: var(--dark-gray);
    font-size: 0.9rem;
}

/* نموذج التسجيل */
.auth-form {
    margin-top: 1.5rem;
}

.form-group {
    margin-bottom: 1.5rem;
    position: relative;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: var(--text-color);
}

.form-group label i {
    margin-left: 8px;
    color: var(--primary-color);
}

.form-group input {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid var(--medium-gray);
    border-radius: var(--border-radius);
    font-size: 1rem;
    transition: all 0.3s;
    padding-left: 40px;
}

.form-group input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(78, 107, 255, 0.2);
    outline: none;
}

.toggle-password {
    position: absolute;
    left: 15px;
    top: 40px;
    cursor: pointer;
    color: var(--dark-gray);
    z-index: 2;
}

/* خيارات النموذج */
.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 1.5rem 0;
}

.remember-me {
    display: flex;
    align-items: center;
}

.remember-me input {
    margin-left: 8px;
}

.forgot-password {
    color: var(--primary-color);
    text-decoration: none;
    font-size: 0.9rem;
}

.forgot-password:hover {
    text-decoration: underline;
}

/* زر التسجيل */
.auth-button {
    width: 100%;
    padding: 12px;
    background-color: var(--primary-color);
    color: white;
    border: none;
    border-radius: var(--border-radius);
    font-size: 1rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
    margin-bottom: 1.5rem;
}

.auth-button:hover {
    background-color: var(--primary-dark);
}

.auth-button i {
    margin-left: 8px;
}

/* تذييل البطاقة */
.auth-footer {
    text-align: center;
    margin-top: 1rem;
}

.auth-footer p {
    color: var(--dark-gray);
    font-size: 0.9rem;
}

.auth-link {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 500;
}

.auth-link:hover {
    text-decoration: underline;
}

/* رسائل الخطأ */
.error-message {
    background-color: #fde8e8;
    color: var(--error-color);
    padding: 12px;
    border-radius: var(--border-radius);
    margin: 1.5rem 0;
    text-align: right;
}

.error-message ul {
    list-style: none;
    padding-right: 1rem;
}

.error-message li {
    margin-bottom: 5px;
    position: relative;
    padding-right: 1.5rem;
}

.error-message li i {
    position: absolute;
    right: 0;
    top: 3px;
}

/* التجاوب مع أحجام الشاشات */
@media (max-width: 992px) {
    .auth-container {
        flex-direction: column;
    }
    
    .auth-card {
        max-width: 100%;
        padding: 1.5rem;
    }
    
    .auth-image {
        display: none;
    }
}

@media (max-width: 576px) {
    .auth-header h1 {
        font-size: 1.5rem;
    }
    
    .form-options {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .forgot-password {
        margin-top: 0.5rem;
    }
}
    </style>
</head>
<body>
    
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <img src="images/logo2.png" alt="شعار المنصة" class="logo">
                <h1>مرحباً بعودتك</h1>
                <p>سجل الدخول للوصول إلى حسابك</p>
                
                <?php if (!empty($errors)): ?>
                    <div class="error-message">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>

            <form method="post" class="auth-form">
                <div class="form-group">
                    <label for="username"><i class="fas fa-user"></i> اسم المستخدم</label>
                    <input type="text" id="username" name="username" placeholder="أدخل اسم المستخدم" required>
                </div>
                
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> كلمة المرور</label>
                    <input type="password" id="password" name="password" placeholder="أدخل كلمة المرور" required>
                    <span class="toggle-password" onclick="togglePassword()">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
                
                <div class="form-options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">تذكرني</label>
                    </div>
                    <a href="forgot-password.php" class="forgot-password">نسيت كلمة المرور؟</a>
                </div>
                
                <button type="submit" class="auth-button">
                    <i class="fas fa-sign-in-alt"></i> تسجيل الدخول
                </button>
                
                <div class="auth-footer">
                    <p>ليس لديك حساب؟ <a href="register.php" class="auth-link">إنشاء حساب جديد</a></p>
                </div>
                                <div class="auth-footer">
                    <p><a href="index.php" class="auth-link">منصة الجمعية</a></p>
                </div>
            </form>
        </div>
        
        <div class="auth-image">
            <!-- يمكن استبدالها بصورة خلفية مناسبة -->
            <div class="image-overlay"></div>
            
        </div>
    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.querySelector('.toggle-password i');
            
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>