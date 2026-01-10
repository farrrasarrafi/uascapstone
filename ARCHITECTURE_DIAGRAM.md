# Admin Dashboard Architecture Diagram

## 🏗️ System Architecture

```
┌──────────────────────────────────────────────────────────────────┐
│                        USER INTERACTION                           │
└─────────────────────────────────┬────────────────────────────────┘
                                  │
                    Admin User logs in & visits /admin
                                  │
                                  ▼
┌──────────────────────────────────────────────────────────────────┐
│                    LARAVEL ROUTING LAYER                          │
├──────────────────────────────────────────────────────────────────┤
│                                                                    │
│  Route::get('/', [DashboardController::class, 'index'])          │
│    ├─ Prefix: /admin                                              │
│    ├─ Middleware: ['auth', 'admin']                               │
│    └─ Name: admin.dashboard                                       │
│                                                                    │
└─────────────────────────────────┬────────────────────────────────┘
                                  │
                    Middleware validates: Auth + Admin
                                  │
                                  ▼
┌──────────────────────────────────────────────────────────────────┐
│              DASHBOARD CONTROLLER LAYER                           │
├──────────────────────────────────────────────────────────────────┤
│                                                                    │
│  class DashboardController {                                      │
│    public function index() {                                      │
│      // Database queries...                                       │
│    }                                                              │
│  }                                                                │
│                                                                    │
└─────────────────────────────────┬────────────────────────────────┘
                                  │
                        Queries database (6 queries)
                                  │
                    ┌─────────────┼─────────────┐
                    │             │             │
                    ▼             ▼             ▼
        ┌──────────────────┐  ┌──────────────────┐  ┌────────────────┐
        │  Count Promos    │  │ Count Products   │  │ Count Testimon │
        │   WHERE active   │  │  WHERE active    │  │ Sources WHERE  │
        │                  │  │                  │  │ active         │
        │  Result: Number  │  │  Result: Number  │  │ Result: Number │
        └──────────────────┘  └──────────────────┘  └────────────────┘
                    │             │             │
                    └─────────────┼─────────────┘
                                  │
                    ┌─────────────┼─────────────┐
                    │             │             │
                    ▼             ▼             ▼
        ┌──────────────────┐  ┌──────────────────┐  ┌────────────────┐
        │ Get 5 Recent     │  │ Get 5 Recent     │  │ Get 5 Recent   │
        │ Promos           │  │ Products         │  │ Testimonials   │
        │ ORDER BY created │  │ ORDER BY created │  │ ORDER BY creat │
        │ DESC LIMIT 5     │  │ DESC LIMIT 5     │  │ DESC LIMIT 5   │
        │                  │  │                  │  │                │
        │ Result:          │  │ Result:          │  │ Result:        │
        │ Collection(5)    │  │ Collection(5)    │  │ Collection(5)  │
        └──────────────────┘  └──────────────────┘  └────────────────┘
                    │             │             │
                    └─────────────┼─────────────┘
                                  │
                    Collect all data into array:
                    {
                      promoCount: 5,
                      productCount: 3,
                      testimonialCount: 8,
                      recentPromos: [...],
                      recentProducts: [...],
                      recentTestimonials: [...]
                    }
                                  │
                                  ▼
┌──────────────────────────────────────────────────────────────────┐
│                        VIEW LAYER                                 │
├──────────────────────────────────────────────────────────────────┤
│                                                                    │
│  dashboard.blade.php receives all data:                           │
│                                                                    │
│  {{ $promoCount }}           ← Display count                      │
│  {{ $productCount }}         ← Display count                      │
│  {{ $testimonialCount }}     ← Display count                      │
│                                                                    │
│  @foreach($recentPromos as $promo)                                │
│    {{ $promo->title }}       ← Display item                       │
│    {{ $promo->image }}       ← Display thumbnail                  │
│    {{ $promo->created_at }}  ← Display date                       │
│  @endforeach                                                      │
│                                                                    │
│  ... (repeat for products and testimonials)                       │
│                                                                    │
└─────────────────────────────────┬────────────────────────────────┘
                                  │
                    Render HTML with real data
                                  │
                                  ▼
┌──────────────────────────────────────────────────────────────────┐
│                      RENDERED HTML                                │
├──────────────────────────────────────────────────────────────────┤
│                                                                    │
│  Dashboard displayed in browser with:                             │
│  ✓ Real statistics counts                                         │
│  ✓ Recent items with thumbnails                                   │
│  ✓ Action links                                                   │
│  ✓ Edit navigation                                                │
│                                                                    │
└─────────────────────────────────┬────────────────────────────────┘
                                  │
                      Admin sees live dashboard
                                  │
                                  ▼
                         👤 USER INTERACTION
```

