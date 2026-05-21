@extends('layouts.app')

@section('title', 'حجز موعد - عيادتي')

@section('content')
<div class="section">
    <div class="container">
        <div class="section-title">
            <h2>حجز موعد</h2>
            <p>اختر التخصص والطبيب والموعد المناسب لك بسهولة وسرعة</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="booking-system">
            <!-- خطوات الحجز -->
            <div class="booking-steps">
                <div class="step active" data-step="1">
                    <div class="step-number">1</div>
                    <span>اختيار التخصص</span>
                </div>
                <div class="step" data-step="2">
                    <div class="step-number">2</div>
                    <span>اختيار الطبيب</span>
                </div>
                <div class="step" data-step="3">
                    <div class="step-number">3</div>
                    <span>اختيار الموعد</span>
                </div>
                <div class="step" data-step="4">
                    <div class="step-number">4</div>
                    <span>تأكيد الحجز</span>
                </div>
            </div>

            <!-- نموذج الخطوة 1: اختيار التخصص -->
            <div class="booking-form active" id="step-1">
                <form id="specialty-form">
                    <div class="form-group">
                        <label for="specialty">اختر التخصص</label>
                        <select id="specialty" name="specialty_id" class="form-control" required>
                            <option value="">-- اختر التخصص --</option>
                            @foreach($specialties as $specialty)
                                <option value="{{ $specialty->id }}" 
                                    {{ request('specialty_id') == $specialty->id ? 'selected' : '' }}>
                                    {{ $specialty->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="booking-actions">
                        <a href="{{ route('home') }}" class="btn btn-outline">إلغاء</a>
                        <button type="button" class="btn btn-primary next-step" data-next="2">التالي</button>
                    </div>
                </form>
            </div>

            <!-- نموذج الخطوة 2: اختيار الطبيب -->
            <div class="booking-form" id="step-2">
                <form id="doctor-form">
                    <div class="form-group">
                        <label for="doctor">اختر الطبيب</label>
                        <select id="doctor" name="doctor_id" class="form-control" required>
                            <option value="">-- اختر الطبيب --</option>
                            @foreach($doctors as $doctor)
                                <option value="{{ $doctor->id }}" 
                                    data-specialty="{{ $doctor->specialty_id }}"
                                    {{ request('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                    {{ $doctor->name }} - {{ $doctor->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="doctor-preview" id="doctor-preview" style="display: none;">
                        <div class="preview-card">
                            <div class="preview-header">
                                <i class="fas fa-user-md"></i>
                                <div>
                                    <h4 id="preview-name"></h4>
                                    <p id="preview-specialty"></p>
                                </div>
                            </div>
                            <p id="preview-bio" class="preview-bio"></p>
                        </div>
                    </div>
                    <div class="booking-actions">
                        <button type="button" class="btn btn-outline prev-step" data-prev="1">السابق</button>
                        <button type="button" class="btn btn-primary next-step" data-next="3">التالي</button>
                    </div>
                </form>
            </div>

            <!-- نموذج الخطوة 3: اختيار الموعد -->
            <div class="booking-form" id="step-3">
                <form id="datetime-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="date">اختر التاريخ</label>
                            <input type="date" id="date" name="date" class="form-control" min="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="time">اختر الوقت</label>
                            <select id="time" name="time" class="form-control" required>
                                <option value="">-- اختر الوقت --</option>
                                <option value="09:00">09:00 صباحاً</option>
                                <option value="10:00">10:00 صباحاً</option>
                                <option value="11:00">11:00 صباحاً</option>
                                <option value="12:00">12:00 ظهراً</option>
                                <option value="13:00">01:00 ظهراً</option>
                                <option value="14:00">02:00 ظهراً</option>
                                <option value="15:00">03:00 عصراً</option>
                                <option value="16:00">04:00 عصراً</option>
                            </select>
                        </div>
                    </div>
                    <div class="booking-actions">
                        <button type="button" class="btn btn-outline prev-step" data-prev="2">السابق</button>
                        <button type="button" class="btn btn-primary next-step" data-next="4">التالي</button>
                    </div>
                </form>
            </div>

            <!-- نموذج الخطوة 4: تأكيد الحجز -->
            <div class="booking-form" id="step-4">
                <form method="POST" action="{{ route('booking.confirm') }}" id="booking-form">
                    @csrf
                    <input type="hidden" name="specialty_id" id="final-specialty">
                    <input type="hidden" name="doctor_id" id="final-doctor">
                    <input type="hidden" name="date" id="final-date">
                    <input type="hidden" name="time" id="final-time">

                    <div class="form-group">
                        <h3>تأكيد الحجز</h3>
                        <div class="booking-summary">
                            <div class="summary-item">
                                <strong>التخصص:</strong>
                                <span id="summary-specialty">--</span>
                            </div>
                            <div class="summary-item">
                                <strong>الطبيب:</strong>
                                <span id="summary-doctor">--</span>
                            </div>
                            <div class="summary-item">
                                <strong>التاريخ:</strong>
                                <span id="summary-date">--</span>
                            </div>
                            <div class="summary-item">
                                <strong>الوقت:</strong>
                                <span id="summary-time">--</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="patient_name">الاسم الكامل *</label>
                            <input type="text" id="patient_name" name="patient_name" class="form-control" 
                                   value="{{ auth()->user()->name ?? 'مريض' }}" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">رقم الهاتف *</label>
                            <input type="tel" id="phone" name="phone" class="form-control" value="0512345678" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="notes">ملاحظات إضافية (اختياري)</label>
                        <textarea id="notes" name="notes" class="form-control" rows="3" placeholder="أي ملاحظات إضافية تريد إضافتها..."></textarea>
                    </div>

                    <div class="booking-actions">
                        <button type="button" class="btn btn-outline prev-step" data-prev="3">السابق</button>
                        <button type="submit" class="btn btn-primary" id="confirm-booking">تأكيد الحجز</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .booking-system {
        background-color: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        max-width: 800px;
        margin: 0 auto;
    }

    /* خطوات الحجز */
    .booking-steps {
        display: flex;
        justify-content: space-between;
        margin-bottom: 3rem;
        position: relative;
    }

    .booking-steps::before {
        content: '';
        position: absolute;
        top: 20px;
        right: 0;
        left: 0;
        height: 2px;
        background-color: #e9ecef;
        z-index: 1;
    }

    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 2;
        flex: 1;
    }

    .step-number {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #e9ecef;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.5rem;
        font-weight: bold;
        transition: all 0.3s ease;
    }

    .step.active .step-number {
        background-color: #2c7be5;
        color: white;
        transform: scale(1.1);
    }

    .step.completed .step-number {
        background-color: #28a745;
        color: white;
    }

    .step span {
        font-size: 0.9rem;
        color: #6c757d;
        text-align: center;
    }

    .step.active span {
        color: #2c7be5;
        font-weight: 500;
    }

    /* نماذج الحجز */
    .booking-form {
        display: none;
        animation: fadeIn 0.5s ease-in-out;
    }

    .booking-form.active {
        display: block;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #333;
    }

    .form-control {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #ced4da;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: #2c7be5;
        box-shadow: 0 0 0 3px rgba(44, 127, 184, 0.1);
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    /* معاينة الطبيب */
    .doctor-preview {
        margin-top: 1rem;
        padding: 1rem;
        background-color: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }

    .preview-card {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .preview-header {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .preview-header i {
        font-size: 2rem;
        color: #2c7be5;
    }

    .preview-header h4 {
        margin: 0;
        color: #333;
    }

    .preview-header p {
        margin: 0;
        color: #2c7be5;
        font-weight: 500;
    }

    .preview-bio {
        color: #6c757d;
        line-height: 1.6;
        margin: 0;
    }

    /* ملخص الحجز */
    .booking-summary {
        background-color: #f8f9fa;
        padding: 1.5rem;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px solid #e9ecef;
    }

    .summary-item:last-child {
        border-bottom: none;
    }

    .summary-item strong {
        color: #333;
    }

    .summary-item span {
        color: #2c7be5;
        font-weight: 500;
    }

    /* أزرار التنقل */
    .booking-actions {
        display: flex;
        justify-content: space-between;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e9ecef;
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 8px;
        font-weight: 500;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background-color: #2c7be5;
        color: white;
    }

    .btn-primary:hover {
        background-color: #1a68d1;
        transform: translateY(-2px);
    }

    .btn-outline {
        background-color: transparent;
        color: #6c757d;
        border: 1px solid #6c757d;
    }

    .btn-outline:hover {
        background-color: #6c757d;
        color: white;
    }

    /* تأثيرات */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* التجاوب */
    @media (max-width: 768px) {
        .booking-system {
            padding: 1rem;
        }

        .booking-steps {
            flex-direction: column;
            gap: 1rem;
            align-items: flex-start;
        }

        .booking-steps::before {
            display: none;
        }

        .step {
            flex-direction: row;
            gap: 1rem;
            width: 100%;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .booking-actions {
            flex-direction: column;
            gap: 1rem;
        }

        .booking-actions .btn {
            width: 100%;
        }
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Page loaded - starting booking system');
        
        // عناصر DOM الأساسية
        const steps = document.querySelectorAll('.step');
        const forms = document.querySelectorAll('.booking-form');
        const nextButtons = document.querySelectorAll('.next-step');
        const prevButtons = document.querySelectorAll('.prev-step');
        const specialtySelect = document.getElementById('specialty');
        const doctorSelect = document.getElementById('doctor');
        const dateInput = document.getElementById('date');
        const timeSelect = document.getElementById('time');

        // تعيين الحد الأدنى للتاريخ
        if (dateInput) {
            const today = new Date().toISOString().split('T')[0];
            dateInput.min = today;
        }

        // تحديث الخطوات
        function updateSteps(currentStep) {
            console.log('Updating to step:', currentStep);
            
            // تحديث الخطوات
            steps.forEach(step => {
                const stepNumber = parseInt(step.getAttribute('data-step'));
                step.classList.remove('active', 'completed');
                
                if (stepNumber < currentStep) {
                    step.classList.add('completed');
                } else if (stepNumber === currentStep) {
                    step.classList.add('active');
                }
            });
            
            // تحديث النماذج
            forms.forEach(form => {
                form.classList.remove('active');
                const formStep = parseInt(form.id.split('-')[1]);
                if (formStep === currentStep) {
                    form.classList.add('active');
                }
            });
        }

        // معالجة أزرار التالي
        nextButtons.forEach(button => {
            button.addEventListener('click', function() {
                const nextStep = parseInt(this.getAttribute('data-next'));
                const currentStep = nextStep - 1;
                
                console.log('Moving to step:', nextStep);
                updateSteps(nextStep);
            });
        });
        
        // معالجة أزرار السابق
        prevButtons.forEach(button => {
            button.addEventListener('click', function() {
                const prevStep = parseInt(this.getAttribute('data-prev'));
                console.log('Moving back to step:', prevStep);
                updateSteps(prevStep);
            });
        });

        // فلترة الأطباء
        if (specialtySelect && doctorSelect) {
            specialtySelect.addEventListener('change', function() {
                const specialtyId = this.value;
                document.getElementById('final-specialty').value = specialtyId;
                document.getElementById('summary-specialty').textContent = this.selectedOptions[0]?.text || '--';
            });
        }

        // تحديث البيانات
        if (dateInput) {
            dateInput.addEventListener('change', function() {
                document.getElementById('final-date').value = this.value;
                document.getElementById('summary-date').textContent = this.value;
            });
        }

        if (timeSelect) {
            timeSelect.addEventListener('change', function() {
                document.getElementById('final-time').value = this.value;
                document.getElementById('summary-time').textContent = this.selectedOptions[0]?.text || '--';
            });
        }

        console.log('Booking system ready!');
    });
</script>
@endsection