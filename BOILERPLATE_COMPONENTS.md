# Boilerplate Components Guide

Complete documentation of all pre-configured boilerplate components that come with this Laravel template.

---

## 📋 Core Components

### 1. Authentication System

**Location:** `app/Http/Controllers/AuthController.php`

**What it does:**
- User registration
- Secure login
- Password reset
- Session management
- Logout functionality

**How to use:**
```php
// Login a user
Auth::attempt(['email' => $email, 'password' => $password]);

// Get current user
auth()->user();

// Check if authenticated
auth()->check();

// Logout
Auth::logout();
```

**Modified Routes:**
```php
Route::middleware('guest')->group(function () {
    Route::get('/login', ...);
    Route::post('/login', ...);
    Route::get('/register', ...);
    Route::post('/register', ...);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', ...);
});
```

---

### 2. Security Middleware

**Location:** `app/Http/Middleware/`

#### SecurityHeaders Middleware
```php
// Sets security HTTP headers
// X-Frame-Options: Prevents clickjacking
// X-Content-Type-Options: Prevents MIME sniffing
// X-XSS-Protection: Enables XSS filter
// Content-Security-Policy: Restricts resource loading
// Strict-Transport-Security: Forces HTTPS
// Referrer-Policy: Controls referrer information
// Permissions-Policy: Restricts browser features
```

#### InputSanitization Middleware
```php
// Cleans all input data
// Removes null bytes
// Removes control characters
// Removes invalid UTF-8
// Trims whitespace
```

#### LogActivity Middleware
```php
// Logs all state-changing requests (POST, PUT, DELETE)
// Records: user, IP, method, path, timestamp
// Stored in: storage/logs/activity.log
```

#### RateLimiting Middleware
```php
// Limits requests per IP
// Default: 100 requests per 60 seconds
// Returns: HTTP 429 when exceeded
```

#### Authenticate Middleware
```php
// Requires user to be logged in
// Redirects to login if not authenticated
// Applied to protected routes
```

---

### 3. User Model

**Location:** `app/Models/User.php`

**Features:**
- Email unique constraint
- Password hashing with bcrypt
- Authenticatable interface
- Timestamps (created_at, updated_at)
- Fillable fields: name, email, password
- Hidden fields: password, remember_token

**Methods:**
```php
// Hash password on creation
protected static function boot()
{
    parent::boot();
    static::creating(function ($model) {
        $model->password = bcrypt($model->password);
    });
}

// Check if password matches
Auth::attempt(['email' => $email, 'password' => $password]);
```

**Relationships:**
```php
// Add your relationships here
public function posts()
{
    return $this->hasMany(Post::class);
}
```

---

### 4. Database Configuration

**Location:** `config/database.php`

**Pre-configured:**
- MySQL 5.7+ and 8.0+
- Connection: mysql
- Host: localhost (from .env)
- Port: 3306
- Charset: utf8mb4
- Collation: utf8mb4_unicode_ci

**Usage:**
```php
// Query using Eloquent
User::all();
User::find($id);
User::where('email', $email)->first();

// Create
User::create(['name' => 'John', 'email' => 'john@example.com']);

// Update
$user->update(['name' => 'Jane']);

// Delete
$user->delete();
```

---

### 5. Migrations System

**Location:** `database/migrations/`

**Pre-configured Migrations:**
- `create_users_table` - Users table
- `create_password_resets_table` - Password reset tokens
- `create_failed_jobs_table` - Failed jobs

**Create new migration:**
```bash
php artisan make:migration create_posts_table
```

**Migration structure:**
```php
public function up()
{
    Schema::create('posts', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained();
        $table->string('title');
        $table->text('content');
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('posts');
}
```

**Run migrations:**
```bash
php artisan migrate          # Run all pending
php artisan migrate:reset    # Reset all
php artisan migrate:refresh  # Reset and re-run
```

---

### 6. CSRF Protection

**Automatic everywhere:**
- All POST/PUT/DELETE requests require CSRF token
- Token stored in session
- Validated by VerifyCsrfToken middleware

**Usage in forms:**
```blade
<form method="POST" action="/your-route">
    @csrf
    <!-- Form fields -->
</form>
```

---

### 7. Input Sanitization

**Automatic on all requests:**
- Removes null bytes
- Removes control characters
- Removes invalid UTF-8 sequences
- Trims whitespace

**No action needed** - automatically applied to all inputs

---

### 8. Rate Limiting

**Default configuration:**
- 100 requests per 60 seconds per IP
- Returns HTTP 429 when exceeded
- Configured in RateLimiting middleware

**Customize in .env:**
```env
RATE_LIMIT=100
RATE_LIMIT_PERIOD=60
```

---

### 9. Activity Logging

**What gets logged:**
- POST requests (Create)
- PUT requests (Update)
- DELETE requests (Delete)
- User ID
- User IP address
- Request method
- Request path
- Response status code
- Timestamp

