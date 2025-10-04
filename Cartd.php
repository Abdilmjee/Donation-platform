<?php
session_start();
// include 'db_connect.php';

// التحقق من أن السلة موجودة في الجلسة أو تهيئتها كمصفوفة فارغة
$cart = $_SESSION['cart'] ?? [];
$totalAmount = 0;
// التحقق من أن المستخدم مسجل دخوله (إضافة اختيارية للأمان)
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_to'] = 'cartd.php';
    // header("Location: login.php");
    // exit();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سلة التبرعات</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   
            <link href="https://fonts.googleapis.com/css?family=El+Messiri&display=swap" rel="stylesheet"></link>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
            <link rel="stylesheet" href="styleindex.css">
                        <link rel="stylesheet" href="cartd.css">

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
                    <span id="cartCounter"><?php echo count($cart); ?>
                </a>
                <!-- <a  href="">تسجيل الدخول</a>  -->

            </div>
        </div>
    </header>
    <button id="sbtn"><i class="bi bi-arrow-up"></i></button>
    <button id="sbtn1"><a href="tel:533139191"><i class="bi bi-telephone-fill"></i></a></button>
    <button id="watsAap"><a href="https://wa.me/966533139191"><i class="bi bi-whatsapp"></i></a></button>


    <div class="cart-container">
        <div class="cart-header">
            <h2>سلة التبرعات</h2>
            <!-- <p>راجع تبرعاتك قبل الإتمام</p> -->
        </div>
        
        <div class="cart-card">
            <div class="cart-items">
                <?php if (empty($cart)): ?>
                    <div class="empty-cart-message">
                        <i class="far fa-shopping-basket"></i>
                        <h3>سلة التبرعات فارغة</h3>
                        <p>لم تقم بإضافة أي تبرعات بعد</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($cart as $index => $item): ?>
                        <div class="cart-item">
                            <div class="item-image">
                                <i class="fas fa-hands-helping"></i>
                            </div>
                            <div class="item-details">
                                <h3><?php echo htmlspecialchars($item['projectName']); ?></h3>
                                <div class="item-meta">
                                    <span class="item-amount"><?php echo htmlspecialchars($item['amount']); ?> ر.ي</span>
                                    <span class="item-date"><?php echo date('Y/m/d'); ?></span>
                                </div>
                            </div>
                            <div class="item-actions">
                                <!-- <div class="quantity-control">
                                    <button class="quantity-btn minus">-</button>
                                    <input type="text" class="quantity-input" value="1" readonly>
                                    <button class="quantity-btn plus">+</button>
                                </div> -->
                                <button class="remove-item" data-item-index="<?php echo $index; ?>">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </div>
                        <?php $totalAmount += $item['amount']; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($cart)): ?>
            <div class="cart-summary">
                <div class="summary-row">
                    <span>عدد التبرعات:</span>
                    <span><?php echo count($cart); ?></span>
                </div>
                <div class="summary-row">
                    <span>المبلغ الإجمالي:</span>
                    <span class="total-amount"><?php echo htmlspecialchars(number_format($totalAmount, 2)); ?> ر.ي</span>
                </div>
                
                <div class="payment-methods">
                    <h3>اختر طريقة الدفع</h3>
                    <div class="payment-options">
                        <button class="payment-btn" onclick="openPopup()">
                            <i class="far fa-credit-card"></i>
                            <span>بطاقة ائتمانية</span>
                        </button>
                        <button class="payment-btn" onclick="openPopup()">
                            <i class="fas fa-university"></i>
                            <span>تحويل بنكي</span>
                        </button>
                        <button class="payment-btn" onclick="openPopup()">
                            <i class="fab fa-apple-pay"></i>
                            <span>Apple Pay</span>
                        </button>
                        <button class="payment-btn" onclick="openPopup()">
                            <i class="fas fa-mobile-alt"></i>
                            <span>STC Pay</span>
                        </button>
                <div id="popupOverlay" class="popup-overlay">
        <div class="popup-container">
            <div class="popup-header">
                <h2 class="popup-title">أدخل معلوماتك</h2>
                <button class="close-button" onclick="closePopup()">&times;</button>
            </div>
            <form action="checkout.php" method="post">
            <div class="form-group">
                <label for="country">الدولة:</label>
                <select id="country">
                    <option value="sa">المملكة العربية السعودية</option>
                    <option value="ye">اليمن</option>
                    <option value="eg">مصر</option>
                    <option value="kw">الكويت</option>
                    </select>
            </div>
            <div class="form-group">
                <label for="phone">رقم الهاتف:</label>
                <input type="text" id="phone" placeholder="أدخل رقم الهاتف">
            </div>

            <button class="submit-button">إرسال</button>
            </form>
        </div>
    </div>
                </div>
            </div>

    </div>
    </div>
                    </div>
                </div>
            </div>
            
            <!-- <div class="cart-actions">
                <button class="btn btn-outline" onclick="emptyCart()">
                    <i class="fas fa-trash-alt"></i> إفراغ السلة
                </button>
                <button class="btn btn-primary" onclick="checkout()">
                    <i class="fas fa-lock"></i> إتمام التبرع
                </button>
            </div> -->
            <?php endif; ?>
        </div>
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
        // متغيرات الجافاسكريبت
        let cartItems = <?php echo json_encode($cart); ?>;
        
        // دالة فتح نافذة الدفع
        function openPaymentPopup(type) {
            console.log(`فتح نافذة الدفع لـ ${type}`);
            // هنا يمكنك إضافة منطق فتح نافذة الدفع حسب النوع
        }
        
        // دالة إفراغ السلة
        function emptyCart() {
            if(confirm('هل أنت متأكد من رغبتك في إفراغ سلة التبرعات؟')) {
                console.log('تم إفراغ السلة');
                // هنا يمكنك إضافة منطق إفراغ السلة
            }
        }
        
        // دالة إتمام الشراء
        function checkout() {
            console.log('إتمام عملية التبرع');
            // هنا يمكنك إضافة منطق إتمام الشراء
        }
        
        // أحداث كمية التبرع
        document.querySelectorAll('.quantity-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const input = this.parentElement.querySelector('.quantity-input');
                let value = parseInt(input.value);
                
                if(this.classList.contains('plus')) {
                    value++;
                } else if(this.classList.contains('minus') && value > 1) {
                    value--;
                }
                
                input.value = value;
                // هنا يمكنك تحديث المبلغ الإجمالي
            });
        });
        
        // // أحداث إزالة العنصر
        // document.querySelectorAll('.remove-item').forEach(btn => {
        //     btn.addEventListener('click', function() {
        //         const index = this.getAttribute('data-item-index');
        //         if(confirm('هل تريد إزالة هذا التبرع من السلة؟')) {
        //             console.log(`إزالة العنصر رقم ${index}`);
        //             // هنا يمكنك إضافة منطق الإزالة
        //         }
        //     });
        // });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const removeButtons = document.querySelectorAll('.remove-item');

            removeButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const itemIndex = this.dataset.itemIndex;
                    fetch('remove_from_cart.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: 'item_index=' + itemIndex,
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.location.reload(); // إعادة تحميل الصفحة لتحديث السلة
                        } else {
                            alert(data.message);
                        }
                    })
                    .catch(error => {
                        console.error('حدث خطأ:', error);
                    });
                });
            });
        });
    </script>
        <script>
        const menuButton = document.getElementById('menuButton');
        const mainNav = document.getElementById('mainNav');

        menuButton.addEventListener('click', () => {
            mainNav.classList.toggle('open');
        });


        // هنا يمكن إضافة أي كود JavaScript للتفاعلية
    </script>
        <script>
        // JavaScript لفتح وإغلاق النافذة المنبثقة
        const popupOverlay = document.getElementById('popupOverlay');

        function openPopup() {
            popupOverlay.style.display = 'flex';
        }

        function closePopup() {
            popupOverlay.style.display = 'none';
        }

        // يمكنك إضافة المزيد من الوظائف للتعامل مع إرسال النموذج هنا
    </script>
        <script src="javastyle.js"></script>


</body>
</html>