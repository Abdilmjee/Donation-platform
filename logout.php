<?php
session_start();

// إلغاء تعيين جميع متغيرات الجلسة
$_SESSION = [];

// إذا كانت هناك ملفات تعريف ارتباط للجلسة، فاحذفها أيضًا
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// تدمير الجلسة
session_destroy();

// إعادة توجيه المستخدم إلى الصفحة الرئيسية أو صفحة تسجيل الدخول
header("Location: index.php"); // يمكنك تعديل الوجهة إلى index.php أو أي صفحة أخرى
exit();
?>