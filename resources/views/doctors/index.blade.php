@extends('layouts.app')

@section('title', 'الأطباء - عيادتي')

@section('content')
<div class="section">
    <div class="container">
        <div class="section-title">
            <h2>فريق الأطباء</h2>
            <p>تعرف على فريقنا المتميز من الأطباء المتخصصين ذوي الخبرة الواسعة</p>
        </div>

        <!-- شريط البحث والتصفية -->
        <div class="doctors-filter">
            <div class="filter-group">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="doctorSearch" placeholder="ابحث عن طبيب بالاسم أو التخصص...">
                </div>
            </div>
            <div class="filter-group">
                <select id="specialtyFilter" class="form-control">
                    <option value="">جميع التخصصات</option>
                    @foreach($specialties as $specialty)
                        <option value="{{ $specialty->id }}" 
                                {{ request('specialty_id') == $specialty->id ? 'selected' : '' }}>
                            {{ $specialty->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <select id="availabilityFilter" class="form-control">
                    <option value="">جميع الأوقات</option>
                    <option value="morning">الصباح (9 ص - 12 ظ)</option>
                    <option value="afternoon">الظهر (12 ظ - 4 م)</option>
                    <option value="evening">المساء (4 م - 8 م)</option>
                </select>
            </div>
        </div>

        <!-- شبكة الأطباء -->
        <div class="doctors-grid" id="doctorsGrid">
            @forelse($doctors as $doctor)
            <div class="doctor-card" data-specialty="{{ $doctor->specialty_id }}" data-availability="all">
                <div class="doctor-header">
                    <div class="doctor-image">
                        <i class="fas fa-user-md"></i>
                        @if($doctor->is_available)
                        <div class="availability-badge available">متاح</div>
                        @else
                        <div class="availability-badge busy">مشغول</div>
                        @endif
                    </div>
                    <div class="doctor-basic-info">
                        <h3>{{ $doctor->name }}</h3>
                        <p class="specialty">{{ $doctor->title }} - {{ $doctor->specialty->name }}</p>
                        <div class="rating">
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
                            <span class="rating-text">({{ $rating }})</span>
                            <span class="reviews-count">({{ $doctor->reviews_count ?? 24 }} تقييم)</span>
                        </div>
                    </div>
                </div>

                <div class="doctor-details">
                    <div class="detail-item">
                        <i class="fas fa-graduation-cap"></i>
                        <span>{{ $doctor->experience ?? 8 }}+ سنوات خبرة</span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-user-graduate"></i>
                        <span>{{ $doctor->qualification ?? 'بورد سعودي' }}</span>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-language"></i>
                        <span>العربية، الإنجليزية</span>
                    </div>
                </div>

                <div class="doctor-bio">
                    <p>{{ Str::limit($doctor->bio, 120) }}</p>
                </div>

                <div class="doctor-schedule">
                    <h4>أوقات العمل</h4>
                    <div class="schedule-days">
                        <div class="schedule-day">
                            <span>الأحد - الخميس</span>
                            <span>9:00 ص - 5:00 م</span>
                        </div>
                        <div class="schedule-day">
                            <span>الجمعة</span>
                            <span>4:00 م - 8:00 م</span>
                        </div>
                    </div>
                </div>

                <div class="doctor-actions">
                    <a href="{{ route('doctors.show', $doctor) }}" class="btn btn-outline">
                        <i class="fas fa-eye"></i>
                        عرض الملف
                    </a>
                  
                </div>
            </div>
            @empty
            <div class="empty-state">
                <i class="fas fa-user-md"></i>
                <h3>لا توجد أطباء</h3>
                <p>لم يتم إضافة أي أطباء إلى النظام بعد</p>
            </div>
            @endforelse
        </div>

        <!-- الترقيم -->
        @if($doctors->hasPages())
        <div class="pagination-container">
            {{ $doctors->links() }}
        </div>
        @endif
    </div>
</div>

<style>
    .doctors-filter {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 1rem;
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
    }

    .search-box {
        position: relative;
        display: flex;
        align-items: center;
    }

    .search-box i {
        position: absolute;
        right: 1rem;
        color: var(--gray);
    }

    .search-box input {
        width: 100%;
        padding: 0.75rem 3rem 0.75rem 1rem;
        border: 1px solid #ced4da;
        border-radius: var(--border-radius);
        transition: var(--transition);
    }

    .search-box input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(44, 127, 184, 0.1);
    }

    /* بطاقات الأطباء */
    .doctors-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .doctor-card {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        overflow: hidden;
        transition: var(--transition);
        border: 1px solid #e9ecef;
    }

    .doctor-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .doctor-header {
        padding: 1.5rem;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        display: flex;
        gap: 1rem;
        align-items: flex-start;
    }

    .doctor-image {
        position: relative;
        flex-shrink: 0;
    }

    .doctor-image i {
        font-size: 3rem;
        color: var(--primary);
        background: white;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: var(--box-shadow);
    }

    .availability-badge {
        position: absolute;
        bottom: -5px;
        left: 50%;
        transform: translateX(-50%);
        padding: 0.25rem 0.75rem;
        border-radius: 15px;
        font-size: 0.7rem;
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

    .doctor-basic-info {
        flex: 1;
    }

    .doctor-basic-info h3 {
        margin: 0 0 0.5rem 0;
        color: var(--dark);
        font-size: 1.25rem;
    }

    .specialty {
        color: var(--primary);
        font-weight: 500;
        margin: 0 0 1rem 0;
    }

    .rating {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .stars {
        color: var(--warning);
    }

    .rating-text {
        font-weight: 500;
        color: var(--dark);
    }

    .reviews-count {
        color: var(--gray);
        font-size: 0.9rem;
    }

    .doctor-details {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e9ecef;
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.5rem;
        color: var(--gray);
    }

    .detail-item:last-child {
        margin-bottom: 0;
    }

    .detail-item i {
        width: 16px;
        color: var(--primary);
    }

    .doctor-bio {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e9ecef;
    }

    .doctor-bio p {
        margin: 0;
        color: var(--gray);
        line-height: 1.6;
    }

    .doctor-schedule {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e9ecef;
    }

    .doctor-schedule h4 {
        margin: 0 0 1rem 0;
        color: var(--dark);
        font-size: 1rem;
    }

    .schedule-days {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .schedule-day {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
    }

    .schedule-day:not(:last-child) {
        border-bottom: 1px solid #f8f9fa;
    }

    .schedule-day span:first-child {
        color: var(--dark);
        font-weight: 500;
    }

    .schedule-day span:last-child {
        color: var(--primary);
        font-size: 0.9rem;
    }

    .doctor-actions {
        padding: 1.5rem;
        display: flex;
        gap: 0.75rem;
    }

    .doctor-actions .btn {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        text-align: center;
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

    /* الترقيم */
    .pagination-container {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
    }

    /* التجاوب */
    @media (max-width: 1024px) {
        .doctors-grid {
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .doctors-filter {
            grid-template-columns: 1fr;
        }

        .doctors-grid {
            grid-template-columns: 1fr;
        }

        .doctor-header {
            flex-direction: column;
            text-align: center;
        }

        .doctor-image {
            align-self: center;
        }

        .doctor-actions {
            flex-direction: column;
        }

        .schedule-day {
            flex-direction: column;
            gap: 0.25rem;
            text-align: center;
        }
    }

    @media (max-width: 480px) {
        .rating {
            justify-content: center;
        }

        .doctor-details {
            text-align: center;
        }

        .detail-item {
            justify-content: center;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const doctorSearch = document.getElementById('doctorSearch');
        const specialtyFilter = document.getElementById('specialtyFilter');
        const availabilityFilter = document.getElementById('availabilityFilter');
        const doctorsGrid = document.getElementById('doctorsGrid');
        const doctorCards = doctorsGrid.querySelectorAll('.doctor-card');

        // فلترة الأطباء
        function filterDoctors() {
            const searchTerm = doctorSearch.value.toLowerCase();
            const specialtyValue = specialtyFilter.value;
            const availabilityValue = availabilityFilter.value;

            doctorCards.forEach(card => {
                const doctorName = card.querySelector('h3').textContent.toLowerCase();
                const doctorSpecialty = card.getAttribute('data-specialty');
                const doctorAvailability = card.getAttribute('data-availability');
                
                const matchesSearch = doctorName.includes(searchTerm) || 
                                   card.querySelector('.specialty').textContent.toLowerCase().includes(searchTerm);
                const matchesSpecialty = !specialtyValue || doctorSpecialty === specialtyValue;
                const matchesAvailability = !availabilityValue || doctorAvailability === availabilityValue || doctorAvailability === 'all';

                card.style.display = matchesSearch && matchesSpecialty && matchesAvailability ? 'block' : 'none';
            });

            // التحقق إذا كانت هناك نتائج
            const visibleCards = Array.from(doctorCards).filter(card => card.style.display !== 'none');
            if (visibleCards.length === 0) {
                showNoResults();
            } else {
                hideNoResults();
            }
        }

        // عرض رسالة عدم وجود نتائج
        function showNoResults() {
            let noResults = doctorsGrid.querySelector('.no-results');
            if (!noResults) {
                noResults = document.createElement('div');
                noResults.className = 'empty-state no-results';
                noResults.innerHTML = `
                    <i class="fas fa-search"></i>
                    <h3>لا توجد نتائج</h3>
                    <p>لم نتمكن من العثور على أطباء يطابقون بحثك</p>
                    <button class="btn btn-primary" onclick="resetFilters()">إعادة تعيين الفلتر</button>
                `;
                doctorsGrid.appendChild(noResults);
            }
        }

        // إخفاء رسالة عدم وجود نتائج
        function hideNoResults() {
            const noResults = doctorsGrid.querySelector('.no-results');
            if (noResults) {
                noResults.remove();
            }
        }

        // إعادة تعيين الفلتر
        window.resetFilters = function() {
            doctorSearch.value = '';
            specialtyFilter.value = '';
            availabilityFilter.value = '';
            filterDoctors();
        }

        // مستمعي الأحداث
        doctorSearch.addEventListener('input', filterDoctors);
        specialtyFilter.addEventListener('change', filterDoctors);
        availabilityFilter.addEventListener('change', filterDoctors);

        // تهيئة الفلتر من URL
        @if(request('specialty_id'))
            setTimeout(() => {
                specialtyFilter.value = "{{ request('specialty_id') }}";
                filterDoctors();
            }, 100);
        @endif

        // تأثيرات عند التمرير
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

        doctorCards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    });
</script>
@endsection