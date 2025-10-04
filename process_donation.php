<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // استلام بيانات التبرعات المرسلة كـ JSON
    $donationItemsJson = $_POST['donation_items'];
    $donationItems = json_decode($donationItemsJson, true);

    // يمكنك هنا إضافة منطق للتحقق من صحة البيانات
    if ($donationItems === null || !is_array($donationItems)) {
        echo "خطأ في بيانات التبرعات.";
        exit;
    }

    $totalAmount = 0;
    foreach ($donationItems as $item) {
        $itemId = $item['item_id'];
        $quantity = $item['quantity'];
        $price = $item['price'];
        $itemTotal = $quantity * $price;
        $totalAmount += $itemTotal;

        // يمكنك هنا تسجيل تفاصيل كل تبرع في قاعدة البيانات
        // مثال:
        $conn->query("INSERT INTO donations_details (donation_id, item_id, quantity, price) VALUES ('$donationId', '$itemId', '$quantity', '$price')");
    
    }

    // يمكنك هنا تسجيل معلومات التبرع الرئيسية في جدول التبرعات
    // مثال:
    $conn->query("INSERT INTO donations (total_amount, donation_date, user_id) VALUES ('$totalAmount', NOW(), '$userId')");
    $donationId = $conn->insert_id; // للحصول على معرف التبرع إذا كنت تقوم بالتسجيل في قاعدة البيانات

    // يمكنك هنا إضافة منطق لمعالجة الدفع بناءً على وسيلة الدفع التي اختارها المستخدم
    // (تحويل بنكي أو بطاقة ائتمان)

    // مثال بسيط لعرض ملخص التبرع
    echo "<h2>ملخص التبرع</h2>";
    echo "<p>المبلغ الإجمالي: " . htmlspecialchars($totalAmount) . " ر.ي</p>";
    echo "<ul>";
    foreach ($donationItems as $item) {
        echo "<li>" . htmlspecialchars($item['item_id']) . " - الكمية: " . htmlspecialchars($item['quantity']) . " - السعر للوحدة: " . htmlspecialchars($item['price']) . " ر.ي</li>";
    }
    echo "</ul>";

    // يمكنك هنا إضافة رابط أو زر للانتقال إلى صفحة تأكيد التبرع أو صفحة الشكر
    echo "<p><a href='thank_you.php'>انتقل إلى صفحة الشكر</a></p>";

} else {
    // إذا تم الوصول إلى الملف مباشرةً بدون إرسال النموذج
    echo "لا يمكن الوصول إلى هذه الصفحة مباشرةً.";
}

?>