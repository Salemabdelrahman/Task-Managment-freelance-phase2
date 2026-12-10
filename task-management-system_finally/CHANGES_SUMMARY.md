# 📋 ملخص التعديلات المطلوبة

## ✅ التعديلات التي تم تنفيذها:

### 1️⃣ **عرض اسم المستخدم في التعليقات**

**المشكلة:** كان يظهر "مستخدم" بدلاً من اسم الشخص الحقيقي

**الحل:** 
- تم تعديل `frontend/js/tasks.js` (السطر 501)
- الآن يعرض `comment.author` بدلاً من `comment.user?.name`

**الملف المعدل:**
- ✅ `frontend/js/tasks.js`

---

### 2️⃣ **إضافة رفع الملفات**

**المطلوب:** إضافة زر لرفع ملفات داخل تفاصيل المهمة

**الحل:**
- تم إضافة UI لرفع الملفات في تفاصيل المهمة
- تم إضافة زر "رفع ملف" مع input file
- تم إضافة function `uploadTaskFiles()` في Frontend
- تم إضافة method `uploadFiles()` في Backend
- تم إضافة route `/api/v1/tasks/{id}/files` في Backend

**الملفات المعدلة:**
- ✅ `frontend/js/tasks.js` (إضافة UI + function)
- ✅ `backend/app/Http/Controllers/Api/V1/TaskController.php` (إضافة method)
- ✅ `backend/routes/api.php` (إضافة route)

---

### 3️⃣ **تحديد خيارات الحالة للموظف**

**المطلوب:** 3 خيارات فقط للموظف (تحت الإجراء - تم التمكين - اعتذار)

**الحل:**
- تم تعديل select تحديث الحالة
- الأدمن يرى جميع الخيارات (6 خيارات)
- الموظف يرى 3 خيارات فقط:
  - `in_progress` → تحت الإجراء
  - `done` → تم التمكين
  - `rejected` → اعتذار

**الملف المعدل:**
- ✅ `frontend/js/tasks.js` (السطر 473-484)

---

### 4️⃣ **إصلاح خطأ 422 عند تحديث الحالة**

**المشكلة:** خطأ 422 عند تحديث الحالة من قبل الموظف

**السبب:** Backend كان يقبل فقط 4 حالات (todo, in_progress, done, blocked)

**الحل:**
- تم تحديث `UpdateTaskRequest.php`
- الآن يقبل 7 حالات: `todo`, `assigned`, `in_progress`, `pending_approval`, `done`, `rejected`, `blocked`

**الملف المعدل:**
- ✅ `backend/app/Http/Requests/UpdateTaskRequest.php` (السطر 20)

---

### 5️⃣ **مشكلة الإيميل**

**الحالة:** تم تأجيلها حسب طلب العميل

---

## 📦 الملفات التي يجب رفعها على السيرفر:

### Frontend:
```
frontend/js/tasks.js → anjz1.com/js/tasks.js
```

### Backend:
```
backend/app/Http/Controllers/Api/V1/TaskController.php → السيرفر
backend/app/Http/Requests/UpdateTaskRequest.php → السيرفر
backend/routes/api.php → السيرفر
```

---

## 🔧 خطوات التطبيق على السيرفر:

### 1️⃣ رفع ملفات Frontend

```
ارفع: frontend/js/tasks.js
إلى: anjz1.com/js/tasks.js
```

### 2️⃣ رفع ملفات Backend

```
ارفع الملفات التالية:
- backend/app/Http/Controllers/Api/V1/TaskController.php
- backend/app/Http/Requests/UpdateTaskRequest.php
- backend/routes/api.php
```

إلى المسارات المقابلة على السيرفر:
```
/home/cs049uq49nlc/anjz1.com/backend/app/Http/Controllers/Api/V1/TaskController.php
/home/cs049uq49nlc/anjz1.com/backend/app/Http/Requests/UpdateTaskRequest.php
/home/cs049uq49nlc/anjz1.com/backend/routes/api.php
```

### 3️⃣ مسح Cache على السيرفر

**افتح:**
```
https://anjz1.com/api/clear-all-cache.php?key=task-management-2025
```

