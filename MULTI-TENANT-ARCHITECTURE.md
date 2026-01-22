# 🏢 Multi-Tenant SaaS Architecture - SPPG Platform

## 📋 Executive Summary

Sistem ini adalah **Multi-Tenant SaaS Platform** untuk mengelola banyak SPPG (Sistem Pengelolaan Pangan dan Gizi) dalam satu platform terpusat dengan sistem lisensi.

**Arsitektur:** Shared Database dengan Tenant Isolation menggunakan `sppg_id`

---

## 🎯 Konsep Multi-Tenancy

### Level Hierarki

```
┌─────────────────────────────────────────┐
│     SUPER ADMIN PLATFORM (Global)        │
│  - Manage Tenants (SPPG)                 │
│  - License Management                    │
│  - National Monitoring                   │
│  - Aggregate Reports                     │
└─────────────────────────────────────────┘
                    │
        ┌───────────┴───────────┐
        │                       │
┌───────▼──────┐      ┌────────▼────────┐
│   SPPG A     │      │     SPPG B      │
│  (Tenant 1)  │      │   (Tenant 2)    │
│              │      │                 │
│ - Admin      │      │ - Admin         │
│ - Users    │      │ - Users         │
│ - Data      │      │ - Data          │
└──────────────┘      └─────────────────┘
```

---

## 🏗️ Arsitektur Multi-Tenant

### Strategi: **Shared Database dengan Tenant Isolation**

**Alasan:**
- ✅ Cost effective (satu database)
- ✅ Mudah untuk agregasi data nasional
- ✅ Maintenance lebih mudah
- ✅ Backup & recovery lebih sederhana
- ⚠️ Perlu strict isolation dengan middleware & scoping

### Database Schema Changes

#### 1. **Tabel Baru: `sppgs` (Tenants)**

```php
Schema::create('sppgs', function (Blueprint $table) {
    $table->id();
    $table->string('name');                    // Nama SPPG
    $table->string('code')->unique();          // Kode unik SPPG
    $table->string('subdomain')->unique();     // subdomain.sppg-platform.test
    $table->text('address')->nullable();
    $table->string('phone')->nullable();
    $table->string('email')->nullable();
    
    // License Management
    $table->enum('license_status', ['active', 'suspended', 'expired', 'trial'])->default('trial');
    $table->date('license_start_date')->nullable();
    $table->date('license_end_date')->nullable();
    $table->integer('max_users')->default(10);
    $table->integer('max_institutions')->default(5);
    
    // Configuration
    $table->json('settings')->nullable();       // Custom settings per SPPG
    $table->string('timezone')->default('Asia/Jakarta');
    $table->string('currency')->default('IDR');
    
    // Metadata
    $table->boolean('is_active')->default(true);
    $table->timestamp('last_activity_at')->nullable();
    $table->timestamps();
    $table->softDeletes();
});
```

#### 2. **Tambah `sppg_id` ke Semua Tabel Tenant-Specific**

**Tabel yang perlu `sppg_id`:**
- ✅ `users` - User belongs to SPPG
- ✅ `institutions` - Sekolah/institusi per SPPG
- ✅ `beneficiaries` - Penerima manfaat per SPPG
- ✅ `suppliers` - Supplier per SPPG
- ✅ `raw_materials` - Bahan baku per SPPG
- ✅ `menus` - Menu per SPPG
- ✅ `menu_items` - Menu items per SPPG
- ✅ `purchases` - Pembelian per SPPG
- ✅ `purchase_orders` - PO per SPPG
- ✅ `invoices` - Invoice per SPPG
- ✅ `billings` - Billing per SPPG
- ✅ `daily_balances` - Neraca per SPPG
- ✅ `daily_cooking_records` - Catatan masak per SPPG
- ✅ `shopping_lists` - Daftar belanja per SPPG
- ✅ `stock_movements` - Pergerakan stok per SPPG
- ✅ `foundation_stocks` - Stok dasar per SPPG
- ✅ `break_loss_records` - Break & loss per SPPG
- ✅ `notifications` - Notifikasi per SPPG
- ✅ `approvals` - Approval per SPPG
- ✅ `anomaly_alerts` - Alert per SPPG
- ✅ `ai_predictions` - Prediksi AI per SPPG
- ✅ `ai_recommendations` - Rekomendasi AI per SPPG

**Tabel yang TIDAK perlu `sppg_id` (Global):**
- ❌ `roles` - Global roles (bisa di-override per SPPG nanti)
- ❌ `system_configs` - Global configs
- ❌ `health_conditions` - Global health conditions
- ❌ `beneficiary_categories` - Global categories
- ❌ `nutrition_standards` - Global standards (bisa di-override)

