<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>وايت ماء كبير 18 طن | توصيل جنوب وغرب الرياض</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('logo.svg') }}">

</head>

<body>

    <a href="https://wa.me/966552052848" class="wa-float" target="_blank"><i class="fab fa-whatsapp"></i></a>

    <!-- الناف بار -->
    <header>
        <div class="container header-inner">
            <div class="logo">
                <i class="fas fa-hand-holding-water"></i>
                <div>مؤسسة القاضي للمياه</div>
            </div>
            <nav class="nav-links">
                <a href="/">الرئيسية</a>
                <a href="/#about">من نحن</a>
                <a href="{{ route('large-truck') }}" class="active">وايت كبير</a>
                <a href="{{ route('small-truck') }}">وايت صغير</a>
                <a href="{{ route('blog.index') }}">المدونات</a>
                <a href="#contact" class="nav-btn">طلب وايت</a>

            </nav>
            <div class="hamburger" id="hamburger"><i class="fas fa-bars"></i></div>
        </div>
    </header>

    <div class="mobile-menu" id="mobile-menu">
        <div class="menu-box">
            <span class="close-btn" id="close-menu">&times;</span>
            <div class="mobile-logo">مؤسسة القاضي للمياه</div>
            <a href="/">الرئيسية</a>
            <a href="{{ route('large-truck') }}">وايت كبير (مشاريع)</a>
            <a href="{{ route('small-truck') }}">وايت صغير (منازل)</a>
            <a href="{{ route('blog.index') }}">المدونات</a>

        </div>
    </div>

    <!-- هيدر الصفحة -->
    <section class="hero" style="background-image: url('images/IMG-20251204-WA0005.jpg'); height: 50vh;">
        <div class="hero-overlay"></div>
        <div class="hero-content" data-aos="zoom-in">
            <h1>وايت ماء كبير (18 - 20 طن)</h1>
            <p>للمشاريع والمسابح والكميات الكبيرة</p>
        </div>
    </section>

    <!-- المحتوى المقسم لكروت -->
    <section class="section bg-gradient">
        <div class="container details-container">

            <!-- العمود اليمين: الكروت -->
            <div class="details-content-wrapper">

                <!-- كارت 1: نبذة ومواصفات -->
                <div class="content-card" data-aos="fade-up">
                    <h2><i class="fas fa-info-circle"></i> تفاصيل الخدمة</h2>
                    <div class="line" style="margin: 10px 0 20px;"></div>
                    <p>
                        نقدم في مؤسسة القاضي خدمة توريد المياه بكميات ضخمة عبر شاحنات كبيرة (سكس) حديثة ومجهزة، لتلبية
                        احتياجات المشاريع الكبرى والقصور. هذه الشاحنات توفر عليك الوقت والجهد بدلاً من طلب صهاريج صغيرة
                        متعددة.
                    </p>
                    <table class="specs-table">
                        <tr>
                            <td>سعة الصهريج</td>
                            <td>18,000 - 20,000 لتر (وايت سكس)</td>
                        </tr>
                        <tr>
                            <td>نوع الخدمة</td>
                            <td>نقل مياه للمشاريع والمسابح</td>
                        </tr>
                        <tr>
                            <td>نطاق التغطية</td>
                            <td>جنوب الرياض + غرب الرياض</td>
                        </tr>
                    </table>
                </div>

                <!-- كارت 2: الأحياء -->
                <div class="content-card" data-aos="fade-up">
                    <h3><i class="fas fa-map-marked-alt"></i> تغطية الأحياء (جنوب وغرب الرياض)</h3>
                    <p style="color:#666; font-size:0.95rem; margin-bottom:15px;">نتواجد بشكل مكثف في المناطق التالية
                        لضمان سرعة الوصول:</p>

                    <strong style="display:block; margin-bottom:10px; color:var(--dark);">جنوب الرياض:</strong>
                    <div class="tags-wrapper" style="margin-bottom:20px;">
                        <span class="district-tag">حي العزيزية</span>
                        <span class="district-tag">حي الدار البيضاء</span>
                        <span class="district-tag">حي الحاير</span>
                        <span class="district-tag">حي المصانع</span>
                        <span class="district-tag">حي المنصورة</span>
                        <span class="district-tag">حي بدر</span>
                        <span class="district-tag">حي الشفا</span>
                        <span class="district-tag">صناعية الجنوب</span>
                    </div>

                    <strong style="display:block; margin-bottom:10px; color:var(--dark);">غرب الرياض:</strong>
                    <div class="tags-wrapper">
                        <span class="district-tag">حي طويق</span>
                        <span class="district-tag">حي لبن</span>
                        <span class="district-tag">حي المهدية</span>
                        <span class="district-tag">حي السويدي</span>
                        <span class="district-tag">حي شبرا</span>
                        <span class="district-tag">حي العريجاء</span>
                        <span class="district-tag">حي نمار</span>
                        <span class="district-tag">حي ديراب</span>
                    </div>
                </div>

                <!-- كارت 3: استخدامات ومميزات -->
                <div class="content-card" data-aos="fade-up">
                    <h3><i class="fas fa-check-double"></i> لماذا تطلب الوايت الكبير؟</h3>
                    <ul class="check-list" style="margin-top: 15px;">
                        <li><i class="fas fa-check-circle"></i> <strong>تعبئة المسابح:</strong> مياه نقية ومعالجة
                            للمسابح في الاستراحات والنوادي.</li>
                        <li><i class="fas fa-check-circle"></i> <strong>رش التربة:</strong> للمباني تحت الإنشاء
                            والمشاريع الحكومية والخاصة.</li>
                        <li><i class="fas fa-check-circle"></i> <strong>اختبارات العزل:</strong> توفير كميات ضخمة
                            لاختبار عزل الأسطح والخزانات.</li>
                        <li><i class="fas fa-check-circle"></i> <strong>أسعار خاصة:</strong> عروض مميزة للكميات وعقود
                            المشاريع.</li>
                    </ul>
                </div>

            </div>

            <!-- العمود اليسار: الصور -->
            <div class="details-gallery" data-aos="fade-left">
                <img src="images/IMG-20251204-WA0005.jpg" alt="وايت ماء كبير" style="height: 300px;">
                <img src="images/IMG-20251204-WA0008.jpg" alt="تعبئة مياه الرياض">
                <img src="images/IMG-20251204-WA0003.jpg" alt="صهريج مياه 18 طن">
            </div>

        </div>
    </section>

    <!-- سكشن تواصل -->
    <section id="contact" class="contact-section">
        <div class="container">
            <div class="section-title white-title" data-aos="zoom-in">
                <h2>أرقام وايتات (مشاريع وكميات)</h2>
                <div class="line white-line"></div>
                <p>للطلب والاستفسار عن الأسعار</p>
            </div>

            <div class="contact-cards-container">
                <div class="contact-box" data-aos="fade-up">
                    <div class="c-icon"><i class="fas fa-user-tie"></i></div>
                    <h3>رقم وايت كبير (إدارة)</h3>
                    <div class="phone-display">0552052848</div>
                    <div class="btn-row">
                        <a href="tel:0552052848" class="c-btn call">اتصال</a>
                        <a href="https://wa.me/966552052848" class="c-btn whatsapp">واتساب</a>
                    </div>
                </div>

                <div class="contact-box" data-aos="fade-up" data-aos-delay="100">
                    <div class="c-icon"><i class="fas fa-truck-moving"></i></div>
                    <h3>رقم وايت صغير (طلبات)</h3>
                    <div class="phone-display">0538593937</div>
                    <div class="btn-row">
                        <a href="tel:0538593937" class="c-btn call">اتصال</a>
                        <a href="https://wa.me/966538593937" class="c-btn whatsapp">واتساب</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>جميع الحقوق محفوظة لمؤسسة القاضي للمياه © 2025</p>
            <p class="dev-credits">تصميم وبرمجة <a href="https://www.facebook.com/share/17UzqgSwiu/"
                    target="_blank">GMTWeb</a></p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>