**View logs:**
```bash
tail -f storage/logs/activity.log
```

**Access in code:**
```php
Log::channel('activity')->info('User action', [
    'user_id' => auth()->id(),
    'action' => 'created_post',
    'model_id' => $post->id,
]);
```

---

### 10. Environment Configuration

**Location:** `.env` (copy from `.env.example`)

**Pre-configured settings:**
```env
APP_NAME=YourAppName
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=
DB_USERNAME=root
DB_PASSWORD=

LOG_CHANNEL=stack
CACHE_DRIVER=file
SESSION_DRIVER=file
```

---

### 11. Views & Layout

**Location:** `resources/views/`

**Pre-configured:**
- `layouts/app.blade.php` - Main layout template
- `auth/login.blade.php` - Login form
- `auth/register.blade.php` - Registration form
- Bootstrap 5 CSS included
- Flash message display
- Error display
- Navigation bar with auth links

**Extend layout:**
```blade
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Your Content</h1>
</div>
@endsection
```

---

### 12. Routing Configuration

**Location:** `routes/web.php`

**Pre-configured routes:**
- Auth routes (login, register, logout)
- API routes available (routes/api.php)
- Middleware groups set up
- Health check endpoint

**Add your routes:**
```php
// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::resource('posts', PostController::class);
});

// Public routes
Route::get('/', [HomeController::class, 'index']);
```

---

### 13. Error Handling

**Location:** `app/Exceptions/Handler.php`

**Pre-configured:**
- Production error page (no debug info)
- Development error page (full debug info)
- Logging of all exceptions
- Graceful error responses

**Custom error handling:**
```php
public function render($request, Throwable $exception)
{
    if ($exception instanceof ModelNotFoundException) {
        return response()->view('errors.404', [], 404);
    }

    return parent::render($request, $exception);
}
```

---

### 14. Session Management

**Location:** `config/session.php`

**Pre-configured:**
- Session driver: file
- Session lifetime: 120 minutes
- Secure cookies in production
- HttpOnly cookies enabled

**Usage:**
```php
// Store
session(['user_preference' => 'dark_mode']);

// Retrieve
$preference = session('user_preference');

// Flash message
return redirect()->with('success', 'Task completed!');

// Display in view
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
```

---

### 15. Logging Configuration

**Location:** `config/logging.php`

**Pre-configured channels:**
- `stack` - Default (logs to all)
- `single` - Single file
- `daily` - Daily rotation
- `slack` - Slack notifications
- `syslog` - System log
- `errorlog` - Error log

**Usage:**
```php
Log::info('Information message');
Log::warning('Warning message');
Log::error('Error message');
Log::debug('Debug message');

// Custom channels
Log::channel('activity')->info('User action');
```

---

## 🔧 Customization Points

### Things You'll Likely Customize

1. **User Model**
   - Add custom fields
   - Add relationships
   - Add custom methods

2. **Middleware**
   - Add custom middleware for your logic
   - Modify rate limiting
   - Add additional security checks

3. **Routes**
   - Add all your business logic routes
   - Add API endpoints
   - Add admin routes

4. **Views**
   - Customize layout
   - Add your feature views
   - Customize styling

5. **Database**
   - Add migrations for your tables
   - Add model relationships
   - Add indexes for performance

6. **Controllers**
   - Create feature-specific controllers
   - Implement business logic
   - Handle requests and responses

7. **Configuration**
   - Add custom configuration files
   - Add environment variables
   - Configure services

---

## 🚫 Things NOT to Modify (Usually)

- `bootstrap/app.php` - Laravel bootstrap
- `artisan` - CLI tool
- `public/index.php` - Entry point
- `config/database.php` - Use .env instead
- `config/app.php` - Use .env for settings
- Core middleware files - Create new ones instead

---

## 📊 Component Interaction Diagram

```
Request
  ↓
SecurityHeaders Middleware (Add security headers)
  ↓
InputSanitization Middleware (Clean input)
  ↓
VerifyCsrfToken Middleware (Check CSRF token)
  ↓
Authenticate Middleware (Check auth if needed)
  ↓
LogActivity Middleware (Log the action)
  ↓
RateLimiting Middleware (Check rate limit)
  ↓
Your Controller (Business logic)
  ↓
Your Model (Database interaction)
  ↓
View/Response (Output)
```

---

## ✅ Verification Checklist

After installation, verify these work:

- [ ] User registration works
- [ ] User login works
- [ ] User logout works
- [ ] CSRF token protection enabled
- [ ] Security headers present
- [ ] Rate limiting working
- [ ] Activity logging working
- [ ] Database connection working
- [ ] Migrations run successfully
- [ ] Views display correctly

---

**All boilerplate components are production-ready and automatically applied to your application!**

Focus on building your business logic on top of this solid foundation.
