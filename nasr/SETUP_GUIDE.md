# Gym App API - Setup Guide

## المتطلبات الأساسية

- PHP >= 8.2
- Composer
- MySQL
- Laravel 12

## خطوات الإعداد

### 1. تثبيت المتطلبات

```bash
composer install
```

### 2. إعداد ملف البيئة

انسخ ملف `.env.example` إلى `.env`:

```bash
cp .env.example .env
```

قم بتحديث إعدادات قاعدة البيانات في ملف `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gym_app
DB_USERNAME=root
DB_PASSWORD=
```

### 3. إنشاء مفتاح التطبيق

```bash
php artisan key:generate
```

### 4. إنشاء رابط التخزين

```bash
php artisan storage:link
```

### 5. تشغيل Migrations

```bash
php artisan migrate
```

### 6. تشغيل Seeders

```bash
php artisan db:seed
```

سيتم إنشاء:
- الأدوار (Admin, Coach, User)
- الصلاحيات
- مستخدم Admin افتراضي:
  - Email: `admin@gymapp.com`
  - Password: `password`

### 7. تشغيل الخادم

```bash
php artisan serve
```

الخادم سيعمل على: `http://localhost:8000`

## هيكل API

### Base URL
```
http://localhost:8000/api
```

### Authentication
جميع الطلبات المصدقة تتطلب Header:
```
Authorization: Bearer {token}
```

### Response Format
جميع الاستجابات تتبع هذا التنسيق:

```json
{
  "status": "success",
  "message": "Operation successful",
  "data": { ... }
}
```

## Endpoints الرئيسية

### Authentication
- `POST /api/auth/register` - تسجيل مستخدم جديد
- `POST /api/auth/login` - تسجيل الدخول
- `POST /api/auth/logout` - تسجيل الخروج
- `GET /api/auth/me` - الحصول على المستخدم الحالي

### User Endpoints (مطلوب: role:user)
- `GET /api/user/free-workout-plans` - الحصول على خطط التمرين المجانية
- `GET /api/user/free-diet-plans` - الحصول على خطط النظام الغذائي المجانية
- `GET /api/user/coaches` - الحصول على قائمة المدربين
- `POST /api/user/upgrade-to-vip` - ترقية إلى VIP
- `GET /api/user/coach-plan` - الحصول على خطة المدرب المقبولة

### Coach Endpoints (مطلوب: role:coach)
- `GET /api/coach/vip-requests` - الحصول على طلبات VIP المعلقة
- `POST /api/coach/vip-requests/{id}/accept` - قبول طلب VIP
- `POST /api/coach/vip-requests/{id}/decline` - رفض طلب VIP
- `PUT /api/coach/plans/{id}` - تحديث خطة
- `POST /api/coach/plans/{id}/regenerate` - إعادة توليد خطة

### Admin Endpoints (مطلوب: role:admin)
- `GET /api/admin/pending-coaches` - الحصول على المدربين المعلقة
- `POST /api/admin/coaches/{id}/approve` - الموافقة على مدرب
- `POST /api/admin/coaches/{id}/decline` - رفض مدرب
- `GET /api/admin/pending-posts` - الحصول على المنشورات المعلقة
- `POST /api/admin/posts/{id}/approve` - الموافقة على منشور
- `POST /api/admin/posts/{id}/decline` - رفض منشور
- `POST /api/admin/free-workout-plans` - إنشاء خطة تمرين مجانية
- `POST /api/admin/free-diet-plans` - إنشاء خطة نظام غذائي مجانية

### Forum Endpoints (مطلوب: authentication)
- `POST /api/forum/posts` - إنشاء منشور
- `GET /api/forum/posts` - الحصول على جميع المنشورات
- `GET /api/forum/posts/{id}` - الحصول على منشور واحد
- `POST /api/forum/posts/{id}/comments` - إضافة تعليق
- `POST /api/forum/posts/{id}/like` - إعجاب/إلغاء إعجاب

## اختبار API

### استخدام Postman

1. استورد ملف `Gym_App_API.postman_collection.json` في Postman
2. قم بتحديث متغير `base_url` إلى `http://localhost:8000`
3. قم بتسجيل الدخول واحفظ الـ token في متغير `token`

### مثال على تسجيل الدخول

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "admin@gymapp.com",
    "password": "password"
  }'
```

## ملاحظات مهمة

1. **Coach Registration**: عند تسجيل مدرب جديد، يحتاج إلى موافقة من Admin قبل أن يتمكن من تسجيل الدخول.

2. **VIP Requests**: المستخدمون يمكنهم ترقية حساباتهم إلى VIP عن طريق إرسال طلب مع المقاييس الصحية.

3. **Calorie Calculation**: يتم حساب السعرات الحرارية تلقائياً عند قبول طلب VIP باستخدام معادلة Mifflin-St Jeor.

4. **Post Approval**: جميع المنشورات في المنتدى تحتاج إلى موافقة من Admin قبل النشر.

5. **Image Upload**: عند رفع الصور، استخدم `multipart/form-data` وليس `application/json`.

## استكشاف الأخطاء

### خطأ 401 Unauthorized
- تأكد من إرسال الـ token في Header
- تأكد من أن الـ token صالح

### خطأ 403 Forbidden
- تأكد من أن المستخدم لديه الصلاحية المطلوبة (role)
- المدربون غير المعتمدين لا يمكنهم تسجيل الدخول

### خطأ 500 Internal Server Error
- تحقق من سجلات Laravel: `storage/logs/laravel.log`
- تأكد من إعدادات قاعدة البيانات

## الدعم

للحصول على المساعدة، راجع:
- `FLUTTER_INTEGRATION.md` - دليل التكامل مع Flutter
- `Gym_App_API.postman_collection.json` - مجموعة Postman الكاملة

