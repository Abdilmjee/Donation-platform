<?php
session_start();

include 'db_connect.php';
$cart = $_SESSION['cart'] ?? [];
$totalAmount = 0;
// التحقق من أن المستخدم مسجل دخوله (إضافة اختيارية للأمان)
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_to'] = 'cart.php';
    // header("Location: login.php");
    // exit();
}
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $project_id = $_GET['id'];
$categoriesStmt = $pdo->query("SELECT category_id, name FROM Categories");
$categories = $categoriesStmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("SELECT * FROM Projects WHERE project_id = ?");
    $stmt->execute([$project_id]);
    $project = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($project) {
        $progress = ($project['raised_amount'] / $project['goal_amount']) * 100;
        ?>
        <!DOCTYPE html>
        <html lang="ar" dir="rtl">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?php echo htmlspecialchars($project['title']); ?></title>
            <!-- <link rel="stylesheet" href="style.css">
            <link rel="stylesheet" href="project_details.css">
             -->
            <link rel="stylesheet" href="styleindex.css">
            <style>
                /* body {
                    display: flex;
                    flex-direction: column;
                    min-height: 100vh;
                    margin: 0;
                    font-family: Arial, sans-serif;
                    background-color: #f5f5f5;
                }
                 */
                main.container {
                    flex: 1;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    padding: 20px;
                }
                
                section.donation-card {
                    width: 30%;
                    max-width: 800px;
                    /* margin: 20px auto; */
                }
                
                .card {
                    background: white;
                    border-radius: 10px;
                    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                    padding: 20px;
                    margin-bottom: 20px;
                }
                
                .card-image {
                    text-align: center;
                    margin-bottom: 20px;
                }
                
                .project-image {
                    max-width: 100%;
                    height: auto;
                    border-radius: 8px;
                }
                
                h2 {
                    color: #333;
                    text-align: center;
                    margin-bottom: 20px;
                }
                
                .project-info p {
                    color: #555;
                    line-height: 1.6;
                    text-align: justify;
                }
                
                .progress-bar-container {
                    margin: 25px 0;
                }
                
                .progress-bar {
                    height: 30px;
                    background-color:  #8a6436;
                    border-radius: 15px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    position: relative;
                }
                
                .progress-percentage {
                    color: white;
                    font-weight: bold;
                }
                
                .progress-text {
                    text-align: center;
                    margin-top: 8px;
                    color: #666;
                }
                
                .donation-form-container {
                    margin-top: 30px;
                }
                
                .donation-form-container h3 {
                    text-align: center;
                    color: #333;
                    margin-bottom: 20px;
                }
                
                .form-group {
                    margin-bottom: 15px;
                }
                hr{
                        width: 161px;
    height: 1px;
    /* font-size: 40px; */
    padding: 2px;
    background: rgb(212 175 81);
    border: 0;
    font-size: 30px;
    border-radius: 32px;
                }
                .hh1{
                    text-align: center;
    /* padding: 0px 0px; */
    color: #2a5a3c;
    border-radius: 12px;
    margin-top: 12px;
    font-weight: 700;
                }
                .form-group label {
                    display: block;
                    margin-bottom: 5px;
                    color: #555;
                }
                
                .form-group input[type="number"],
                .form-group input[type="text"] {
                    width: 100%;
                    padding: 10px;
                    border: 1px solid #ddd;
                    border-radius: 5px;
                    box-sizing: border-box;
                }
                
                .donate-btn {
                    width: 100%;
                    padding: 12px;
                    background-color:  #8a6436;
                    color: white;
                    border: none;
                    border-radius: 5px;
                    cursor: pointer;
                    font-size: 16px;
                    transition: background-color 0.3s;
                }
                
                .donate-btn:hover {
                    background-color: #cb8e41;
                }
                

                
                @media (max-width: 768px) {
                    section.donation-card {
                        width: 95%;
                    }
                }
            </style>
                <link href="https://fonts.googleapis.com/css?family=El+Messiri&display=swap" rel="stylesheet"></link>



    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">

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
                        <li>مرحبًا بك، <?php echo htmlspecialchars($_SESSION['username']); ?></li>
                        <li><a class="login" href="logout.php">تسجيل الخروج</a></li>
                    <?php else: ?>
                        <li><a class="login" href="login.php">تسجيل الدخول</a></li>
                        <!-- <li><a class="login" href="register.php">إنشاء حساب</a></li> -->
                    <?php endif; ?>
                    </ul>
                </nav>
                <a href="cartd.php" class="carts">
                    <img src="images/shopping-cart.png" alt="شعار المنصة">
                     <span id="cartCounter"><?= count($_SESSION['cart'] ?? []) ?></span>
                </a>
                <!-- <a  href="">تسجيل الدخول</a>  -->

            </div>
        </div>
    </header>
    <button id="sbtn"><i class="bi bi-arrow-up"></i></button>
    <button id="sbtn1"><a href="tel:533139191"><i class="bi bi-telephone-fill"></i></a></button>
    <button id="watsAap"><a href="https://wa.me/966533139191"><i class="bi bi-whatsapp"></i></a></button>

            <main class="container">


                <section class="donation-card">
                    <div class="card">
                        <div class="card-image">
                            <img src="images/اهداء.png" alt="صورة المشروع" class="project-image">
                        </div>
                        <h2>اهداء التبرع</h2>
                        <h2> لمشروع <?php echo htmlspecialchars($project['title']); ?></h2>
                        <div class="project-info">
                            <p>خدمة لتقديم التبرعات كهدية للأهل والاصدقاء</p>
                        </div>
<!--                         
                        <div class="progress-bar-container">
                            <div class="progress-bar" style="width: <?php echo round($progress); ?>%;">
                                <span class="progress-percentage"><?php echo round($progress); ?>%</span>
                            </div>
                            <p class="progress-text">تم جمع <?php echo htmlspecialchars(number_format($project['raised_amount'], 2)); ?> ر.ي من <?php echo htmlspecialchars(number_format($project['goal_amount'], 2)); ?> ر.ي</p>
                        </div> -->
                        
                        <div class="donation-form-container">
                            <!-- <h3>تبرع لهذا المشروع</h3> -->
                            <form id="donationForm" action="add_to_cart.php" method="post">
                                <input type="hidden" name="project_id" value="<?php echo htmlspecialchars($project['project_id']); ?>">
                                                <div class="input-group">
                    <!-- <label for="category_id">الفئة:</label>
                    <select class="form-select" id="category_id" name="category_id" required>
                        <option value="">اختر فئة</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo htmlspecialchars($category['category_id']); ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div> -->
                                <div class="form-group">
                                    <label for="donationAmount">المبلغ (ر.ي):</label>
                                    <input type="number" id="donationAmount" name="amount" min="1" value="100" required>
                                </div>
                                <div class="form-group">
                                    <label for="donorName">اسم المهدي:</label>
                                    <input type="text" id="donorName" name="donor_name">
                                </div>
                                 <div class="form-group">
                                    <label for="donorName">اسم المهدي اليه:</label>
                                    <input type="text" id="donorName" name="donor_name">
                                </div>
                                <div class="form-group">
                                    <label for="donorName">رقمك:</label>
                                    <input type="number" id="donorName" name="donor_name">
                                </div>

                                <button type="submit" class="donate-btn">اهداء الان</button>
                            </form>
                        </div>
                    </div>
                </section>
                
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
                    <li><a href="">الخدمات</a>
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
    
    <script src="javastyle.js"></script>

        </body>
        </html>
        <?php
    } else {
        echo "<div class='container'><p class='error-message'>المشروع غير موجود.</p></div>";
    }
} else {
    echo "<div class='container'><p class='error-message'>معرف مشروع غير صالح.</p></div>";
}
?>