<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $paymentMethod = $_POST['payment_method'];
    $cart = $_SESSION['cart'] ?? [];

    if (empty($cart)) {
        header("Location: cartd.php?error=empty_cart");
        exit();
    }

    if ($paymentMethod === 'bank_transfer') {
        $donationIds = [];
        foreach ($cart as $item) {
            $stmt = $pdo->prepare("INSERT INTO Donations (project_id, amount, payment_method, donor_id, notes, donation_date) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$item['projectId'], $item['amount'], $paymentMethod, $item['donor_id'], ($item['isAnonymous'] ? 'تبرع مجهول' : '')]);
            $donationIds[] = $pdo->lastInsertId();
            // هنا يمكنك إضافة منطق للتعامل مع إيصال التحويل المرفق (تحميله وحفظ مساره)
        }
        unset($_SESSION['cart']);
        header("Location: thank_you.php?donation_ids=" . implode(',', $donationIds) . "&payment_method=" . urlencode($paymentMethod));
        exit();
    } else {
        echo "<div class='container'><p class='error-message'>طريقة الدفع غير مدعومة حاليًا.</p></div>";
    }
} else {
    header("Location: checkout.php");
    exit();
}
?>