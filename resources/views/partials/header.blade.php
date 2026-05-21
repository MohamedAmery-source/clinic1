<header class="site-header">
    <div class="container header-inner">
        <div class="logo">
            <i class="fas fa-stethoscope icon"></i>
            <h1>العيادة</h1>
        </div>

        <nav class="main-nav">
            <a href="{{ route('home') }}">الرئيسية</a>
            <a href="{{ route('specialties') }}">التخصصات</a>
            <a href="{{ route('doctors') }}">الأطباء</a>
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
</header>