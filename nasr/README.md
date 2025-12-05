# Gym App Backend API

Backend API مكتمل لتطبيق الجيم مبني على Laravel 12 مع MySQL و Sanctum و Spatie Roles & Permissions.

## المميزات

✅ **Authentication System**
- تسجيل وتسجيل دخول لجميع المستخدمين (Admin, Coach, User)
- تسجيل المدربين يتطلب موافقة Admin
- Admin يتم إنشاؤه فقط عبر Seeder
- مصادقة باستخدام Sanctum Token

✅ **Roles & Permissions**
- 3 أدوار: Admin, Coach, User
- الصلاحيات يتم تعيينها تلقائياً

✅ **User Module**
- عرض خطط التمرين والنظام الغذائي المجانية
- ترقية إلى VIP بإرسال المقاييس الصحية
- تصفح المدربين واختيار مدرب
- عرض خطة المدرب المقبولة

✅ **Forum Module**
- إنشاء منشورات (نص + صورة اختيارية)
- التعليقات والإعجابات
- جميع المنشورات تحتاج موافقة Admin

✅ **Coach Module**
- استقبال طلبات VIP من المستخدمين
- قبول/رفض طلبات VIP
- إنشاء خطط النظام الغذائي والتمرين
- حساب السعرات الحرارية اليومية تلقائياً
- تحديث وإعادة توليد الخطط

✅ **Admin Module**
- الموافقة/الرفض على المدربين
- الموافقة/الرفض على منشورات المنتدى
- إنشاء خطط مجانية

## التقنيات المستخدمة

- **Laravel 12**
- **MySQL**
- **Laravel Sanctum** (API Authentication)
- **Spatie Laravel Permission** (Roles & Permissions)
- **Clean Architecture** (Controllers, Services, FormRequests, Resources)

## البنية المعمارية

```
app/
├── Http/
│   ├── Controllers/     # Controllers (thin layer)
│   ├── Requests/        # FormRequest validation
│   └── Resources/       # API Resources
├── Models/              # Eloquent Models
└── Services/           # Business Logic Layer
```

## التثبيت والإعداد

راجع ملف `SETUP_GUIDE.md` للتعليمات الكاملة.

### الخطوات السريعة:

```bash
# 1. تثبيت المتطلبات
composer install

# 2. إعداد .env
cp .env.example .env
# قم بتحديث إعدادات قاعدة البيانات

# 3. إنشاء المفتاح
php artisan key:generate

# 4. إنشاء رابط التخزين
php artisan storage:link

# 5. تشغيل Migrations
php artisan migrate

# 6. تشغيل Seeders
php artisan db:seed

# 7. تشغيل الخادم
php artisan serve
```

## بيانات الدخول الافتراضية

بعد تشغيل Seeders:

- **Email**: `admin@gymapp.com`
- **Password**: `password`

## API Documentation

### Base URL
```
http://localhost:8000/api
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

### Authentication
جميع الطلبات المصدقة تتطلب:
```
Authorization: Bearer {token}
```

## الملفات المهمة

- `SETUP_GUIDE.md` - دليل الإعداد الكامل
- `FLUTTER_INTEGRATION.md` - دليل التكامل مع Flutter
- `Gym_App_API.postman_collection.json` - مجموعة Postman الكاملة

## Endpoints الرئيسية

### Authentication
- `POST /api/auth/register` - تسجيل مستخدم جديد
- `POST /api/auth/login` - تسجيل الدخول
- `POST /api/auth/logout` - تسجيل الخروج
- `GET /api/auth/me` - الحصول على المستخدم الحالي

### User (role:user)
- `GET /api/user/free-workout-plans`
- `GET /api/user/free-diet-plans`
- `GET /api/user/coaches`
- `POST /api/user/upgrade-to-vip`
- `GET /api/user/coach-plan`

### Coach (role:coach)
- `GET /api/coach/vip-requests`
- `POST /api/coach/vip-requests/{id}/accept`
- `POST /api/coach/vip-requests/{id}/decline`
- `PUT /api/coach/plans/{id}`
- `POST /api/coach/plans/{id}/regenerate`

### Admin (role:admin)
- `GET /api/admin/pending-coaches`
- `POST /api/admin/coaches/{id}/approve`
- `GET /api/admin/pending-posts`
- `POST /api/admin/posts/{id}/approve`
- `POST /api/admin/free-workout-plans`
- `POST /api/admin/free-diet-plans`

### Forum (authenticated)
- `POST /api/forum/posts`
- `GET /api/forum/posts`
- `GET /api/forum/posts/{id}`
- `POST /api/forum/posts/{id}/comments`
- `POST /api/forum/posts/{id}/like`

## حساب السعرات الحرارية

يتم حساب السعرات الحرارية تلقائياً باستخدام معادلة **Mifflin-St Jeor**:

```
BMR = 10 * weight + 6.25 * height - 5 * age + (is_male ? 5 : -161)
TDEE = BMR * activity_multiplier
Daily Calories = TDEE + goal_adjustment
```

## الاختبار

استخدم ملف `Gym_App_API.postman_collection.json` لاستيراد جميع الـ Endpoints في Postman.

## التكامل مع Flutter

راجع ملف `FLUTTER_INTEGRATION.md` للحصول على دليل شامل للتكامل مع Flutter.

## الرخصة

MIT License
