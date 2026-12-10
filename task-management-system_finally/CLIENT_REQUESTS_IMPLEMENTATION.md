# ✅ تنفيذ طلبات العميل الجديدة

## 📋 الطلبات المنفذة:

### 1️⃣ إصلاح الإشعارات في Dashboard
**المشكلة:** الإشعارات لا تظهر مباشرة في صفحة لوحة التحكم، بل بعد 10 ثواني

**الحل:**
```javascript
// في dashboard.js
// تحميل الإشعارات فوراً
if (typeof loadNotifications === 'function') {
    loadNotifications();
}
```

**النتيجة:** الإشعارات تظهر فوراً عند فتح صفحة Dashboard ✅

---

### 2️⃣ إضافة زر حذف الملف
**المطلوب:** زر حذف بجانب زر التنزيل للملفات المرفقة

**التنفيذ:**

#### Backend:
```php
// TaskController.php - دالة جديدة
public function deleteFile(string $id, Request $request)
{
    // فحص الصلاحيات
    // فحص إذا المهمة submitted
    // حذف الملف من storage
    // تحديث task->files
}
```

```php
// routes/api.php
Route::delete('tasks/{id}/files', [TaskController::class, 'deleteFile']);
```

#### Frontend:
```javascript
// tasks.js
<button class="btn btn-sm btn-outline-danger delete-file-btn">
    <i class="fas fa-trash"></i>
</button>

async function deleteTaskFile(taskId, fileId) {
    await axios.delete(`/tasks/${taskId}/files`, {
        data: { fileId: fileId }
    });
}
```

**النتيجة:** المدير والموظف يمكنهم حذف الملفات ✅

---

### 3️⃣ زر "إرسال المهمة" + نظام الإغلاق
**المطلوب:** 
- الموظف يضغط "إرسال المهمة" بعد تحويلها لـ "تم التنفيذ"
- المهمة تُغلق ولا يمكن التعديل عليها
- المدير فقط يمكنه إعادة فتحها بتغيير الحالة لـ "تحت الإجراء"

#### التنفيذ:

##### Database:
```sql
ALTER TABLE tasks 
ADD COLUMN submitted BOOLEAN DEFAULT FALSE,
ADD COLUMN submitted_at DATETIME NULL,
ADD COLUMN submitted_by BIGINT UNSIGNED NULL;
```

##### Backend:
```php
// Task Model
protected $fillable = [..., 'submitted', 'submitted_at', 'submitted_by'];
protected $casts = ['submitted' => 'boolean', ...];

// TaskController - submitTask()
public function submitTask(string $id, Request $request)
{
    // فقط الموظف المُسند له يمكنه الإرسال
    // المهمة يجب أن تكون done
    // تحديث submitted = true
    // إرسال إشعار للمدير
}

// في update(), addComment(), uploadFiles()
if ($task->submitted && !$user->hasRole('admin')) {
    return response()->json(['message' => 'المهمة مُرسلة ومغلقة'], 403);
}

// في update() - إعادة الفتح
if ($user->hasRole('admin') && $data['status'] === 'in_progress' && $task->submitted) {
    $task->submitted = false;
}
```

```php
// routes/api.php
Route::post('tasks/{id}/submit', [TaskController::class, 'submitTask']);
```

##### Frontend:
```javascript
// tasks.js
const isSubmitted = task.submitted || false;
const canEdit = isAdmin || (isAssignee && !isSubmitted);

// زر الإرسال - يظهر فقط للموظف
${isAssignee && !isAdmin && !isSubmitted && task.status === 'done' ? `
<button id="submitTaskBtn">
    <i class="fas fa-paper-plane"></i>
    إرسال المهمة وإغلاقها
</button>
` : ''}

// إشعار للمهمة المُرسلة
${isSubmitted ? `
<div class="alert alert-info">
    <i class="fas fa-lock"></i>
    المهمة مُرسلة ومغلقة
