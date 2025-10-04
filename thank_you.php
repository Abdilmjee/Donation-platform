<?php

include 'db_connect.php';

$donationIds = $_GET['donation_ids'] ?? '';

$paymentMethod = $_GET['payment_method'] ?? '';

?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>شكرًا لتبرعك! - منصة التبرعات الخيرية</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="styleindex.css">

<style>

:root {

--primary-color: #2a5a3c;

--secondary-color: #264653;

--accent-color: #e9c46a;

--light-color: #f8f9fa;

--dark-color: #343a40;

--success-color: #2a5a3c;

--border-radius: 8px;

--box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);

}

.thank-you-page {
text-align: center;
    padding: 12px 34px;
    background: white;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    margin: 3px auto;
    max-width: 700px;

}

.success-icon {

font-size: 21px;

color: var(--success-color);

margin-bottom: 25px;

animation: bounce 1.5s ease infinite;

}

.thank-you-page h2 {

color: var(--secondary-color);

font-size: 28px;

margin-bottom: 20px;

padding-bottom: 15px;

border-bottom: 2px solid var(--primary-color);

display: inline-block;

}

.donation-details {

background: var(--light-color);

border-radius: var(--border-radius);

padding: 25px;

margin: 4px 0;

text-align: right;

}

.detail-item {

margin-bottom: 15px;

padding: 10px 0;

border-bottom: 1px dashed #ddd;

display: flex;

justify-content: space-between;

align-items: center;

}

.detail-item:last-child {

border-bottom: none;

}

.detail-label {

color: var(--secondary-color);

font-weight: 500;

min-width: 120px;

}

.detail-value {

color: var(--dark-color);

direction: ltr;

word-break: break-all;

}

.next-steps {

background: #f3f8ff;

border-left: 4px solid var(--primary-color);

padding: 20px;

margin: 25px 0;

text-align: right;

border-radius: var(--border-radius);

}

.timeline {
    position: relative;
    padding: 0px 0;
    margin: 12px 0;

}

.timeline-step {

display: flex;

align-items: center;

margin-bottom: 0px;

position: relative;

padding-right: 30px;

}

.timeline-icon {

width: 40px;

height: 40px;

background: var(--primary-color);

border-radius: 50%;

display: flex;

align-items: center;

justify-content: center;

color: white;

margin-left: 15px;

flex-shrink: 0;

}

.timeline-content {

flex-grow: 1;

text-align: right;

}

.timeline-content h4 {

color: var(--secondary-color);

margin-bottom: 5px;

}

@keyframes bounce {

0%, 100% { transform: translateY(0); }

50% { transform: translateY(-15px); }

}

.btn {

display: inline-flex;

align-items: center;

padding: 12px 25px;

border-radius: var(--border-radius);

font-weight: 500;

transition: all 0.3s;

text-decoration: none;

margin-top: 20px;

}

.btn-primary {

background: var(--primary-color);

color: white !important;

}

.btn-primary:hover {

background: #228176;

transform: translateY(-2px);

}

.btn i {

margin-left: 8px;

}

@media (max-width: 768px) {

.thank-you-page {

padding: 30px 15px;

margin: 20px auto;

}

.success-icon {

font-size: 60px;

}

.detail-item {

flex-direction: column;

align-items: flex-start;

}

.detail-label {

margin-bottom: 5px;

}

}

</style>

</head>

<body>
            <header>
        <div class="header-content">
            <div class="header-left">
                <button id="menuButton" class="menu-button">☰</button>
            </div>
            <div class="header-right">
                <a href="" class="logo">
                    <img src="images/logo3.png" alt="شعار المنصة">
                </a>
                <nav id="mainNav" class="main-navigation">
                    <ul>
                        <li><a href="index.php">الرئيسية</a></li>
                        <li><a href="index.php">فرص التبرع</a></li>
                        <li><a href="secticon.php">اقسام التبرعات</a></li>
                        <li><a href="acbink.php">حساباتنا البنكية</a></li>
                        <!-- <li><a class="login" href="login.php">تسجيل الدخول</a></li> -->
                        <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- <li>مرحبًا بك، <?php echo htmlspecialchars($_SESSION['username']); ?></li> -->
                        <li><a class="login" href="logout.php">تسجيل الخروج</a></li>
                    <?php else: ?>
                        <li><a class="login" href="login.php">تسجيل الدخول</a></li>
                        <!-- <li><a class="login" href="register.php">إنشاء حساب</a></li> -->
                    <?php endif; ?>
                    </ul>
                </nav>
                <a href="cartd.php" class="carts">
                    <img src="images/shopping-cart.png" alt="شعار المنصة">
                    <span id="cartCounter"><?= count($_SESSION['cart'] ?? []) ?>
                </a>
                <!-- <a  href="">تسجيل الدخول</a>  -->

            </div>
        </div>
    </header>

<div class="container">

<!-- <header>

<h1>تبرعك يحدث فرقًا! ❤️</h1>

</header> -->

<main class="thank-you-page">

<i class="success-icon fas fa-hand-holding-heart"></i>

<h2>شكرًا جزيلاً لكرمك وإنسانيتك</h2>

<div class="donation-details">

<?php if (!empty($donationIds)): ?>

<div class="detail-item">

<span class="detail-label">رقم المرجع:</span>

