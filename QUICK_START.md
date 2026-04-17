# Quick Start Guide

Get your Laravel boilerplate up and running in 5 minutes!

---

## Prerequisites

- PHP 8.1 or higher
- MySQL 5.7 or higher
- Composer installed
- Node.js and npm (optional, for frontend assets)

---

## Installation Steps

### 1. Install PHP Dependencies

```bash
composer install
```

### 2. Copy Environment File

```bash
cp .env.example .env
```

### 3. Generate Application Key

```bash
php artisan key:generate
```

### 4. Configure Database

Edit `.env` and update these lines with your MySQL credentials:

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Create Database

```bash
mysql -u root -p
CREATE DATABASE your_database_name;
exit;
```

### 6. Run Migrations

```bash
php artisan migrate
```

### 7. (Optional) Seed Database

```bash
php artisan db:seed
```

This creates 6 test users. Login with:
- Email: `test@example.com`
- Password: `password`

### 8. Start Development Server

```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## What's Available Now?

✅ **Authentication**
- User registration at `/register`
- User login at `/login`
- User logout functionality

✅ **Security**
- CSRF protection on all forms
- XSS prevention (output escaping)
- SQL injection prevention (Eloquent ORM)
- Input sanitization
- Rate limiting (100 requests/60s per IP)
- Activity logging
- Security headers

✅ **Views**
- Home page at `/`
- Dashboard at `/dashboard` (protected)
- Login page at `/login`
- Register page at `/register`
- Privacy Policy at `/privacy`
- Terms of Service at `/terms`

---

## Next Steps

1. **Read the Documentation**
   - `README.md` - Full overview
   - `BOILERPLATE_COMPONENTS.md` - Technical details
   - `ADDING_BUSINESS_LOGIC.md` - How to add features
   - `RATE_LIMITING.md` - Rate limiting details

2. **Add Your Features**
   - Create migrations: `php artisan make:migration create_your_table`
   - Create models: `php artisan make:model YourModel`
   - Create controllers: `php artisan make:controller YourController --resource`
   - Add routes in `routes/web.php`
   - Create views in `resources/views/`

3. **Follow the 8-Step Pattern** (see ADDING_BUSINESS_LOGIC.md)
   - Migration
   - Model
   - Form Request
   - Controller
   - Policy
   - Views
   - Routes
   - Test

---

## Common Commands

```bash
# Create new migration
php artisan make:migration create_users_table

# Create new model
php artisan make:model User

# Create new controller
php artisan make:controller UserController --resource

# Create new request (validation)
php artisan make:request StoreUserRequest

# Create new policy
php artisan make:policy UserPolicy --model=User

# Run migrations
php artisan migrate

# Rollback last migration
php artisan migrate:rollback

# Seed database
php artisan db:seed

# Clear cache
php artisan cache:clear

# View logs
tail -f storage/logs/laravel.log
tail -f storage/logs/activity.log
```

---

## Testing Your Setup

1. Visit `http://localhost:8000` - Should see home page
2. Click "Register" - Create new account
3. Login with your account
4. Visit `/dashboard` - Should see dashboard
5. Click your name dropdown and logout

---

## Troubleshooting

**Error: "No such file or directory" for bootstrap/cache**
```bash
mkdir -p bootstrap/cache
chmod 775 bootstrap/cache
```

**Error: "Connection refused" for database**
- Check MySQL is running
- Verify DB credentials in .env
- Ensure database exists

**Error: "SQLSTATE" when running migrations**
- Verify .env database settings
- Make sure MySQL user has access to the database
- Try: `php artisan migrate --force`

---

## File Structure

```
LaravelBoilerplate/
├── app/
│   ├── Models/User.php (Add your models here)
│   ├── Http/
│   │   ├── Controllers/ (Add your controllers here)
│   │   ├── Middleware/ (Security - don't modify)
│   │   └── Requests/ (Add your validation here)
│   └── Policies/ (Add your authorization here)
├── database/
│   └── migrations/ (Add your migrations here)
├── resources/
│   └── views/ (Add your views here)
├── routes/
│   └── web.php (Add your routes here)
├── .env (Configure database)
└── README.md (Full documentation)
```

---

## That's It! 🎉

Your boilerplate is ready. Start building your application!

See `ADDING_BUSINESS_LOGIC.md` for step-by-step examples of adding features.
