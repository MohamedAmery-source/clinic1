@extends('layouts.app')

@section('title', $doctor->name . ' - عيادتي')

@section('content')
<div class="section">
    <div class="container">
        <!-- شريط التنقل -->
        <div class="breadcrumb">
            <a href="{{ route('home') }}">الرئيسية</a>
            <i class="fas fa-chevron-left"></i>
            <a href="{{ route('doctors.index') }}">الأطباء</a>
            <i class="fas fa-chevron-left"></i>
            <span>{{ $doctor->name }}</span>
        </div>

        <div class="doctor-profile">
            <!-- المعلومات الأساسية -->
            <div class="profile-header">
                <div class="profile-main">
                    <div class="doctor-avatar">
                        <i class="fas fa-user-md"></i>
                        @if($doctor->is_available)
                        <div class="availability-badge available">متاح الآن</div>
                        @else
                        <div class="availability-badge busy">غير متاح</div>
                        @endif
                    </div>
                    <div class="profile-info">
                        <h1>{{ $doctor->name }}</h1>
                        <p class="specialty">{{ $doctor->title }} - {{ $doctor->specialty->name }}</p>
                        
                        <div class="rating-overview">
                            <div class="rating-display">
                                <div class="stars">
                                    @php
                                        $rating = $doctor->rating ?? 4.5;
                                        $fullStars = floor($rating);
                                        $hasHalfStar = $rating - $fullStars >= 0.5;
                                    @endphp
                                    
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $fullStars)
                                            <i class="fas fa-star"></i>
                                        @elseif($i == $fullStars + 1 && $hasHalfStar)
                                            <i class="fas fa-star-half-alt"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                </div>
                                <div class="rating-details">
                                    <span class="rating-number">{{ $rating }}</span>
                                    <span class="rating-text">من 5</span>
                                    <span class="reviews-count">({{ $doctor->reviews_count ?? 24 }} تقييم)</span>
                                </div>
                            </div>
                            <div class="rating-stats">
                                <div class="stat-item">
                                    <span class="stat-label">التوصية</span>
                                    <span class="stat-value">94%</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-label">الخبرة</span>
                                    <span class="stat-value">{{ $doctor->experience ?? 8 }}+ سنوات</span>
                                </div>
                            </div>
                        </div>

                        <div class="profile-actions">
                            <a href="{{ route('booking.index', ['doctor_id' => $doctor->id, 'specialty_id' => $doctor->specialty_id]) }}" 
                               class="btn btn-primary btn-lg">
                                <i class="fas fa-calendar-check"></i>
                                حجز موعد
                            </a>
                            <button class="btn btn-outline btn-lg" id="consultBtn">
                                <i class="fas fa-comments"></i>
                                استشارة مباشرة
                            </button>
                            <button class="btn btn-outline btn-lg" id="shareBtn">
                                <i class="fas fa-share-alt"></i>
                                مشاركة
                            </button>
                        </div>
                    </div>
                </div>

                <!-- معلومات الاتصال -->
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <span class="label">أوقات العمل</span>
                            <span class="value">الأحد - الخميس: 9:00 ص - 5:00 م</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <span class="label">العنوان</span>
                            <span class="value">الطابق الثالث، العيادة رقم 305</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <span class="label">هاتف العيادة</span>
                            <span class="value">+967 739492836</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- المحتوى الرئيسي -->
            <div class="profile-content">
                <!-- التبويبات -->
                <div class="profile-tabs">
                    <nav class="tabs-nav">
                        <button class="tab-btn active" data-tab="about">عن الطبيب</button>
                        <button class="tab-btn" data-tab="schedule">الجدول الزمني</button>
                        <button class="tab-btn" data-tab="reviews">التقييمات</button>
                        <button class="tab-btn" data-tab="services">الخدمات</button>
                    </nav>

                    <!-- تبويب عن الطبيب -->
                    <div class="tab-content active" id="tab-about">
                        <div class="about-section">
                            <h3>السيرة الذاتية</h3>
                            <div class="bio-content">
                                <p>{{ $doctor->bio ?? 'طبيب متميز بخبرة واسعة في مجال التخصص. حاصل على شهادات متقدمة ويتمتع بمهارات تشخيصية عالية.' }}</p>
                            </div>

                            <div class="qualifications">
                                <h4>المؤهلات العلمية</h4>
                                <div class="qualification-list">
                                    <div class="qualification-item">
                                        <i class="fas fa-graduation-cap"></i>
                                        <div>
                                            <strong>بورد سعودي في {{ $doctor->specialty->name }}</strong>
                                            <span>الجامعة السعودية - 2015</span>
                                        </div>
                                    </div>
                                    <div class="qualification-item">
                                        <i class="fas fa-graduation-cap"></i>
                                        <div>
                                            <strong>ماجستير في الطب</strong>
                                            <span>جامعة الملك سعود - 2012</span>
                                        </div>
                                    </div>
                                    <div class="qualification-item">
                                        <i class="fas fa-graduation-cap"></i>
                                        <div>
                                            <strong>بكالوريوس الطب والجراحة</strong>
                                            <span>جامعة القاهرة - 2008</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="experience">
                                <h4>الخبرات العملية</h4>
                                <div class="experience-list">
                                    <div class="experience-item">
                                        <div class="exp-period">2018 - الآن</div>
                                        <div class="exp-details">
                                            <strong>استشاري {{ $doctor->specialty->name }}</strong>
                                            <span>مستشفى الملك فيصل التخصصي</span>
                                            <p>تقديم الرعاية الطبية المتخصصة والإشراف على الفريق الطبي</p>
                                        </div>
                                    </div>
                                    <div class="experience-item">
                                        <div class="exp-period">2012 - 2018</div>
                                        <div class="exp-details">
                                            <strong>أخصائي {{ $doctor->specialty->name }}</strong>
                                            <span>مستشفى الرياض المركزي</span>
                                            <p>تشخيص وعلاج الحالات المتخصصة والمشاركة في الأبحاث الطبية</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- تبويب الجدول الزمني -->
                    <div class="tab-content" id="tab-schedule">
                        <div class="schedule-section">
                            <h3>جدول المواعيد</h3>
                            <div class="schedule-calendar">
                                <div class="calendar-header">
                                    <button class="nav-btn prev-week">
                                        <i class="fas fa-chevron-right"></i>
                                    </button>
                                    <h4 id="currentWeek">الأسبوع الحالي</h4>
                                    <button class="nav-btn next-week">
                                        <i class="fas fa-chevron-left"></i>
                                    </button>
                                </div>
                                <div class="week-days" id="weekDays">
                                    <!-- سيتم تعبئة الأيام ديناميكياً -->
                                </div>
                            </div>

                            <div class="available-slots">
                                <h4>الأوقات المتاحة</h4>
                                <div class="slots-grid" id="slotsGrid">
                                    <!-- سيتم تعبئة الأوقات ديناميكياً -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- تبويب التقييمات -->
                    <div class="tab-content" id="tab-reviews">
                        <div class="reviews-section">
                            <div class="reviews-header">
                                <div class="reviews-summary">
                                    <div class="overall-rating">
                                        <div class="rating-score">{{ $rating }}</div>
                                        <div class="rating-stars">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $fullStars)
                                                    <i class="fas fa-star"></i>
                                                @elseif($i == $fullStars + 1 && $hasHalfStar)
                                                    <i class="fas fa-star-half-alt"></i>
                                                @else
                                                    <i class="far fa-star"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <div class="rating-count">{{ $doctor->reviews_count ?? 24 }} تقييم</div>
                                    </div>
                                </div>
                                <button class="btn btn-primary" id="addReviewBtn">
                                    <i class="fas fa-plus"></i>
                                    إضافة تقييم
                                </button>
                            </div>

                            <div class="reviews-list">
                                <!-- تقييمات وهمية للعرض -->
                                <div class="review-item">
                                    <div class="review-header">
                                        <div class="reviewer-info">
                                            <div class="reviewer-avatar">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            <div>
                                                <strong>محمد أحمد</strong>
                                                <div class="review-rating">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <i class="fas fa-star"></i>
                                                    @endfor
                                                </div>
                                            </div>
                                        </div>
                                        <span class="review-date">منذ 3 أيام</span>
                                    </div>
                                    <div class="review-content">
                                        <p>طبيب متميز جداً في التعامل والتشخيص. شرح الحالة بشكل واضح وقدم العلاج المناسب. أنصح بالتعامل معه.</p>
                                    </div>
                                </div>

                                <div class="review-item">
                                    <div class="review-header">
                                        <div class="reviewer-info">
                                            <div class="reviewer-avatar">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            <div>
                                                <strong>فاطمة عبدالله</strong>
                                                <div class="review-rating">
                                                    @for($i = 1; $i <= 4; $i++)
                                                        <i class="fas fa-star"></i>
                                                    @endfor
                                                    <i class="far fa-star"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <span class="review-date">منذ أسبوع</span>
                                    </div>
                                    <div class="review-content">
                                        <p>تعامل محترف وشرح وافٍ للحالة. لكن وقت الانتظار كان طويلاً بعض الشيء.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- تبويب الخدمات -->
                    <div class="tab-content" id="tab-services">
                        <div class="services-section">
                            <h3>الخدمات المقدمة</h3>
                            <div class="services-grid">
                                <div class="service-item">
                                    <i class="fas fa-stethoscope"></i>
                                    <h4>الكشف الطبي</h4>
                                    <p>فحص طبي شامل وتشخيص دقيق للحالة</p>
                                    <span class="service-price">200 ريال</span>
                                </div>
                                <div class="service-item">
                                    <i class="fas fa-file-medical"></i>
                                    <h4>استشارة طبية</h4>
                                    <p>استشارة متخصصة وشرح مفصل للحالة</p>
                                    <span class="service-price">150 ريال</span>
                                </div>
                                <div class="service-item">
                                    <i class="fas fa-prescription"></i>
                                    <h4>وصفة طبية</h4>
                                    <p>وصف الأدوية المناسبة وبرنامج العلاج</p>
                                    <span class="service-price">مضمن</span>
                                </div>
                                <div class="service-item">
                                    <i class="fas fa-procedures"></i>
                                    <h4>متابعة دورية</h4>
                                    <p>متابعة الحالة وتقييم تطور العلاج</p>
                                    <span class="service-price">100 ريال</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- نافذة الاستشارة المباشرة -->
