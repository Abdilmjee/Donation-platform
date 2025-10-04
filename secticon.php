<?php
session_start();
include 'db_connect.php';

// التحقق من أن السلة موجودة في الجلسة أو تهيئتها كمصفوفة فارغة
$cart = $_SESSION['cart'] ?? [];
$totalAmount = 0;
// التحقق من أن المستخدم مسجل دخوله (إضافة اختيارية للأمان)
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_to'] = 'cart.php';
    // header("Location: login.php");
    // exit();
}
?>


<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اقسام التبرعات</title>
            <link href="https://fonts.googleapis.com/css?family=El+Messiri&display=swap" rel="stylesheet"></link>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">

    <link rel="stylesheet" href="styleindex.css">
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
        <button id="sbtn"><i class="bi bi-arrow-up"></i></button>
    <button id="sbtn1"><a href="tel:533139191"><i class="bi bi-telephone-fill"></i></a></button>
    <button id="watsAap"><a href="https://wa.me/966533139191"><i class="bi bi-whatsapp"></i></a></button>

    <main class="main-content">
        <h1 class="section-title">المشاريع</h1>
        <hr>
        <div class="contai">
            <div class="about-us">
                <div class="imgs">
                    <img src="images/445104.png" alt="بناء المساجد">
                </div>
                <h2>بناء المساجد</h2>
            </div>
            
            <div class="our-services">
                <div class="imgs">
                    <img src="images/445105.png" alt="صيانة وترميم">
                </div>
                <h2>صيانة وترميم</h2>
            </div>

            <section class="donation-opportunities">
                <div class="imgs">
                    <img src="images/445102.png" alt="الصندوق الوقفي">
                </div>
                <h2>الصندوق الوقفي</h2>
            </section>

            <section class="latest-projects">
                <div class="imgs">
                    <img src="images/518324.png" alt="تبرع عام">
                </div>
                <h2>تبرع عام</h2>
            </section>
        </div>
    </main>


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
                    <p><i class="fas fa-phone"></i> 966533139191+</p>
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