<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'عيادتي - النظام الطبي الإلكتروني')</title>
    <meta name="csrf_token" content="{{ csrf_token() }}">
    
    <!-- CDN بديل عن Vite -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!-- الأنماط المخصصة -->
    <style>
        :root {
            --primary: #2c7fb8;
            --secondary: #7fcdbb;
            --accent: #edf8b1;
            --dark: #253237;
            --light: #f8f9fa;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --gray: #6c757d;
            --border-radius: 8px;
            --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Tajawal', sans-serif;
        }

        body {
            background-color: #f5f7fa;
            color: var(--dark);
            line-height: 1.6;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* رأس الصفحة */
        .site-header {
            background-color: white;
            box-shadow: var(--box-shadow);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo .icon {
            color: var(--primary);
            font-size: 1.8rem;
        }

        .logo h1 {
            font-size: 1.5rem;
            color: var(--primary);
        }

        .main-nav {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .main-nav a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            transition: var(--transition);
        }

        .main-nav a:hover {
            color: var(--primary);
        }

        .btn {
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius);
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
        }

        .btn-logout {
            background: none;
            border: none;
            color: var(--danger);
            cursor: pointer;
            font-weight: 500;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--box-shadow);
        }

        /* المحتوى الرئيسي */
        .main-content {
            min-height: calc(100vh - 200px);
            padding: 2rem 0;
        }

        /* التنبيهات */
        .alert {
            padding: 1rem;
            border-radius: var(--border-radius);
            margin-bottom: 1rem;
        }

        .alert.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        /* التذييل */
        .site-footer {
            background-color: var(--dark);
            color: white;
            padding: 3rem 0 1.5rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-grid h3 {
            margin-bottom: 1.5rem;
            font-size: 1.2rem;
        }

        .footer-grid ul {
            list-style: none;
        }

        .footer-grid li {
            margin-bottom: 0.75rem;
        }

        .footer-grid a {
            color: #adb5bd;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-grid a:hover {
            color: white;
        }

        .social {
            display: flex;
            gap: 1rem;
        }

        .social a {
            color: white;
            font-size: 1.2rem;
        }

        .copyright {
            text-align: center;
            padding-top: 1.5rem;
            border-top: 1px solid #495057;
            color: #adb5bd;
        }

        /* التجاوب مع الشاشات المختلفة */
        @media (max-width: 768px) {
            .header-inner {
                flex-wrap: wrap;
            }

            .main-nav {
                display: none;
                width: 100%;
                flex-direction: column;
                margin-top: 1rem;
                gap: 0.5rem;
            }

            .main-nav.active {
                display: flex;
            }

            .main-nav a {
                padding: 0.75rem;
                border-bottom: 1px solid #e9ecef;
            }

            .menu-toggle {
                display: block;
                background: none;
                border: none;
                font-size: 1.5rem;
                cursor: pointer;
                color: var(--dark);
            }
        }
    </style>
</head>
<body>
    <!-- رأس الصفحة -->
    <header class="site-header">
        <div class="container">
            <div class="header-inner">
                <div class="logo">
                    <i class="fas fa-stethoscope icon"></i>
                    <h1>عيادتي</h1>
                </div>

                <button class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>

                <nav class="main-nav" id="mainNav">
                    <a href="{{ route('home') }}">الرئيسية</a>
                    <a href="{{ route('specialties.index') }}">التخصصات</a>
                    <a href="{{ route('doctors.index') }}">الأطباء</a>
                    <a href="{{ route('booking.index') }}">حجز موعد</a>
                    <a href="{{ route('messages.index') }}">الدردشة</a>
                    @auth
                        <a href="{{ route('dashboard') }}">{{ auth()->user()->name }}</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline-form">
                            @csrf
                            <button class="btn-logout" type="submit">تسجيل خروج</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn">تسجيل دخول</a>
                        <a href="{{ route('register') }}" class="btn btn-outline">إنشاء حساب</a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <!-- المحتوى الرئيسي -->
    <main class="main-content">
        <div class="container">
            @if(session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- التذييل -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <h3>عن العيادة</h3>
                    <p>نقدّم رعاية طبية متكاملة بأحدث التقنيات وأفضل الكوادر الطبية.</p>
                </div>
                <div>
                    <h3>روابط سريعة</h3>
                    <ul>
                        <li><a href="{{ route('home') }}">الرئيسية</a></li>
                        <li><a href="{{ route('specialties.index') }}">التخصصات</a></li>
                        <li><a href="{{ route('doctors.index') }}">الأطباء</a></li>
                        <li><a href="{{ route('booking.index') }}">حجز موعد</a></li>
                    </ul>
                </div>
                <div>
                    <h3>اتصل بنا</h3>
                    <p><i class="fas fa-phone"></i> 0123456789</p>
                    <p><i class="fas fa-envelope"></i> abdulrahman afif836@gmail.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> العنوان:اليمن:الحديدة</p>
                </div>
                <div>
                    <h3>تابعنا</h3>
                    <div class="social">
                         <p><i class="fas fa-phone"></i> mo_od_a1</p>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                     
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p>جميع الحقوق محفوظة &copy; 2026 عيادتي</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // إدارة القائمة في الجوال
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.getElementById('menuToggle');
            const mainNav = document.getElementById('mainNav');

            if (menuToggle && mainNav) {
                menuToggle.addEventListener('click', function() {
                    mainNav.classList.toggle('active');
                });
            }

            // إغلاق القائمة عند النقر خارجها
            document.addEventListener('click', function(event) {
                if (!event.target.closest('.header-inner')) {
                    mainNav.classList.remove('active');
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>