</div>
` : ''}

async function submitTask(taskId) {
    await axios.post(`/tasks/${taskId}/submit`);
}
```

**النتيجة:**
```
✅ الموظف يمكنه إرسال المهمة بعد تحويلها لـ done
✅ بعد الإرسال: لا تعليق، لا رفع ملفات، لا تغيير حالة
✅ المدير يمكنه:
   - رؤية المهمة المُرسلة
   - التعليق والتعديل عليها
   - إعادة فتحها بتغيير الحالة لـ in_progress
✅ بعد إعادة الفتح: الموظف يمكنه التعديل مرة أخرى
```

---

## 📦 الملفات المعدلة:

### Backend (4 ملفات):
```
1. backend/app/Http/Controllers/Api/V1/TaskController.php
   ✅ فحص submitted في update, addComment, uploadFiles
   ✅ إعادة فتح المهمة للمدير
   ✅ submitTask() - دالة جديدة
   ✅ deleteFile() - دالة جديدة

2. backend/app/Models/Task.php
   ✅ إضافة submitted, submitted_at, submitted_by

3. backend/app/Http/Resources/TaskResource.php
   ✅ إرجاع submitted, submittedAt, submittedBy

4. backend/routes/api.php
   ✅ Route::delete('tasks/{id}/files', ...)
   ✅ Route::post('tasks/{id}/submit', ...)
```

### Frontend (2 ملفات):
```
1. frontend/js/dashboard.js
   ✅ تحميل فوري للإشعارات

2. frontend/js/tasks.js
   ✅ منطق canEdit جديد (فحص submitted)
   ✅ زر حذف الملف
   ✅ زر إرسال المهمة
   ✅ إشعار المهمة المُرسلة
   ✅ deleteTaskFile() - دالة جديدة
   ✅ submitTask() - دالة جديدة
```

### Database (1 ملف):
```
1. backend/database/migrations/add_submitted_to_tasks.sql
   ✅ إضافة حقول submitted
```

---

## 🔄 السيناريو الكامل:

### خطوة 1: الموظف ينفذ المهمة
```
1. الموظف → يفتح المهمة
2. يضع الحالة "تحت الإجراء"
3. يضيف تعليقات
4. يرفع ملفات
5. عند الانتهاء → يغير الحالة إلى "تم التنفيذ"
```

### خطوة 2: الموظف يرسل المهمة
```
6. يظهر زر "إرسال المهمة وإغلاقها"
7. الموظف → يضغط الزر
8. رسالة تأكيد: "بعد الإرسال لن تتمكن من التعديل"
9. الموظف → يؤكد
10. المهمة تُغلق ✅
11. المدير يحصل على إشعار: "قام [الموظف] بإرسال المهمة وإغلاقها"
```

### خطوة 3: الموظف لا يمكنه التعديل
```
12. الموظف → يفتح المهمة مرة أخرى
13. يرى إشعار: "المهمة مُرسلة ومغلقة"
14. لا يوجد زر "إضافة تعليق" ❌
15. لا يوجد زر "رفع ملف" ❌
16. لا يوجد dropdown "تحديث الحالة" ❌
17. لو حاول عبر API → خطأ 403: "لا يمكن التعديل"
```

### خطوة 4: المدير يراجع
```
18. المدير → يفتح المهمة
19. يرى إشعار: "المهمة مُرسلة ومغلقة"
20. لكن المدير يمكنه:
    ✅ إضافة تعليق
    ✅ رفع ملف
    ✅ حذف ملف
    ✅ تغيير الحالة
```

### خطوة 5: المدير يطلب تعديل
```
21. المدير → يضيف تعليق: "الرجاء تعديل الملف X"
22. المدير → يغير الحالة إلى "تحت الإجراء"
23. النظام تلقائياً:
    - submitted = false ✅
    - submitted_at = null ✅
    - submitted_by = null ✅
24. الموظف يحصل على إشعار: "قام [المدير] بتحديث حالة المهمة"
```

