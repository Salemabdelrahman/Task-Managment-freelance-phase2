# 📦 قائمة الملفات للرفع - الدفعة النهائية

## 🔴 مهم جداً: ابدأ بقاعدة البيانات أولاً!

---

## 🗄️ الخطوة 0: إصلاح قاعدة البيانات (قبل كل شيء!)

### الملف: `fix_database.sql`

**الطريقة:**
1. افتح phpMyAdmin
2. اختر قاعدة البيانات: `cs049uq49nlc_task_db`
3. اضغط على تبويب "SQL"
4. انسخ محتوى الملف `fix_database.sql` والصقه
5. اضغط "تنفيذ" أو "Go"

**أو:**
- ارفع الملف `fix_database.sql` مباشرة عبر phpMyAdmin → Import

---

## 📁 Backend Files (3 ملفات)

### 1. Task.php
**من:**
```
backend/app/Models/Task.php
```
**إلى:**
```
/home/cs049uq49nlc/anjz1.com/backend/app/Models/Task.php
```
**التعديل:** إضافة `files` في fillable و casts

---

### 2. TaskController.php
**من:**
```
backend/app/Http/Controllers/Api/V1/TaskController.php
```
**إلى:**
```
/home/cs049uq49nlc/anjz1.com/backend/app/Http/Controllers/Api/V1/TaskController.php
```
**التعديل:** 
- إصلاح uploadFiles
- إصلاح update
- إضافة sendTaskNotification
- Try-catch للأخطاء

---

### 3. Migration (اختياري - للنسخ الاحتياطي)
**من:**
```
backend/database/migrations/2025_10_23_000001_fix_tasks_table_columns.php
```
**إلى:**
```
/home/cs049uq49nlc/anjz1.com/backend/database/migrations/2025_10_23_000001_fix_tasks_table_columns.php
```
**ملاحظة:** يمكن استخدام هذا الملف كبديل للـ SQL إذا كان لديك صلاحية SSH

---

## 🌐 Frontend Files (6 ملفات)

### 1. notifications.js (ملف جديد!)
**من:**
```
frontend/js/notifications.js
```
**إلى:**
```
anjz1.com/js/notifications.js
```
**الوظيفة:** إدارة الإشعارات في جميع الصفحات

---

### 2. tasks.js
**من:**
```
frontend/js/tasks.js
```
**إلى:**
```
anjz1.com/js/tasks.js
```
**التعديل:** 
- إصلاح uploadTaskFiles
- تحسين error handling

---

### 3. dashboard.html
**من:**
```
frontend/dashboard.html
```
**إلى:**
```
anjz1.com/dashboard.html
```
**التعديل:** إضافة script notifications.js

---

### 4. tasks.html
**من:**
```
frontend/tasks.html
```
**إلى:**
```
anjz1.com/tasks.html
```
**التعديل:** إضافة script notifications.js

---

### 5. users.html
**من:**
```
frontend/users.html
```
**إلى:**
```
anjz1.com/users.html
```
**التعديل:** 
- إضافة قسم الإشعارات في header
- إضافة script notifications.js

---

### 6. files.html
**من:**
```
frontend/files.html
```
**إلى:**
```
anjz1.com/files.html
```
**التعديل:** 
- إضافة قسم الإشعارات في header
- إضافة script notifications.js

---

## 📋 جدول سريع:

| الملف | النوع | المسار | الأولوية |
|-------|------|--------|----------|
| `fix_database.sql` | SQL | phpMyAdmin | 🔴 حرج |
| `Task.php` | Backend | backend/app/Models/ | 🔴 حرج |
| `TaskController.php` | Backend | backend/app/Http/Controllers/Api/V1/ | 🔴 حرج |
| `notifications.js` | Frontend | js/ | 🔴 حرج |
| `tasks.js` | Frontend | js/ | 🟡 مهم |
| `dashboard.html` | Frontend | / | 🟡 مهم |
| `tasks.html` | Frontend | / | 🟡 مهم |
| `users.html` | Frontend | / | 🟡 مهم |
| `files.html` | Frontend | / | 🟡 مهم |
| `Migration` | Backend | backend/database/migrations/ | ⚪ اختياري |

---

## 🔄 الترتيب الصحيح:

```
1. 🗄️ شغّل fix_database.sql
2. 📤 ارفع Backend (3 ملفات)
3. 📤 ارفع Frontend (6 ملفات)
4. 🧹 امسح Cache Backend
5. 🧹 امسح Cache Frontend
6. ✅ اختبر
```

---

## 🧹 Cache Clearing:

### Backend:
```
https://anjz1.com/api/clear-all-cache.php?key=task-management-2025
```

### Frontend:
```
Ctrl + Shift + Delete
ثم
Ctrl + F5
```

---

## ✅ قائمة التحقق:

### قبل الرفع:
- [ ] أخذت نسخة احتياطية من قاعدة البيانات
- [ ] أخذت نسخة احتياطية من الملفات

### أثناء الرفع:
- [ ] شغّلت fix_database.sql
- [ ] رفعت 3 ملفات Backend
- [ ] رفعت 6 ملفات Frontend
- [ ] مسحت Cache

### بعد الرفع:
- [ ] اختبرت رفع الملفات
- [ ] اختبرت تحديث الحالة
- [ ] اختبرت الإشعارات
- [ ] تحققت من Console (F12)
- [ ] تحققت من laravel.log

---

## 🐛 إذا واجهت مشكلة:

### المشكلة: لا يزال خطأ 500
**الحل:**
```
1. تحقق من backend/storage/logs/laravel.log
2. تأكد من تشغيل fix_database.sql
3. تأكد من رفع جميع الملفات
4. امسح cache مرة أخرى
```

### المشكلة: الإشعارات لا تظهر
**الحل:**
```
1. تأكد من رفع notifications.js
2. تأكد من رفع جميع ملفات HTML
3. امسح cache المتصفح (Ctrl+Shift+Delete)
4. افتح Console (F12) وتحقق من الأخطاء
```

---

## 📞 للمساعدة:

إذا واجهت أي مشكلة:
1. افتح Console المتصفح (F12)
2. انسخ الأخطاء
3. افتح `backend/storage/logs/laravel.log`
4. انسخ آخر الأخطاء
5. أرسلها لي

---

**جميع الملفات جاهزة في المجلد! ابدأ الآن! 🚀**
