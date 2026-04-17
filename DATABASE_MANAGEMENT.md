# Database Management via HTTP

Complete guide to managing your database without SSH access using HTTP routes.

---

## 🎯 Overview

This boilerplate includes HTTP-based database management routes that allow you to:
- Run migrations remotely
- Check migration status
- Rollback migrations
- Seed test data
- Check database health
- Refresh database (reset all tables)

This is **perfect for shared hosting** where SSH access is not available.

---

## 🔐 Security First

These routes are **powerful** and can modify your database. Protect them properly:

**Required Actions:**
1. ✅ Change the default migration token
2. ✅ Use HTTPS in production
3. ✅ Add authentication/authorization middleware
4. ✅ Use strong random tokens
5. ✅ Never commit tokens to version control

---

## 🚀 Quick Start

### 1. Set Migration Token

Edit `.env`:
```env
MIGRATION_TOKEN=your-secure-random-token-here
```

### 2. Access Database Manager

Visit: `http://localhost:8000/database`

### 3. Use the Routes

Replace `{token}` with your token from `.env`:

```
GET /database/status/{token}          # Check migration status
GET /database/migrate/{token}         # Run migrations
GET /database/rollback/{token}        # Rollback last batch
GET /database/seed/{token}            # Seed test data
GET /database/health/{token}          # Check database health
GET /database/refresh/{token}         # Reset all (dangerous!)
```

---

## 📋 Available Routes

### Status - Check Migration Progress

**Endpoint:** `GET /database/status/{token}`

**Purpose:** View which migrations have run and which are pending

**Response:**
```json
{
  "success": true,
  "message": "Migration status retrieved",
  "status": "pending",
  "output": "Check database for migration history"
}
```

**Example:** `http://yoursite.com/database/status/your-token-here`

---

### Migrate - Run Pending Migrations

**Endpoint:** `GET /database/migrate/{token}`

**Purpose:** Execute all pending migrations

**Response:**
```json
{
  "success": true,
  "message": "Migrations completed successfully",
  "output": "All pending migrations have been executed"
}
```

**When to use:**
- After uploading new migration files
- When deploying to production
- When setting up a fresh installation

**Example:** `http://yoursite.com/database/migrate/your-token-here`

---

### Rollback - Undo Last Migration Batch

**Endpoint:** `GET /database/rollback/{token}`

**Purpose:** Reverse the last batch of migrations

**Response:**
```json
{
  "success": true,
  "message": "Last migration batch rolled back",
  "output": "Rollback completed"
}
```

**When to use:**
- If something went wrong with a migration
- To undo the last batch of changes

**Example:** `http://yoursite.com/database/rollback/your-token-here`

---

### Seed - Populate with Test Data

**Endpoint:** `GET /database/seed/{token}`

**Purpose:** Run database seeders to insert test data

**Response:**
```json
{
  "success": true,
  "message": "Database seeded successfully",
  "output": "Test data has been inserted"
}
```

**Creates:**
- 5 random test users
- 1 test user: test@example.com / password

**When to use:**
- After running migrations on a fresh install
- When you need test data for development

**Example:** `http://yoursite.com/database/seed/your-token-here`

---

### Health - Check Database Status

**Endpoint:** `GET /database/health/{token}`

**Purpose:** Verify database connection and see tables

**Response:**
```json
{
  "success": true,
  "status": "healthy",
  "database": "laravel_boilerplate",
  "host": "127.0.0.1",
  "tables_count": 4,
  "tables": ["users", "migrations", "password_reset_tokens", "failed_jobs"],
  "timestamp": "2024-01-15T10:30:00"
}
```

**When to use:**
- To verify database connectivity
- To see all created tables
- To monitor database status

**Example:** `http://yoursite.com/database/health/your-token-here`

---

### Refresh - Reset Database (⚠️ DANGEROUS!)

**Endpoint:** `GET /database/refresh/{token}`

**Purpose:** Drop all tables and re-run migrations from scratch

**Response:**
```json
{
  "success": true,
  "message": "Database refreshed (reset and re-migrated)",
  "output": "All tables have been reset and migrations re-run",
  "warning": "All data has been cleared!"
}
```

**⚠️ WARNING:**
- **THIS DELETES ALL DATA!**
- Only use in development
- Backup production database before using
- Cannot be undone!

**When to use:**
- Development environment only
- To start fresh with clean schema

**Example:** `http://yoursite.com/database/refresh/your-token-here`

---

## 🔑 Token Management

### Generate Secure Token

**Method 1: Random String**
```bash
php -r 'echo bin2hex(random_bytes(32)) . "\n";'
```

This generates a 64-character random token.

**Method 2: Online Generator**
- Use: https://passwordsgenerator.net/
- Length: 32+ characters
- Include: uppercase, lowercase, numbers, symbols

### Update Token in .env

```env
# Old (development only)
MIGRATION_TOKEN=your-secure-migration-token-change-this

# New (production)
MIGRATION_TOKEN=a3f8d2e1b4c6g9h5j2k1l0m9n8o7p6q5
```

### Rotate Token Regularly

- Change token every 3 months
- Change immediately if compromised
- Use different tokens for dev/staging/production

---

## 🛡️ Security Configuration

### Add Authentication Middleware

