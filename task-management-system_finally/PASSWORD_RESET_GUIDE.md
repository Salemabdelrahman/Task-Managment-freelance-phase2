# 🔐 دليل إعادة تعيين كلمة المرور

## 🎯 المشكلة
العميل غيّر كلمة المرور ونسيها!

---

## ✅ الحل السريع (3 خطوات)

### 1️⃣ ارفع ملف إعادة التعيين

**ارفع:**
```
api-files/reset-password.php → anjz1.com/api/reset-password.php
```

### 2️⃣ افتح الرابط

```
https://anjz1.com/api/reset-password.php?key=task-management-2025
```

### 3️⃣ اختر المستخدم وأدخل الباسورد الجديد

- اختر المستخدم من القائمة
- أدخل الباسورد الجديد (مثلاً: `admin123`)
- اضغط "Reset Password"

---

## 📋 الملفات المساعدة

### 1️⃣ عرض جميع المستخدمين

**ارفع:**
```
api-files/show-users.php → anjz1.com/api/show-users.php
```

**افتح:**
```
https://anjz1.com/api/show-users.php?key=task-management-2025
```

**سيعرض:**
- جميع المستخدمين
- الأسماء والإيميلات
- الأدوار (Admin/User/Viewer)

---

### 2️⃣ إعادة تعيين الباسورد

**ارفع:**
```
api-files/reset-password.php → anjz1.com/api/reset-password.php
```

**افتح:**
```
https://anjz1.com/api/reset-password.php?key=task-management-2025
```

**سيظهر:**
- نموذج لاختيار المستخدم
- إدخال الباسورد الجديد
- زر إعادة التعيين

---

## 🔐 إعادة تعيين الباسوردات الافتراضية

### Admin
- **Email:** `admin@example.com`
- **Password:** `admin`

### User
- **Email:** `ahmed@example.com`
- **Password:** `password`

### Viewer
- **Email:** `viewer@example.com`
- **Password:** `viewer`

---

## 📝 كيفية استخدام reset-password.php

### الطريقة 1: عبر النموذج (الأسهل)

1. افتح: `https://anjz1.com/api/reset-password.php?key=task-management-2025`
2. اختر المستخدم من القائمة المنسدلة
3. أدخل الباسورد الجديد
4. اضغط "Reset Password"
5. ✅ تم!

### الطريقة 2: عبر الكود مباشرة

إذا كنت تريد تعديل الملف يدوياً:

**افتح:** `reset-password.php`

**ابحث عن:**
```php
// To reset specific user, uncomment these lines:
// $user = \App\Models\User::where('email', 'admin@example.com')->first();
// $user->password = bcrypt('admin123');
// $user->save();
```

**عدّل على:**
```php
$user = \App\Models\User::where('email', 'admin@example.com')->first();
$user->password = bcrypt('admin123');
$user->save();
echo "Password reset for: {$user->email}";
```

---

## ⚠️ تحذيرات مهمة

### 🔒 الأمان

**⚠️ بعد الانتهاء:**
1. **احذف `reset-password.php` فوراً!**
2. **احذف `show-users.php` فوراً!**
3. لا تتركهم على السيرفر!

### 🔑 الباسوردات

- استخدم باسورد قوي
- أخبر العميل بالباسورد الجديد
- اطلب منه تغيير الباسورد من الداخل

---

## 🚀 سيناريو الاستخدام الكامل

```
1. ارفع reset-password.php
   ↓
2. افتح: anjz1.com/api/reset-password.php?key=task-management-2025
   ↓
3. اختر admin@example.com
   ↓
4. أدخل الباسورد: admin123
   ↓
5. اضغط "Reset Password"
   ↓
6. ✅ تم التغيير!
   ↓
7. جرّب الدخول: https://anjz1.com/
   ↓
8. Email: admin@example.com
   Password: admin123
   ↓
9. ✅ نجح الدخول!
   ↓
10. احذف reset-password.php من السيرفر!
```

---

## 🎯 ملخص سريع

| الملف | الوظيفة | الرابط |
|------|---------|--------|
| `show-users.php` | عرض المستخدمين | `anjz1.com/api/show-users.php?key=task-management-2025` |
| `reset-password.php` | إعادة تعيين الباسورد | `anjz1.com/api/reset-password.php?key=task-management-2025` |

---

## ✅ الخطوات المطلوبة الآن

1. **ارفع** `reset-password.php` إلى `anjz1.com/api/`
2. **افتح** الرابط في المتصفح
3. **اختر** المستخدم وأدخل الباسورد
4. **اضغط** Reset Password
5. **احذف** الملف من السيرفر

**⏱️ الوقت المتوقع: دقيقة واحدة!**

---

**جاهز؟ ارفع الملف واتبع الخطوات! 🚀**
