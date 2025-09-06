# Laravel Products CRUD Application

## نظرة عامة
تطبيق Laravel لإدارة المنتجات مع عمليات CRUD كاملة (إنشاء، قراءة، تحديث، حذف). هذا المشروع يوضح كيفية بناء تطبيق ويب بسيط باستخدام Laravel Framework.

## المميزات
- ✅ عرض قائمة المنتجات
- ✅ إضافة منتج جديد
- ✅ عرض تفاصيل المنتج
- ✅ تعديل المنتج
- ✅ حذف المنتج
- ✅ واجهة مستخدم بسيطة وواضحة
- ✅ التحقق من صحة البيانات (Validation)
- ✅ رسائل نجاح وخطأ

## متطلبات النظام
- PHP >= 8.2
- Composer
- Laravel 12.x
- SQLite (أو أي قاعدة بيانات أخرى مدعومة من Laravel)

## التثبيت والتشغيل

### 1. استنساخ المشروع
```bash
git https://github.com/MazenGaafer/laravel-CRUD-operation-.git

```

### 2. تثبيت التبعيات
```bash
composer install
```

### 3. إعداد متغيرات البيئة
```bash
cp .env.example .env
php artisan key:generate
```

### 4. إعداد قاعدة البيانات
```bash
# إنشاء قاعدة البيانات SQLite
touch database/database.sqlite

# تشغيل المايجريشن
php artisan migrate

# (اختياري) إضافة بيانات تجريبية
php artisan db:seed
```

### 5. تشغيل الخادم
```bash
php artisan serve
```

سيكون التطبيق متاحاً على: `http://localhost:8000`

## هيكل المشروع

```
laravel-products-crud/
├── app/
│   ├── Http/Controllers/
│   │   └── ProductController.php    # تحكم في عمليات المنتجات
│   └── Models/
│       └── Product.php              # نموذج المنتج
├── database/
│   ├── migrations/
│   │   └── create_products_table.php
│   └── seeders/
│       └── ProductSeeder.php
├── resources/views/
│   ├── layout.blade.php             # التخطيط الأساسي
│   └── products/
│       ├── index.blade.php          # صفحة عرض المنتجات
│       ├── create.blade.php         # صفحة إضافة منتج
│       ├── show.blade.php           # صفحة تفاصيل المنتج
│       └── edit.blade.php           # صفحة تعديل المنتج
└── routes/
    └── web.php                      # مسارات التطبيق
```

## المسارات المتاحة

| الطريقة | المسار | الوصف |
|---------|--------|-------|
| GET | `/` | إعادة توجيه إلى صفحة المنتجات |
| GET | `/products` | عرض قائمة المنتجات |
| GET | `/products/create` | عرض فورم إضافة منتج |
| POST | `/products` | حفظ منتج جديد |
| GET | `/products/{id}` | عرض تفاصيل منتج |
| GET | `/products/{id}/edit` | عرض فورم تعديل منتج |
| PUT/PATCH | `/products/{id}` | تحديث منتج |
| DELETE | `/products/{id}` | حذف منتج |

## نموذج البيانات

### Product
- `id` - المعرف الفريد
- `name` - اسم المنتج (مطلوب)
- `description` - وصف المنتج (مطلوب)
- `price` - سعر المنتج (مطلوب، رقم)
- `created_at` - تاريخ الإنشاء
- `updated_at` - تاريخ آخر تحديث

## التقنيات المستخدمة

- **Laravel 12.x** - إطار عمل PHP
- **Blade Templates** - محرك القوالب
- **Eloquent ORM** - للتعامل مع قاعدة البيانات
- **SQLite** - قاعدة البيانات
- **Bootstrap** - للتصميم (اختياري)

## المساهمة

نرحب بمساهماتكم! يرجى اتباع الخطوات التالية:

1. Fork المشروع
2. إنشاء فرع للميزة الجديدة (`git checkout -b feature/AmazingFeature`)
3. Commit التغييرات (`git commit -m 'Add some AmazingFeature'`)
4. Push إلى الفرع (`git push origin feature/AmazingFeature`)
5. فتح Pull Request

## الترخيص

هذا المشروع مرخص تحت رخصة MIT - راجع ملف [LICENSE](LICENSE) للتفاصيل.

## المؤلف

تم إنشاء هذا المشروع بواسطة [MAZEN GAAFER](https://github.com/MazenGaafer)

## الدعم

إذا واجهت أي مشاكل أو لديك أسئلة، يرجى فتح [issue](https://github.com/MazenGaafer/laravel-CRUD-operation-/issues) جديد.

---

**ملاحظة**: هذا المشروع مخصص لأغراض التعلم والتطوير. يمكن استخدامه كأساس لمشاريع أكبر وأكثر تعقيداً.