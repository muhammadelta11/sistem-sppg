# 🗺️ Multi-Tenant Implementation Roadmap

## 📋 Overview

Roadmap lengkap untuk mengubah sistem single-tenant menjadi multi-tenant SaaS platform.

**Timeline:** 8-10 minggu
**Complexity:** High
**Impact:** Major architectural change

---

## 🎯 Goals

1. ✅ Support multiple SPPGs dalam satu platform
2. ✅ Data isolation per SPPG
3. ✅ Super Admin untuk manage tenants
4. ✅ License management system
5. ✅ National monitoring & reporting

---

## 📅 Phase-by-Phase Implementation

### **PHASE 1: Foundation (Week 1-2)** 🔴 CRITICAL

#### Week 1: Database Structure

**Day 1-2: Create SPPG Table**
- [ ] Migration: `create_sppgs_table`
- [ ] Model: `Sppg.php`
- [ ] Seeder: Default SPPG untuk existing data
- [ ] Factory: SPPG factory untuk testing

**Day 3-4: Add sppg_id to Users**
- [ ] Migration: `add_sppg_id_to_users_table`
- [ ] Update User model
- [ ] Add relationship: User belongsTo Sppg
- [ ] Migrate existing users ke default SPPG

**Day 5: Testing**
- [ ] Test SPPG creation
- [ ] Test user assignment
- [ ] Verify data integrity

#### Week 2: Core Tenant Isolation

**Day 1-3: Create Tenant Trait & Base Model**
- [ ] Create `BelongsToSppg` trait
- [ ] Create `TenantModel` base class
- [ ] Add global scope untuk auto-filtering
- [ ] Test scope functionality

**Day 4-5: Update Core Models**
- [ ] Update `Institution` model
- [ ] Update `Supplier` model
- [ ] Update `RawMaterial` model
- [ ] Update `Menu` model
- [ ] Test each model

---

### **PHASE 2: Data Migration (Week 3-4)** 🟡 HIGH PRIORITY

#### Week 3: Add sppg_id to All Tables

**Day 1-2: Operational Tables**
- [ ] Migration: Add `sppg_id` to `purchases`
- [ ] Migration: Add `sppg_id` to `purchase_orders`
- [ ] Migration: Add `sppg_id` to `invoices`
- [ ] Migration: Add `sppg_id` to `billings`
- [ ] Update models

**Day 3-4: Transaction Tables**
- [ ] Migration: Add `sppg_id` to `daily_balances`
- [ ] Migration: Add `sppg_id` to `daily_cooking_records`
- [ ] Migration: Add `sppg_id` to `stock_movements`
- [ ] Migration: Add `sppg_id` to `shopping_lists`
- [ ] Update models

**Day 5: Supporting Tables**
- [ ] Migration: Add `sppg_id` to `notifications`
- [ ] Migration: Add `sppg_id` to `approvals`
- [ ] Migration: Add `sppg_id` to `anomaly_alerts`
- [ ] Update models

#### Week 4: Data Migration & Testing

**Day 1-2: Migrate Existing Data**
- [ ] Create command: `MigrateToMultiTenant`
- [ ] Assign all existing data ke default SPPG
- [ ] Verify data integrity
- [ ] Test queries dengan scope

**Day 3-4: Add Indexes**
- [ ] Add indexes untuk `sppg_id` columns
- [ ] Add composite indexes untuk common queries
- [ ] Performance testing

**Day 5: Testing & Validation**
- [ ] Test data isolation
- [ ] Test cross-tenant queries (should fail)
- [ ] Performance benchmarks

---

### **PHASE 3: Middleware & Security (Week 5)** 🟡 HIGH PRIORITY

#### Week 5: Tenant Isolation Enforcement

**Day 1-2: Middleware**
- [ ] Create `SetTenantScope` middleware
- [ ] Create `EnsureTenantAccess` middleware
- [ ] Register middleware di `bootstrap/app.php`
- [ ] Test middleware

**Day 3: Authentication Updates**
- [ ] Update login untuk set tenant context
- [ ] Update session management
- [ ] Add tenant info ke user response

**Day 4-5: Security Testing**
- [ ] Test data isolation
- [ ] Test cross-tenant access (should be blocked)
- [ ] Security audit
- [ ] Fix any vulnerabilities

---

### **PHASE 4: Super Admin Features (Week 6-7)** 🟢 MEDIUM PRIORITY

#### Week 6: SPPG Management

**Day 1-2: Super Admin Role**
- [ ] Create `super_admin` role
- [ ] Update `CheckRole` middleware
- [ ] Create Super Admin user seeder
- [ ] Test super admin access

**Day 3-4: SPPG CRUD**
- [ ] Controller: `SuperAdmin\SppgController`
- [ ] Routes: `/api/super-admin/sppgs`
- [ ] Frontend: SPPG management page
- [ ] Test CRUD operations

**Day 5: License Management**
- [ ] Add license fields ke SPPG model
- [ ] License validation middleware
- [ ] License status checks
- [ ] Test license enforcement

#### Week 7: Monitoring & Reporting

**Day 1-2: Super Admin Dashboard**
- [ ] Controller: `SuperAdmin\DashboardController`
- [ ] Aggregate statistics
- [ ] Frontend: Super Admin dashboard
- [ ] Test dashboard

**Day 3-4: National Reports**
- [ ] Controller: `SuperAdmin\ReportController`
- [ ] Aggregate reports across SPPGs
- [ ] Export functionality
- [ ] Test reports

**Day 5: Testing & Refinement**
- [ ] Test all super admin features
- [ ] Fix bugs
- [ ] Performance optimization

---

### **PHASE 5: Frontend Updates (Week 8)** 🟢 MEDIUM PRIORITY

#### Week 8: UI/UX Updates

