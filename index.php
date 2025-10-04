<?php
session_start();
include 'db_connect.php';

// تحديد عدد المشاريع في كل صفحة
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $project_id = $_GET['id'];

    $stmt = $pdo->prepare("SELECT * FROM Projects WHERE project_id = ?");
    $stmt->execute([$project_id]);
    $project = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($project) {
        $progress = ($project['raised_amount'] / $project['goal_amount']) * 100;
    }
}
$projectsPerPage = 6;

// الحصول على رقم الصفحة الحالي من رابط URL
$currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;

// حساب نقطة البداية للاستعلام
$startIndex = ($currentPage - 1) * $projectsPerPage;

// استعلام لجلب عدد المشاريع الكلي
$totalProjectsQuery = $pdo->query("SELECT COUNT(*) FROM Projects");
$totalProjects = $totalProjectsQuery->fetchColumn();

// حساب العدد الكلي للصفحات
$totalPages = ceil($totalProjects / $projectsPerPage);

// استعلام لجلب المشاريع للصفحة الحالية مع تحديد وترتيب
$stmt = $pdo->prepare("SELECT * FROM Projects ORDER BY created_at DESC LIMIT ?, ?");
$stmt->bindValue(1, $startIndex, PDO::PARAM_INT);
$stmt->bindValue(2, $projectsPerPage, PDO::PARAM_INT);
$stmt->execute();
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>



<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css?family=El+Messiri&display=swap" rel="stylesheet"></link>



    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">


    <title>فرص التبرع</title>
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
                        <li><a href="#fr">فرص التبرع</a></li>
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
    <span class="cartCounterr" id="cartCounter"><?= count($_SESSION['cart'] ?? []) ?></span>
                </a>
                <!-- <a  href="">تسجيل الدخول</a>  -->

            </div>
        </div>
    </header>
    <button id="sbtn"><i class="bi bi-arrow-up"></i></button>
    <button id="sbtn1"><a href="tel:533139191"><i class="bi bi-telephone-fill"></i></a></button>
    <button id="watsAap"><a href="https://wa.me/966533139191"><i class="bi bi-whatsapp"></i></a></button>

    <section class="hero-section">
        <div class="slideshow-container">
            <div class="slide active" style="background-image: url('images/la-mosquee-zitouna-a-tunis-1200x698-jpg.webp')"></div>
            <div class="slide" style="background-image: url('images/مسجد-الشافعي.jpg')"></div>
            <div class="slide" style="background-image: url('images/مسجد-العنبريه-بالمدينة-المنورة.jpg')"></div>
            <div class="slide" style="background-image: url('images/فناء-مسجد-علي-باشا-القبة.jpg')"></div>


            <div class="slide" style="background-image: url('images/6.jpg')"></div>

        </div>
        <div class="overlay">
            <div class="hero-content">
                <h2 class="hero-slogan">جمعية العناية بالمساجد</h2>
                <p class="hero-description">  تتجلى به أسمى معاني التكافل الاجتماعي من خلال العطاء والبذل في الخير، وإيجاد وسيلة آمنة وشفافة لإيصال التبرعات لمستحقيها
                .منصة وطنية تعنى برعاية المساجد وتطوير خدماتها، نسعى لتعزيز دور المسجد في المجتمع</p>
                <a href="#fr" class="donate-button">تبرع الآن</a>
            </div>
        </div>
    </section>

    <div class="conta">
        <section class="secti">
            <h1 class="section-title">عن المنصة</h1>
            <hr>
            <p class="section-description">
                .منصة خيرية تعنى برعاية المساجد وتطوير خدماتها، نسعى لتعزيز دور المسجد في المجتمع</p>
                           
        </section>
        <section class="stats-grid">
            <div class="stats-card">
                <div class="stats-icon">
                    <img src="images/icon-transactions.7bfcd0d1.svg" alt="">
                </div>
                <p class="stats-value">64</p>
                <p class="stats-label">عدد العمليات التبرعية</p>
            </div>
            <div class="stats-card">
                <div class="stats-icon">
                    <img src="images/icon-completed-opportunities.3c8c5f39.svg" alt="">
                </div>
                <p class="stats-value">10</p>
                <p class="stats-label">الفرص المكتملة</p>
            </div>
            <div class="stats-card">
                <div class="stats-icon">
                    <img src="images/icon-current-opportunities.5f872f1d.svg    " alt="">
                </div>
                <p class="stats-value">22</p>
                <p class="stats-label">عدد الفرص التبرعية المتاحة</p>
            </div>
        </section>
    </div>
    <main class="container">