<span class="detail-value"><?php echo htmlspecialchars($donationIds); ?></span>

</div>

<?php endif; ?>

<?php if (!empty($paymentMethod)): ?>

<div class="detail-item">

<span class="detail-label">طريقة الدفع:</span>

<span class="detail-value"><?php echo htmlspecialchars($paymentMethod); ?></span>

</div>

<?php endif; ?>

</div>

<?php if ($paymentMethod === 'bank_transfer'): ?>

<div class="next-steps">

<h3><i class="fas fa-info-circle"></i> الخطوات التالية</h3>

<div class="timeline">

<div class="timeline-step">

<!-- <div class="timeline-icon"><i class="fas fa-receipt"></i></div> -->

<!-- <div class="timeline-content">

<h4>تحميل إيصال التحويل (اختياري)</h4>

<p>يمكنك إرفاق إيصال التحويل لتسريع المعالجة</p>

<button class="btn btn-primary"><i class="fas fa-upload"></i>رفع الإيصال</button>

</div> -->

</div>

<div class="timeline-step">

<div class="timeline-icon"><i class="fas fa-clock"></i></div>

<div class="timeline-content">

<h4>التحقق من الدفع</h4>

<p>سيتم مراجعة التحويل خلال 24-48 ساعة عمل</p>

</div>

</div>

<div class="timeline-step">

<div class="timeline-icon"><i class="fas fa-envelope"></i></div>

<div class="timeline-content">

<h4>استلام التأكيد</h4>

<p>سنرسل لك رسالة تأكيد عبر الجوال عند اكتمال العملية</p>

</div>

</div>

</div>

</div>

<?php endif; ?>

<a href="index.php" class="btn btn-primary">

<i class="fas fa-home"></i> العودة للصفحة الرئيسية

</a>

<div class="social-share" style="margin-top: 30px;">

<p>ساعدنا في نشر الخير:</p>

<!-- <div style="display: flex; gap: 10px; justify-content: center; margin-top: 10px;">

<a href="#" class="btn" style="background: #3b5998; color: white;"><i class="fab fa-facebook"></i></a>

<a href="#" class="btn" style="background: #1da1f2; color: white;"><i class="fab fa-twitter"></i></a>

<a href="#" class="btn" style="background: #25d366; color: white;"><i class="fab fa-whatsapp"></i></a>

</div> -->

</div>

</main>

<!-- <footer>

<p>© 2025 منصة التبرعات الخيرية - صنع ب❤️ لمساعدة المحتاجين</p>

</footer> -->

</div>
    <footer class="mosque-footer">
        <div class="footer-main">
            <!-- القسم الأول: عن المنصة -->
            <div class="footer-section">
                <h4 class="footer-title">منصة تبرع</h4>
                <p class="footer-text">
                    منصة وطنية تعنى برعاية المساجد وتطوير خدماتها، نسعى لتعزيز دور المسجد في المجتمع 
                </p>
                <div class="islamic-decoration">
                    <img src="images/logo2.png" alt="Icon">

                </div>
            </div>

            <!-- القسم الثاني: روابط سريعة -->
            <div class="footer-section">
                <h4 class="footer-title">روابط سريعة</h4>
                <ul class="footer-links">
                    <li><a href="index.php">الرئيسية</a></li>
                    <li><a href="index.php">عن المنصة</a></li>
                    <li><a href="secticon.php">المشاريع</a></li>
                    <!-- <li><a href="/blog">المدونة</a></li> -->
                    <li><a href="">اتصل بنا</a></li>
                </ul>
            </div>

            <!-- القسم الثالث: معلومات الاتصال -->
            <div class="footer-section">
                <h4 class="footer-title">تواصل معنا</h4>
                <div class="contact-info">
                    <p><i class="fas fa-map-marker-alt"></i> القصيم، جمعيه العنايه بالمساحد بمحافظة رياض الخبراء</p>
                    <p><i class="fas fa-phone"></i> 966112345678+</p>
                    <p><i class="fas fa-envelope"></i> info@mossajed-care.com</p>
                </div>
                <div class="social-media">
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- القسم الرابع: النشرة البريدية -->
            <div class="footer-section">
                <h4 class="footer-title">النشرة الإخبارية</h4>
                <form class="newsletter-form">
                    <input type="email" placeholder="بريدك الإلكتروني">
                    <button type="submit">اشترك الآن</button>
                </form>
                <div class="app-download">
                    <h4 class="footer-title">طرق الدفع  </h4>
                    <img src="images/mada_60x20.webp" alt="Google Play">
                    <img src="images/mastercard_44x34.webp" alt="Google Play">
                    <img src="images/visa.webp" alt="Google Play">
                    <img src="images/apple-pay.svg" alt="App Store">
                </div>
            </div>
        </div>

        <!-- حقوق النشر -->
        <div class="footer-bottom">
            <div class="copyright">
                <p> منصة تبرع. جميع الحقوق محفوظة © 2025</p>

            </div>
        </div>
    </footer>


    <script>
        const menuButton = document.getElementById('menuButton');
        const mainNav = document.getElementById('mainNav');

        menuButton.addEventListener('click', () => {
            mainNav.classList.toggle('open');
        });


        // هنا يمكن إضافة أي كود JavaScript للتفاعلية
    </script>
        <script src="javastyle.js"></script>

</body>

</html>