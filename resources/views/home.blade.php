@extends('layouts.app')

@section('title', 'الرئيسية - عيادتي')

@section('content')
<!-- قسم البطل -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-text">
                <h2>رعاية طبية متكاملة في متناول يدك</h2>
                <p>نقدم لك أفضل الخدمات الطبية مع فريق من الأطباء المتخصصين وأحدث التقنيات لتجربة رعاية صحية استثنائية</p>
                <a href="{{ route('booking.index') }}" class="btn btn-primary">احجز موعدك الآن</a>
            </div>
            <div class="hero-features">
                <div class="feature-item">
                    <i class="fas fa-user-md"></i>
                    <span>أطباء متخصصون</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-clock"></i>
                    <span>مواعيد مرنة</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-stethoscope"></i>
                    <span>تشخيص دقيق</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-headset"></i>
                    <span>دعم 24/7</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- قسم التخصصات -->
<section class="section" id="specialties">
    <div class="container">
        <div class="section-title">
            <h2>التخصصات الطبية</h2>
            <p>نوفر مجموعة واسعة من التخصصات الطبية لتلبية جميع احتياجاتك الصحية</p>
        </div>
        <div class="specialties-grid">
            @forelse($specialties as $specialty)
            <div class="specialty-card">
                <div class="specialty-icon">
                    @switch($specialty->name)
                        @case('الباطنية')
                            <i class="fas fa-heartbeat"></i>
                            @break
                        @case('العظام')
                            <i class="fas fa-bone"></i>
                            @break
                      
                        @case('طب العيون')
                            <i class="fas fa-eye"></i>
                            @break
                       
                       
                        @default
                            <i class="fas fa-stethoscope"></i>
                    @endswitch
                </div>
                <h3>{{ $specialty->name }}</h3>
                <p>{{ $specialty->description }}</p>
            </div>
            @empty
            <div class="empty-state">
                <i class="fas fa-stethoscope"></i>
                <p>لا توجد تخصصات حالياً</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- قسم الأطباء -->
<section class="section bg-light" id="doctors">
    <div class="container">
        <div class="section-title">
            <h2>فريق الأطباء</h2>
            <p>تعرف على فريقنا المتميز من الأطباء المتخصصين ذوي الخبرة الواسعة</p>
        </div>
        <div class="doctors-grid">
            @forelse($doctors as $doctor)
            <div class="doctor-card">
                <div class="doctor-image">
                    <i class="fas fa-user-md"></i>
                </div>
                <div class="doctor-info">
                    <h3>{{ $doctor->name }}</h3>
                    <p class="specialty">{{ $doctor->title }} - {{ $doctor->specialty->name }}</p>
                    <div class="rating">
                        <div class="stars">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= 4)
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="fas fa-star-half-alt"></i>
                                @endif
                            @endfor
                        </div>
                        <span class="rating-text">(4.5)</span>
                    </div>
                    <p class="bio">{{ Str::limit($doctor->bio, 100) }}</p>
                    <div class="doctor-actions">
                        <a href="{{ route('doctors.show', $doctor) }}" class="btn btn-outline">تفاصيل</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="empty-state">
                <i class="fas fa-user-md"></i>
                <p>لا توجد أطباء حالياً</p>
            </div>
            @endforelse
        </div>
        @if($doctors->count() > 6)
        <div class="text-center mt-6">
            <a href="{{ route('doctors.index') }}" class="btn btn-primary">عرض جميع الأطباء</a>
        </div>
        @endif
    </div>
</section>

<!-- قسم الإحصائيات -->
<section class="section" id="stats">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number" data-count="{{ $doctors->count() }}">0</div>
                <div class="stat-label">طبيب متخصص</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-count="{{ $specialties->count() }}">0</div>
                <div class="stat-label">تخصص طبي</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-count="1000">0</div>
                <div class="stat-label">مريض مستفيد</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-count="24">0</div>
                <div class="stat-label">ساعة دعم</div>
            </div>
        </div>
    </div>
</section>