---

## 🔐 Tenant Isolation Strategy

### 1. **Middleware: `SetTenantScope`**

```php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SetTenantScope
{
    public function handle(Request $request, Closure $next)
    {
        // Super Admin bisa akses semua tenant
        if (Auth::user() && Auth::user()->is_super_admin) {
            // Allow access to any tenant via ?sppg_id= parameter
            if ($request->has('sppg_id')) {
                session(['current_sppg_id' => $request->sppg_id]);
            }
            return $next($request);
        }

        // Regular users: scope ke SPPG mereka
        if (Auth::user() && Auth::user()->sppg_id) {
            session(['current_sppg_id' => Auth::user()->sppg_id]);
        }

        return $next($request);
    }
}
```

### 2. **Global Scope untuk Models**

```php
namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToSppg
{
    protected static function bootBelongsToSppg()
    {
        // Auto-add sppg_id saat create
        static::creating(function ($model) {
            if (!$model->sppg_id && session('current_sppg_id')) {
                $model->sppg_id = session('current_sppg_id');
            }
        });

        // Auto-scope queries
        static::addGlobalScope('sppg', function (Builder $builder) {
            // Super admin bisa lihat semua
            if (auth()->user() && auth()->user()->is_super_admin) {
                return; // No scope
            }

            // Regular users: scope ke SPPG mereka
            if (session('current_sppg_id')) {
                $builder->where('sppg_id', session('current_sppg_id'));
            }
        });
    }
}
```

### 3. **Model Base Class**

```php
namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Model;

abstract class TenantModel extends Model
{
    use BelongsToSppg;

    protected $fillable = ['sppg_id']; // Add to fillable

    public function sppg()
    {
        return $this->belongsTo(Sppg::class);
    }
}
```

---

## 👥 Role & Permission Structure

### Global Roles (Super Admin)

```
Super Admin Platform
├── Manage SPPGs (CRUD)
├── Manage Licenses
├── View National Reports
├── Export Aggregate Data
└── System Configuration
```

### Tenant Roles (Per SPPG)

```
SPPG Admin
├── Manage Users (internal)
├── Manage Kitchens
├── Set Target Schools
├── Approve Reports
└── View All Data (within SPPG)

Ahli Gizi
├── Manage Menus
├── Calculate Nutrition Needs
├── Validate Quality
└── View Nutrition Reports

Operator Dapur
├── Daily Production
├── Stock Management
├── Daily Records
└── View Kitchen Data

Distribusi
├── Schedule Management
├── Delivery Tracking
└── View Distribution Data

Viewer / Auditor
└── Read Only (All Data)
```

---

## 📦 Modul Inti (MVP)

### 1️⃣ Master Data

**SPPG Management (Super Admin)**
- ✅ Create/Edit/Delete SPPG
- ✅ License Management
- ✅ Activate/Deactivate
- ✅ View SPPG Statistics

**Per SPPG:**
- ✅ Schools (Institutions)
- ✅ Beneficiaries (Penerima)
- ✅ Kitchens (Dapur)
- ✅ Suppliers

### 2️⃣ Operasional

**Per SPPG:**
- ✅ Menu & Nutrition
- ✅ Daily Production
- ✅ Stock & Logistics
- ✅ Distribution

### 3️⃣ Pelaporan

**Per SPPG:**
- ✅ Daily Reports
- ✅ Monthly Reports
- ✅ Audit Reports
- ✅ Budget Realization

**Global (Super Admin):**
- ✅ National Aggregate Reports
- ✅ Cross-SPPG Analytics
- ✅ License Usage Reports

### 4️⃣ Sistem Pendukung

- ✅ Role & Permission (per SPPG)
- ✅ Approval Workflow
- ✅ Activity Logs (per SPPG)
- ✅ Export PDF/Excel
- ✅ Notification System

---

## 🗄️ Database Migration Plan

### Phase 1: Core Multi-Tenancy

1. **Create `sppgs` table**
2. **Add `sppg_id` to `users` table**
3. **Add `sppg_id` to all tenant-specific tables**
4. **Add indexes** untuk performance
5. **Migrate existing data** (assign to default SPPG)

### Phase 2: Isolation

1. **Create `BelongsToSppg` trait**
2. **Update all models** untuk use trait
3. **Add global scopes**
4. **Create middleware**

### Phase 3: Super Admin Features

1. **Create SPPG management controllers**
2. **License management**
3. **National monitoring dashboard**
4. **Aggregate reporting**

---

## 🔄 Migration Strategy

### Step 1: Create SPPG Table

```php
php artisan make:migration create_sppgs_table
```

