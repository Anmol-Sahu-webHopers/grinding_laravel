# Project Work Log — `first-laravel-app`

**Last Updated:** 2026-12-03  
**Git Branch:** `basic-api` (HEAD @ `dd3628a`, branched from `main` @ `c48969d first commit`)  
**Tech Stack:** PHP 8.6.0 • Laravel `^13.17` • Laravel Sanctum `^4.0` • SQLite (`database/database.sqlite`)

---

## Session Log — 2026-12-03

### Progress & Current State
1. Previous session changes committed and pushed to `origin/basic-api` in commit `dd3628a` (`feat: implement Product CRUD functionality with web and API controllers`).
2. Created all 4 Web CRUD Blade views in `resources/views/products/` (currently untracked in git):
   - [`resources/views/products/layout.blade.php`](file:///Users/anmol/Development/demo/first-laravel-app/resources/views/products/layout.blade.php) — Base HTML wrapper with Tailwind CSS v4 CDN (`@tailwindcss/browser@4`), `session('success')` flash alert, and `@yield('content')`.
   - [`resources/views/products/index.blade.php`](file:///Users/anmol/Development/demo/first-laravel-app/resources/views/products/index.blade.php) — Stripped all Blade logic & Laravel integration (`@extends`, `@section`, `@forelse`, `@if`, `@csrf`, `@method`, `route()`, `$product`) to keep only static HTML markup for practice/UI separation.
   - [`resources/views/products/create.blade.php`](file:///Users/anmol/Development/demo/first-laravel-app/resources/views/products/create.blade.php) — Create form (`POST products.store`, `@csrf`, `old()`, `@error`).
   - [`resources/views/products/edit.blade.php`](file:///Users/anmol/Development/demo/first-laravel-app/resources/views/products/edit.blade.php) — Edit form (`POST` + `@method('PUT')` to `products.update`, `old('field', $product->field)`).
3. **Remaining Web CRUD fix:**
   - `app/Http/Controllers/ProductController.php` still needs `use Illuminate\Http\RedirectResponse;` imported at the top so `update()` and `destroy()` don't throw a `Class "App\Http\Controllers\RedirectResponse" not found` error when executed.

---

## 1. Aaj Kya-Kya Kiya (Chronological Summary — 2026-12-02)

### A. Initial Setup & Git
1. Repo ko Git par initialize kiya (`first commit` — `c48969d` on `main`) aur naya branch **`basic-api`** banaya.
2. Laravel skeleton architecture aur MERN-to-Laravel mapping samjha (`routes/`, `app/Models/`, `app/Http/Controllers/`, `database/migrations/`, `resources/views/`, `bootstrap/app.php`, `public/index.php`).

### B. Products Database & Model Setup
1. `Product` model aur `products` migration banayi (`php artisan make:model Product -mcr`).
2. `database/migrations/2026_12_02_104319_create_products_table.php` mein columns add kiye:
   - `id` (primary key)
   - `name` (`string`)
   - `price` (`decimal(8, 2)`)
   - `description` (`text`, nullable)
   - `timestamps()` (`created_at`, `updated_at`)
3. Migrations run ki (`php artisan migrate`).
4. Duplicate empty product migrations (`105934` aur `105957`) jo galti se ban gayi thin unhe delete karke migration table clean ki.
5. `app/Models/Product.php` mein mass-assignment allow karne ke liye `$fillable` set kiya:
   ```php
   protected $fillable = ['name', 'price', 'description'];
   ```

### C. Web CRUD Setup (Partial / Work in Progress)
1. `routes/web.php` mein resource routes add kiye:
   - `GET /` $\rightarrow$ redirect to `products.index`
   - `Route::resource('products', ProductController::class);`
2. `app/Http/Controllers/ProductController.php` mein Web CRUD logic likha (`index`, `create`, `store`, `edit`, `update`, `destroy`).

### D. REST API Setup (Postman Ready)
1. `php artisan install:api` chalaya — isse:
   - `laravel/sanctum` (`^4.0`) install hua (`composer.json` & `composer.lock` updated)
   - `config/sanctum.php` publish hui
   - `routes/api.php` create hui
   - `bootstrap/app.php` ke `withRouting(...)` mein `api: __DIR__ . '/../routes/api.php'` register hua
   - `2026_12_02_120708_create_personal_access_tokens_table.php` migration create aur run hui
2. API Controller banaya: `php artisan make:controller Api/ProductController --api`
3. `app/Http/Controllers/Api/ProductController.php` mein JSON CRUD methods (`index`, `store`, `show`, `update`, `destroy`) implement kiye.
4. `routes/api.php` mein typo (`apiResponse` $\rightarrow$ `apiResource`) fix karke `Route::apiResource('products', ProductController::class);` register kiya.
5. `php artisan route:list --path=api` se verify kiya — **5 API routes live hain**.
6. `UpdateProductRequest` FormRequest banaya (`php artisan make:request UpdateProductRequest`) aur `app/Http/Controllers/Api/ProductController.php` ke `update()` method ko `UpdateProductRequest` se connect kiya (`sometimes` partial update rules, custom Hinglish validation messages, aur empty payload `422` check ke saath).

---

## 2. Commands Jo Aaj Run Kiye Gaye

```sh
# Check environment
php -v
composer -V

# Model, Migration & Resource Controller generate karna
php artisan make:model Product -mcr

# Database migrations run aur status check karna
php artisan migrate
php artisan migrate:status

# Duplicate migrations cleanup (jo extra ban gayi thin)
rm database/migrations/2026_12_02_105934_create_products_table.php database/migrations/2026_12_02_105957_create_products_table.php

# API routes & Sanctum setup enable karna
php artisan install:api

# API Controller generate karna (create/edit views ke bina)
php artisan make:controller Api/ProductController --api

# Update validation ke liye FormRequest generate karna
php artisan make:request UpdateProductRequest

# Registered routes inspect karna
php artisan route:list
php artisan route:list --path=products
php artisan route:list --path=api

# Git status check karna
git status --short
git branch -a
git log --oneline -n 5
```

---

## 3. Modified & Created Files (Current State)

| Status | File Path | Purpose / Notes |
| :--- | :--- | :--- |
| Modified | `bootstrap/app.php` | `api: __DIR__ . '/../routes/api.php'` wired in `withRouting` + JSON exception rendering for `api/*` |
| Modified | `composer.json` / `composer.lock` | `laravel/sanctum: ^4.0` added via `install:api` |
| Modified | `routes/web.php` | `Route::resource('products', ProductController::class)` + `/` redirect |
| Modified | `database/factories/UserFactory.php` | Local edit present in working tree |
| Created | `routes/api.php` | `Route::apiResource('products', ProductController::class)` |
| Created | `config/sanctum.php` | Sanctum auth configuration |
| Created | `app/Models/Product.php` | `Product` Eloquent model with `$fillable = ['name', 'price', 'description']` |
| Created | `app/Http/Controllers/Api/ProductController.php` | Complete JSON API CRUD (`index`, `store`, `show`, `update`, `destroy`) — uses `UpdateProductRequest` |
| Created | `app/Http/Requests/UpdateProductRequest.php` | FormRequest validation with `sometimes` rules & custom error messages for `update()` |
| Created | `app/Http/Controllers/ProductController.php` | Web CRUD controller (needs minor fixes — see Section 5) |
| Created | `database/migrations/2026_12_02_104319_create_products_table.php` | `products` table migration (`[2] Ran`) |
| Created | `database/migrations/2026_12_02_120708_create_personal_access_tokens_table.php` | Sanctum tokens table migration (`[3] Ran`) |
| Created | `logs.md` | Project work log, commands history, API endpoints & next steps |
| Modified | `AGENTS.md` / `CLAUDE.md` | Added `<project-activity-log-rule>` to auto-update `logs.md` across sessions |

---

## 4. Live API Endpoints (Postman Testing Guide)

Server start karne ke liye chalao:
```sh
php artisan serve
```
Base URL: `http://127.0.0.1:8000`

**Postman Headers (Required):**
- `Accept`: `application/json`
- `Content-Type`: `application/json`

| Action | Method | Endpoint | Controller Method |
| :--- | :--- | :--- | :--- |
| List all products | `GET` | `/api/products` | `Api\ProductController@index` |
| Create product | `POST` | `/api/products` | `Api\ProductController@store` |
| Get single product | `GET` | `/api/products/{product}` | `Api\ProductController@show` |
| Update product | `PUT` / `PATCH` | `/api/products/{product}` | `Api\ProductController@update` |
| Delete product | `DELETE` | `/api/products/{product}` | `Api\ProductController@destroy` |

**Sample JSON Body (`POST` / `PUT`):**
```json
{
  "name": "Paracetamol 500mg",
  "price": 45.50,
  "description": "Pain relief tablet"
}
```

---

## 5. Kal Kaha Se Continue Karna Hai (Pending / Next Steps)

1. **Postman mein API Test karna:**
   - `php artisan serve` chalao aur upar wale 5 endpoints + empty `{}` validation (`422` response) test karo.
2. **Web Blade Views (Agar browser UI bhi chahiye):**
   - `app/Http/Controllers/ProductController.php` ke top par `use Illuminate\Http\RedirectResponse;` add karna baaki hai (kyunki `update()` aur `destroy()` mein `: RedirectResponse` return type use hua hai).
   - `resources/views/products/` ke 4 Blade views (`layout`, `index`, `create`, `edit`) ab ban chuke hain.
   - *(Ya agar sirf API project banana hai toh Web `ProductController.php` aur `routes/web.php` ke `products` route hata sakte ho.)*
3. **Next Learning Topics:**
   - API Resources (`php artisan make:resource ProductResource`) clean JSON formatting ke liye
   - Form Request Validation (`php artisan make:request StoreProductRequest`)
   - Authentication with Sanctum (`register` / `login` token API)
   - Automated API Feature Tests (`php artisan make:test ProductApiTest`)
4. **Git Commit:**
   - Kaam verify karne ke baad changes commit kar lena:
     ```sh
     git add .
     git commit -m "Add Product model, migration, and REST API CRUD"
     ```