<h1 id="fr"> فرص التبرع </h1>
<hr>

        <section class="donation-card">
<?php foreach ($projects as $project): ?>                
        
            <div class="card" id="project-card-<?php echo htmlspecialchars($project['project_id']); ?>">
                <div class="card-image">

                <img src="images/<?php echo htmlspecialchars($project['work_image'] ?? 'path/to/default-image.jpg'); ?>" >

                </div>
                <!-- <h2 class="title">بناء المساجد </h2> -->
                <h2><?php echo htmlspecialchars($project['title']); ?></h2>
                    <button id="glf"><a href="ahda.php?id=<?php echo htmlspecialchars($project['project_id']); ?>"><i class="bi bi-gift" style="color: #006400;"></i>اهداء</a></button>


                <div class="project-info">
                    <!-- <div class="project-name">جامع الدعوة بقيًا</div> -->
                    <!-- <p>مشروع يعنى بناءالمساجد لتمكين جماعة المسلمين من تأدية الصلوات </p> -->
                <p><?php echo substr(htmlspecialchars($project['description']), 0, 100); ?>...</p>

                </div>
       <div class="progress-container">
    <div class="amounts">
        <div class="amount-box">
            <div>المتبقي</div>
                          <div id="remaining-<?php echo $project['project_id']; ?>">
                    <?php echo number_format($project['goal_amount'] - $project['raised_amount'], 0); ?> ر.س
                </div>
        </div>
        <div class="amount-box">
            <div>اكتمل</div>
        <div id="completed-<?php echo $project['project_id']; ?>">
                    <?php echo number_format($project['raised_amount'], 0); ?> ر.س
                </div>
        </div>
    </div>
    <?php
    // نَحسب النسبة لكل مشروع على حدة
    $raised = $project['raised_amount'];
    $goal = $project['goal_amount'];
    $progress = ($goal > 0) ? ($raised / $goal) * 100 : 0; // تجنب القسمة على صفر
    ?>

    <div class="percentage" id="percentage-<?php echo htmlspecialchars($project['project_id']); ?>">
    <?php echo isset($progress) ? round($progress) : 0; ?>%
</div>
<div class="progress-bar">
    <div class="progress-fill" 
         id="progress-<?php echo htmlspecialchars($project['project_id']); ?>" 
         style="width: <?php echo isset($progress) ? round($progress) : 0; ?>%;">
        
    </div>