Edit `routes/web.php`:

```php
Route::middleware(['auth', 'admin'])->group(function () {
    Route::prefix('database')->group(function () {
        Route::get('/', [DatabaseController::class, 'index'])->name('database.index');
        Route::get('/status/{token}', [DatabaseController::class, 'status'])->name('database.status');
        // ... other routes
    });
});
```

This requires users to be logged in AND have admin role.

### Add Rate Limiting

```php
Route::middleware(['auth:admin', 'throttle:5,1'])->group(function () {
    Route::prefix('database')->group(function () {
        // Routes here are rate-limited to 5 requests per minute
    });
});
```

### Add IP Whitelist

Create middleware in `app/Http/Middleware/AllowedIps.php`:

```php
<?php

namespace App\Http\Middleware;

use Closure;

class AllowedIps
{
    protected $allowed = ['192.168.1.1', '10.0.0.1'];
    
    public function handle($request, Closure $next)
    {
        if (!in_array($request->ip(), $this->allowed)) {
            return response('Unauthorized', 401);
        }
        return $next($request);
    }
}
```

Then apply to routes:

```php
Route::middleware(['allowed.ips'])->group(function () {
    // Database routes
});
```

### Use HTTPS Only

In production, add to `middleware`:

```php
if (env('APP_ENV') === 'production') {
    if (!request()->secure()) {
        return redirect()->secure(request()->getRequestUri());
    }
}
```

---

## 📋 Typical Deployment Workflow

### Step 1: Initial Setup

```bash
# On local development
php artisan make:migration create_posts_table
php artisan migrate

# On hosting (via HTTP)
curl http://yoursite.com/database/migrate/your-token
```

### Step 2: Push Changes

```bash
# Push code (without .env containing real token)
git push origin main
```

### Step 3: Run Migrations on Server

```bash
# Via browser
http://yoursite.com/database/migrate/your-production-token

# Or via curl
curl http://yoursite.com/database/migrate/your-production-token
```

### Step 4: Seed Test Data (optional)

```bash
# If needed
http://yoursite.com/database/seed/your-production-token
```

### Step 5: Verify

```bash
# Check health
http://yoursite.com/database/health/your-production-token

# Should show all tables
```

---

## 🔍 Monitoring & Logging

### Check Activity Logs

```bash
tail -f storage/logs/activity.log
```

All database operations via HTTP are logged here.

### Monitor Database

```bash
# List tables
SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'your_database';

# Check last migration
SELECT * FROM migrations ORDER BY batch DESC LIMIT 1;

# Count users
SELECT COUNT(*) FROM users;
```

---

## 🐛 Troubleshooting

### "Invalid token" Error

**Problem:** 403 Unauthorized

**Solution:**
1. Check token in .env matches URL token
2. Ensure MIGRATION_TOKEN is set in .env
3. Reload browser (clear cache)

### "Connection refused"

**Problem:** Cannot connect to database

**Solution:**
1. Check DB credentials in .env
2. Ensure MySQL is running
3. Verify database exists
4. Check host/port/username/password

### "Migration already exists"

**Problem:** Trying to run a migration that's already run

**Solution:**
- This is normal
- Only pending migrations run
- Check status to see what's pending

### "Refresh deletes data"

**Problem:** Accidentally refreshed database

**Solution:**
1. Restore from backup (you have backups, right?)
2. Re-seed test data if needed

---

## ✅ Production Checklist

Before deploying to production:

- [ ] Generate secure random token
- [ ] Add token to production .env
- [ ] Add authentication middleware
- [ ] Enable HTTPS only
- [ ] Add rate limiting
- [ ] Set up IP whitelist (if possible)
- [ ] Configure backups
- [ ] Test all routes with real token
- [ ] Monitor logs for access
- [ ] Document the process for your team
- [ ] Remove database routes from public documentation

---

## 🚫 What NOT to Do

❌ **Don't:**
- Commit real tokens to git
- Use simple passwords as tokens
- Leave routes unprotected
- Use HTTP (use HTTPS only)
- Refresh production database
- Share token with unauthorized users
- Use default token in production

✅ **Do:**
- Use strong random tokens
- Add authentication middleware
- Monitor access logs
- Rotate tokens regularly
- Back up before running refresh
- Document token changes
- Restrict to specific IPs

---

## 📞 Support

If you encounter issues:

1. Check DATABASE_MANAGEMENT.md (this file)
2. Review QUICK_START.md for setup
3. Check SETUP_INSTRUCTIONS.md for your OS
4. Review logs in storage/logs/
5. Test database health endpoint

---

## 🎯 Best Practices

### Development
- Use simple token for easy testing
- Run migrations locally first
- Test seeds on local environment

### Staging
- Use different token than development
- Test all routes before production
- Verify backups work

### Production
- Use strong random token
- Add multi-factor authentication
- Restrict by IP address
- Monitor all access
- Keep detailed logs
- Regular backups
- Document everything

---

## 📚 Related Documentation

- README.md - Project overview
- QUICK_START.md - 5-minute setup
- SETUP_INSTRUCTIONS.md - Detailed setup
- ADDING_BUSINESS_LOGIC.md - Adding features

---

**This feature makes shared hosting deployment easy!** 🚀

Keep your tokens secure and your database backed up!
