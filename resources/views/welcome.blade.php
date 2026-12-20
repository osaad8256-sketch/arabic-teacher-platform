<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة الأستاذ - تعليم اللغة العربية</title>

    <!-- Bootstrap 5 RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        * {
            font-family: 'Tajawal', sans-serif;
        }

        body {
            overflow-x: hidden;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
            background-size: cover;
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            color: white;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
        }

        /* Features Section */
        .features-section {
            padding: 80px 0;
            background: #f8f9fa;
        }

        .feature-card {
            text-align: center;
            padding: 40px 20px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: all 0.3s;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .feature-icon i {
            font-size: 2rem;
            color: white;
        }

        /* Stats Section */
        .stats-section {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 60px 0;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        /* About Section */
        .about-section {
            padding: 80px 0;
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 80px 0;
            color: white;
            text-align: center;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            padding: 15px 0;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: white !important;
        }

        .nav-link {
            color: rgba(255,255,255,0.9) !important;
        }

        .nav-link:hover {
            color: white !important;
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 60px 0 30px;
        }

        .footer a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
        }

        .footer a:hover {
            color: #ffd700;
        }

        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin-left: 10px;
            transition: all 0.3s;
        }

        .social-icons a:hover {
            background: #ffd700;
            color: #1e3c72;
            transform: translateY(-5px);
        }

        .copyright {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            margin-top: 40px;
            text-align: center;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.8s ease-out;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }
            .hero p {
                font-size: 1rem;
            }
            .stat-number {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-chalkboard-user"></i>
                منصة الأستاذ
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">عن المنصة</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">المميزات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">اتصل بنا</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-3">
                    @if (Route::has('login'))
                        @auth
                            @if(auth()->user()->role === 'admin')
                                <li class="nav-item">
                                    <a class="nav-link btn btn-outline-light px-3" href="{{ url('/admin/dashboard') }}">
                                        <i class="fas fa-tachometer-alt"></i> لوحة التحكم
                                    </a>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a class="nav-link btn btn-outline-light px-3" href="{{ url('/student/dashboard') }}">
                                        <i class="fas fa-home"></i> الرئيسية
                                    </a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item">
                                <a class="nav-link btn btn-outline-light px-3" href="{{ route('login') }}">
                                    <i class="fas fa-sign-in-alt"></i> تسجيل الدخول
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link btn btn-light px-3 text-primary" href="{{ route('register') }}">
                                    <i class="fas fa-user-plus"></i> إنشاء حساب
                                </a>
                            </li>
                        @endauth
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero" style="padding-top: 80px;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content" data-aos="fade-right">
                    <h1>تعلم اللغة العربية<br>بطريقة ممتعة وسهلة</h1>
                    <p>منصة متكاملة لتعليم اللغة العربية، نقدم لك دروساً شيقة، امتحانات تفاعلية، ومسابقات مثيرة. انضم إلينا الآن وابدأ رحلتك في تعلم اللغة العربية.</p>
                    <div class="mt-4">
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4 me-3">
                                <i class="fas fa-user-plus me-2"></i>ابدأ الآن
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">
                                <i class="fas fa-sign-in-alt me-2"></i>تسجيل الدخول
                            </a>
                        @else
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ url('/admin/dashboard') }}" class="btn btn-light btn-lg px-4">
                                    <i class="fas fa-tachometer-alt me-2"></i>لوحة التحكم
                                </a>
                            @else
                                <a href="{{ url('/student/dashboard') }}" class="btn btn-light btn-lg px-4">
                                    <i class="fas fa-home me-2"></i>الصفحة الرئيسية
                                </a>
                            @endif
                        @endguest
                    </div>
                </div>
                <div class="col-lg-6 text-center" data-aos="fade-left">
                    <i class="fas fa-chalkboard-user fa-8x text-white" style="opacity: 0.9;"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="stat-number">500+</div>
                    <p>طالب مسجل</p>
                </div>
                <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-number">50+</div>
                    <p>امتحان تفاعلي</p>
                </div>
                <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-number">20+</div>
                    <p>مسابقة</p>
                </div>
                <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-number">95%</div>
                    <p>رضا الطلاب</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <i class="fas fa-chalkboard fa-6x text-primary" style="opacity: 0.5;"></i>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <h2 class="mb-4">عن منصة الأستاذ</h2>
                    <p class="lead">نحن هنا لنساعدك على تعلم اللغة العربية بأفضل طريقة ممكنة</p>
                    <p>منصة الأستاذ هي منصة تعليمية متخصصة في تعليم اللغة العربية، نقدم محتوى تعليمي متميز يشمل جميع فروع اللغة العربية من نحو وصرف وبلاغة وأدب.</p>
                    <p>نهدف إلى تسهيل تعلم اللغة العربية باستخدام أحدث الأساليب التعليمية والتقنيات التفاعلية، مع توفير بيئة تعليمية محفزة وممتعة.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2>مميزات المنصة</h2>
                <p class="lead">نقدم لك تجربة تعليمية متكاملة</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <h5>دروس ممتعة</h5>
                        <p>دروس تعليمية متنوعة تشمل جميع مستويات اللغة العربية</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h5>امتحانات تفاعلية</h5>
                        <p>امتحانات متنوعة لتقييم مستواك وتحديد نقاط القوة والضعف</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h5>مسابقات وجوائز</h5>
                        <p>مسابقات شيقة وجوائز قيمة لتحفيز الطلاب على التميز</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h5>تتبع التقدم</h5>
                        <p>نظام متكامل لتتبع تقدمك وتحسين أدائك باستمرار</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h5>تعلم في أي وقت</h5>
                        <p>وصول غير محدود للمحتوى التعليمي في أي وقت ومن أي مكان</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="500">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h5>دعم مستمر</h5>
                        <p>فريق دعم متخصص للإجابة على استفساراتك ومساعدتك</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container" data-aos="zoom-in">
            <h2 class="mb-4">انضم إلينا الآن!</h2>
            <p class="lead mb-4">ابدأ رحلتك في تعلم اللغة العربية اليوم</p>
            @guest
                <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5">
                    <i class="fas fa-user-plus me-2"></i>سجل الآن مجاناً
                </a>
            @else
                <a href="{{ auth()->user()->role === 'admin' ? url('/admin/dashboard') : url('/student/dashboard') }}" class="btn btn-light btn-lg px-5">
                    <i class="fas fa-arrow-left me-2"></i>اذهب إلى لوحة التحكم
                </a>
            @endguest
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="about-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2>اتصل بنا</h2>
                <p class="lead">نسعد بتواصلك معنا</p>
            </div>
            <div class="row">
                <div class="col-lg-6" data-aos="fade-right">
                    <form>
                        <div class="mb-3">
                            <input type="text" class="form-control form-control-lg" placeholder="الاسم الكامل">
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control form-control-lg" placeholder="البريد الإلكتروني">
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control form-control-lg" rows="5" placeholder="رسالتك"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100">إرسال الرسالة</button>
                    </form>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="mb-4">
                        <h5><i class="fas fa-map-marker-alt text-primary me-2"></i> العنوان</h5>
                        <p>مصر، القاهرة</p>
                    </div>
                    <div class="mb-4">
                        <h5><i class="fas fa-envelope text-primary me-2"></i> البريد الإلكتروني</h5>
                        <p>info@arabic-teacher.com</p>
                    </div>
                    <div class="mb-4">
                        <h5><i class="fas fa-phone text-primary me-2"></i> الهاتف</h5>
                        <p>+20 123 456 7890</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-chalkboard-user"></i> منصة الأستاذ</h5>
                    <p class="mt-3">منصة متكاملة لتعليم اللغة العربية، نقدم محتوى تعليمي متميز وامتحانات تفاعلية ومسابقات شيقة.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <div class="col-md-2 mb-4">
                    <h5>روابط سريعة</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#home"><i class="fas fa-angle-left me-2"></i>الرئيسية</a></li>
                        <li class="mb-2"><a href="#about"><i class="fas fa-angle-left me-2"></i>عن المنصة</a></li>
                        <li class="mb-2"><a href="#features"><i class="fas fa-angle-left me-2"></i>المميزات</a></li>
                        <li class="mb-2"><a href="#contact"><i class="fas fa-angle-left me-2"></i>اتصل بنا</a></li>
                    </ul>
                </div>

                <div class="col-md-3 mb-4">
                    <h5>معلومات التواصل</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-map-marker-alt ms-2"></i> مصر، القاهرة</li>
                        <li class="mb-2"><i class="fas fa-envelope ms-2"></i> info@arabic-teacher.com</li>
                        <li class="mb-2"><i class="fas fa-phone ms-2"></i> +20 123 456 7890</li>
                    </ul>
                </div>

                <div class="col-md-3 mb-4">
                    <h5>نشرة بريدية</h5>
                    <p>اشترك ليصلك كل جديد</p>
                    <form>
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="بريدك الإلكتروني">
                            <button class="btn btn-warning" type="submit">اشترك</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="copyright">
                <p class="mb-0">© {{ date('Y') }} منصة الأستاذ. جميع الحقوق محفوظة</p>
                <small>تصميم وتطوير منصة الأستاذ لتعليم اللغة العربية</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar background change on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 100) {
                navbar.style.background = 'linear-gradient(135deg, #1e3c72 0%, #2a5298 100%)';
            } else {
                navbar.style.background = 'linear-gradient(135deg, #1e3c72 0%, #2a5298 100%)';
            }
        });
    </script>
</body>
</html>
