# 🚀 Task Management System - نظام إدارة المهام

[![Status](https://img.shields.io/badge/Status-Production%20Ready-success)](.)
[![Laravel](https://img.shields.io/badge/Laravel-12-red)](https://laravel.com)
[![Next.js](https://img.shields.io/badge/Next.js-15-black)](https://nextjs.org)
[![License](https://img.shields.io/badge/License-MIT-blue)](.)

نظام شامل لإدارة المهام والموظفين مبني بتقنيات حديثة (Next.js + Laravel + MySQL).

---

## ✨ المميزات

- ✅ **إدارة المهام الكاملة** - إنشاء، تحديث، حذف، وتتبع المهام
- ✅ **نظام صلاحيات متعدد** - Admin, User, Viewer
- ✅ **رفع الملفات** - إدارة الملفات المرتبطة بالمهام
- ✅ **الإشعارات** - نظام إشعارات فوري
- ✅ **لوحة تحكم تفاعلية** - إحصائيات وتقارير شاملة
- ✅ **واجهة عربية كاملة** - دعم RTL
- ✅ **تصميم متجاوب** - يعمل على جميع الأجهزة

---

## 🛠️ التقنيات

**Frontend:** Next.js 15, React 19, TypeScript, Tailwind CSS v4, Zustand, TanStack Query  
**Backend:** Laravel 12, MySQL, Sanctum, Spatie Permission  
**UI:** shadcn/ui, Lucide Icons

---

## ⚡ البدء السريع (5 دقائق)

### 1. Backend Setup
```bash
cd backend-laravel
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

### 2. Frontend Setup
```bash
npm install
echo NEXT_PUBLIC_API_BASE_URL=http://localhost:8000/api > .env.local
npm run dev
```

### 3. تسجيل الدخول
افتح http://localhost:3000 واستخدم:
- **Admin:** admin@example.com / admin
- **User:** ahmed@example.com / password
- **Viewer:** viewer@example.com / viewer

---

## 📚 التوثيق الكامل

- ⚡ **[QUICK_DEPLOYMENT_GUIDE.md](QUICK_DEPLOYMENT_GUIDE.md)** - دليل الرفع السريع (10 دقائق)
- 🚀 **[CPANEL_DEPLOYMENT.md](CPANEL_DEPLOYMENT.md)** - دليل الرفع الكامل على cPanel + Vercel
- 📋 **[DEPLOYMENT_STEPS.md](DEPLOYMENT_STEPS.md)** - خطوات النشر التفصيلية

---

## 🔐 الصلاحيات

| الدور | الصلاحيات |
|------|-----------|
| **Admin** | إدارة كاملة للنظام |
| **User** | عرض وتحديث المهام المسندة |
| **Viewer** | عرض الإحصائيات فقط |

---

## 📊 الحالة

✅ **Production Ready** - جاهز للاستخدام الفعلي

- ✅ 9 مشاكل حرجة تم إصلاحها
- ✅ تكامل كامل بين Frontend و Backend
- ✅ قاعدة بيانات جاهزة مع بيانات تجريبية
- ✅ توثيق شامل (6 ملفات)
- ✅ أمان محسّن (Policies, Validation, Sanctum)
- ✅ أداء محسّن (Caching, Eager Loading)

---

## 🤝 المساهمة

المساهمات مرحب بها! راجع [CONTRIBUTING.md](CONTRIBUTING.md) للتفاصيل.

---

## 📄 الترخيص

MIT License - راجع [LICENSE](LICENSE) للتفاصيل.

---

**آخر تحديث:** 2025-10-04  
**الحالة:** ✅ مكتمل ومراجع بالكامل
