# AIU Smart Store — WP2 Project
## مشروع إدارة متجر إلكتروني متعدد الفروع
### Arab International University — Web Programming 2 (2025–2026)

---

## Implemented Blocks / الكتل المنفذة

| Block | Module | Status |
|-------|--------|--------|
| Block 1 | Human Resources (HR) | ✅ Complete |
| Block 2 | Customer Management & Marketing | ✅ Complete |
| Block 3 | Store Branch Management | ✅ Complete |
| Block 5 | Product Management | ✅ Complete |

---

## Tech Stack
- **Laravel** (PHP Framework) · **MySQL** (STORE_DB) · **Blade** + **Bootstrap 5** + **jQuery**
- RESTful API (JSON) · Stored Procedures · Prepared Statements · Session Auth

---

## Quick Setup

```bash
# 1. Install
composer install && cp .env.example .env && php artisan key:generate

# 2. Set DB_DATABASE=STORE_DB in .env, then:
php artisan migrate --seed
php artisan storage:link

# 3. Import stored procedures (once)
mysql -u root -p STORE_DB < database/block2_stored_procedures.sql

# 4. Run
php artisan serve
```

**Login:** manager@example.com / password123  ·  employee@example.com / password123

---

## Block 2 — Customer Management & Marketing

All persons share the **`personal_information`** table (distinguished by FK nullability).

**Extra tables added for Block 2:**
`customer_types` · `customer_statuses` · `offers` · `offer_personal_information` · `marketing_assignments`

**Features:** AJAX grid search · photo upload · status change (manager) · delete via Stored Procedure
(blocked if linked to marketing officer) · VIP gift distribution · officer assignment dashboard.

**Technical:** Prepared Statements · `sp_delete_customer` Stored Procedure · RESTful API on `/api/customers`
and `/api/marketing/*` · age 18+ / phone / email / national_id validations · AR+EN language · search indexes.
