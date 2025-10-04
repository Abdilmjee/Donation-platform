<?php
session_start();
include 'db_connect.php';

$cart = $_SESSION['cart'] ?? [];
$totalAmount = 0;

if (empty($cart)) {
    echo "<div class='container empty-cart'><div class='empty-state'><i class='icon'>🛒</i><h2>سلة التبرعات فارغة</h2><p>لم تقم بإضافة أي تبرعات بعد</p><a href='index.php' class='btn primary'>تصفح المشاريع الخيرية</a></div></div>";
    exit();
}

foreach ($cart as $item) {
    $totalAmount += $item['amount'];
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إتمام التبرع - منصة التبرعات الخيرية</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styleindex.css">
    <style>
        :root {
            --primary-color: #2a9d8f;
            --secondary-color: #264653;
            --accent-color: #e9c46a;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --success-color: #4caf50;
            --border-radius: 8px;
            --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        
        body {
            background-color: #ecf6f0;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .heder {
            text-align: center;
            /* margin-bottom: 30px; */
            /* padding-bottom: 20px; */
            border-bottom: 1px solid #eee;
        }
        
        .heder h1 {
            color: var(--secondary-color);
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .checkout-steps {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }
        
        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 0 20px;
            position: relative;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #ddd;
            color: #666;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-bottom: 8px;
            z-index: 1;
        }
        
        .step.active .step-number {
            background-color: var(--primary-color);
            color: white;
        }
        
        .step.completed .step-number {
            background-color: var(--success-color);
            color: white;
        }
        
        .step-title {
            font-size: 14px;
            color: #666;
        }
        
        .step.active .step-title {
            color: var(--primary-color);
            font-weight: 500;
        }
        
        .step.completed .step-title {
            color: var(--success-color);
        }
        
        .step:not(:last-child):after {
            content: '';
            position: absolute;
            top: 20px;
            right: -20px;
            width: 40px;
            height: 2px;
            background-color: #ddd;
        }
        
        .step.completed:not(:last-child):after {
            background-color: var(--success-color);
        }
        
        .checkout-page {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .checkout-page h2 {
            color: var(--secondary-color);
            margin-bottom: 25px;
            font-size: 22px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .checkout-summary {
            background-color: var(--light-color);
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .checkout-summary h3 {
            color: var(--secondary-color);
            margin-bottom: 15px;
            font-size: 18px;
            display: flex;
            align-items: center;
        }
        
        .checkout-summary h3 i {
            margin-left: 10px;
            color: var(--primary-color);
        }
        
        .checkout-summary ul {
            list-style: none;
            margin-bottom: 15px;
        }
        
        .checkout-summary li {
            padding: 10px 0;
            border-bottom: 1px dashed #ddd;
            display: flex;
            justify-content: space-between;
        }
        
        .checkout-summary li:last-child {
            border-bottom: none;
        }
        
        .total {
            font-weight: bold;
            font-size: 18px;
            text-align: left;
            padding: 8px 0;
            border-top: 2px solid var(--primary-color);
            display: flex;
            justify-content: space-between;
        }
        
        .total span {
            color: var(--primary-color);
            font-size: 20px;
        }
        
        .payment-options {
            margin-top: 30px;
        }
        
        .payment-options h3 {
            color: var(--secondary-color);
            margin-bottom: 20px;
            font-size: 18px;
            display: flex;
            align-items: center;
        }
        
        .payment-options h3 i {
            margin-left: 10px;
            color: var(--primary-color);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        select, input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            font-size: 16px;
            transition: border 0.3s;
        }
        
        select:focus, input:focus {
            outline: none;
            border-color: var(--primary-color);
        }
        
        #bank_transfer_details {
            background-color: #f8f9fa;
            border-radius: var(--border-radius);
            padding: 20px;
            margin: 0px 0;
            border: 1px solid #eee;
        }
        
        #bank_transfer_details h3 {
            color: var(--secondary-color);
            margin-bottom: 12px;
            font-size: 16px;
        }
        
        #bank_transfer_details p {
            margin-bottom: 0px;
        }
        
        .bank-info {
            /* background: white;
            padding: 15px;
            border-radius: var(--border-radius);
            margin-top: 12px;
            border: 1px solid #eee;
             */
    background: white;
    padding: 15px;
    border-radius: var(--border-radius);
    margin-top: 12px;
    display: flex;
    border: 1px solid #eee;
    gap: 12px;
    max-width: 1200px;
    justify-content: space-around;
    flex-wrap: wrap;
        }
        .banks{
            display: grid;
            background:#ecf6f0;
            padding: 12px;
            border-radius:12px;

        }
        
        .bank-info-item {
            display: flex;
            margin-bottom: 10px;
        }
        
        .bank-info-label {
            font-weight: bold;
            min-width: 100px;
            color: var(--secondary-color);
        }
        
        .btn {
            display: inline-block;
            padding: 12px 25px;
            border-radius: var(--border-radius);
            font-weight: 500;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            font-size: 16px;
        }
        
        .btn.primary {
            background-color: #2a5a3c;
            color: white;
        }
        
        .btn.primary:hover {
            background-color: #228176;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .confirm-payment {
            width: 100%;
            margin-top: 20px;
        }
        
        footer {
            text-align: center;
            padding: 20px 0;
            color: #666;
            font-size: 14px;
        }
        
        .empty-cart {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 60vh;
        }
        
        .empty-state {
            text-align: center;
            max-width: 400px;
        }
        
        .empty-state .icon {
            font-size: 60px;
            margin-bottom: 20px;
            color: #ccc;
        }
        
        .empty-state h2 {
            color: var(--secondary-color);
            margin-bottom: 10px;
        }
        
        .empty-state p {
            color: #666;
            margin-bottom: 20px;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .checkout-page {
                padding: 20px;
            }
            
            .step-title {
                font-size: 12px;
            }
            
            .step:not(:last-child):after {
                width: 20px;
                right: -10px;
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
        <div class="heder">
            <h1>إتمام عملية التبرع</h1>
            <div class="checkout-steps">
                <div class="step completed">
                    <div class="step-number">1</div>
                    <div class="step-title">سلة التبرعات</div>
                </div>
                <div class="step active">
                    <div class="step-number">2</div>
                    <div class="step-title">الدفع</div>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-title">التأكيد</div>
                </div>
            </div>
        </div>

        <main class="checkout-page">
            <h2><i class="fas fa-shopping-cart"></i> تفاصيل التبرع</h2>
            
            <div class="checkout-summary">
                <h3><i class="fas fa-list-alt"></i> ملخص التبرعات</h3>
                <ul>
                    <?php foreach ($cart as $item): ?>
                        <li>
                            <span><?php echo htmlspecialchars($item['projectName']); ?></span>
                            <span><?php echo htmlspecialchars($item['amount']); ?> ر.ي</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="total">المجموع الكلي: <span><?php echo htmlspecialchars(number_format($totalAmount, 2)); ?> ر.ي</span></p>
            </div>

            <div class="payment-options">
                <h3><i class="fas fa-credit-card"></i> طريقة الدفع</h3>
                <form action="process_payment.php" method="post">
                    <div class="form-group">
                        <label for="payment_method">اختر طريقة الدفع المناسبة:</label>
                        <select id="payment_method" name="payment_method" required>
                            <option value="" disabled selected>-- اختر طريقة الدفع --</option>
                            <option value="bank_transfer">التحويل البنكي</option>
                            <option value="credit_card" disabled>بطاقة ائتمان (قريباً)</option>
                            <option value="mobile_wallet" disabled>المحفظة الإلكترونية (قريباً)</option>
                        </select>
                    </div>

                    <div id="bank_transfer_details">
                        <h3><i class="fas fa-university"></i> تفاصيل الحساب البنكي</h3>
                        <p>يرجى تحويل المبلغ الإجمالي <strong><?php echo htmlspecialchars(number_format($totalAmount, 2)); ?> ر.ي</strong> إلى أحد الحسابات البنكية التالية:</p>
                        
                        <div class="bank-info">
                            <div class="banks">

                            
                            <div class="bank-info-item">
                                <span class="bank-info-label">اسم البنك:</span>
                                <span>بنك الراجحي</span>
                            </div>
                            <div class="bank-info-item">
                                <span class="bank-info-label">اسم الحساب:</span>
                                <span>جمعية العناية بالمساجد</span>
                            </div>
                            <div class="bank-info-item">
                                <span class="bank-info-label">رقم الحساب:</span>
                                <span>175608010099330</span>
                            </div>
                            <div class="bank-info-item">
                                <span class="bank-info-label">IBAN:</span>
                                <span>SA 8880000175608010099330</span>
                            </div>
                        </div>
<!--  -->

    <div class="banks">

                            
                            <div class="bank-info-item">
                                <span class="bank-info-label">اسم البنك:</span>
                                <span>بنك الانماء</span>
                            </div>
                            <div class="bank-info-item">
                                <span class="bank-info-label">اسم الحساب:</span>
                                <span>جمعية العناية بالمساجد</span>
                            </div>
                            <div class="bank-info-item">
                                <span class="bank-info-label">رقم الحساب:</span>
                                <span>68205355125000</span>
                            </div>
                            <div class="bank-info-item">
                                <span class="bank-info-label">IBAN:</span>
                                <span>SA 9105000068205355125000</span>
                            </div>
                        </div>


                        </div>
                        
                        <p style="margin-top: 15px;">سيتم تفعيل التبرع بعد التحقق من التحويل خلال 24 ساعة عمل.</p>
                    </div>

                    <button type="submit" class="btn primary confirm-payment">
                        <i class="fas fa-check-circle"></i> تأكيد التبرع
                    </button>
                </form>
            </div>
        </main>
<!-- 
        <footer>
            <p>© 2025 منصة التبرعات الخيرية - جميع الحقوق محفوظة</p>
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
                    <li><a href="/contact">اتصل بنا</a></li>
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
    <script>
        document.getElementById('payment_method').addEventListener('change', function() {
            const method = this.value;
            // يمكنك إضافة منطق لإظهار تفاصيل طريقة الدفع المختارة هنا
        });
    </script>
        <script src="javastyle.js"></script>

</body>
</html>