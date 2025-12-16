Customer Orders
مشروع Laravel بسيط لإدارة العملاء وطلبات الشراء مع عناصر الطلب، مبني بهدف التدرّب على:

تصميم قاعدة البيانات

العلاقات بين الجداول

استخدام Transactions و Model Events

المتطلبات

PHP 8.1 أو أعلى

Laravel 12

MySQL

قاعدة البيانات

يتكوّن المشروع من 3 جداول:

customers

name

phone (unique)

soft delete

orders

customer_id

status (pending, paid, canceled)

total (يُحسب تلقائيًا)

order_items

order_id

product_name

price

quantity

subtotal (يُحسب تلقائيًا)

الميزات

CRUD كامل للعملاء (مع Soft Delete)

إنشاء طلب مرتبط بعميل

إضافة / تعديل / حذف عناصر الطلب

حساب subtotal و total تلقائيًا باستخدام Model Events

استخدام Database Transactions عند إنشاء وتعديل الطلبات

استخدام Form Request Validation

استخدام Eloquent Relationships

طريقة التشغيل

تثبيت الحزم

composer install


إنشاء ملف البيئة

cp .env.example .env


ضبط بيانات قاعدة البيانات في .env

توليد المفتاح

php artisan key:generate


تنفيذ الـ migrations

php artisan migrate


تعبئة بيانات تجريبية (اختياري)

php artisan db:seed


تشغيل السيرفر

php artisan serve

أمثلة على الـ API Endpoints
إنشاء عميل
POST /api/customers

إنشاء طلب مع عناصره
POST /api/orders

عرض طلبات عميل
GET /api/customers/{id}/orders

إضافة عنصر لطلب
POST /api/order-items

ملاحظات مهمة

لا يمكن إدخال subtotal أو total يدويًا

يتم حساب القيم تلقائيًا من قاعدة البيانات

أي تعديل على عناصر الطلب يؤدي لتحديث total تلقائيًا

تم الاعتماد على Model Events بدل الحساب داخل الـ Controllers

ملاحظة تصميم

حقل items يُستخدم فقط داخل الـ request عند إنشاء الطلب
ولا يتم تخزينه داخل جدول orders،
بل يتم تخزين كل عنصر داخل جدول order_items.

تم التنفيذ باستخدام

Laravel 12– Eloquent ORM – MySQL

