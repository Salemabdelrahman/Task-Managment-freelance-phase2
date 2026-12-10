# 🚀 نظام إدارة المهام - Task Management System

## 📁 هيكل المشروع

```
task-management-system/
├── frontend/           # Frontend (HTML/CSS/JS)
│   ├── index.html     # صفحة تسجيل الدخول
│   ├── dashboard.html # لوحة التحكم
│   ├── tasks.html     # إدارة المهام
│   ├── users.html     # إدارة الموظفين
│   ├── files.html     # مكتبة الملفات
│   ├── css/
│   │   └── style.css  # التنسيقات
│   ├── js/
│   │   ├── config.js  # الإعدادات
│   │   ├── auth.js    # المصادقة
│   │   ├── login.js   # صفحة Login
│   │   ├── dashboard.js
│   │   ├── tasks.js
│   │   ├── users.js
│   │   └── files.js
│   └── assets/        # الصور والملفات
│
└── backend/           # Backend (Laravel)
    ├── app/           # نسخ من المشروع الأصلي
    ├── config/
    ├── database/
    ├── routes/
    └── ...
```

## ⚙️ خطوات نسخ Backend يدوياً

نظراً لمشاكل في الأوامر، يرجى نسخ الملفات التالية يدوياً:

### من المجلد القديم إلى `backend/`:
```
✅ نسخ المجلدات التالية:
- app/
- bootstrap/
- config/
- database/
- public/
- resources/
- routes/
- storage/
- tests/

✅ نسخ الملفات التالية:
- .env.example
- .htaccess
- artisan
- composer.json
- composer.lock
- phpunit.xml
- README.md (الخاص بـ Laravel)

❌ لا تنسخ:
- node_modules/
- components/
- lib/
- .next/
- package.json
- tsconfig.json
- next.config.ts
```

## 🔧 إعداد Backend

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

## 🌐 إعداد Frontend

1. افتح `frontend/js/config.js`
2. تأكد من `BASE_URL` يشير لـ Laravel:
   ```javascript
   BASE_URL: 'http://localhost:8000/api/v1'
   ```

3. افتح `frontend/index.html` في المتصفح

## 📝 الحسابات التجريبية

- **المدير:** admin@example.com / admin
- **الموظف:** ahmed@example.com / password
- **المشاهد:** viewer@example.com / viewer

## ✅ الصفحات المكتملة

- [x] Login Page (index.html)
- [ ] Dashboard (قيد الإنشاء)
- [ ] Tasks Management (قيد الإنشاء)
- [ ] Users Management (قيد الإنشاء)
- [ ] Files Library (قيد الإنشاء)

## 🎯 التقدم

**المرحلة 1:** ✅ صفحة Login مكتملة
**المرحلة 2:** 🔄 جاري العمل على Dashboard
**المرحلة 3-5:** ⏳ قريباً

---

**آخر تحديث:** 2025-10-14
