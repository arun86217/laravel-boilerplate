# Laravel PHP Boilerplate

A production-ready Laravel boilerplate template with security, authentication, and MySQL integration pre-configured. This is a foundation for building any web application quickly.

**Status:** Ready to use | **Version:** 1.0 | **Framework:** Laravel 11 | **Database:** MySQL

---

## 📖 Table of Contents

1. [What's Included](#whats-included)
2. [Project Structure](#project-structure)
3. [Installation](#installation)
4. [Configuration](#configuration)
5. [How to Add Business Logic](#how-to-add-business-logic)
6. [Security Features](#security-features)
7. [Database Setup](#database-setup)
8. [File Descriptions](#file-descriptions)
9. [Best Practices](#best-practices)
10. [FAQ](#faq)

---

## 🎯 What's Included

### Pre-Configured Features (Boilerplate)

✅ **Authentication**
- User registration with validation
- Secure login with bcrypt hashing
- Password reset functionality
- Session management
- Logout with session invalidation

✅ **Security Middleware**
- CSRF token protection on all forms
- XSS prevention (output escaping)
- SQL injection prevention (Eloquent ORM)
- Input sanitization
- Security headers (X-Frame-Options, CSP, HSTS, etc.)
- Rate limiting (100 requests/min per IP)
- Activity logging

✅ **Database**
- MySQL configuration (5.7+, 8.0+)
- User table with relationships
- Migrations system
- Seeders (optional)
- Eloquent ORM

✅ **Views & UI**
- Bootstrap 5 responsive layout
- Navigation bar with authentication links
- Flash message display
- Form validation error display
- Blade template engine

✅ **API & Routing**
- RESTful routing pattern
- Web routes with middleware
- CORS support (optional)
- Health check endpoint

✅ **Logging & Monitoring**
- Activity logging middleware
- Error logging
- Debug toolbar (development)
- Multiple log channels

✅ **Configuration**
- Environment-based settings (.env)
- Database configuration
- Cache configuration
- Session configuration
- Mail configuration

---

## 📁 Project Structure

```
LaravelBoilerplate/
├── app/
│   ├── Console/
│   │   └── Kernel.php
│   ├── Exceptions/
│   │   └── Handler.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php (Boilerplate)
│   │   │   └── YourBusinessLogicController.php (Add yours here)
│   │   ├── Middleware/
│   │   │   ├── SecurityHeaders.php (Boilerplate)
│   │   │   ├── InputSanitization.php (Boilerplate)
│   │   │   ├── LogActivity.php (Boilerplate)
│   │   │   ├── RateLimiting.php (Boilerplate)
│   │   │   └── Authenticate.php (Boilerplate)
│   │   ├── Requests/
│   │   │   └── YourValidationRequest.php (Add yours here)
│   │   └── Kernel.php (Boilerplate)
│   ├── Models/
│   │   ├── User.php (Boilerplate)
│   │   └── YourBusinessModel.php (Add yours here)
│   ├── Policies/
│   │   └── YourPolicy.php (Add yours here)
│   └── Providers/
│       └── AppServiceProvider.php (Boilerplate)
├── bootstrap/
│   ├── app.php (Boilerplate)
│   └── cache/ (Auto-generated)
├── config/
│   ├── app.php (Boilerplate)
│   ├── database.php (MySQL configured)
│   ├── logging.php (Boilerplate)
│   └── session.php (Boilerplate)
├── database/
│   ├── migrations/
│   │   ├── create_users_table.php (Boilerplate)
│   │   └── create_your_table.php (Add yours here)
│   ├── factories/
│   │   └── UserFactory.php (Boilerplate)
│   └── seeders/
│       └── DatabaseSeeder.php (Boilerplate)
├── public/
│   ├── index.php (Boilerplate)
│   ├── css/ (Your styles)
│   ├── js/ (Your scripts)
│   └── images/ (Your images)
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php (Boilerplate)
│   │   ├── auth/
│   │   │   ├── login.blade.php (Boilerplate)
│   │   │   ├── register.blade.php (Boilerplate)
│   │   │   └── forgot-password.blade.php (Optional)
│   │   ├── pages/
│   │   │   ├── privacy-policy.blade.php (Boilerplate template)
│   │   │   └── terms-of-service.blade.php (Boilerplate template)
│   │   └── your-feature/ (Add yours here)
│   └── css/
│       └── app.css
├── routes/
│   ├── web.php (Add your routes here)
│   ├── api.php (Optional)
│   └── console.php (Boilerplate)
├── storage/
│   ├── logs/
│   └── cache/
├── tests/ (Optional)
│   ├── Feature/
│   └── Unit/
├── .env.example (Copy to .env)
├── .gitignore (Boilerplate)
├── artisan (Boilerplate CLI)
├── composer.json (Boilerplate)
├── package.json (Boilerplate)
├── SETUP.md (Installation guide)
├── BUSINESS_LOGIC.md (Add your logic here)
└── SECURITY.md (Security features)
```

---

## 🚀 Installation

### Step 1: Clone/Copy This Boilerplate

```bash
# Copy the boilerplate to your project directory
cp -r D:\LaravelBoilerplate D:\MyProject
cd D:\MyProject
```

### Step 2: Install Dependencies

```bash
composer install
npm install
```

### Step 3: Configure Environment

```bash
# Copy environment template
cp .env.example .env

# Edit .env with your settings
# Change: APP_NAME, DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD
```

### Step 4: Generate App Key

```bash
php artisan key:generate
```

### Step 5: Create Database

```bash
# Create MySQL database
mysql -u root -p
CREATE DATABASE your_project_db;
exit;
```

### Step 6: Run Migrations

```bash
php artisan migrate
```

### Step 7: Start Development Server

```bash
php artisan serve --host=localhost --port=8000
```

Visit: `http://localhost:8000`

---

## ⚙️ Configuration

### .env Setup

```env
APP_NAME="Your App Name"
APP_ENV=local
APP_KEY=base64:xxxxx (Generated)
APP_DEBUG=true (Set to false in production)
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_project_db
DB_USERNAME=root
DB_PASSWORD=your_password

LOG_CHANNEL=stack
CACHE_DRIVER=file
SESSION_DRIVER=file
```

### Database Configuration

Edit `config/database.php`:
- Connection: MySQL
- Host: localhost
- Port: 3306
- Username: root
- Password: your password

### Security Settings

Edit `.env`:
```env
APP_DEBUG=false (Production)
APP_ENV=production (Production)
HTTPS_REDIRECT=true (Production)
```

---

## 💼 How to Add Business Logic

### Overview

This boilerplate provides the foundation. Your business logic goes on top of it. Here's how:

### 1. Create Your Data Models

**File:** `app/Models/YourModel.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YourModel extends Model
{
    protected $fillable = ['name', 'description', 'user_id'];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
```

### 2. Create Database Migrations

**File:** `database/migrations/2024_01_01_000000_create_your_table.php`

```bash
php artisan make:migration create_your_table
```

```php
<?php

public function up()
{
    Schema::create('your_table', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained();
        $table->string('name');
        $table->text('description');
        $table->timestamps();
    });
}
```

Run migration:
```bash
php artisan migrate
```

### 3. Create Controllers

**File:** `app/Http/Controllers/YourController.php`

```bash
php artisan make:controller YourController --resource
```

```php
<?php

namespace App\Http\Controllers;

use App\Models\YourModel;

class YourController extends Controller
{
    public function index()
    {
        $items = auth()->user()->yourModels; // Your business logic
        return view('your-feature.index', ['items' => $items]);
    }
    
    public function store(Request $request)
    {
        // Your business logic
        auth()->user()->yourModels()->create($request->validated());
        return redirect()->route('your.index');
    }
}
```

### 4. Create Form Requests (Validation)

**File:** `app/Http/Requests/YourRequest.php`

```bash
php artisan make:request YourRequest
```

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class YourRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }
    
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
        ];
    }
}
```

### 5. Create Views

**File:** `resources/views/your-feature/index.blade.php`

```blade
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Your Feature</h1>
    
    @foreach($items as $item)
        <div class="card">
            <h5>{{ $item->name }}</h5>
            <p>{{ $item->description }}</p>
        </div>
    @endforeach
</div>
@endsection
```

### 6. Add Routes

**File:** `routes/web.php`

```php
Route::middleware('auth')->group(function () {
    Route::resource('your-feature', YourController::class);
});
```

### 7. Create Authorization Policy (Optional)

**File:** `app/Policies/YourPolicy.php`

```bash
php artisan make:policy YourPolicy --model=YourModel
```

```php
<?php

namespace App\Policies;

use App\Models\User;
use App\Models\YourModel;

class YourPolicy
{
    public function update(User $user, YourModel $model)
    {
        return $user->id === $model->user_id;
    }
    
    public function delete(User $user, YourModel $model)
    {
        return $user->id === $model->user_id;
    }
}
```

---

## 🔒 Security Features

All pre-configured and automatic:

### CSRF Protection
```blade
<form method="POST">
    @csrf
    <!-- Form fields -->
</form>
```

### XSS Prevention
```blade
{{ $variable }}              <!-- Safe: auto-escaped -->
{!! $html_content !!}        <!-- Unsafe: only if trusted -->
```

### SQL Injection Prevention
```php
// Safe: Using Eloquent
User::where('email', $email)->first();

// Never do this:
User::whereRaw("email = '$email'")->first(); // UNSAFE!
```

### Input Validation
```php
// In controller
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users',
]);
```

### Rate Limiting
```php
// Already configured in middleware
// 100 requests per 60 seconds per IP
```

### Activity Logging
```php
// Automatically logs all POST/PUT/DELETE requests
// Check: storage/logs/activity.log
```

---

## 🗄️ Database Setup

### Create Tables

```bash
php artisan make:migration create_posts_table
```

### Run Migrations

```bash
php artisan migrate
```

### Rollback (Undo)

```bash
php artisan migrate:rollback
```

### Reset All

```bash
php artisan migrate:reset
```

### Seed Data (Optional)

```bash
php artisan db:seed
```

---

## 📄 File Descriptions

### Boilerplate Files (Don't modify unless necessary)

| File | Purpose |
|------|---------|
| `bootstrap/app.php` | Laravel initialization |
| `app/Http/Kernel.php` | Middleware configuration |
| `config/app.php` | Application configuration |
| `config/database.php` | Database configuration |
| `routes/console.php` | Console commands |
| `artisan` | Laravel CLI tool |
| `public/index.php` | Application entry point |

### Customize These Files

| File | What to Do |
|------|-----------|
| `.env` | Add your database credentials |
| `routes/web.php` | Add your application routes |
| `app/Models/User.php` | Customize user model if needed |
| `resources/views/layouts/app.blade.php` | Customize layout/navigation |
| `app/Http/Controllers/` | Add your business logic controllers |
| `app/Models/` | Add your business models |
| `database/migrations/` | Add your business logic tables |
| `resources/views/` | Add your business logic views |

---

## ✅ Best Practices

### 1. Use Models for Database Access
```php
// Good
$user = User::find($id);

// Avoid
$user = DB::select("SELECT * FROM users WHERE id = $id");
```

### 2. Validate Input
```php
// Always validate
$request->validate([
    'email' => 'required|email',
    'password' => 'required|min:8',
]);
```

### 3. Use Policies for Authorization
```php
// Check authorization
$this->authorize('update', $model);
```

### 4. Use Migrations for Schema Changes
```bash
# Never modify tables manually
php artisan make:migration add_column_to_table
```

### 5. Keep Logic in Models
```php
// Model
public function isActive()
{
    return $this->status === 'active';
}

// View
@if($user->isActive())
```

### 6. Use Form Requests for Validation
```php
public function store(YourRequest $request)
{
    // Already validated
    $data = $request->validated();
}
```

### 7. Log Important Actions
```php
Log::info('User login', ['user_id' => auth()->id()]);
```

### 8. Handle Errors Gracefully
```php
try {
    // Your logic
} catch (\Exception $e) {
    Log::error('Error', ['error' => $e->getMessage()]);
    return redirect()->back()->with('error', 'Something went wrong');
}
```

---

## 🎓 Common Tasks

### Create a New Feature

1. Create migration: `php artisan make:migration create_feature_table`
2. Create model: `php artisan make:model Feature`
3. Create controller: `php artisan make:controller FeatureController --resource`
4. Create request: `php artisan make:request StoreFeatureRequest`
5. Create views: `resources/views/features/`
6. Add routes: `routes/web.php`

### Add User Relationship

```php
// In User model
public function yourModels()
{
    return $this->hasMany(YourModel::class);
}

// In YourModel
public function user()
{
    return $this->belongsTo(User::class);
}

// In migration
$table->foreignId('user_id')->constrained();
```

### Add Validation

```php
public function rules()
{
    return [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:8|confirmed',
        'age' => 'nullable|integer|min:18',
    ];
}
```

### Add Authorization

```php
// In policy
public function update(User $user, Post $post)
{
    return $user->id === $post->user_id;
}

// In controller
$this->authorize('update', $post);
```

---

## ❓ FAQ

**Q: How do I add authentication to my features?**
A: Use `auth()->user()` and `middleware('auth')` on routes.

**Q: How do I prevent SQL injection?**
A: Always use Eloquent ORM or parameter binding, never raw SQL with user input.

**Q: How do I add a new table?**
A: Create migration → Create model → Create controller → Add routes

**Q: How do I protect admin-only actions?**
A: Use policies or check `auth()->user()->isAdmin()` in controller

**Q: How do I send emails?**
A: Configure MAIL_* in .env, then use `Mail::send()` or `Mailable` class

**Q: How do I add API endpoints?**
A: Use `routes/api.php` and return JSON responses

**Q: How do I test my code?**
A: Create tests in `tests/` folder and run `php artisan test`

**Q: How do I deploy to production?**
A: Set `APP_ENV=production`, `APP_DEBUG=false`, use HTTPS, and follow Laravel deployment guide

---

## 📚 Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Eloquent ORM](https://laravel.com/docs/eloquent)
- [Blade Templates](https://laravel.com/docs/blade)
- [Laravel Security](https://laravel.com/docs/security)
- [MySQL Documentation](https://dev.mysql.com/doc/)

---

## 📝 Next Steps

1. Copy this boilerplate to your project directory
2. Follow the **Installation** section above
3. Review the **How to Add Business Logic** section
4. Read **File Descriptions** to understand the structure
5. Start building your features in the designated areas
6. Follow **Best Practices** for code quality

---

**Status:** Ready to use ✅

This boilerplate handles all the infrastructure. Focus on your business logic!

Happy coding! 🚀