### خطوة 6: الموظف يمكنه التعديل مرة أخرى
```
25. الموظف → يفتح المهمة
26. المهمة مفتوحة الآن ✅
27. يمكنه إضافة تعليق ✅
28. يمكنه رفع ملف ✅
29. يمكنه تغيير الحالة ✅
```

---

## 🛡️ الحماية:

### 1. فحص submitted في كل عملية تعديل:
```php
if ($task->submitted && !$user->hasRole('admin')) {
    return response()->json(['message' => 'المهمة مُرسلة ومغلقة'], 403);
}
```

### 2. شروط submitTask:
```php
- فقط الموظف المُسند له ✅
- المهمة يجب أن تكون done ✅
- لا يمكن الإرسال مرتين ✅
```

### 3. إعادة الفتح تلقائياً:
```php
if ($user->hasRole('admin') && $data['status'] === 'in_progress' && $task->submitted) {
    $task->submitted = false; // إعادة الفتح
}
```

---

## ✅ النتيجة النهائية:

| الدور | قبل الإرسال | بعد الإرسال |
|-------|-------------|-------------|
| **الموظف** | ✅ تعليق، رفع ملف، تغيير حالة | ❌ لا يمكن التعديل |
| **المدير** | ✅ كل شيء | ✅ كل شيء (بما فيها إعادة الفتح) |

### الإشعارات:
```
✅ تظهر فوراً في Dashboard
✅ تظهر فوراً في Tasks
✅ تظهر فوراً في Files
✅ تظهر فوراً في Users
```

### الملفات:
```
✅ زر حذف بجانب زر التنزيل
✅ المدير والموظف يمكنهم الحذف
✅ لو المهمة submitted، الموظف لا يمكنه الحذف
```

### المهمة المُرسلة:
```
✅ الموظف يرسلها عند الانتهاء
✅ تُغلق ولا يمكن التعديل
✅ المدير يمكنه المراجعة والتعديل
✅ المدير يمكنه إعادة فتحها
```

---

## 🚀 الملفات المطلوب رفعها:

### 1. قاعدة البيانات (تشغيل في phpMyAdmin):
```
backend/database/migrations/add_submitted_to_tasks.sql
```

### 2. Backend (4 ملفات):
```
1. backend/app/Http/Controllers/Api/V1/TaskController.php
2. backend/app/Models/Task.php
3. backend/app/Http/Resources/TaskResource.php
4. backend/routes/api.php
```

### 3. Frontend (2 ملفات):
```
1. frontend/js/dashboard.js
2. frontend/js/tasks.js
```

### بعد الرفع:
```
1. امسح Cache:
   https://anjz1.com/api/clear-all-cache.php?key=task-management-2025

2. Ctrl + Shift + Delete
3. Ctrl + F5
```

---

## 🎯 الاختبار:

### اختبار 1: الإشعارات في Dashboard
```
1. سجل دخول
2. افتح Dashboard
3. النتيجة: الإشعارات تظهر فوراً ✅
```

### اختبار 2: حذف الملف
```
1. افتح مهمة بها ملف
2. اضغط زر الحذف (سلة المهملات)
3. تأكيد
4. النتيجة: الملف يُحذف ✅
```

### اختبار 3: إرسال المهمة (موظف)
```
1. سجل دخول كموظف
2. افتح مهمة مسندة لك
3. غير الحالة إلى "تم التنفيذ"
4. اضغط "إرسال المهمة وإغلاقها"
5. حاول إضافة تعليق
6. النتيجة: لا يمكن التعديل ✅
```

### اختبار 4: إعادة فتح المهمة (مدير)
```
1. سجل دخول كمدير
2. افتح المهمة المُرسلة
3. غير الحالة إلى "تحت الإجراء"
4. اطلب من الموظف فتح المهمة
5. النتيجة: الموظف يمكنه التعديل ✅
```

---

**🎉 تم تنفيذ جميع طلبات العميل بنجاح! 💪**
