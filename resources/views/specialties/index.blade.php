@extends('layouts.app')

@section('title', 'التخصصات الطبية - عيادتي')

@section('content')
<div class="section">
    <div class="container">
        <div class="section-title">
            <h2>التخصصات الطبية</h2>
            <p>اكتشف مجموعة واسعة من التخصصات الطبية المتاحة مع أفضل الأطباء المتخصصين</p>
        </div>

        <!-- شريط البحث والإحصائيات -->
        <div class="specialties-header">
            <div class="search-section">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="specialtySearch" placeholder="ابحث عن تخصص طبي...">
                    <button class="btn btn-primary" id="searchBtn">
                        <i class="fas fa-search"></i>
                        بحث
                    </button>
                </div>
            </div>
            <div class="stats-overview">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-stethoscope"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-number">{{ $specialties->count() }}</div>
                        <div class="stat-label">تخصص طبي</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-number">{{ $totalDoctors ?? 45 }}</div>
                        <div class="stat-label">طبيب متخصص</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-number">{{ $totalAppointments ?? 1200 }}+</div>
                        <div class="stat-label">موعد شهرياً</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- شبكة التخصصات -->
        <div class="specialties-grid" id="specialtiesGrid">
            @forelse($specialties as $specialty)
            <div class="specialty-card" data-name="{{ $specialty->name }}">
                <div class="card-header">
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
                    <div class="specialty-meta">
                        <span class="doctors-count">{{ $specialty->doctors_count ?? 8 }} طبيب</span>
                        <span class="appointments-count">{{ $specialty->monthly_appointments ?? 150 }}+ موعد/شهر</span>
                    </div>
                </div>

                <div class="card-body">
                    <h3>{{ $specialty->name }}</h3>
                    <p class="specialty-description">{{ $specialty->description }}</p>
                    
                    <div class="specialty-features">
                        <div class="feature">
                            <i class="fas fa-clock"></i>
                            <span>مدة الكشف: 30 دقيقة</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-money-bill-wave"></i>
                            <span>سعر الكشف: 200 ريال</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-calendar-alt"></i>
                            <span>متاح طوال الأسبوع</span>
                        </div>
                    </div>

                    <div class="common-conditions">
                        <h4>أهم الحالات:</h4>
                        <div class="conditions-list">
                            @php
                                $conditions = [
                                    'الباطنية' => ['أمراض الجهاز الهضمي', 'ضغط الدم', 'السكري', 'الغدد الصماء'],
                                    'العظام' => ['كسور العظام', 'آلام المفاصل', 'إصابات الرياضة', 'العمود الفقري'],
                                   
                                    'طب العيون' => ['ضعف البصر', 'إعتام عدسة العين', 'الجلوكوما', 'جراحات الليزر'],
                                   
                                ];
                                $specialtyConditions = $conditions[$specialty->name] ?? ['فحص طبي شامل', 'تشخيص دقيق', 'متابعة منتظمة', 'رعاية متكاملة'];
                            @endphp
                            
                            @foreach($specialtyConditions as $condition)
                            <span class="condition-tag">{{ $condition }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <div class="specialty-actions">
                        <a href="{{ route('doctors.index', ['specialty_id' => $specialty->id]) }}" class="btn btn-outline">
                            <i class="fas fa-user-md"></i>
                            عرض الأطباء
                        </a>
                        <a href="{{ route('booking.index', ['specialty_id' => $specialty->id]) }}" class="btn btn-primary">
                            <i class="fas fa-calendar-check"></i>
                            حجز موعد
                        </a>
                    </div>
                </div>

                <!-- شارة التخصص المميز -->
                @if(in_array($specialty->name, ['الباطنية', 'طب الأطفال', 'طب العيون']))
                <div class="featured-badge">
                    <i class="fas fa-crown"></i>
                    <span>مميز</span>
                </div>
                @endif
            </div>
            @empty
            <div class="empty-state">
                <i class="fas fa-stethoscope"></i>
                <h3>لا توجد تخصصات</h3>
                <p>لم يتم إضافة أي تخصصات طبية إلى النظام بعد</p>
                <a href="{{ route('home') }}" class="btn btn-primary">العودة للرئيسية</a>
            </div>
            @endforelse
        </div>

        <!-- قسم الأسئلة الشائعة -->
        <div class="faq-section">
            <div class="section-title">
                <h3>أسئلة شائعة عن التخصصات</h3>
                <p>إجابات على الأسئلة الأكثر شيوعاً حول التخصصات الطبية والخدمات</p>
            </div>

            <div class="faq-grid">
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>كيف أختار التخصص المناسب؟</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>يمكنك اختيار التخصص بناءً على الأعراض التي تعاني منها، أو استشارة طبيب الباطنية للتوجيه نحو التخصص المناسب. كما يمكنك تصفح وصف كل تخصص والأمراض التي يعالجها.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>هل يمكنني تغيير الطبيب بعد الحجز؟</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>نعم، يمكنك تغيير الطبيب قبل موعدك بـ 24 ساعة على الأقل. يمكنك إلغاء الحجز وحجز موعد جديد مع طبيب آخر في نفس التخصص أو تخصص مختلف.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>ما هي مدة الكشف الطبي العادية؟</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>تتراوح مدة الكشف الطبي بين 20-30 دقيقة حسب التخصص وتعقيد الحالة. بعض التخصصات مثل الباطنية والأعصاب قد تحتاج وقتاً أطول للتشخيص الدقيق.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>هل توجد استشارات طبية عن بُعد؟</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>نعم، نوفر خدمة الاستشارات الطبية عن بُعد لمعظم التخصصات. يمكنك التواصل مع الأطباء عبر الدردشة النصية أو المكالمات الصوتية والمرئية.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .specialties-header {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .search-section {
        background: white;
        padding: 1.5rem;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
    }

    .search-box {
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    .search-box i {
        color: var(--gray);
    }

    .search-box input {
        flex: 1;
        padding: 0.75rem 1rem;
        border: 1px solid #ced4da;
        border-radius: var(--border-radius);
        transition: var(--transition);
    }

    .search-box input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(44, 127, 184, 0.1);
    }

    .stats-overview {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .stat-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        transition: var(--transition);
    }

    .stat-card:hover {
        transform: translateY(-2px);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        background: var(--primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
    }

    .stat-number {
        font-size: 1.5rem;
        font-weight: bold;
        color: var(--dark);
        margin-bottom: 0.25rem;
    }

    .stat-label {
        color: var(--gray);
        font-size: 0.9rem;
    }

    /* شبكة التخصصات */
    .specialties-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
        gap: 1.5rem;
        margin-bottom: 4rem;
    }

    .specialty-card {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        overflow: hidden;
        transition: var(--transition);
        position: relative;
        border: 1px solid #e9ecef;
    }

    .specialty-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .card-header {
        padding: 1.5rem;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .specialty-icon {
        font-size: 2.5rem;
        opacity: 0.9;
    }

    .specialty-meta {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
        text-align: left;
    }

    .doctors-count,
    .appointments-count {
        font-size: 0.9rem;
        opacity: 0.9;
    }

    .card-body {
        padding: 1.5rem;
    }

    .specialty-card h3 {
        margin: 0 0 1rem 0;
        color: var(--dark);
        font-size: 1.4rem;
    }

    .specialty-description {
        color: var(--gray);
        line-height: 1.6;
        margin-bottom: 1.5rem;
    }

    .specialty-features {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .feature {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: var(--gray);
    }

    .feature i {
        width: 16px;
        color: var(--primary);
    }

    .common-conditions {
        margin-bottom: 1.5rem;
    }

    .common-conditions h4 {
        margin: 0 0 0.75rem 0;
        color: var(--dark);
        font-size: 1rem;
    }

    .conditions-list {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .condition-tag {
        background: var(--light);
        color: var(--dark);
        padding: 0.25rem 0.75rem;
        border-radius: 15px;
        font-size: 0.8rem;
        border: 1px solid #e9ecef;
    }

    .card-footer {
        padding: 1rem 1.5rem;
        background: #f8f9fa;
        border-top: 1px solid #e9ecef;
    }

    .specialty-actions {
        display: flex;
        gap: 0.75rem;
    }

    .specialty-actions .btn {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .featured-badge {
        position: absolute;
        top: 1rem;
        left: 1rem;
        background: linear-gradient(135deg, #ffd700, #ffed4e);
        color: #8b6914;
        padding: 0.5rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.25rem;
        box-shadow: 0 2px 8px rgba(255, 215, 0, 0.3);
    }

    /* قسم الأسئلة الشائعة */
    .faq-section {
        background: white;
        padding: 3rem;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
    }

    .faq-grid {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .faq-item {
        border: 1px solid #e9ecef;
        border-radius: var(--border-radius);
        overflow: hidden;
    }

    .faq-question {
        padding: 1.5rem;
        background: #f8f9fa;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        transition: var(--transition);
    }

    .faq-question:hover {
        background: var(--light);
    }

    .faq-question h4 {
        margin: 0;
        color: var(--dark);
        font-size: 1.1rem;
    }

    .faq-question i {
        color: var(--primary);
        transition: var(--transition);
    }

    .faq-item.active .faq-question i {
        transform: rotate(180deg);
    }

    .faq-answer {
        padding: 0;
        max-height: 0;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .faq-item.active .faq-answer {
        padding: 1.5rem;
        max-height: 200px;
    }

    .faq-answer p {
        margin: 0;
        color: var(--gray);
        line-height: 1.6;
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

    .empty-state h3 {
        margin: 0 0 1rem 0;
        color: var(--dark);
    }

    /* التجاوب */
    @media (max-width: 1024px) {
        .specialties-grid {
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .specialties-header {
            grid-template-columns: 1fr;
        }

        .search-box {
            flex-direction: column;
        }

        .stats-overview {
            flex-direction: row;
            overflow-x: auto;
            padding-bottom: 1rem;
        }

        .stat-card {
            min-width: 200px;
        }

        .specialties-grid {
            grid-template-columns: 1fr;
        }

        .faq-section {
            padding: 1.5rem;
        }

        .specialty-actions {
            flex-direction: column;
        }

        .card-header {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }

        .specialty-meta {
            text-align: center;
        }
    }

    @media (max-width: 480px) {
        .specialty-features {
            font-size: 0.9rem;
        }

        .conditions-list {
            justify-content: center;
        }

        .faq-question {
            padding: 1rem;
        }

        .faq-question h4 {
            font-size: 1rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // البحث في التخصصات
        const specialtySearch = document.getElementById('specialtySearch');
        const searchBtn = document.getElementById('searchBtn');
        const specialtiesGrid = document.getElementById('specialtiesGrid');
        const specialtyCards = specialtiesGrid.querySelectorAll('.specialty-card');

        function filterSpecialties() {
            const searchTerm = specialtySearch.value.toLowerCase().trim();
            
            specialtyCards.forEach(card => {
                const specialtyName = card.getAttribute('data-name').toLowerCase();
                const specialtyDescription = card.querySelector('.specialty-description').textContent.toLowerCase();
                
                const matchesSearch = searchTerm === '' || 
                                   specialtyName.includes(searchTerm) || 
                                   specialtyDescription.includes(searchTerm);

                card.style.display = matchesSearch ? 'block' : 'none';
            });

            // التحقق من وجود نتائج
            const visibleCards = Array.from(specialtyCards).filter(card => card.style.display !== 'none');
            if (visibleCards.length === 0 && searchTerm !== '') {
                showNoResults();
            } else {
                hideNoResults();
            }
        }

        function showNoResults() {
            let noResults = specialtiesGrid.querySelector('.no-results');
            if (!noResults) {
                noResults = document.createElement('div');
                noResults.className = 'empty-state no-results';
                noResults.innerHTML = `
                    <i class="fas fa-search"></i>
                    <h3>لا توجد نتائج</h3>
                    <p>لم نتمكن من العثور على تخصصات تطابق بحثك</p>
                    <button class="btn btn-primary" onclick="clearSearch()">عرض جميع التخصصات</button>
                `;
                specialtiesGrid.appendChild(noResults);
            }
        }

        function hideNoResults() {
            const noResults = specialtiesGrid.querySelector('.no-results');
            if (noResults) {
                noResults.remove();
            }
        }

        window.clearSearch = function() {
            specialtySearch.value = '';
            filterSpecialties();
        }

        // مستمعي الأحداث للبحث
        specialtySearch.addEventListener('input', filterSpecialties);
        searchBtn.addEventListener('click', filterSpecialties);

        // الأسئلة الشائعة
        const faqItems = document.querySelectorAll('.faq-item');
        
        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question');
            
            question.addEventListener('click', function() {
                // إغلاق جميع الأسئلة الأخرى
                faqItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('active');
                    }
                });
                
                // تبديل السؤال الحالي
                item.classList.toggle('active');
            });
        });

        // تأثيرات الظهور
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
        const animatedElements = document.querySelectorAll('.specialty-card, .stat-card, .faq-item');
        animatedElements.forEach((el, index) => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = `opacity 0.6s ease, transform 0.6s ease`;
            el.style.transitionDelay = `${index * 0.1}s`;
            observer.observe(el);
        });

        // تأثيرات إضافية للبطاقات المميزة
        const featuredBadges = document.querySelectorAll('.featured-badge');
        featuredBadges.forEach(badge => {
            badge.style.animation = 'pulse 2s infinite';
        });
    });
</script>
@endsection