<style>
    /* أنماط قسم البطل */
    .hero {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        padding: 4rem 0;
        position: relative;
        overflow: hidden;
    }

    .hero-content {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 3rem;
        align-items: center;
    }

    .hero-text h2 {
        font-size: 2.5rem;
        margin-bottom: 1rem;
        line-height: 1.3;
    }

    .hero-text p {
        font-size: 1.2rem;
        margin-bottom: 2rem;
        opacity: 0.9;
    }

    .hero-features {
        display: grid;
        gap: 1.5rem;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        background: rgba(255, 255, 255, 0.1);
        padding: 1rem;
        border-radius: var(--border-radius);
        backdrop-filter: blur(10px);
    }

    .feature-item i {
        font-size: 1.5rem;
        color: var(--accent);
    }

    /* أنماط الأقسام */
    .section {
        padding: 4rem 0;
    }

    .bg-light {
        background-color: var(--light);
    }

    .section-title {
        text-align: center;
        margin-bottom: 3rem;
    }

    .section-title h2 {
        font-size: 2rem;
        color: var(--dark);
        margin-bottom: 0.5rem;
    }

    .section-title p {
        color: var(--gray);
        max-width: 600px;
        margin: 0 auto;
    }

    /* أنماط التخصصات */
    .specialties-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    .specialty-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 2rem;
        text-align: center;
        box-shadow: var(--box-shadow);
        transition: var(--transition);
        border: 1px solid #e9ecef;
    }

    .specialty-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .specialty-icon {
        font-size: 3rem;
        color: var(--primary);
        margin-bottom: 1rem;
    }

    .specialty-card h3 {
        margin-bottom: 1rem;
        color: var(--dark);
    }

    .specialty-card p {
        color: var(--gray);
        margin-bottom: 1.5rem;
        line-height: 1.6;
    }

    /* أنماط الأطباء */
    .doctors-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 2rem;
    }

    .doctor-card {
        background: white;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--box-shadow);
        transition: var(--transition);
    }

    .doctor-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .doctor-image {
        height: 120px;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .doctor-image i {
        font-size: 3rem;
        color: white;
    }

    .doctor-info {
        padding: 1.5rem;
    }

    .doctor-info h3 {
        margin-bottom: 0.5rem;
        color: var(--dark);
    }

    .specialty {
        color: var(--primary);
        font-weight: 500;
        margin-bottom: 1rem;
    }

    .rating {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }

    .stars {
        color: var(--warning);
    }

    .rating-text {
        color: var(--gray);
        font-size: 0.9rem;
    }

    .bio {
        color: var(--gray);
        margin-bottom: 1.5rem;
        line-height: 1.6;
    }

    .doctor-actions {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
    }

    .doctor-actions .btn {
        text-align: center;
    }

    /* أنماط الإحصائيات */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 2rem;
    }

    .stat-item {
        text-align: center;
        padding: 2rem;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
    }

    .stat-number {
        font-size: 3rem;
        font-weight: bold;
        color: var(--primary);
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: var(--gray);
        font-size: 1.1rem;
    }

    /* حالة فارغة */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 3rem;
        color: var(--gray);
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    /* التنسيقات العامة */
    .text-center {
        text-align: center;
    }

    .mt-6 {
        margin-top: 3rem;
    }

    /* التجاوب */
    @media (max-width: 768px) {
        .hero-content {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .hero-text h2 {
            font-size: 2rem;
        }

        .hero-features {
            grid-template-columns: 1fr 1fr;
        }

        .specialties-grid {
            grid-template-columns: 1fr;
        }

        .doctors-grid {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: 1fr 1fr;
        }

        .doctor-actions {
            flex-direction: column;
        }
    }
</style>

<script>
    // تأثير العدّاد للإحصائيات
    document.addEventListener('DOMContentLoaded', function() {
        const statNumbers = document.querySelectorAll('.stat-number');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const statNumber = entry.target;
                    const target = parseInt(statNumber.getAttribute('data-count'));
                    const duration = 2000;
                    const step = target / (duration / 16);
                    let current = 0;
                    
                    const timer = setInterval(() => {
                        current += step;
                        if (current >= target) {
                            statNumber.textContent = target;
                            clearInterval(timer);
                        } else {
                            statNumber.textContent = Math.floor(current);
                        }
                    }, 16);
                    
                    observer.unobserve(statNumber);
                }
            });
        }, { threshold: 0.5 });
        
        statNumbers.forEach(stat => observer.observe(stat));
    });
</script>
@endsection