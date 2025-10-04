<?php

function is_admin_logged_in() {
    session_start();
    return isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function force_admin_login() {
    if (!is_admin_logged_in()) {
        header("Location: login.php");
        exit();
    }
}

// يمكنك إضافة دالة للتحقق من تسجيل الدخول كمستخدم عادي إذا لزم الأمر
function is_user_logged_in() {
    session_start();
    return isset($_SESSION['user_id']);
}

function force_user_login() {
    if (!is_user_logged_in()) {
        header("Location: login.php");
        exit();
    }
}

?>