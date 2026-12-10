# إعداد البريد الإلكتروني للإشعارات

## ✅ التغييرات المنفذة

### 1. إزالة قسم الحسابات التجريبية من صفحة تسجيل الدخول
تم حذف القسم الذي يعرض أنواع الحسابات والإيميلات وكلمات المرور من صفحة `index.html`.

### 2. إضافة نظام الإشعارات عبر البريد الإلكتروني
تم إنشاء نظام إشعارات كامل يرسل بريد إلكتروني للموظف عند تكليفه بمهمة جديدة.

#### الملفات المضافة/المعدلة:
- **`backend/app/Notifications/TaskAssignedNotification.php`**: Notification class جديد
- **`backend/app/Http/Controllers/Api/V1/TaskController.php`**: تم تحديثه لإرسال الإشعارات

## 📧 إعداد البريد الإلكتروني

### الخيار 1: استخدام Gmail (للتطوير والإنتاج)

1. **افتح ملف `.env`** في مجلد `backend`

2. **قم بتحديث إعدادات البريد الإلكتروني:**

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="your-email@gmail.com"
MAIL_FROM_NAME="نظام إدارة المهام"
```

3. **احصل على App Password من Gmail:**
   - اذهب إلى: https://myaccount.google.com/security
   - فعّل **2-Step Verification** إذا لم يكن مفعلاً
   - ابحث عن **App passwords**
   - اختر **Mail** و **Other (Custom name)**
   - سمّها "Task Management System"
   - انسخ الباسورد المكون من 16 حرف
   - ضعه في `MAIL_PASSWORD`

### الخيار 2: استخدام Mailtrap (للتطوير فقط)

1. **سجل حساب مجاني في:** https://mailtrap.io

2. **احصل على بيانات SMTP من Mailtrap**

3. **حدّث `.env`:**

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@taskmanagement.com"
MAIL_FROM_NAME="نظام إدارة المهام"
```

### الخيار 3: استخدام Log (للتطوير - بدون إرسال فعلي)

إذا كنت تريد فقط اختبار النظام بدون إرسال إيميلات حقيقية:

```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@taskmanagement.com"
MAIL_FROM_NAME="نظام إدارة المهام"
```

الإيميلات ستُحفظ في: `backend/storage/logs/laravel.log`

## 🚀 تفعيل النظام

### 1. تشغيل Queue Worker (مهم!)

الإشعارات تستخدم Queue لتحسين الأداء. يجب تشغيل Queue Worker:

```bash
cd backend
php artisan queue:work
```

**ملاحظة:** اترك هذا الأمر يعمل في terminal منفصل.

### 2. أو استخدام Sync Queue (للتطوير)

إذا لم تريد تشغيل Queue Worker، حدّث `.env`:

```env
QUEUE_CONNECTION=sync
```

ثم أعد تشغيل السيرفر:

```bash
php artisan config:clear
php artisan serve
```

## 📝 محتوى الإيميل

عند تكليف موظف بمهمة، سيستلم إيميل يحتوي على:
- ✉️ عنوان المهمة
- 📄 وصف المهمة
- ⚡ الأولوية (منخفضة/متوسطة/عالية)
- 📅 تاريخ الاستحقاق
- 👤 اسم المدير الذي كلفه
- 🔗 رابط مباشر لعرض المهمة

## 🧪 اختبار النظام

1. **سجل دخول كمدير:**
   - Email: `admin@example.com`
   - Password: `admin`

2. **أنشئ مهمة جديدة وكلف موظف بها**

3. **تحقق من:**
   - إذا استخدمت Gmail: تحقق من بريد الموظف
   - إذا استخدمت Mailtrap: تحقق من inbox في Mailtrap
   - إذا استخدمت Log: تحقق من `backend/storage/logs/laravel.log`

## ⚙️ إعدادات إضافية

### تغيير لغة الإيميل

لتغيير لغة الإيميل بالكامل للعربية، حدّث `.env`:

```env
APP_LOCALE=ar
```

### تخصيص قالب الإيميل

يمكنك تخصيص شكل الإيميل بتعديل:
`backend/app/Notifications/TaskAssignedNotification.php`

## 🔧 استكشاف الأخطاء

### الإيميلات لا تُرسل؟

1. **تحقق من Queue:**
   ```bash
   php artisan queue:work
   ```

2. **تحقق من الـ logs:**
   ```bash
   tail -f backend/storage/logs/laravel.log
   ```

3. **امسح الـ cache:**
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

4. **تحقق من إعدادات `.env`** وتأكد من صحة البيانات

### خطأ في Gmail Authentication؟

- تأكد من تفعيل 2-Step Verification
- استخدم App Password وليس كلمة المرور العادية
- تأكد من عدم وجود مسافات في App Password

## 📊 متى تُرسل الإشعارات؟

الإشعارات تُرسل في الحالات التالية:
1. ✅ عند إنشاء مهمة جديدة وتكليف موظفين بها
2. ✅ عند تحديث مهمة وإضافة موظفين جدد
3. ✅ عند استخدام زر "تكليف موظف" في صفحة المهمة

## 🎯 الخلاصة

- ✅ تم حذف قسم الحسابات التجريبية من صفحة Login
- ✅ تم إضافة نظام إشعارات كامل عبر البريد الإلكتروني
- ✅ الإشعارات تُرسل تلقائياً عند تكليف موظف بمهمة
- ✅ يدعم Gmail, Mailtrap, وأي SMTP server آخر
- ✅ الإيميلات باللغة العربية مع تنسيق احترافي

---

**للمساعدة أو الاستفسارات، راجع:**
- Laravel Mail Documentation: https://laravel.com/docs/mail
- Laravel Notifications: https://laravel.com/docs/notifications
