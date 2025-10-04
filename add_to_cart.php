<?php
// session_start();
// include 'db_connect.php';

// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     $projectId = $_POST['project_id'];
//     $amount = $_POST['amount'];
//     $donorName = $_POST['donor_name'] ?? null;
//     $isAnonymous = $_POST['is_anonymous'] ?? 0;

//     $stmt = $pdo->prepare("SELECT title FROM Projects WHERE project_id = ?");
//     $stmt->execute([$projectId]);
//     $project = $stmt->fetch(PDO::FETCH_ASSOC);

//     if ($project) {
//         $projectName = $project['title'];

//         if (!isset($_SESSION['cart'])) {
//             $_SESSION['cart'] = [];
//         }

//         $_SESSION['cart'][] = [
//             'projectId' => $projectId,
//             'projectName' => $projectName,
//             'amount' => $amount,
//             'donorName' => $donorName,
//             'isAnonymous' => $isAnonymous
//         ];

//         header("Location: cart.php");
//         exit();
//     } else {
//         echo "<div class='container'><p class='error-message'>خطأ: المشروع غير موجود.</p></div>";
//     }
// } else {
//     header("Location: index.php"); // تحتاج إلى إنشاء صفحة رئيسية أو قائمة مشاريع
//     exit();
// }


session_start();
include 'db_connect.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $projectId = $_POST['project_id'];
    $amount = $_POST['amount'];
    $donorName = $_POST['donor_name'] ?? null;
    $isAnonymous = $_POST['is_anonymous'] ?? 0;

    try {
        // بداية transaction
        $pdo->beginTransaction();

        // 1. تحديث المبلغ المكتمل في المشروع
        $updateStmt = $pdo->prepare("UPDATE Projects SET raised_amount = raised_amount + ? WHERE project_id = ?");
        $updateStmt->execute([$amount, $projectId]);

        // 2. جلب البيانات المحدثة
        $stmt = $pdo->prepare("SELECT title, goal_amount, raised_amount FROM Projects WHERE project_id = ?");
        $stmt->execute([$projectId]);
        $project = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($project) {
            // 3. إضافة إلى السلة
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            $_SESSION['cart'][] = [
                'projectId' => $projectId,
                'projectName' => $project['title'],
                'amount' => $amount,
                'donorName' => $donorName,
                'isAnonymous' => $isAnonymous
            ];

            // 4. حساب القيم الجديدة
            $newRaised = $project['raised_amount'];
            $goalAmount = $project['goal_amount'];
            $remaining = $goalAmount - $newRaised;
            $progress = ($goalAmount > 0) ? round(($newRaised / $goalAmount) * 100, 2) : 0;
            $pdo->commit();
            header("Location: cartd.php");
            
            $response = [
    'status' => 'success',
    'cart_count' => count($_SESSION['cart']),
    'remaining' => $remaining,
    'completed' => $newRaised,
    'progress' => $progress
];
exit();
            // echo json_encode([
            //     'status' => 'success',
            //     'remaining' => number_format($remaining),
            //     'completed' => number_format($newRaised),
            //     'progress' => round($progress)
            // ]);
        } else {
            $pdo->rollBack();
            echo json_encode(['status' => 'error', 'message' => 'المشروع غير موجود']);
        }
    } catch (PDOException $e) {
        $pdo->rollBack();
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'طريقة طلب غير صالحة']);
}

?>