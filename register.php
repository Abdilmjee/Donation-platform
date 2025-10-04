<?php
session_start();
include 'db_connect.php';

$errors = [];
$successMessage = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // التحقق من صحة البيانات
    if (empty($username)) {
        $errors[] = "اسم المستخدم مطلوب.";

    } elseif (strlen($username) < 3 || strlen($username) > 50) {
        $errors[] = "اسم المستخدم يجب أن يكون بين 3 و 50 حرفًا.";
    }

    if (empty($email)) {
        $errors[] = "البريد الإلكتروني مطلوب.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "صيغة البريد الإلكتروني غير صحيحة.";
    }

    if (empty($password)) {
        $errors[] = "كلمة المرور مطلوبة.";
    } elseif (strlen($password) < 6) {
        $errors[] = "يجب أن تكون كلمة المرور 6 أحرف على الأقل.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "كلمة المرور وتأكيد كلمة المرور غير متطابقتين.";
    }

    // التحقق من عدم وجود اسم مستخدم أو بريد إلكتروني مكرر
    $checkUserStmt = $pdo->prepare("SELECT username FROM Users WHERE username = ?");
    $checkUserStmt->execute([$username]);
    if ($checkUserStmt->rowCount() > 0) {
        $errors[] = "اسم المستخدم هذا موجود بالفعل.";
    }

    $checkEmailStmt = $pdo->prepare("SELECT email FROM Users WHERE email = ?");
    $checkEmailStmt->execute([$email]);
    if ($checkEmailStmt->rowCount() > 0) {
        $errors[] = "هذا البريد الإلكتروني مسجل بالفعل.";
    }

    if (empty($errors)) {
        // تشفير كلمة المرور بشكل آمن
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO Users (username, password, email) VALUES (?, ?, ?)");
        if ($stmt->execute([$username, $hashedPassword, $email])) {
            $success = "تم إنشاء حسابك بنجاح. يمكنك الآن <a href='login.php'>تسجيل الدخول</a>.";
            header("Location: login.php");
        } else {
            $errors[] = "حدث خطأ أثناء إنشاء الحساب. يرجى المحاولة مرة أخرى.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب - منصة التبرعات</title>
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
    padding: 2rem;
        margin: auto;
            border-radius: 46px;
    /* display: flex; */
    flex-direction: column;
    /* justify-content: center; */
    background-color: #fff;
}

/* .auth-image {
    flex: 1;
    background: url('https://images.unsplash.com/photo-1521791136064-7986c2920216?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') center/cover no-repeat;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(78, 107, 255, 0.7);
} */

.image-content {
    position: relative;
    z-index: 2;
    padding: 2rem;
    max-width: 500px;
}

.image-content h2 {
    font-size: 2rem;
    margin-bottom: 1rem;
}

.image-content p {
    margin-bottom: 1.5rem;
    font-size: 1.1rem;
}

.benefits p {
    margin-bottom: 0.8rem;
    display: flex;
    align-items: center;
}

.benefits i {
    margin-left: 8px;
    color: var(--secondary-color);
}

/* رأس البطاقة */
.auth-header {
    text-align: center;
    margin-bottom: 2rem;
}

.auth-header .logo {
    width: 40%;
    /* height: 80px; */
    /* border-radius: 50%; */
    margin-bottom: 1rem;
    /* object-fit: cover; */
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

/* شروط الاستخدام */
.terms {
    display: flex;
    align-items: center;
    margin: 1.5rem 0;
}

.terms input {
    width: auto;
    margin-left: 8px;
    padding: 0;
}

.terms label {
    margin-bottom: 0;
}

.terms a {
    color: var(--primary-color);
    text-decoration: none;
}

.terms a:hover {
    text-decoration: underline;
}

/* زر إنشاء الحساب */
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

/* رسائل الخطأ والنجاح */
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

.success-message {
    background-color: #e8fde8;
    color: var(--success-color);
    padding: 12px;
    border-radius: var(--border-radius);
    margin: 1.5rem 0;
    text-align: center;
}

.success-message i {
    margin-left: 8px;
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
    
    .form-group input {
        padding: 10px 12px;
        padding-left: 35px;
    }
    
    .terms label {
        font-size: 0.9rem;
    }
}
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <img src="images/logo2.png" alt="شعار المنصة" class="logo">
                <h1>انضم إلينا</h1>
                <!-- <p>أنشئ حسابك الجديد في خطوات بسيطة</p> -->
                
                <?php if (!empty($errors)): ?>
                    <div class="error-message">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>
            </div>

            <form method="post" class="auth-form">

                <div class="form-group">
                    <label for="username"><i class="fas fa-at"></i> اسم المستخدم</label>
                    <input type="text" id="username" name="username" placeholder="أدخل اسم مستخدم " required>
                </div>
                
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> البريد الإلكتروني</label>
                    <input type="email" id="email" name="email" placeholder="أدخل بريدك الإلكتروني" required>
                </div>
                

                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> كلمة المرور</label>
                    <input type="password" id="password" name="password" placeholder="أدخل كلمة مرور قوية" required>
                    <span class="toggle-password" onclick="togglePassword('password')">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password"><i class="fas fa-lock"></i> تأكيد كلمة المرور</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="أعد إدخال كلمة المرور" required>
                    <span class="toggle-password" onclick="togglePassword('confirm_password')">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
                
                <!-- <div class="form-group terms">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">أوافق على <a href="terms.php">الشروط والأحكام</a> و <a href="privacy.php">سياسة الخصوصية</a></label>
                </div> -->
                
                <button type="submit" class="auth-button">
                    <i class="fas fa-user-plus"></i> إنشاء حساب
                </button>
                
                <div class="auth-footer">
                    <p>هل لديك حساب بالفعل؟ <a href="login.php" class="auth-link">سجل الدخول الآن</a></p>
                </div>
            </form>
        </div>
        
        <!-- <div class="auth-image">
            <div class="image-overlay"></div>
            <div class="image-content">
                <h2>انضم إلى مجتمعنا</h2>
                <p>ساهم في صنع الفارق من خلال منصتنا للتبرعات</p>
                <div class="benefits">
                    <p><i class="fas fa-check-circle"></i> تتبع تبرعاتك بسهولة</p>
                    <p><i class="fas fa-check-circle"></i> مشاركة في الحملات التبرعية</p>
                    <p><i class="fas fa-check-circle"></i> تحديثات دورية عن المشاريع</p>
                </div>
            </div>
        </div> -->
    </div>

    <script>
        function togglePassword(fieldId) {
            const password = document.getElementById(fieldId);
            const icon = document.querySelector(`#${fieldId} + .toggle-password i`);
            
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