<?php
$host = 'localhost'; // أو عنوان خادم قاعدة البيانات الخاص بك
$dbname = 'donation_platform'; // اسم قاعدة البيانات
$username = 'root'; // اسم مستخدم قاعدة البيانات
$password = ''; // كلمة مرور قاعدة البيانات

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}
?>