**أو عبر SSH:**
```bash
cd /home/cs049uq49nlc/anjz1.com/backend
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

### 4️⃣ إنشاء مجلد للملفات المرفوعة (مهم!)

**عبر SSH:**
```bash
cd /home/cs049uq49nlc/anjz1.com/backend
mkdir -p storage/app/public/task_files
chmod -R 775 storage/app/public/task_files
php artisan storage:link
```

**أو يدوياً:**
- أنشئ مجلد: `/home/cs049uq49nlc/anjz1.com/backend/storage/app/public/task_files`
- اضبط الصلاحيات: 775

---

## ✅ الاختبارات المطلوبة:

### 1. اختبار اسم المستخدم في التعليقات
- ✅ افتح مهمة
- ✅ أضف تعليق
- ✅ تأكد أن اسم المستخدم يظهر بشكل صحيح

### 2. اختبار رفع الملفات
- ✅ افتح مهمة
- ✅ اضغط "رفع ملف"
- ✅ اختر ملف وارفعه
- ✅ تأكد أن الملف يظهر في قائمة الملفات
- ✅ حاول تحميل الملف

### 3. اختبار خيارات الحالة
- ✅ سجل دخول كمدير → يجب أن ترى 6 خيارات
- ✅ سجل دخول كموظف → يجب أن ترى 3 خيارات فقط
  - تحت الإجراء
  - تم التمكين
  - اعتذار

### 4. اختبار تحديث الحالة
- ✅ سجل دخول كموظف
- ✅ افتح مهمة مُكلف بها
- ✅ غير الحالة
- ✅ اضغط "تحديث"
- ✅ يجب أن يتم التحديث بنجاح بدون خطأ 422

---

## 🐛 إذا حدثت مشاكل:

### مشكلة: رفع الملفات لا يعمل

**الحل:**
1. تأكد من وجود مجلد `storage/app/public/task_files`
2. تأكد من الصلاحيات (775)
3. شغّل `php artisan storage:link`

### مشكلة: خطأ 422 عند تحديث الحالة

**الحل:**
1. تأكد من رفع `UpdateTaskRequest.php`
2. امسح cache: `php artisan cache:clear`
3. امسح config: `php artisan config:clear`

### مشكلة: التعليقات لا تعرض الاسم

**الحل:**
1. تأكد من رفع `tasks.js` المحدث
2. امسح cache المتصفح (Ctrl+Shift+Delete)
3. أعد تحميل الصفحة (Ctrl+F5)

---

## 📊 ملخص التغييرات في الكود:

### Frontend (tasks.js):

1. **السطر 501:** تغيير عرض اسم المستخدم
```javascript
// قبل:
<strong>${escapeHtml(comment.user?.name || 'مستخدم')}</strong>

// بعد:
<strong>${escapeHtml(comment.author || comment.user?.name || 'مستخدم')}</strong>
```

2. **السطر 558-566:** إضافة UI لرفع الملفات
```javascript
${canEdit ? `
<div>
    <input type="file" class="form-control form-control-sm" id="taskFileInput" multiple>
    <button class="btn btn-sm btn-primary w-100 mt-2" id="uploadFileBtn">
        <i class="fas fa-upload me-1"></i>
        رفع ملف
    </button>
</div>
` : ''}
```

3. **السطر 473-484:** تحديد خيارات الحالة حسب الدور
```javascript
${auth.isAdmin() ? `
    // 6 خيارات للأدمن
` : `
    // 3 خيارات للموظف
`}
```

4. **السطر 650-662:** إضافة event listener لرفع الملفات
```javascript
const uploadFileBtn = replaceListener('uploadFileBtn') || document.getElementById('uploadFileBtn');
if (uploadFileBtn) {
    uploadFileBtn.addEventListener('click', async function() {
        const fileInput = document.getElementById('taskFileInput');
        if (fileInput && fileInput.files.length > 0) {
            await uploadTaskFiles(resolvedTaskId, fileInput.files);
            fileInput.value = '';
        }
    });
}
```

5. **السطر 671-697:** إضافة function uploadTaskFiles
```javascript
async function uploadTaskFiles(taskId, files) {
    // ... الكود الكامل في الملف
}
```

### Backend:

1. **UpdateTaskRequest.php - السطر 20:**
```php
// قبل:
'status' => ['sometimes','in:todo,in_progress,done,blocked'],

// بعد:
'status' => ['sometimes','in:todo,assigned,in_progress,pending_approval,done,rejected,blocked'],
```

2. **TaskController.php - السطر 219-257:** إضافة method uploadFiles
```php
public function uploadFiles(string $id, Request $request)
{
    // ... الكود الكامل في الملف
}
```

3. **routes/api.php - السطر 47:** إضافة route
```php
Route::post('tasks/{id}/files', [TaskController::class, 'uploadFiles']);
```

---

## ✅ الخلاصة:

**تم تنفيذ 4 من 5 تعديلات:**
- ✅ 1. عرض اسم المستخدم في التعليقات
- ✅ 2. إضافة رفع الملفات
- ✅ 3. تحديد خيارات الحالة للموظف (3 خيارات)
- ✅ 4. إصلاح خطأ 422 عند تحديث الحالة
- ⏳ 5. مشكلة الإيميل (تم تأجيلها)

**جميع الملفات جاهزة للرفع على السيرفر! 🚀**