**Day 1-2: Tenant Context**
- [ ] Add SPPG selector di header (untuk super admin)
- [ ] Show current SPPG info
- [ ] Update navigation
- [ ] Test UI

**Day 3-4: Super Admin Pages**
- [ ] SPPG management page
- [ ] License management page
- [ ] National dashboard
- [ ] Test all pages

**Day 5: Testing & Polish**
- [ ] Test all user flows
- [ ] Fix UI bugs
- [ ] Responsive testing
- [ ] User acceptance testing

---

### **PHASE 6: Testing & Deployment (Week 9-10)** 🔴 CRITICAL

#### Week 9: Comprehensive Testing

**Day 1-2: Unit Tests**
- [ ] Test models dengan tenant scope
- [ ] Test services dengan tenant isolation
- [ ] Test controllers
- [ ] Achieve 80%+ coverage

**Day 3-4: Integration Tests**
- [ ] Test multi-tenant workflows
- [ ] Test super admin features
- [ ] Test data isolation
- [ ] Test license enforcement

**Day 5: Performance Testing**
- [ ] Load testing
- [ ] Query performance
- [ ] Index optimization
- [ ] Fix performance issues

#### Week 10: Documentation & Deployment

**Day 1-2: Documentation**
- [ ] Update API documentation
- [ ] User guide untuk super admin
- [ ] Migration guide
- [ ] Deployment guide

**Day 3-4: Staging Deployment**
- [ ] Deploy ke staging
- [ ] Smoke testing
- [ ] User acceptance testing
- [ ] Fix issues

**Day 5: Production Deployment**
- [ ] Backup production database
- [ ] Run migrations
- [ ] Deploy code
- [ ] Monitor for issues
- [ ] Rollback plan ready

---

## 🔧 Technical Tasks Breakdown

### Database Migrations

```bash
# Phase 1
php artisan make:migration create_sppgs_table
php artisan make:migration add_sppg_id_to_users_table
php artisan make:migration add_is_super_admin_to_users_table

# Phase 2
php artisan make:migration add_sppg_id_to_institutions_table
php artisan make:migration add_sppg_id_to_suppliers_table
php artisan make:migration add_sppg_id_to_raw_materials_table
php artisan make:migration add_sppg_id_to_menus_table
php artisan make:migration add_sppg_id_to_purchases_table
php artisan make:migration add_sppg_id_to_purchase_orders_table
php artisan make:migration add_sppg_id_to_invoices_table
php artisan make:migration add_sppg_id_to_billings_table
php artisan make:migration add_sppg_id_to_daily_balances_table
php artisan make:migration add_sppg_id_to_daily_cooking_records_table
php artisan make:migration add_sppg_id_to_stock_movements_table
php artisan make:migration add_sppg_id_to_shopping_lists_table
php artisan make:migration add_sppg_id_to_notifications_table
php artisan make:migration add_sppg_id_to_approvals_table
php artisan make:migration add_sppg_id_to_anomaly_alerts_table

# Phase 3
php artisan make:migration add_indexes_for_sppg_id
```

### Code Structure

```
app/
├── Models/
│   ├── Sppg.php (NEW)
│   ├── Traits/
│   │   └── BelongsToSppg.php (NEW)
│   └── TenantModel.php (NEW - Base class)
├── Http/
│   ├── Controllers/
│   │   └── SuperAdmin/
│   │       ├── SppgController.php (NEW)
│   │       ├── DashboardController.php (NEW)
│   │       └── ReportController.php (NEW)
│   └── Middleware/
│       ├── SetTenantScope.php (NEW)
│       └── EnsureTenantAccess.php (NEW)
└── Console/
    └── Commands/
        └── MigrateToMultiTenant.php (NEW)
```

---

## ⚠️ Risks & Mitigation

### Risk 1: Data Loss During Migration
**Mitigation:**
- ✅ Full database backup sebelum migration
- ✅ Test migration di staging environment
- ✅ Rollback plan ready
- ✅ Migrate in batches

### Risk 2: Performance Degradation
**Mitigation:**
- ✅ Add proper indexes
- ✅ Optimize queries
- ✅ Use eager loading
- ✅ Cache frequently accessed data

### Risk 3: Security Vulnerabilities
**Mitigation:**
- ✅ Comprehensive security testing
- ✅ Code review
- ✅ Penetration testing
- ✅ Regular security audits

### Risk 4: Breaking Changes
**Mitigation:**
- ✅ Version API endpoints
- ✅ Maintain backward compatibility
- ✅ Gradual rollout
- ✅ Feature flags

---

## 📊 Success Metrics

### Technical Metrics
- ✅ 100% data isolation (no cross-tenant leaks)
- ✅ < 100ms query performance (with indexes)
- ✅ 99.9% uptime
- ✅ Zero data loss during migration

### Business Metrics
- ✅ Support 10+ SPPGs simultaneously
- ✅ Super admin can manage all tenants
- ✅ License enforcement working
- ✅ National reports accurate

---

## 🚀 Quick Start

### Step 1: Review Architecture
```bash
# Read architecture document
cat MULTI-TENANT-ARCHITECTURE.md
```

### Step 2: Create SPPG Table
```bash
php artisan make:migration create_sppgs_table
```

### Step 3: Start Implementation
Follow phase-by-phase roadmap above.

---

## 📝 Notes

- **Backward Compatibility:** Existing single-tenant data akan di-assign ke default SPPG
- **Gradual Rollout:** Bisa deploy per phase, tidak harus semua sekaligus
- **Testing:** Setiap phase harus fully tested sebelum lanjut ke phase berikutnya

---

**Last Updated:** 2026-01-22
**Status:** Planning Phase
**Next Action:** Review & approve architecture, then start Phase 1
