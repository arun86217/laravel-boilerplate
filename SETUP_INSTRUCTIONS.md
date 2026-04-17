# Complete Setup Instructions

Detailed setup guide for different operating systems.

---

## Prerequisites

### Required
- **PHP 8.1+** with these extensions:
  - openssl
  - pdo
  - pdo_mysql
  - mbstring
  - tokenizer
  - json
  - xml
  - ctype
  - fileinfo

- **MySQL 5.7+** or **MySQL 8.0+**

- **Composer** (https://getcomposer.org/)

### Optional
- **Node.js & npm** (for frontend assets)
- **Git** (for version control)

---

## Setup on Windows

### 1. Install Prerequisites

**PHP 8.1+**
- Download from: https://windows.php.net/download/
- Or use: https://chocolatey.org/ (package manager)
  ```powershell
  choco install php
  ```

**MySQL**
- Download from: https://dev.mysql.com/downloads/mysql/
- Or use Chocolatey:
  ```powershell
  choco install mysql
  ```

**Composer**
- Download from: https://getcomposer.org/
- Or use Chocolatey:
  ```powershell
  choco install composer
  ```

### 2. Verify Installation

```powershell
php --version
mysql --version
composer --version
```

### 3. Clone/Copy Boilerplate

```powershell
# Copy to your desired location
Copy-Item -Path "D:\LaravelBoilerplate" -Destination "D:\MyProject" -Recurse
cd D:\MyProject
```

### 4. Install Dependencies

```powershell
composer install
npm install  # if Node.js is installed
```

### 5. Create .env File

```powershell
Copy-Item .env.example -Destination .env
```

Edit `.env` with your database credentials:
```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=my_database
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 6. Generate App Key

```powershell
php artisan key:generate
```

### 7. Create Database

```powershell
mysql -u root -p
```

In MySQL prompt:
```sql
CREATE DATABASE my_database;
EXIT;
```

### 8. Run Migrations

```powershell
php artisan migrate
```

### 9. Start Server

```powershell
php artisan serve
```

Visit: **http://localhost:8000**

---

## Setup on macOS

### 1. Install Prerequisites

Using **Homebrew** (recommended):

```bash
# Install Homebrew if not already installed
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# Install PHP 8.1
brew install php@8.1
brew link php@8.1

# Install MySQL
brew install mysql
brew services start mysql

# Install Composer
brew install composer
```

### 2. Verify Installation

```bash
php --version
mysql --version
composer --version
```

### 3. Copy Boilerplate

```bash
cp -r /path/to/LaravelBoilerplate /path/to/MyProject
cd /path/to/MyProject
```

### 4. Install Dependencies

```bash
composer install
npm install  # if Node.js is installed
```

### 5. Create .env File

```bash
cp .env.example .env
```

Edit `.env`:
```bash
nano .env
# Update database credentials
```

### 6. Generate App Key

```bash
php artisan key:generate
```

### 7. Create Database

```bash
mysql -u root -p
```

In MySQL:
```sql
CREATE DATABASE my_database;
EXIT;
```

### 8. Run Migrations

```bash
php artisan migrate
```

### 9. Start Server

```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## Setup on Linux (Ubuntu/Debian)

### 1. Install Prerequisites

```bash
# Update package manager
sudo apt update
sudo apt upgrade

# Install PHP 8.1
sudo apt install php8.1 php8.1-cli php8.1-mysql php8.1-mbstring php8.1-xml php8.1-json

# Install MySQL
sudo apt install mysql-server

# Install Composer
curl -sS https://getcomposer.org/installer | sudo php -- --install-dir=/usr/local/bin --filename=composer

# Install Node.js (optional)
sudo apt install nodejs npm
```

### 2. Verify Installation

```bash
php --version
mysql --version
composer --version
```

### 3. Copy Boilerplate

```bash
cp -r /path/to/LaravelBoilerplate /path/to/MyProject
cd /path/to/MyProject
```

### 4. Install Dependencies

```bash
composer install
npm install  # if Node.js is installed
```

### 5. Create .env File

```bash
cp .env.example .env
```

Edit `.env`:
```bash
sudo nano .env
# Update database credentials
```

### 6. Generate App Key

```bash
php artisan key:generate
```

### 7. Create Database

```bash
sudo mysql -u root -p
```

In MySQL:
```sql
CREATE DATABASE my_database;
EXIT;
```

### 8. Set Permissions

```bash
sudo chown -R $USER:$USER .
chmod -R 755 bootstrap/cache
chmod -R 755 storage
```

### 9. Run Migrations

```bash
php artisan migrate
```

### 10. Start Server

```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## Post-Installation

### 1. Test Authentication

- Go to `/register` and create a test account
- Go to `/login` and login
- You should see the dashboard
- Try `/logout` to logout

### 2. Test Security Features

**CSRF Protection:**
- Submit a form without `@csrf` - should fail
- Submit a form with `@csrf` - should work

**Rate Limiting:**
- Send 101+ requests to the same endpoint in 60 seconds
- Should get HTTP 429 response after 100 requests

**Activity Logging:**
- Make POST/PUT/DELETE requests
- Check `storage/logs/activity.log` for entries

### 3. Review Documentation

Read the included documentation:
- `README.md` - Overview
- `BOILERPLATE_COMPONENTS.md` - Technical details
- `ADDING_BUSINESS_LOGIC.md` - How to add features
- `RATE_LIMITING.md` - Rate limiting guide
- `BOILERPLATE_SUMMARY.txt` - Quick reference

---

## Troubleshooting

### "Command not found: php"
**Windows:**
- Add PHP to PATH environment variable
- Restart terminal/cmd

**macOS/Linux:**
```bash
# Check PHP location
which php
# Add to PATH if needed
export PATH="/usr/local/opt/php@8.1/bin:$PATH"
```

### "Connection refused" to MySQL
**Check if MySQL is running:**

**Windows:**
```powershell
# Start MySQL service
net start MySQL80  # or your version
```

**macOS:**
```bash
brew services start mysql
```

**Linux:**
```bash
sudo systemctl start mysql
```

### "No such file or directory" for bootstrap/cache
```bash
mkdir -p bootstrap/cache
# On Linux/macOS:
chmod 755 bootstrap/cache
```

### "SQLSTATE[HY000] [2002]"
- Verify MySQL is running
- Check DB credentials in .env
- Verify database exists
- Check MySQL port (default 3306)

### Migrations failing
```bash
# Force run migrations (use with caution)
php artisan migrate --force

# Rollback last migration
php artisan migrate:rollback

# Reset all migrations
php artisan migrate:reset
```

---

## Useful Commands

```bash
# Start development server
php artisan serve

# Run migrations
php artisan migrate

# Create new model
php artisan make:model ModelName

# Create new controller
php artisan make:controller ControllerName --resource

# Create new migration
php artisan make:migration create_table_name

# View logs
tail -f storage/logs/laravel.log

# Clear cache
php artisan cache:clear

# View database
mysql -u root -p database_name
```

---

## Next Steps

1. Read `QUICK_START.md` for a 5-minute setup
2. Read `README.md` for full documentation
3. Follow `ADDING_BUSINESS_LOGIC.md` to add features
4. Check `BOILERPLATE_COMPONENTS.md` for technical details

---

## Need Help?

- Check `BOILERPLATE_SUMMARY.txt` for troubleshooting
- Review Laravel docs: https://laravel.com/docs
- Check MySQL docs: https://dev.mysql.com/doc/
- Run `php artisan help` for Artisan command help

Good luck! 🚀
