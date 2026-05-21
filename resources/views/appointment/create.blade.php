@extends('layouts.app')

@section('title', 'حجز موعد جديد')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">حجز موعد جديد</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('appointment.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="patient_name" class="form-label">اسم المريض *</label>
                                <input type="text" class="form-control" id="patient_name" name="patient_name" 
                                       value="{{ old('patient_name') }}" required>
                                @error('patient_name')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="patient_phone" class="form-label">رقم الهاتف *</label>
                                <input type="tel" class="form-control" id="patient_phone" name="patient_phone" 
                                       value="{{ old('patient_phone') }}" required>
                                @error('patient_phone')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="specialty_id" class="form-label">التخصص *</label>
                                <select class="form-select" id="specialty_id" name="specialty_id" required>
                                    <option value="">اختر التخصص</option>
                                    @foreach($specialties as $specialty)
                                        <option value="{{ $specialty->id }}" 
                                            {{ old('specialty_id') == $specialty->id ? 'selected' : '' }}>
                                            {{ $specialty->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('specialty_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="doctor_id" class="form-label">الطبيب *</label>
                                <select class="form-select" id="doctor_id" name="doctor_id" required>
                                    <option value="">اختر الطبيب</option>
                                    @foreach($doctors as $doctor)
                                        <option value="{{ $doctor->id }}" 
                                            {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                            د. {{ $doctor->name }} - {{ $doctor->specialty->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('doctor_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="appointment_date" class="form-label">التاريخ *</label>
                                <input type="date" class="form-control" id="appointment_date" 
                                       name="appointment_date" value="{{ old('appointment_date') }}" required>
                                @error('appointment_date')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="appointment_time" class="form-label">الوقت *</label>
                                <select class="form-select" id="appointment_time" name="appointment_time" required>
                                    <option value="">اختر الوقت</option>
                                    <option value="09:00" {{ old('appointment_time') == '09:00' ? 'selected' : '' }}>09:00 ص</option>
                                    <option value="10:00" {{ old('appointment_time') == '10:00' ? 'selected' : '' }}>10:00 ص</option>
                                    <option value="11:00" {{ old('appointment_time') == '11:00' ? 'selected' : '' }}>11:00 ص</option>
                                    <option value="12:00" {{ old('appointment_time') == '12:00' ? 'selected' : '' }}>12:00 م</option>
                                    <option value="13:00" {{ old('appointment_time') == '13:00' ? 'selected' : '' }}>01:00 م</option>
                                    <option value="14:00" {{ old('appointment_time') == '14:00' ? 'selected' : '' }}>02:00 م</option>
                                    <option value="15:00" {{ old('appointment_time') == '15:00' ? 'selected' : '' }}>03:00 م</option>
                                    <option value="16:00" {{ old('appointment_time') == '16:00' ? 'selected' : '' }}>04:00 م</option>
                                </select>
                                @error('appointment_time')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">ملاحظات إضافية</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">تأكيد الحجز</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection