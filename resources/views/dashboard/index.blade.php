@extends('layouts.app')

@section('title', 'لوحة التحكم - عيادتي')

@section('content')
<div class="section">
    <div class="container">
        <div class="section-title">
            <h2>لوحة التحكم</h2>
            <p>إدارة مواعيدك وتقاريرك الطبية بسهولة وأمان</p>
        </div>

        <div class="dashboard">
            <!-- الشريط الجانبي -->
            <div class="sidebar">
                <div class="user-profile">
                    <div class="user-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="user-info">
                        <h3>{{ auth()->user()->name }}</h3>
                        <p>{{ auth()->user()->email }}</p>
                    </div>
                </div>

                <nav class="sidebar-nav">
                    <ul>
                        <li>
                            <a href="#" class="nav-item active" data-tab="overview">
                                <i class="fas fa-chart-pie"></i>
                                <span>نظرة عامة</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="nav-item" data-tab="appointments">
                                <i class="fas fa-calendar-check"></i>
                                <span>مواعيدي</span>
                                @if($upcoming->count() > 0)
                                <span class="badge">{{ $upcoming->count() }}</span>
                                @endif
                            </a>
                        </li>
                        <li>
                            <a href="#" class="nav-item" data-tab="medical-records">
                                <i class="fas fa-file-medical"></i>
                                <span>السجلات الطبية</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="nav-item" data-tab="prescriptions">
                                <i class="fas fa-prescription"></i>
                                <span>الوصفات الطبية</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="nav-item" data-tab="billing">
                                <i class="fas fa-receipt"></i>
                                <span>الفواتير والمدفوعات</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="nav-item" data-tab="settings">
                                <i class="fas fa-cog"></i>
                                <span>الإعدادات</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

            <!-- المحتوى الرئيسي -->
            <div class="dashboard-content">
                <!-- تبويب النظرة العامة -->
                <div class="tab-content active" id="tab-overview">
                    <div class="stats-cards">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-number">{{ $upcoming->count() }}</div>
                                <div class="stat-label">المواعيد القادمة</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-history"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-number">{{ $all->where('status', 'منتهي')->count() }}</div>
                                <div class="stat-label">المواعيد المنتهية</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-file-medical"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-number">3</div>
                                <div class="stat-label">التقارير الطبية</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-prescription"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-number">2</div>
                                <div class="stat-label">الوصفات النشطة</div>
                            </div>
                        </div>
                    </div>

                    <!-- المواعيد القادمة -->
                    <div class="content-section">
                        <div class="section-header">
                            <h3>المواعيد القادمة</h3>
                            <a href="{{ route('booking.index') }}" class="btn btn-outline">حجز موعد جديد</a>
                        </div>
                        @if($upcoming->isEmpty())
                            <div class="empty-state">
                                <i class="fas fa-calendar-times"></i>
                                <p>لا توجد مواعيد قادمة</p>
                                <a href="{{ route('booking.index') }}" class="btn btn-primary">حجز أول موعد</a>
                            </div>
                        @else
                            <div class="appointments-list">
                                @foreach($upcoming as $appointment)
                                <div class="appointment-card">
                                    <div class="appointment-info">
                                        <div class="doctor-info">
                                            <div class="doctor-avatar">
                                                <i class="fas fa-user-md"></i>
                                            </div>
                                            <div>
                                                <h4>{{ $appointment->doctor->name }}</h4>
                                                <p>{{ $appointment->specialty->name }}</p>
                                            </div>
                                        </div>
                                        <div class="appointment-datetime">
                                            <div class="date">
                                                <i class="fas fa-calendar"></i>
                                                {{ $appointment->date }}
                                            </div>
                                            <div class="time">
                                                <i class="fas fa-clock"></i>
                                                {{ $appointment->time }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="appointment-actions">
                                        <form method="POST" action="{{ route('appointments.cancel', $appointment) }}" 
                                              onsubmit="return confirm('هل أنت متأكد من إلغاء هذا الموعد؟')">
                                            @csrf
                                            <button type="submit" class="btn btn-outline btn-sm">إلغاء الموعد</button>
                                        </form>
                                        <a href="#" class="btn btn-primary btn-sm">تفاصيل</a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- الإشعارات الحديثة -->
                    <div class="content-section">
                        <div class="section-header">
                            <h3>الإشعارات الحديثة</h3>
                        </div>
                        <div class="notifications-list">
                            <div class="notification-item unread">
                                <div class="notification-icon">
                                    <i class="fas fa-calendar-plus"></i>
                                </div>
                                <div class="notification-content">
                                    <p>تم تأكيد موعدك مع د. أحمد محمد</p>
                                    <span class="notification-time">منذ 2 ساعة</span>
                                </div>
                            </div>
                            <div class="notification-item">
                                <div class="notification-icon">
                                    <i class="fas fa-file-medical"></i>
                                </div>
                                <div class="notification-content">
                                    <p>تقريرك الطبي الجديد جاهز للعرض</p>
                                    <span class="notification-time">منذ 3 أيام</span>
                                </div>
                            </div>
                            <div class="notification-item">
                                <div class="notification-icon">
                                    <i class="fas fa-prescription"></i>
                                </div>
                                <div class="notification-content">
                                    <p>وصفتك الطبية تحتاج إلى تجديد</p>
                                    <span class="notification-time">منذ 5 أيام</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- تبويب المواعيد -->
                <div class="tab-content" id="tab-appointments">
                    <div class="content-section">
                        <div class="section-header">
                            <h3>جميع المواعيد</h3>
                        </div>
                        @if($all->isEmpty())
                            <div class="empty-state">
                                <i class="fas fa-calendar-times"></i>
                                <p>لا توجد مواعيد</p>
                            </div>
                        @else
                            <div class="appointments-table">
                                <div class="table-header">
                                    <div>الطبيب</div>
                                    <div>التخصص</div>
                                    <div>التاريخ</div>
                                    <div>الوقت</div>
                                    <div>الحالة</div>
                                    <div>الإجراءات</div>
                                </div>
                                <div class="table-body">
                                    @foreach($all as $appointment)
                                    <div class="table-row">
                                        <div class="doctor-cell">
                                            <div class="doctor-avatar">
                                                <i class="fas fa-user-md"></i>
                                            </div>
                                            <span>{{ $appointment->doctor->name }}</span>
                                        </div>
                                        <div>{{ $appointment->specialty->name }}</div>
                                        <div>{{ $appointment->date }}</div>
                                        <div>{{ $appointment->time }}</div>
                                        <div>
                                            <span class="status-badge status-{{ $appointment->status === 'قادم' ? 'upcoming' : 'completed' }}">
                                                {{ $appointment->status }}
                                            </span>
                                        </div>
                                        <div class="actions-cell">
                                            @if($appointment->status === 'قادم')
                                            <form method="POST" action="{{ route('appointments.cancel', $appointment) }}" 
                                                  onsubmit="return confirm('هل أنت متأكد من إلغاء هذا الموعد؟')">
                                                @csrf
                                                <button type="submit" class="btn btn-outline btn-sm">إلغاء</button>
                                            </form>
                                            @endif
                                            <button class="btn btn-primary btn-sm">تفاصيل</button>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- تبويب السجلات الطبية -->
                <div class="tab-content" id="tab-medical-records">
                    <div class="content-section">
                        <div class="section-header">
                            <h3>السجلات الطبية</h3>
                        </div>
                        <div class="empty-state">
                            <i class="fas fa-file-medical-alt"></i>
                            <p>لا توجد سجلات طبية حالياً</p>
                            <p class="text-muted">سيتم إضافة سجلك الطبي بعد زيارتك الأولى للعيادة</p>
                        </div>
                    </div>
                </div>

                <!-- تبويب الوصفات الطبية -->
                <div class="tab-content" id="tab-prescriptions">
                    <div class="content-section">
                        <div class="section-header">
                            <h3>الوصفات الطبية</h3>
                        </div>
                        <div class="empty-state">
                            <i class="fas fa-prescription-bottle-alt"></i>
                            <p>لا توجد وصفات طبية حالياً</p>
                        </div>
                    </div>
                </div>

                <!-- تبويب الفواتير -->
                <div class="tab-content" id="tab-billing">
                    <div class="content-section">
                        <div class="section-header">
                            <h3>الفواتير والمدفوعات</h3>
                        </div>
                        <div class="empty-state">
                            <i class="fas fa-receipt"></i>
                            <p>لا توجد فواتير حالياً</p>
                        </div>
                    </div>
                </div>

                <!-- تبويب الإعدادات -->
                <div class="tab-content" id="tab-settings">
                    <div class="content-section">
                        <div class="section-header">
                            <h3>إعدادات الحساب</h3>
                        </div>
                        <form class="settings-form">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="name">الاسم الكامل</label>
                                    <input type="text" id="name" class="form-control" value="{{ auth()->user()->name }}">
                                </div>
                                <div class="form-group">
                                    <label for="email">البريد الإلكتروني</label>
                                    <input type="email" id="email" class="form-control" value="{{ auth()->user()->email }}">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="phone">رقم الهاتف</label>
                                    <input type="tel" id="phone" class="form-control" placeholder="أدخل رقم هاتفك">
                                </div>
                                <div class="form-group">
                                    <label for="birthdate">تاريخ الميلاد</label>
                                    <input type="date" id="birthdate" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="address">العنوان</label>
                                <textarea id="address" class="form-control" rows="3" placeholder="أدخل عنوانك"></textarea>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                                <button type="button" class="btn btn-outline">إلغاء</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .dashboard {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 2rem;
        min-height: 600px;
    }

    /* الشريط الجانبي */
    .sidebar {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        overflow: hidden;
    }

    .user-profile {
        padding: 2rem;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
        text-align: center;
    }

    .user-avatar {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .user-info h3 {
        margin: 0 0 0.5rem 0;
        font-size: 1.2rem;
    }

    .user-info p {
        margin: 0;
        opacity: 0.9;
        font-size: 0.9rem;
    }

    .sidebar-nav {
        padding: 1rem 0;
    }

    .sidebar-nav ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .sidebar-nav li {
        margin: 0;
    }

    .nav-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 1.5rem;
        text-decoration: none;
        color: var(--dark);
        transition: var(--transition);
        position: relative;
    }

    .nav-item:hover {
        background-color: var(--light);
        color: var(--primary);
    }

    .nav-item.active {
        background-color: var(--primary);
        color: white;
    }

    .nav-item i {
        width: 20px;
        text-align: center;
    }

    .badge {
        background-color: var(--danger);
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        margin-right: auto;
    }

    /* المحتوى الرئيسي */
    .dashboard-content {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 2rem;
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    /* بطاقات الإحصائيات */
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: var(--light);
        border-radius: var(--border-radius);
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: var(--transition);
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--box-shadow);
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
        font-size: 1.8rem;
        font-weight: bold;
        color: var(--dark);
        margin-bottom: 0.25rem;
    }

    .stat-label {
        color: var(--gray);
        font-size: 0.9rem;
    }

    /* أقسام المحتوى */
    .content-section {
        margin-bottom: 2rem;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .section-header h3 {
        margin: 0;
        color: var(--dark);
    }

    /* قائمة المواعيد */
    .appointments-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .appointment-card {
        background: var(--light);
        border-radius: var(--border-radius);
        padding: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: var(--transition);
    }

    .appointment-card:hover {
        box-shadow: var(--box-shadow);
    }

    .appointment-info {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }

    .doctor-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .doctor-avatar {
        width: 40px;
        height: 40px;
        background: var(--primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .appointment-datetime {
        display: flex;
        gap: 1rem;
    }

    .appointment-datetime > div {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--gray);
    }

    .appointment-actions {
        display: flex;
        gap: 0.5rem;
    }

    /* جدول المواعيد */
    .appointments-table {
        background: var(--light);
        border-radius: var(--border-radius);
        overflow: hidden;
    }

    .table-header {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr 1fr 1fr;
        gap: 1rem;
        padding: 1rem 1.5rem;
        background: var(--primary);
        color: white;
        font-weight: 500;
    }

    .table-body {
        display: flex;
        flex-direction: column;
    }

    .table-row {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr 1fr 1fr;
        gap: 1rem;
        padding: 1rem 1.5rem;
        align-items: center;
        border-bottom: 1px solid #e9ecef;
    }

    .table-row:last-child {
        border-bottom: none;
    }

    .table-row:hover {
        background: white;
    }

    .doctor-cell {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .status-upcoming {
        background: #d4edda;
        color: #155724;
    }

    .status-completed {
        background: #f8d7da;
        color: #721c24;
    }

    .actions-cell {
        display: flex;
        gap: 0.5rem;
    }

    /* الإشعارات */
    .notifications-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .notification-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem;
        background: var(--light);
        border-radius: var(--border-radius);
        transition: var(--transition);
    }

    .notification-item.unread {
        background: #e7f3ff;
        border-right: 3px solid var(--primary);
    }

    .notification-item:hover {
        background: white;
        box-shadow: var(--box-shadow);
    }

    .notification-icon {
        width: 40px;
        height: 40px;
        background: var(--primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        flex-shrink: 0;
    }

    .notification-content {
        flex: 1;
    }

    .notification-content p {
        margin: 0 0 0.25rem 0;
        font-weight: 500;
    }

    .notification-time {
        color: var(--gray);
        font-size: 0.8rem;
    }

    /* النماذج */
    .settings-form {
        max-width: 600px;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    /* الحالة الفارغة */
    .empty-state {
        text-align: center;
        padding: 3rem;
        color: var(--gray);
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .empty-state p {
        margin: 0.5rem 0;
    }

    .text-muted {
        opacity: 0.7;
        font-size: 0.9rem;
    }

    /* الأزرار الصغيرة */
    .btn-sm {
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
    }

    /* التجاوب */
    @media (max-width: 1024px) {
        .dashboard {
            grid-template-columns: 1fr;
        }

        .sidebar {
            order: 2;
        }

        .dashboard-content {
            order: 1;
        }
    }

    @media (max-width: 768px) {
        .dashboard-content {
            padding: 1rem;
        }

        .stats-cards {
            grid-template-columns: 1fr 1fr;
        }

        .appointment-card {
            flex-direction: column;
            align-items: stretch;
            gap: 1rem;
        }

        .appointment-info {
            flex-direction: column;
            align-items: stretch;
        }

        .appointment-datetime {
            justify-content: space-between;
        }

        .table-header, .table-row {
            grid-template-columns: 1fr;
            gap: 0.5rem;
        }

        .table-header {
            display: none;
        }

        .table-row {
            background: white;
            margin-bottom: 1rem;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        .form-actions {
            flex-direction: column;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // إدارة التبويبات
        const navItems = document.querySelectorAll('.nav-item');
        const tabContents = document.querySelectorAll('.tab-content');

        navItems.forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();

                // إزالة النشاط من جميع العناصر
                navItems.forEach(nav => nav.classList.remove('active'));
                tabContents.forEach(tab => tab.classList.remove('active'));

                // إضافة النشاط للعنصر المحدد
                this.classList.add('active');
                const tabId = this.getAttribute('data-tab');
                document.getElementById(`tab-${tabId}`).classList.add('active');
            });
        });

        // تأثيرات تفاعلية
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    });
</script>
@endsection