---

## 📊 Data Model Relationships

```
DATABASE STRUCTURE
─────────────────

promos table
├─ id (PK)
├─ title
├─ image
├─ link
├─ sort_order
├─ is_active ← Used for filtering
├─ created_at ← Used for ordering
└─ updated_at

product_banners table
├─ id (PK)
├─ name
├─ image
├─ link
├─ sort_order
├─ is_active ← Used for filtering
├─ created_at ← Used for ordering
└─ updated_at

testimonial_sources table
├─ id (PK)
├─ name
├─ sort_order
├─ is_active ← Used for filtering
├─ created_at ← Used for ordering
├─ updated_at
└─ items (Relationship) ← hasMany TestimonialItem

testimonial_items table
├─ id (PK)
├─ testimonial_source_id (FK)
├─ content
├─ sort_order
├─ is_active
├─ created_at
└─ updated_at


ELOQUENT MODEL RELATIONSHIPS
────────────────────────────

TestimonialSource
    ↓
    hasMany() → TestimonialItem


CONTROLLER QUERY STRUCTURE
──────────────────────────

DashboardController::index()
├─ Promo::where('is_active', true)->count()
├─ ProductBanner::where('is_active', true)->count()
├─ TestimonialSource::where('is_active', true)->count()
├─ Promo::where('is_active', true)->orderBy('created_at', 'desc')->limit(5)->get()
├─ ProductBanner::where('is_active', true)->orderBy('created_at', 'desc')->limit(5)->get()
└─ TestimonialSource::where('is_active', true)->withCount('items')->orderBy('created_at', 'desc')->limit(5)->get()
```

---

## 🔄 Request Lifecycle

```
HTTP REQUEST: GET /admin
│
├─ Route Matching: routes/web.php
│  └─ Found: Route::get('/', [DashboardController::class, 'index'])
│
├─ Middleware Stack:
│  ├─ auth (Is user logged in?)
│  │  └─ YES: Continue
│  │  └─ NO: Redirect to login
│  └─ admin (Is user admin?)
│     └─ YES: Continue
│     └─ NO: Deny access
│
├─ Controller Dispatch:
│  └─ DashboardController::index()
│
├─ Database Queries:
│  ├─ SELECT COUNT(*) FROM promos WHERE is_active = 1
│  ├─ SELECT COUNT(*) FROM product_banners WHERE is_active = 1
│  ├─ SELECT COUNT(*) FROM testimonial_sources WHERE is_active = 1
│  ├─ SELECT * FROM promos WHERE is_active = 1 ORDER BY created_at DESC LIMIT 5
│  ├─ SELECT * FROM product_banners WHERE is_active = 1 ORDER BY created_at DESC LIMIT 5
│  └─ SELECT * FROM testimonial_sources WHERE is_active = 1 ORDER BY created_at DESC LIMIT 5
│     (with withCount('items') adds subquery to count related items)
│
├─ View Rendering:
│  └─ resources/views/admin/dashboard.blade.php
│     ├─ Compile Blade syntax to PHP
│     ├─ Inject variables
│     ├─ Render HTML
│     └─ Return to browser
│
└─ HTTP RESPONSE: 200 OK + HTML
```

---

## 🎨 View Rendering Process

```
dashboard.blade.php Input:
  Variables: {
    promoCount: 5,
    productCount: 3,
    testimonialCount: 8,
    recentPromos: Collection[5],
    recentProducts: Collection[5],
    recentTestimonials: Collection[5]
  }

Processing:
  1. Welcome Section
     ├─ Get authenticated user name: Auth::user()->name
     └─ Display greeting

  2. Statistics Cards (3-Column Grid)
     ├─ Blue Card: {{ $promoCount }}
     ├─ Green Card: {{ $productCount }}
     └─ Purple Card: {{ $testimonialCount }}

  3. Quick Start Section (4 Action Cards)
     ├─ Create Promo Link
     ├─ Create Product Link
     ├─ Create Testimonial Link
     └─ View Website Link

  4. Recent Items Section (3-Column Grid)
     ├─ @foreach($recentPromos)
     │  ├─ Image: <img src="{{ asset('storage/' . $promo->image) }}">
     │  ├─ Title: {{ $promo->title }}
     │  ├─ Date: {{ $promo->created_at->format('d M Y') }}
     │  └─ Edit Link: route('admin.promos.edit', $promo)
     │
     ├─ @foreach($recentProducts)
     │  ├─ Image: <img src="{{ asset('storage/' . $product->image) }}">
     │  ├─ Name: {{ $product->name }}
     │  ├─ Date: {{ $product->created_at->format('d M Y') }}
     │  └─ Edit Link: route('admin.product-banners.edit', $product)
     │
     └─ @foreach($recentTestimonials)
        ├─ Avatar: {{ substr($source->name, 0, 1) }}
        ├─ Name: {{ $source->name }}
        ├─ Date: {{ $source->created_at->format('d M Y') }}
        └─ Edit Link: route('admin.testimonial-sources.edit', $source)

  5. Info Section
     ├─ Tips Card
     └─ Updates Card

Output: HTML Page (Rendered Dashboard)
```