### Step 2: Add sppg_id to Users

```php
php artisan make:migration add_sppg_id_to_users_table
```

### Step 3: Add sppg_id to All Tenant Tables

```php
// Batch migration untuk semua tables
php artisan make:migration add_sppg_id_to_tenant_tables
```

### Step 4: Data Migration

```php
// Assign existing data ke default SPPG
php artisan make:command MigrateToMultiTenant
```

---

## 🛡️ Security Considerations

### 1. **Data Isolation**
- ✅ Global scopes untuk auto-filter
- ✅ Middleware untuk enforce isolation
- ✅ Validation untuk prevent cross-tenant access

### 2. **Super Admin Access**
- ✅ Separate role: `super_admin`
- ✅ Can access any tenant via parameter
- ✅ Audit log untuk super admin actions

### 3. **License Enforcement**
- ✅ Check license status di middleware
- ✅ Block access jika expired/suspended
- ✅ Show license info di dashboard

### 4. **Subdomain Routing**
- ✅ Route berdasarkan subdomain: `{subdomain}.sppg-platform.test`
- ✅ Auto-detect SPPG dari subdomain
- ✅ Fallback ke domain-based routing

---

## 📊 Super Admin Features

### Dashboard
- Total SPPGs
- Active Licenses
- Total Users (all SPPGs)
- Total Beneficiaries (all SPPGs)
- Revenue (if applicable)
- System Health

### SPPG Management
- List all SPPGs
- Create new SPPG
- Edit SPPG details
- Activate/Deactivate
- View SPPG statistics
- Access SPPG as admin (impersonate)

### License Management
- View all licenses
- Create/Edit license
- Set expiration dates
- Set user limits
- Set feature limits
- License usage reports

### National Monitoring
- Aggregate reports
- Cross-SPPG analytics
- Trend analysis
- Export national data

---

## 🚀 Implementation Roadmap

### Phase 1: Foundation (Week 1-2)
- [ ] Create `sppgs` table
- [ ] Add `sppg_id` to users
- [ ] Create default SPPG
- [ ] Migrate existing users to default SPPG

### Phase 2: Data Isolation (Week 3-4)
- [ ] Add `sppg_id` to all tenant tables
- [ ] Create `BelongsToSppg` trait
- [ ] Update all models
- [ ] Add global scopes
- [ ] Create middleware

### Phase 3: Super Admin (Week 5-6)
- [ ] Create Super Admin role
- [ ] SPPG management CRUD
- [ ] License management
- [ ] Super Admin dashboard

### Phase 4: Testing & Refinement (Week 7-8)
- [ ] Test data isolation
- [ ] Test super admin features
- [ ] Performance testing
- [ ] Security audit
- [ ] Documentation

---

## 📝 Code Examples

### Model dengan Tenant Scope

```php
namespace App\Models;

use App\Models\Traits\BelongsToSppg;

class Purchase extends TenantModel
{
    use BelongsToSppg;

    protected $fillable = [
        'sppg_id',
        'purchase_number',
        'supplier_id',
        // ... other fields
    ];

    // Auto-scoped queries
    // Purchase::all() hanya return purchases dari current SPPG
}
```

### Controller dengan Tenant Awareness

```php
namespace App\Http\Controllers;

class PurchaseController extends Controller
{
    public function index()
    {
        // Auto-scoped ke current SPPG
        $purchases = Purchase::with('supplier')->get();
        
        return $this->successResponse($purchases);
    }

    public function store(Request $request)
    {
        // sppg_id auto-filled dari session
        $purchase = Purchase::create($request->validated());
        
        return $this->successResponse($purchase, 'Purchase created', 201);
    }
}
```

### Super Admin Controller

```php
namespace App\Http\Controllers\SuperAdmin;

class SppgController extends Controller
{
    public function index()
    {
        // Super admin bisa lihat semua SPPGs
        $sppgs = Sppg::withCount(['users', 'institutions'])->get();
        
        return $this->successResponse($sppgs);
    }

    public function show(Sppg $sppg)
    {
        // Super admin bisa akses any SPPG
        $stats = [
            'users_count' => $sppg->users()->count(),
            'institutions_count' => $sppg->institutions()->count(),
            'total_beneficiaries' => $sppg->beneficiaries()->count(),
            // ... more stats
        ];
        
        return $this->successResponse($stats);
    }
}
```

---

## 🎯 Next Steps

1. **Review & Approve Architecture**
2. **Create Migration Files**
3. **Implement Tenant Isolation**
4. **Build Super Admin Features**
5. **Test & Refine**

---

**Last Updated:** 2026-01-22
**Status:** Planning Phase
