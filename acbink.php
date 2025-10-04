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
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الحسابات البنكية</title>
    <style>
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
            font-size: 28px;
        }

        /* تصميم الأقسام */
        .bank-section {
            background: #ffffff;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
            width: 100%;
            max-width: 500px;
        }

        /* شعار البنك */
        .bank-logo {
            width: 60px;
            height: 60px;
            position: absolute;
            left: 25px;
            top: 25px;
            border-radius: 10px;
            object-fit: contain;
            background: #f8f9fa;
            padding: 5px;
        }

        /* العنوان الرئيسي */
        .bank-title {
            color: #2c3e50;
            font-size: 22px;
            font-weight: 700;
            text-align: center;
            margin: 15px 0;
        }

        /* الصورة المصغرة */
        .thumbnail-container {
            display: flex;
            justify-content: center;
        }
        
        .thumbnail {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: contain;
        }

        /* محتوى الحساب */
        .account-info {
            display: grid;
            grid-template-columns: 100px 1fr;
            align-items: center;
            background: #f8f9fa;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .label {
            color: #7f8c8d;
            font-size: 14px;
            font-weight: 500;
        }

        .number {
            font-family: 'Courier New', monospace;
            font-size: 16px;
            color: #2c3e50;
            letter-spacing: 1px;
            font-weight: 600;
            word-break: break-all;
        }

        /* قسم الأيبان */
        .iban-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 10px;
            margin-top: 15px;
        }

        .conten {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin: 0 auto;
            max-width: 1200px;
        }

        /* التجاوب */
        @media (max-width: 768px) {
            body {
                padding: 15px 5px;
            }
            
            h1 {
                font-size: 24px;
                margin-bottom: 20px;
            }
            
            .bank-section {
                padding: 15px;
                margin-bottom: 15px;
            }
            
            .bank-title {
                font-size: 20px;
                margin: 10px 0;
            }
            
            .thumbnail {
                width: 70px;
                height: 70px;
            }
            
            .account-info {
                grid-template-columns: 1fr;
                gap: 5px;
            }
            
            .label, .number {
                font-size: 14px;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .bank-title {
                font-size: 18px;
            }
            
            .number {
                font-size: 14px;
            }
            
            .thumbnail {
                width: 60px;
                height: 60px;
            }
        }
    </style>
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

            <!-- <h1>حسابتنا البنكية</h1> -->

        <h1 class="section-title">حسابتنا البنكية</h1>
        <hr>

    <div class="conten">
        <!-- قسم الراجحي -->
        <section class="bank-section">
            <div class="thumbnail-container">
                <img src="images/alrh.svg" class="thumbnail" alt="أيقونة بنك الراجحي">
            </div>
            <h2 class="bank-title">
                مصرف الراجحي
            </h2>
            <div class="account-info">
                <span class="label">رقم الحساب:</span>
                <span class="number">175608010099330</span>
            </div>

            <div class="iban-section">
                <div class="account-info">
                    <span class="label">الأيبان الدولي:</span>
                    <span class="number">SA 8880000175608010099330</span>
                </div>
            </div>
        </section>

        <!-- قسم الإنماء -->
        <section class="bank-section">
            <div class="thumbnail-container">
                <img src="images/alnm.svg" class="thumbnail" alt="أيقونة بنك الإنماء">
            </div>
            <h2 class="bank-title">
            مصرف الانماء 
            </h2>
            <div class="account-info">
                <span class="label">رقم الحساب:</span>
                <span class="number">68205355125000</span>
            </div>

            <div class="iban-section">
                <div class="account-info">
                    <span class="label">الأيبان الدولي:</span>
                    <span class="number">SA 9105000068205355125000</span>
                </div>
            </div>
        </section>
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
                    <li><a href="/contact">اتصل بنا</a></li>
                </ul>
            </div>

            <!-- القسم الثالث: معلومات الاتصال -->
            <div class="footer-section">
                <h4 class="footer-title">تواصل معنا</h4>
                <div class="contact-info">
                    <p><i class="fas fa-map-marker-alt"></i> القصيم، جمعية العناية بالمساحد بمحافظة رياض الخبراء</p>
                    <p><i class="fas fa-phone"></i> 966533139191+</p>
                    <p><i class="fas fa-envelope"></i> masajid.rk@gmail.com</p>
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

</body>
</html>