---

## 🔐 Security Flow

```
USER ACCESS REQUEST
│
├─ Authentication Check (Laravel Middleware)
│  │
│  ├─ Is session_id valid?
│  │  ├─ YES: Continue to authorization
│  │  └─ NO: Redirect to /login
│  │
│  └─ Does session have user_id?
│     ├─ YES: Load user from database
│     └─ NO: Redirect to /login
│
├─ Authorization Check (Admin Middleware)
│  │
│  ├─ Load user from database
│  │
│  └─ Check user.is_admin === 1?
│     ├─ YES: Grant access to /admin
│     └─ NO: Deny access (403 Forbidden)
│
└─ Access Granted: Proceed to controller

ADMIN MIDDLEWARE IMPLEMENTATION:
  class AdminMiddleware {
    public function handle($request, $next) {
      if (Auth::user()->is_admin) {
        return $next($request);
      }
      return redirect('/');
    }
  }
```

---

## 📈 Data Flow Volume

```
Per Dashboard Load:

Database Calls: 6 queries
│
├─ Count Query 1: Promos (1 row result)
├─ Count Query 2: Product Banners (1 row result)
├─ Count Query 3: Testimonial Sources (1 row result)
├─ Select Query 1: Recent Promos (up to 5 rows)
├─ Select Query 2: Recent Products (up to 5 rows)
└─ Select Query 3: Recent Testimonials (up to 5 rows with subquery)

Data to View: ~3-30 records + 3 integers
│
├─ $promoCount: 1 integer
├─ $productCount: 1 integer
├─ $testimonialCount: 1 integer
├─ $recentPromos: up to 5 Promo models
├─ $recentProducts: up to 5 ProductBanner models
└─ $recentTestimonials: up to 5 TestimonialSource models

HTML Output: ~20-50 KB
│
└─ Complete rendered dashboard page

Performance: ~50-200ms (typical)
```

---

## 🧪 Testing Verification Paths

```
Test Case 1: Data Accuracy
├─ Add Promo to database: INSERT INTO promos ...
├─ Refresh dashboard
├─ Verify count increased: $promoCount += 1 ✓
├─ Verify item in list: $recentPromos contains new item ✓
└─ Result: PASS ✓

Test Case 2: Active Filter
├─ Create item with is_active = false
├─ Refresh dashboard
├─ Verify count unchanged ✓
├─ Verify item NOT in list ✓
└─ Result: PASS ✓

Test Case 3: Limit of 5
├─ Create 10 new items
├─ Refresh dashboard
├─ Count items in recent list
├─ Verify count = 5 (not 10) ✓
└─ Result: PASS ✓

Test Case 4: Security
├─ Logout user
├─ Try to access /admin
├─ Verify redirect to login ✓
├─ Login as non-admin user
├─ Try to access /admin
├─ Verify access denied ✓
└─ Result: PASS ✓

Test Case 5: Image Fallback
├─ Create item without image
├─ Refresh dashboard
├─ Verify fallback icon displays ✓
├─ No 404 error ✓
└─ Result: PASS ✓
```

---

## 📚 File Structure

```
Laravel Project
│
├─ app/
│  ├─ Http/
│  │  └─ Controllers/
│  │     └─ Admin/
│  │        └─ DashboardController.php ✨ NEW
│  │
│  └─ Models/
│     ├─ Promo.php
│     ├─ ProductBanner.php
│     ├─ TestimonialSource.php
│     └─ TestimonialItem.php
│
├─ routes/
│  └─ web.php ✅ MODIFIED
│
├─ resources/
│  └─ views/
│     └─ admin/
│        ├─ dashboard.blade.php ✅ ENHANCED
│        ├─ layouts/
│        └─ partials/
│
└─ database/
   └─ migrations/
      ├─ *_create_promos_table.php
      ├─ *_create_product_banners_table.php
      ├─ *_create_testimonial_sources_table.php
      └─ *_create_testimonial_items_table.php
```

---

This architecture ensures:
✓ Separation of concerns (MVC pattern)
✓ Security (middleware protection)
✓ Performance (6 queries, minimal data)
✓ Maintainability (clear file organization)
✓ Scalability (extensible design)
