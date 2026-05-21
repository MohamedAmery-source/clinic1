# Flutter Handoff - Clinic1 API

## 1) Project Idea
هذا المشروع عبارة عن نظام عيادة (Clinic Booking System) بواجهة Laravel، وتم تجهيز Backend API لربط تطبيق Flutter.

الوظائف الأساسية:
- تسجيل مستخدم جديد وتسجيل الدخول.
- عرض التخصصات الطبية.
- عرض قائمة الأطباء وتفاصيل الطبيب.
- حجز موعد طبي.
- عرض وإلغاء المواعيد.
- محادثة رسائل بسيطة (user message + auto reply).
- ملخص Dashboard للمستخدم (إحصائيات ومواعيد).

---

## 2) Tech Stack
- Framework: Laravel 12
- PHP: 8.2+
- Database: MySQL / MariaDB
- Auth for Mobile API: Bearer Token (custom token in `users.api_token`)

---

## 3) Base URL
أثناء التطوير المحلي:
- `http://127.0.0.1:8000`

Base API prefix:
- `/api/v1`

مثال كامل:
- `http://127.0.0.1:8000/api/v1/doctors`

---

## 4) Authentication (Important)
الـ API المحمية تتطلب:
- Header: `Authorization: Bearer <TOKEN>`
- Header: `Accept: application/json`

الحصول على التوكن يكون من:
- `POST /api/v1/register`
- `POST /api/v1/login`

---

## 5) API Endpoints

### Public Endpoints

1. `POST /api/v1/register`
- Body:
```json
{
  "name": "Ali",
  "email": "ali@example.com",
  "password": "12345678"
}
```
- Success (201):
```json
{
  "message": "Registered successfully.",
  "token": "plain_text_token",
  "token_type": "Bearer",
  "user": {
    "id": 1,
    "name": "Ali",
    "email": "ali@example.com"
  }
}
```

2. `POST /api/v1/login`
- Body:
```json
{
  "email": "ali@example.com",
  "password": "12345678"
}
```
- Success (200): نفس صيغة register (يرجع token جديد).

3. `GET /api/v1/specialties`
- Success (200):
```json
{
  "data": [
    {
      "id": 1,
      "name": "Cardiology",
      "description": "....",
      "doctors_count": 5
    }
  ]
}
```

4. `GET /api/v1/doctors?specialty_id=1`
- Query اختياري: `specialty_id`
- Success (200): paginated data
```json
{
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "name": "Dr. X",
        "title": "Consultant",
        "specialty_id": 1,
        "bio": "...",
        "rating": 4.8,
        "specialty": {
          "id": 1,
          "name": "Cardiology"
        }
      }
    ]
  }
}
```

5. `GET /api/v1/doctors/{doctorId}`
- Success (200):
```json
{
  "data": {
    "id": 1,
    "name": "Dr. X",
    "specialty": {
      "id": 1,
      "name": "Cardiology"
    }
  }
}
```

### Protected Endpoints (Need Bearer Token)

1. `GET /api/v1/me`
- Returns current user.

2. `POST /api/v1/logout`
- يبطل التوكن الحالي للمستخدم.

3. `GET /api/v1/dashboard`
- يرجع:
  - `upcoming`
  - `all`
  - `stats` (`upcoming_count`, `total_count`, `cancelled_count`)

4. `GET /api/v1/appointments`
- قائمة مواعيد المستخدم الحالي مع علاقات doctor/specialty.

5. `POST /api/v1/appointments`
- Body:
```json
{
  "doctor_id": 1,
  "specialty_id": 1,
  "date": "2026-05-25",
  "time": "10:30",
  "patient_name": "Ali",
  "phone": "0500000000",
  "notes": "optional note"
}
```
- Success (201): `message + data`

6. `POST /api/v1/appointments/{appointmentId}/cancel`
- يلغي الموعد بشرط أن يكون لنفس المستخدم.

7. `GET /api/v1/messages`
- كل رسائل المستخدم.

8. `POST /api/v1/messages`
- Body:
```json
{
  "content": "اريد حجز موعد"
}
```
- ينشئ رسالة المستخدم + رد تلقائي.

---

## 6) HTTP Status Codes (Quick Guide)
- `200`: نجاح
- `201`: تم إنشاء مورد
- `401`: توكن مفقود/غير صالح
- `403`: ممنوع (محاولة تعديل مورد لا يخص المستخدم)
- `422`: فشل تحقق Validation
- `500`: خطأ داخلي بالخادم

---

## 7) Database Main Tables

1. `users`
- `id`, `name`, `email`, `password`, `api_token`, timestamps

2. `specialties`
- `id`, `name`, `description`, timestamps

3. `doctors`
- `id`, `name`, `title`, `specialty_id`, `bio`, `rating`, timestamps

4. `appointments`
- `id`, `user_id`, `doctor_id`, `specialty_id`, `date`, `time`, `status`, `phone`, `patient_name`, `notes`, timestamps

5. `messages`
- `id`, `user_id`, `content`, `direction(sent/received)`, timestamps

---

## 8) Local Setup Commands
من داخل جذر المشروع:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan config:clear
php artisan migrate:fresh --seed
php artisan serve
```

Frontend assets (اختياري لواجهة Laravel):
```bash
npm install
npm run dev
```

---

## 9) .env Notes
القيم الحالية المتوقعة:
- `DB_CONNECTION=mysql`
- `DB_HOST=127.0.0.1`
- `DB_PORT=3306`
- `DB_DATABASE=clinic1`
- `DB_USERNAME=root`
- `CACHE_STORE=file`
- `SESSION_DRIVER=file`

مهم:
- تأكد أن `SESSION_DRIVER` موجود مرة واحدة فقط في `.env`.
- شغّل MySQL قبل المايجريشن.

---

## 10) Flutter Integration Notes
- خزّن التوكن بعد login/register في `secure storage`.
- أرسل التوكن في كل request محمي.
- عند `401`:
  - امسح التوكن محليًا.
  - رجّع المستخدم لشاشة تسجيل الدخول.
- عند `422`:
  - اعرض رسائل التحقق للمستخدم من response.

---

## 11) Suggested App Flow (Flutter)
1. Splash
2. Check token
3. If token exists -> call `/api/v1/me`
4. Valid -> Home
5. Invalid -> Login
6. Home tabs: Doctors, Appointments, Messages, Profile

---

## 12) Current Scope / Limitations
- لا يوجد refresh token.
- التوكن المخزن هو توكن واحد لكل مستخدم (latest login يصدر token جديد).
- الرسائل حاليا بسيطة مع Auto Reply.
- نظام المواعيد يعتمد status نصي (`pending`, `cancelled`).

---

## 13) File References (Backend API)
- Routes: `routes/api.php`
- Middleware: `app/Http/Middleware/ApiTokenMiddleware.php`
- Controllers:
  - `app/Http/Controllers/Api/AuthController.php`
  - `app/Http/Controllers/Api/SpecialtyController.php`
  - `app/Http/Controllers/Api/DoctorController.php`
  - `app/Http/Controllers/Api/AppointmentController.php`
  - `app/Http/Controllers/Api/MessageController.php`
  - `app/Http/Controllers/Api/DashboardController.php`

