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
                <a href="/" class="active">الرئيسية</a>
                <a href="#about">من نحن</a>
                <a href="{{ route('large-truck') }}">وايت كبير</a>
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
                <h2>كيف تطلب وايت ماء؟</h2>
                <div class="line"></div>
                <p>عملية الطلب سهلة وسريعة، نصلك في 3 خطوات</p>
            </div>
            <div class="steps-grid">
                <div class="step-card" data-aos="fade-up">
                    <div class="step-icon"><i class="fas fa-phone-volume"></i></div>
                    <h3>1. اتصل بنا</h3>
                    <p>اختر الرقم المناسب لاحتياجك (وايت كبير أو صغير) واتصل بنا أو راسلنا واتساب.</p>
                </div>
                <div class="step-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="step-icon"><i class="fas fa-map-marked-alt"></i></div>
                    <h3>2. حدد موقعك</h3>
                    <p>أرسل موقعك عبر الواتساب، وسيقوم فريقنا بتوجيه أقرب شاحنة في الحي إليك فوراً.</p>
                </div>
                <div class="step-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="step-icon"><i class="fas fa-truck-moving"></i></div>
                    <h3>3. وصول المياه</h3>
                    <p>يصل السائق في وقت قياسي ويقوم بتعبئة الخزان بمياه نقية وصحية.</p>
                </div>
            </div>
        </div>
    </section>
    <section class="section" id="about">
        <div class="container">
            <div class="about-wrapper">
                <div class="about-text" data-aos="fade-left">
                    <div class="section-title left-align">
                        <h2>من هي مؤسسة القاضي؟</h2>
                        <div class="line"></div>
                    </div>
                    <p>
                        تعتبر <strong>مؤسسة القاضي للمياه</strong> الاسم الأول والموثوق في مجال نقل وتوزيع المياه داخل
                        مدينة الرياض. بفضل الله ثم بفضل ثقة عملائنا، نمتلك اليوم أسطولاً ضخماً من الشاحنات الحديثة
                        والمجهزة بأعلى معايير النظافة والتعقيم الدوري.
                    </p>
                    <p>
                        نحن لا نقدم مجرد خدمة توصيل، بل نقدم "راحة البال". مياهنا مفحوصة ونقية 100%، سواء كانت
                        <strong>مياه تحلية صالحة للشرب</strong> للمنازل والمطاعم، أو مياه عادية للمشاريع والإنشاءات.
                    </p>
                    <p>
                        نغطي بخدماتنا كافة أرجاء العاصمة (شمال، جنوب، شرق، غرب) ولدينا عقود خاصة للمجمعات السكنية
                        والتجارية. هدفنا هو أن نكون الخيار الأول لكل من يبحث عن "وايت ماء الرياض".
                    </p>
                    <ul class="check-list">
                        <li><i class="fas fa-check-circle"></i> سرعة استجابة فورية للطلبات الطارئة.</li>
                        <li><i class="fas fa-check-circle"></i> سائقون محترفون وأمناء.</li>
                        <li><i class="fas fa-check-circle"></i> أسعار خاصة لعقود التوريد الدائمة.</li>
                    </ul>
                </div>
                <div class="about-image" data-aos="fade-right">
                    <img src="{{ asset('images/IMG-20251204-WA0002.jpg') }}" alt="وايت ماء الرياض">
                </div>
            </div>
        </div>
    </section>
    <section class="section bg-light">
        <div class="container">
            <div class="section-title" data-aos="zoom-in">
                <h2>خدماتنا المتوفرة</h2>
                <div class="line"></div>
                <p>أسطول متنوع يلبي كافة الاحتياجات المنزلية والتجارية</p>
            </div>

            <div class="services-wrapper">
                <div class="service-card" data-aos="fade-up">
                    <div class="card-img">
                        <img src="{{ asset('images/IMG-20251204-WA0005.jpg') }}" alt="وايت ماء كبير 18 طن">
                        <span class="card-badge">جنوب الرياض</span>
                    </div>
                    <div class="card-body">
                        <h3>وايت كبير (18 - 20 طن)</h3>
                        <p>الخيار الأقوى للمشاريع الإنشائية، رش التربة، تعبئة المسابح الكبيرة، والقصور. يوفر عليك الوقت
                            والجهد بكميات وفيرة في نقلة واحدة.</p>
                        <a href="{{ route('large-truck') }}" class="read-more-btn">تفاصيل وطلب الخدمة</a>
                    </div>
                </div>

                <div class="service-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-img">
                        <img src="{{ asset('images/IMG-20251204-WA0006.jpg') }}" alt="وايت ماء صغير للمنازل">
                        <span class="card-badge badge-green"> كل الرياض</span>
                    </div>
                    <div class="card-body">
                        <h3>وايت صغير (6 طن)</h3>
                        <p>الحل المثالي للمنازل والفلل والاستراحات. حجمه المناسب يسمح له بدخول الأحياء الضيقة والوصول
                            لباب بيتك بسرعة. مياه تحلية نقية.</p>
                        <a href="{{ route('small-truck') }}" class="read-more-btn">تفاصيل وطلب الخدمة</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-title">
                <h2>معلومات تهمك</h2>
                <div class="line"></div>
            </div>

            <div class="tips-container">
                <div class="tip-box" data-aos="fade-up">
                    <h3><i class="fas fa-question-circle"></i> كيف أضمن نظافة المياه؟</h3>
                    <p style="color:#666; font-size:0.95rem;">نحن في مؤسسة القاضي نقوم بتعقيم صهاريجنا بشكل يومي ودوري،
                        ونستخدم مصادر مياه معتمدة لضمان حصولك على مياه نقية وصحية 100%.</p>
                </div>

                <div class="tip-box" data-aos="fade-up" data-aos-delay="100">
                    <h3><i class="fas fa-map-marker-alt"></i> هل تصلون لجميع الأحياء؟</h3>
                    <p style="color:#666; font-size:0.95rem;">نعم، سياراتنا موزعة استراتيجياً في شمال، جنوب، شرق، وغرب
                        الرياض لضمان الوصول إليك في وقت قياسي بمجرد الاتصال.</p>
                </div>

                <div class="tip-box" data-aos="fade-up" data-aos-delay="200">
                    <h3><i class="fas fa-clock"></i> ما هي أوقات العمل؟</h3>
                    <p style="color:#666; font-size:0.95rem;">نعمل على مدار الساعة طوال أيام الأسبوع لتلبية طلباتكم
                        الطارئة والمجدولة. فريقنا جاهز لخدمتكم في أي وقت.</p>
                </div>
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