<div class="modal" id="consultModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>استشارة مباشرة مع د. {{ $doctor->name }}</h3>
            <button class="close-modal">&times;</button>
        </div>
        <div class="modal-body">
            <p>اختر نوع الاستشارة المناسب لك:</p>
            <div class="consult-options">
                <div class="consult-option">
                    <i class="fas fa-comment-medical"></i>
                    <div>
                        <h4>استشارة نصية</h4>
                        <p>محادثة نصية مباشرة مع الطبيب</p>
                        <span class="consult-price">50 ريال</span>
                    </div>
                </div>
                <div class="consult-option">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h4>استشارة صوتية</h4>
                        <p>مكالمة صوتية لمدة 15 دقيقة</p>
                        <span class="consult-price">100 ريال</span>
                    </div>
                </div>
                <div class="consult-option">
                    <i class="fas fa-video"></i>
                    <div>
                        <h4>استشارة فيديو</h4>
                        <p>مكالمة فيديو لمدة 20 دقيقة</p>
                        <span class="consult-price">150 ريال</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline close-modal">إلغاء</button>
            <a href="{{ route('messages.index', ['doctor_id' => $doctor->id]) }}" class="btn btn-primary">بدء الاستشارة</a>
        </div>
    </div>
</div>

<style>
    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 2rem;
        padding: 1rem;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
    }

    .breadcrumb a {
        color: var(--primary);
        text-decoration: none;
    }

    .breadcrumb span {
        color: var(--gray);
    }

    .breadcrumb i {
        color: var(--gray);
        font-size: 0.8rem;
    }

    /* رأس الملف الشخصي */
    .profile-header {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .profile-main {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 2rem;
        padding: 2rem;
    }

    .doctor-avatar {
        position: relative;
        text-align: center;
        margin-bottom: 1.5rem;
    }

    .doctor-avatar i {
        font-size: 6rem;
        color: var(--primary);
        background: #f8f9fa;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        box-shadow: var(--box-shadow);
    }

    .availability-badge {
        position: absolute;
        bottom: 10px;
        left: 50%;
        transform: translateX(-50%);
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 500;
        white-space: nowrap;
    }

    .availability-badge.available {
        background: #d4edda;
        color: #155724;
    }

    .availability-badge.busy {
        background: #f8d7da;
        color: #721c24;
    }

    .profile-info h1 {
        margin: 0 0 0.5rem 0;
        color: var(--dark);
        font-size: 2rem;
    }

    .specialty {
        color: var(--primary);
        font-size: 1.2rem;
        font-weight: 500;
        margin: 0 0 1.5rem 0;
    }

    .rating-overview {
        display: flex;
        align-items: center;
        gap: 2rem;
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: #f8f9fa;
        border-radius: var(--border-radius);
    }

    .rating-display {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .rating-display .stars {
        font-size: 1.5rem;
        color: var(--warning);
    }

    .rating-details {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .rating-number {
        font-size: 2rem;
        font-weight: bold;
        color: var(--dark);
    }

    .rating-text {
        color: var(--gray);
        font-size: 0.9rem;
    }

    .reviews-count {
        color: var(--gray);
        font-size: 0.9rem;
    }

    .rating-stats {
        display: flex;
        gap: 2rem;
    }

    .stat-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.25rem;
    }

    .stat-label {
        color: var(--gray);
        font-size: 0.9rem;
    }

    .stat-value {
        font-weight: bold;
        color: var(--primary);
        font-size: 1.1rem;
    }

    .profile-actions {
        display: flex;
        gap: 1rem;
    }

    .profile-actions .btn {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .btn-lg {
        padding: 1rem 1.5rem;
        font-size: 1.1rem;
    }

    .contact-info {
        background: var(--light);
        padding: 1.5rem;
        border-top: 1px solid #e9ecef;
    }

    .contact-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .contact-item:last-child {
        margin-bottom: 0;
    }

    .contact-item i {
        width: 20px;
        color: var(--primary);
        font-size: 1.1rem;
    }

    .contact-item .label {
        display: block;
        color: var(--gray);
        font-size: 0.9rem;
        margin-bottom: 0.25rem;
    }

    .contact-item .value {
        display: block;
        color: var(--dark);
        font-weight: 500;
    }

    /* المحتوى الرئيسي */
    .profile-content {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        overflow: hidden;
    }

    /* التبويبات */
    .tabs-nav {
        display: flex;
        background: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
    }

    .tab-btn {
        flex: 1;
        padding: 1rem 1.5rem;
        background: none;
        border: none;
        border-bottom: 3px solid transparent;
        cursor: pointer;
        transition: var(--transition);
        font-weight: 500;
        color: var(--gray);
    }

    .tab-btn:hover {
        color: var(--primary);
        background: white;
    }

    .tab-btn.active {
        color: var(--primary);
        border-bottom-color: var(--primary);
        background: white;
    }

    .tab-content {
        display: none;
        padding: 2rem;
    }

    .tab-content.active {
        display: block;
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* أنماط الأقسام المختلفة */
    .about-section h3,
    .schedule-section h3,
    .reviews-section h3,
    .services-section h3 {
        margin: 0 0 1.5rem 0;
        color: var(--dark);
        font-size: 1.5rem;
    }

    .bio-content {
        margin-bottom: 2rem;
        line-height: 1.8;
        color: var(--gray);
    }

    .qualifications,
    .experience {
        margin-bottom: 2rem;
    }

    .qualifications h4,
    .experience h4 {
        margin: 0 0 1rem 0;
        color: var(--dark);
        font-size: 1.2rem;
    }

    .qualification-list,
    .experience-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .qualification-item,
    .experience-item {
        display: flex;
        gap: 1rem;
        padding: 1rem;
        background: #f8f9fa;
        border-radius: var(--border-radius);
    }

    .qualification-item i {
        color: var(--primary);
        font-size: 1.2rem;
        margin-top: 0.25rem;
    }

    .exp-period {
        flex-shrink: 0;
        width: 120px;
        font-weight: 500;
        color: var(--primary);
    }

    .exp-details strong {
        display: block;
        margin-bottom: 0.25rem;
        color: var(--dark);
    }

    .exp-details span {
        display: block;
        color: var(--gray);
        margin-bottom: 0.5rem;
    }

    .exp-details p {
        margin: 0;
        color: var(--gray);
        line-height: 1.6;
    }

    /* التقييمات */
    .reviews-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: #f8f9fa;
        border-radius: var(--border-radius);
    }

    .overall-rating {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .rating-score {
        font-size: 3rem;
        font-weight: bold;
        color: var(--dark);
    }

    .rating-stars {
        font-size: 1.5rem;
        color: var(--warning);
    }

    .rating-count {
        color: var(--gray);
    }

    .reviews-list {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .review-item {
        padding: 1.5rem;
        background: #f8f9fa;
        border-radius: var(--border-radius);
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .reviewer-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .reviewer-avatar {
        width: 40px;
        height: 40px;
        background: var(--primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .review-rating {
        color: var(--warning);
    }

    .review-date {
        color: var(--gray);
        font-size: 0.9rem;
    }

    .review-content p {
        margin: 0;
        line-height: 1.6;
        color: var(--gray);
    }

    /* الخدمات */
    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .service-item {
        padding: 1.5rem;
        background: #f8f9fa;
        border-radius: var(--border-radius);
        text-align: center;
        transition: var(--transition);
    }

    .service-item:hover {
        transform: translateY(-5px);
        box-shadow: var(--box-shadow);
    }

    .service-item i {
        font-size: 2.5rem;
        color: var(--primary);
        margin-bottom: 1rem;
    }

    .service-item h4 {
        margin: 0 0 0.5rem 0;
        color: var(--dark);
    }

    .service-item p {
        margin: 0 0 1rem 0;
        color: var(--gray);
        line-height: 1.6;
    }

    .service-price {
        font-weight: bold;
        color: var(--primary);
        font-size: 1.1rem;
    }

    /* نافذة الاستشارة */
    .consult-options {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .consult-option {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        border: 2px solid #e9ecef;
        border-radius: var(--border-radius);
        cursor: pointer;
        transition: var(--transition);
    }

    .consult-option:hover {
        border-color: var(--primary);
        background: #f8f9fa;
    }

    .consult-option i {
        font-size: 2rem;
        color: var(--primary);
    }

    .consult-option h4 {
        margin: 0 0 0.25rem 0;
        color: var(--dark);
    }

    .consult-option p {
        margin: 0;
        color: var(--gray);
        font-size: 0.9rem;
    }

    .consult-price {
        margin-right: auto;
        font-weight: bold;
        color: var(--primary);
        font-size: 1.1rem;
    }

    /* التجاوب */
    @media (max-width: 1024px) {
        .profile-main {
            grid-template-columns: 1fr;
        }

        .rating-overview {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
    }

    @media (max-width: 768px) {
        .breadcrumb {
            flex-wrap: wrap;
        }

        .profile-actions {
            flex-direction: column;
        }

        .tabs-nav {
            flex-direction: column;
        }

        .tab-btn {
            text-align: right;
        }

        .reviews-header {
            flex-direction: column;
            gap: 1rem;
            align-items: flex-start;
        }

        .review-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .services-grid {
            grid-template-columns: 1fr;
        }

        .qualification-item,
        .experience-item {
            flex-direction: column;
        }

        .exp-period {
            width: auto;
        }
    }

    @media (max-width: 480px) {
        .profile-main {
            padding: 1rem;
        }

        .tab-content {
            padding: 1rem;
        }

        .doctor-avatar i {
            font-size: 4rem;
            width: 100px;
            height: 100px;
        }

        .rating-display {
            flex-direction: column;
            text-align: center;
        }

        .rating-stats {
            flex-direction: column;
            gap: 1rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // إدارة التبويبات
        const tabBtns = document.querySelectorAll('.tab-btn');
        const tabContents = document.querySelectorAll('.tab-content');

        tabBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // إزالة النشاط من جميع الأزرار والمحتويات
                tabBtns.forEach(b => b.classList.remove('active'));
                tabContents.forEach(c => c.classList.remove('active'));

                // إضافة النشاط للعنصر المحدد
                this.classList.add('active');
                const tabId = this.getAttribute('data-tab');
                document.getElementById(`tab-${tabId}`).classList.add('active');
            });
        });

        // نافذة الاستشارة المباشرة
        const consultBtn = document.getElementById('consultBtn');
        const consultModal = document.getElementById('consultModal');
        const closeModalBtns = document.querySelectorAll('.close-modal');

        if (consultBtn && consultModal) {
            consultBtn.addEventListener('click', function() {
                consultModal.classList.add('active');
            });

            closeModalBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    consultModal.classList.remove('active');
                });
            });

            // إغلاق النافذة عند النقر خارجها
            consultModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('active');
                }
            });
        }

        // مشاركة الطبيب
        const shareBtn = document.getElementById('shareBtn');
        if (shareBtn) {
            shareBtn.addEventListener('click', function() {
                if (navigator.share) {
                    navigator.share({
                        title: 'د. {{ $doctor->name }} - {{ $doctor->specialty->name }}',
                        text: 'تعرف على د. {{ $doctor->name }} - {{ $doctor->title }} في {{ $doctor->specialty->name }}',
                        url: window.location.href
                    });
                } else {
                    // نسخ الرابط إذا لم يكن المشاركة مدعومة
                    navigator.clipboard.writeText(window.location.href);
                    alert('تم نسخ رابط الطبيب إلى الحافظة');
                }
            });
        }

        // تأثيرات التمرير للعناصر
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // تطبيق تأثيرات على العناصر
        const animatedElements = document.querySelectorAll('.qualification-item, .experience-item, .review-item, .service-item');
        animatedElements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });
    });
</script>
@endsection