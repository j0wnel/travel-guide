# XAMPP Setup Guide for Travel Guide Application

This guide will help you set up and run the Travel Guide Laravel application on XAMPP.

## Prerequisites

- **XAMPP** (Download from [https://www.apachefriends.org/](https://www.apachefriends.org/))
- **Composer** (Download from [https://getcomposer.org/](https://getcomposer.org/))
- **Node.js & NPM** (Download from [https://nodejs.org/](https://nodejs.org/))
- **Git** (Optional, for cloning the repository)

## Step 1: Install XAMPP

1. Download and install XAMPP for Windows
2. Install it in the default location: `C:\xampp`
3. Make sure to install Apache and MySQL components

## Step 2: Configure PHP in XAMPP

1. Open XAMPP Control Panel as Administrator
2. Navigate to `C:\xampp\php\php.ini`
3. Enable required extensions by removing the semicolon (`;`) from the beginning of these lines:
   ```ini
   extension=fileinfo
   extension=gd
   extension=mbstring
   extension=openssl
   extension=pdo_mysql
   extension=curl
   extension=zip
   ```

## Step 3: Setup the Project

### 3.1 Place Project in htdocs

1. Copy the `travel-guide` folder to `C:\xampp\htdocs\`
2. Your project path should be: `C:\xampp\htdocs\travel-guide`

### 3.2 Install Composer Dependencies

1. Open Command Prompt or PowerShell as Administrator
2. Navigate to the project directory:
   ```bash
   cd C:\xampp\htdocs\travel-guide
   ```
3. Install PHP dependencies:
   ```bash
   composer install
   ```

### 3.3 Install NPM Dependencies

1. In the same directory, run:
   ```bash
   npm install
   ```

## Step 4: Configure Environment

1. Copy `.env.example` to `.env`:
   ```bash
   copy .env.example .env
   ```

2. Generate application key:
   ```bash
   php artisan key:generate
   ```

3. Edit the `.env` file and configure database settings:
   ```env
   APP_NAME="Travel Guide"
   APP_ENV=local
   APP_KEY=base64:your-key-here
   APP_DEBUG=true
   APP_URL=http://localhost/travel-guide/public

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=travel_guide
   DB_USERNAME=root
   DB_PASSWORD=
   ```

## Step 5: Setup Database

1. Start Apache and MySQL from XAMPP Control Panel
2. Open phpMyAdmin by visiting: `http://localhost/phpmyadmin`
3. Create a new database named `travel_guide`
4. Click on "New" in the left sidebar
5. Enter database name: `travel_guide`
6. Select collation: `utf8mb4_unicode_ci`
7. Click "Create"

## Step 6: Run Migrations and Seeders

1. In your project directory, run:
   ```bash
   php artisan migrate
   ```

2. Seed the database with sample data:
   ```bash
   php artisan db:seed
   ```

## Step 7: Build Frontend Assets

1. For development:
   ```bash
   npm run dev
   ```

2. For production:
   ```bash
   npm run build
   ```

## Step 8: Access the Application

1. Make sure Apache and MySQL are running in XAMPP Control Panel
2. Open your browser and visit:
   - **Main application**: `http://localhost/travel-guide/public`
   - Or create a virtual host (see Optional Configuration below)

## Optional: Configure Virtual Host

For easier access (e.g., `http://travel-guide.test`), configure a virtual host:

### 1. Edit Apache Virtual Hosts

Open `C:\xampp\apache\conf\extra\httpd-vhost.conf` and add:

```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/travel-guide/public"
    ServerName travel-guide.test
    <Directory "C:/xampp/htdocs/travel-guide/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### 2. Edit Windows Hosts File

1. Open `C:\Windows\System32\drivers\etc\hosts` as Administrator
2. Add this line:
   ```
   127.0.0.1 travel-guide.test
   ```

### 3. Restart Apache

Restart Apache from XAMPP Control Panel, then visit: `http://travel-guide.test`

## Troubleshooting

### Port 80 or 443 Already in Use

If Apache won't start:
1. Open XAMPP Control Panel
2. Click "Config" → "Service and Port Settings"
3. Change the main port from 80 to 8080
4. Update your `.env` file: `APP_URL=http://localhost:8080/travel-guide/public`

### Permission Errors

If you encounter permission errors:
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

On Windows, right-click folders → Properties → Security → Edit → Add "Everyone" with Full Control

### Database Connection Failed

1. Ensure MySQL is running in XAMPP
2. Verify database credentials in `.env`
3. Check if `travel_guide` database exists in phpMyAdmin

### Composer Install Errors

Make sure PHP is in your system PATH:
1. Add `C:\xampp\php` to Windows Environment Variables
2. Restart Command Prompt/PowerShell

### NPM Install Errors

Clear npm cache and try again:
```bash
npm cache clean --force
npm install
```

## Useful Commands

```bash
# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Fresh migration with seeding
php artisan migrate:fresh --seed

# Clear application cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Start Vite dev server
npm run dev

# Build for production
npm run build

# Run tests
php artisan test
```

## Next Steps

After successful setup:
1. Read [LEARNING.md](LEARNING.md) to understand the project structure
2. Explore the codebase in `app/`, `resources/`, and `routes/`
3. Check out the models in `app/Models/`
4. Review the views in `resources/views/`

## Support

If you encounter issues not covered here, check:
- Laravel Documentation: [https://laravel.com/docs](https://laravel.com/docs)
- XAMPP Documentation: [https://www.apachefriends.org/docs/](https://www.apachefriends.org/docs/)
