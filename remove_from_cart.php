<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['item_index'])) {
    $itemIndexToRemove = $_POST['item_index'];

    if (isset($_SESSION['cart']) && isset($_SESSION['cart'][$itemIndexToRemove])) {
        unset($_SESSION['cart'][$itemIndexToRemove]);
        // إعادة ترتيب مفاتيح المصفوفة بعد الحذف
        $_SESSION['cart'] = array_values($_SESSION['cart']);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'العنصر غير موجود في السلة.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'طلب غير صالح.']);
}
?>