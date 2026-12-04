# FCMS — Foreign Currency Management System

**English summary.** A platform that connects a central bank, commercial banks and licensed exchange companies to manage the sale of foreign currency to individuals. Each party gets its own dashboard and role-based workflow:

- **Central bank:** publishes exchange rates, monitors activity and gives final approval on sales.
- **Commercial banks:** reserve the dinar equivalent, fund exchange-company accounts and notify the central bank.
- **Exchange companies:** enter daily contracts and serve citizens (cash, transfers, card top-ups).
- **Citizens:** book with an exchange company by rate and service type.

**Stack:** Laravel · Vue 3 · Inertia.js · REST API. Install steps and demo logins for every role are below (in Arabic).

Built by [Mohamed Ashaibi](https://ashaibi.com).

---

## FCMS — منصة الصرافة (ربط شركات الصرافة والمصارف)

نظام يربط **مصرف ليبيا المركزي (CBL)**، **المصارف التجارية**، و**شركات الصرافة** لتنظيم بيع النقد الأجنبي للأفراد (الأغراض الشخصية)، مبني بـ **Laravel** و **Vue 3** مع **Inertia.js**.

## هيكلية الأطراف

| الطرف | الدور |
|-------|--------|
| **CBL** | مصدر أسعار الصرف، مراقب عام، الموافقة النهائية على البيع |
| **المصارف التجارية** | حجز المعادل بالدينار، إيداع العملة في حسابات الصرافة، إشعار المركزي |
| **شركات الصرافة** | إدخال العقود اليومية، تنفيذ الخدمة للمواطن (نقداً / حوالات / شحن بطاقات) |
| **المواطن** | حجز من شركة صرافة حسب السعر ونوع الخدمة |

## تثبيت وتشغيل

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --force
php artisan db:seed --force
npm install --legacy-peer-deps
npm run build
php artisan serve
```

بيانات دخول افتراضية بعد الـ seed:

| الدور | البريد | كلمة المرور |
|--------|--------|-------------|
| مدير المركزي | cbl@fcms.local | password |
| مدير المصرف | bank@fcms.local | password |
| شركة الصرافة | exchange@fcms.local | password |
| مواطن | citizen@fcms.local | password |

## المسارات (Web)

- **تسجيل الدخول:** `/login`
- **المركزي:** `/cbl/dashboard` — عقود مجمدة، موافقة/رفض، أسعار الصرف `/cbl/rates`
- **المصرف:** `/bank/dashboard` — عقود مقدمة (حجز وإشعار CBL)، عقود مجمدة
- **شركة الصرافة:** `/exchange/dashboard` — عقود اليوم، إنشاء عقد، تقديم، `/exchange/contracts`, `/exchange/api-keys`
- **المواطن:** `/citizen/dashboard`، `/citizen/browse` — اختيار شركة (مرتبة حسب السعر)، حجز طلب

## ربط شركات الصرافة عبر API (توثيق CBL للأنظمة الداخلية)

الربط يتم بمفتاح **API Key** (من لوحة شركة الصرافة → مفاتيح الربط).

**المصادقة:** إما ترويسة `X-API-Key: <your_api_key>` أو `Authorization: Bearer <your_api_key>`.

### 1. إنشاء عقد جديد — النافذة الزمنية 1 (POST /contracts)

تقوم الشركة بإرسال عرض لبيع العملة الصعبة. بعد الإرسال تصبح حالة العقد **pending** ويقوم النظام بالتحقق من الرصيد وحجز القيمة المقابلة بالدينار.

**المدخلات:**

| الحقل | مطلوب | الوصف |
|--------|--------|--------|
| `cash_price` | نعم | سعر البيع نقداً (د.ل للوحدة) |
| `bank_transfer_price` | نعم | سعر البيع عبر التحويلات أو البطاقات |
| `amount` | نعم | إجمالي المبلغ بالعملة الأجنبية المعروض |
| `currency` | لا | افتراضي USD |
| `contract_date` | لا | افتراضي اليوم (YYYY-MM-DD) |

**الاستجابة:** `201 Created` مع `data.uuid` (المعرف الفريد — خزّنه لربطه بالعمليات اللاحقة) و`data.state = "pending"`.

```bash
curl -X POST "http://localhost:8000/api/v1/contracts" \
  -H "X-API-Key: fcms_xxxx..." \
  -H "Content-Type: application/json" \
  -d '{"cash_price": 5.25, "bank_transfer_price": 5.30, "amount": 10000}'
```

### 2. متابعة حالة العقود (GET /contracts)

**الفلاتر (استخدمها للـ Polling):**

- `filter[state]=pending` — عقود تنتظر موافقة المصرف التجاري
- `filter[state]=approved` — عقود موافق عليها ومتاحة للزبائن في منصة FCMS
- `filter[state]=frozen` — عقود مجمدة (المصرف حجز، بانتظار المركزي)
- `filter[state]=rejected` — عقود مرفوضة
- `filter[date]=YYYY-MM-DD` — تاريخ العقد
- `page` — رقم الصفحة (ترقيم)
- `per_page` — عدد النتائج في الصفحة (حد أقصى 100)

**الاستجابة:** تحتوي على `data`، `links` (first, last, prev, next)، و`meta` (current_page, last_page, total, per_page, ...).

```bash
curl -H "X-API-Key: fcms_xxxx..." "http://localhost:8000/api/v1/contracts?filter[state]=pending&page=1"
curl -H "Authorization: Bearer fcms_xxxx..." "http://localhost:8000/api/v1/contracts?filter[state]=approved&filter[date]=2024-02-08"
```

### 3. عرض عقد واحد (GET /contracts/{id|uuid})

يمكن استخدام المعرف الرقمي أو الـ **uuid** المُرجَع من POST.

```bash
curl -H "X-API-Key: fcms_xxxx..." "http://localhost:8000/api/v1/contracts/550e8400-e29b-41d4-a716-446655440000"
```

### 4. ملاحظات تقنية (للمطور)

- **التواريخ:** بصيغة YYYY-MM-DD. وحد التوقيت في نظامك مع توقيت المنصة لتجنب أخطاء النوافذ الزمنية.
- **الترقيم (Pagination):** استخدم `links` و`meta` والتعامل مع `page=1`, `page=2` عند كثرة العقود.
- **حالات العقد (state):** `draft` → `pending` (مقدم للمصرف) → `frozen` (محجوز) → `approved` أو `rejected`.

## متطلبات الربط الإدارية (من المستند)

1. **بيانات الدخول:** حساب مدير نظام بتفويض من المدير العام.
2. **اتفاقية NDA:** توقيع تعهد بعدم إفشاء البيانات.
3. **الرمز المصرفي (CBL Key):** شركة مسجلة ومفعلة لدى المركزي وحساب IBAN فعال.
4. **Static IP (موصى به):** للربط الآمن مع منظومة المركزي.

## التقنيات

- **Backend:** Laravel 12, Sanctum (للمستقبل)، Inertia (Server-side)
- **Frontend:** Vue 3, Inertia.js, Tailwind CSS, Vite
- **DB:** SQLite (للتطوير) — يمكن استبداله بـ MySQL/PostgreSQL في الإنتاج
