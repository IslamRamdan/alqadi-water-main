<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مؤسسة القاضي | وايت ماء الرياض توصيل سريع 24 ساعة</title>
    <meta name="description"
        content="أفضل خدمة وايت ماء في الرياض. توصيل مياه صالحة للشرب ومياه للمشاريع والمسابح. وايت كبير 18 طن ووايت صغير للمنازل. تغطية لجميع الأحياء. اتصل الآن 0552052848">

    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('logo.svg') }}">

</head>

<body>

    <a href="https://wa.me/966552052848" class="wa-float" target="_blank"><i class="fab fa-whatsapp"></i></a>
    <header>
        <div class="container header-inner">
            <div class="logo">
                <i class="fas fa-hand-holding-water"></i>
                <div>مؤسسة القاضي للمياه</div>
            </div>
            <nav class="nav-links">
                <a href="/">الرئيسية</a>
                <a href="#about">من نحن</a>
                <a href="{{ route('large-truck') }}">وايت كبير</a>
                <a href="{{ route('small-truck') }}">وايت صغير</a>
                <a href="{{ route('blog.index') }}" class="active">المدونات</a>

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
            <a href="#about">من نحن</a>
            <a href="{{ route('large-truck') }}">وايت كبير (مشاريع)</a>
            <a href="{{ route('small-truck') }}">وايت صغير (منازل)</a>
            <a href="{{ route('blog.index') }}">المدونات</a>

        </div>
    </div>
    <section class="hero"
        style="background: url('{{ asset('images/IMG-20251204-WA0001.jpg') }}') no-repeat center center/cover; width: 100%">
        <div class="hero-overlay"></div>
        <div class="hero-content" data-aos="fade-up">
            <h1>وايت مياه بالرياض.. نصلك أينما كنت </h1>
            <p>هل تبحث عن وايت ماء قريب منك؟ نحن نوفر لك أسرع خدمة توصيل مياه نقية للمنازل والمشاريع في جميع أحياء
                الرياض بأسعار لا تقبل المنافسة وخدمة عملاء على مدار الساعة.</p>
            <div class="hero-btns">
                <a href="#contact" class="main-btn">اطلب صهريج الآن <i class="fas fa-phone-alt"></i></a>
            </div>
        </div>
    </section>
    <section class="section bg-light">
        <div class="container">
            <div class="section-title" data-aos="zoom-in">
                <h2>مدوناتنا</h2>
                <div class="line"></div>
            </div>

            <div class="services-wrapper">
                @foreach ($blogs as $blog)
                    <div class="service-card" data-aos="fade-up">
                        <div class="card-img">
                            <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}">
                        </div>
                        <div class="card-body">
                            <h3>{{ $blog->title }}</h3>
                            <p> {{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 100) }}</p>
                            <a href="{{ route('blog.show', $blog->id) }}" class="read-more-btn">اقرأ المزيد</a>
                        </div>
                    </div>
                @endforeach
                {{-- <div class="service-card" data-aos="fade-up">
                    <div class="card-img">
                        <img src="{{ asset('images/IMG-20251204-WA0005.jpg') }}" alt="وايت ماء كبير 18 طن">
                        <span class="card-badge">جنوب الرياض</span>
                    </div>
                    <div class="card-body">
                        <h3>وايت كبير (18 - 20 طن)</h3>
                        <p>الخيار الأقوى للمشاريع الإنشائية، رش التربة، تعبئة المسابح الكبيرة، والقصور. يوفر عليك الوقت
                            والجهد بكميات وفيرة في نقلة واحدة.</p>
                        <a href="large-truck.html" class="read-more-btn">تفاصيل وطلب الخدمة</a>
                    </div>
                </div> --}}
            </div>
        </div>
    </section>

    <section id="contact" class="contact-section">
        <div class="container">
            <div class="section-title white-title" data-aos="zoom-in">
                <h2 style="color:white;">أرقام وايتات مياه الرياض</h2>
                <div class="line" style="background:var(--secondary);"></div>
                <p>متاحين للرد على اتصالاتكم ورسائلكم</p>
            </div>

            <div class="contact-cards-container">
                <div class="contact-box" data-aos="fade-right">
                    <div class="c-icon"><i class="fas fa-user-tie"></i></div>
                    <h3>الإدارة / وايت كبير</h3>
                    <div class="phone-display">0552052848</div>
                    <div class="btn-row">
                        <a href="tel:0552052848" class="c-btn call">اتصال</a>
                        <a href="https://wa.me/966552052848" class="c-btn whatsapp">واتساب</a>
                    </div>
                </div>

                <div class="contact-box" data-aos="fade-left">
                    <div class="c-icon"><i class="fas fa-truck-moving"></i></div>
                    <h3>الطلبات / وايت صغير</h3>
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
            <p>جميع الحقوق محفوظة لمؤسسة القاضي للمياه © </p>
            <p class="dev-credits">تصميم وبرمجة <a href="https://www.facebook.com/share/17UzqgSwiu/"
                    target="_blank">GMTWeb</a></p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>