</div>
</div>

                <form id="donationForm-<?php echo $project['project_id']; ?>" action="add_to_cart.php" method="post">

                <div class="donation-buttons">
                    <!-- <button class="donation-btn" data-amount="500">500 ريال</button>
                    <button class="donation-btn" data-amount="100">100 ريال</button>
                    <button class="donation-btn" data-amount="50">50 ريال</button> -->
  <button type="button" class="donation-btn" data-amount="500" onclick="setDonationAmount(<?php echo htmlspecialchars($project['project_id']); ?>, 500)">500 ريال</button>
            <button type="button" class="donation-btn" data-amount="100" onclick="setDonationAmount(<?php echo htmlspecialchars($project['project_id']); ?>, 100)">100 ريال</button>
            <button type="button" class="donation-btn" data-amount="50" onclick="setDonationAmount(<?php echo htmlspecialchars($project['project_id']); ?>, 50)">50 ريال</button>
            <button hidden class="donation-btn" id="customBtn">مبلغ آخر</button>
                </div>
                                 
                                <input type="hidden" name="project_id" value="<?php echo htmlspecialchars($project['project_id']); ?>">
                                
                                    <!-- <input type="number" class="custom-amount" placeholder="أدخل المبلغ المطلوب" id="customAmount" name="amount" min="1" value="20"  required> -->
                                 <input type="number" class="custom-amount" placeholder="أدخل المبلغ المطلوب" id="customAmount-<?php echo $project['project_id']; ?>" name="amount"  value="" required>
                <!-- أزرار الإجراء -->
                <div class="action-buttons">

                    <button class="donation-btn cart-btn">
                        <img src="images/grocery-store.png" alt="Icon" class="button-icon"></button>
                    
                        <!-- <a class="donate-btn" href="project_details.php?id=<?php echo htmlspecialchars($project['project_id']); ?>">تبرع الآن</a> -->
                        <button  class="donate-btn" id="submitDonation">تبرع الان</button>
                </div>
                    </form>

                <div class="date">
                    <!-- <a href="">تفاصيل</a> -->
                <a href="project_details.php?id=<?php echo htmlspecialchars($project['project_id']); ?>">تفاصيل</a>

                </div>

            </div>
                <?php endforeach; ?>

        </section>
                    <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php if ($currentPage > 1): ?>
                            <a href="?page=<?php echo ($currentPage - 1); ?>">السابق</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="?page=<?php echo $i; ?>" class="<?php echo ($i === $currentPage) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                        <?php endfor; ?>

                        <?php if ($currentPage < $totalPages): ?>
                            <a href="?page=<?php echo ($currentPage + 1); ?>">التالي</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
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
                    <li><a href="#fr">عن المنصة</a></li>
                    <li><a href="secticon.php">المشاريع</a></li>
                    <!-- <li><a href="/blog">المدونة</a></li> -->
                    <li><a href="">اتصل بنا</a></li>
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
$(document).ready(function() {
    $('.donation-form').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const projectId = form.find('input[name="project_id"]').val();
        
        $.ajax({
            url: 'add_to_cart.php',
            method: 'POST',
            data: form.serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    // تحديث الواجهة
                    $(`#remaining-${projectId}`).text(response.remaining + ' ر.س');
                    $(`#completed-${projectId}`).text(response.completed + ' ر.س');
                    $(`#percentage-${projectId}`).text(response.progress + '%');
                    // $(`#progress-${projectId}`)
                    $(`#progress-${projectId}`).css('width', response.progress + '%');
                    
                    // عرض رسالة نجاح
                    alert('تم التبرع بنجاح! سيتم تحويلك إلى سلة التبرعات');
                    window.location.href = 'cartd.php';
                } else {
                    alert('خطأ: ' + response.message);
                }
            },
            error: function() {
                alert('حدث خطأ أثناء الاتصال بالخادم');
            }
        });
    });
});
</script>
    <script>
// function setDonationAmount(projectId, amount) {
//     // تحديد حقل الإدخال باستخدام ID المشروع
//     const amountInput = document.getElementById('customAmount-' + projectId);
    
//     // تعيين القيمة في حقل الإدخال
//     if(amountInput) {
//         amountInput.value = amount;
//     }

// }

function setDonationAmount(projectId, amount) {
    // تحديث حقل الإدخال
    document.getElementById('customAmount-' + projectId).value = amount;
    
    // عند إرسال النموذج (مثال باستخدام jQuery):
    $('#donationForm-' + projectId).on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: 'add_to_cart.php',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                // تحديث القيم بعد التبرع الناجح
                updateProjectAmounts(projectId, amount);
            }
        });
    });
}

function updateProjectAmounts(projectId, donationAmount) {
    // العناصر التي سيتم تحديثها
    const remainingElement = document.getElementById('remaining-' + projectId);
    const completedElement = document.getElementById('completed-' + projectId);
    const progressElement = document.getElementById('progress-' + projectId);
    
    // تحويل النصوص إلى أرقام (إزالة الفواصل والرموز)
    const currentRemaining = parseInt(remainingElement.textContent.replace(/[^\d]/g, ''));
    const currentCompleted = parseInt(completedElement.textContent.replace(/[^\d]/g, ''));
    
    // حساب القيم الجديدة
    const newCompleted = currentCompleted + parseInt(donationAmount);
    const newRemaining = currentRemaining - parseInt(donationAmount);
    
    // تحديث العناصر
    remainingElement.textContent = newRemaining.toLocaleString() + ' ر.س';
    completedElement.textContent = newCompleted.toLocaleString() + ' ر.س';
    
    // تحديث شريط التقدم
    const goalAmount = newRemaining + newCompleted;
    const newProgress = (newCompleted / goalAmount) * 100;
    progressElement.style.width = Math.round(newProgress) + '%';
    progressElement.textContent = Math.round(newProgress) + '%';
    
    // تحديث نسبة الإكمال
    document.querySelector('#project-card-' + projectId + ' .percentage').textContent = 
        Math.round(newProgress) + '%';
}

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
        // تبديل الصور التلقائي
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');

        function nextSlide() {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }

        // بدء التشغيل كل 5 ثواني
        setInterval(nextSlide, 5000);
    </script>
    <script src="javastyle.js"></script>

</body>

</html>
























