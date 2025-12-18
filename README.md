<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# Travel Guide - Laravel Application

A modern travel guide web application built with Laravel 12.x, showcasing destinations around the world with detailed information, itineraries, and booking features.

## About This Project

This application demonstrates Laravel best practices and modern web development techniques, including:

- **Laravel 12.x** - Latest version of the Laravel framework
- **Eloquent ORM** - Database interactions with proper models and relationships
- **Blade Templates** - Component-based templating system
- **Tailwind CSS v4** - Modern utility-first CSS framework
- **Vite** - Fast frontend build tool
- **Pest PHP** - Modern testing framework

## Requirements

Before you begin, ensure your development environment meets these requirements:

- **PHP 8.2 or higher**
- **Composer** - Dependency management
- **Node.js & NPM** (or Bun) - Frontend asset compilation
- **SQLite** (default) or MySQL/PostgreSQL
- **Laravel Installer** (recommended)

## Installation

### Quick Start with Laravel Installer

If you have PHP, Composer, and the Laravel installer set up:

```bash
# Clone the repository
git clone <repository-url> travel-guide
cd travel-guide

# Copy environment file
cp .env.example .env

# Install PHP dependencies
composer install

# Generate application key
php artisan key:generate

# Create SQLite database (if using SQLite)
touch database/database.sqlite

# Run migrations
php artisan migrate

# Seed the database with sample destinations
php artisan db:seed

# Install Node dependencies
npm install

# Build frontend assets
npm run build
```

### Development Server

Start the development environment with a single command:

```bash
composer run dev
```

This will concurrently start:
- **Laravel development server** on `http://localhost:8000`
- **Queue worker** for background jobs
- **Vite dev server** for hot module replacement

Or start them individually:

```bash
# Laravel server
php artisan serve

# Vite (for frontend assets)
npm run dev

# Queue worker (if needed)
php artisan queue:listen
```

## Database Configuration

### SQLite (Default - Recommended for Development)

The application is configured to use SQLite by default. Simply ensure the `database/database.sqlite` file exists:

```bash
touch database/database.sqlite
php artisan migrate
php artisan db:seed
```

### MySQL/PostgreSQL

If you prefer MySQL or PostgreSQL, update your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=travel_guide
DB_USERNAME=root
DB_PASSWORD=your_password
```

Then run migrations:

```bash
php artisan migrate
php artisan db:seed
```

## Features

### Current Features

- 🌍 **Destination Listings** - Browse travel destinations worldwide
- 📝 **Detailed Destination Pages** - Comprehensive information including itineraries, pricing, and highlights
- 🏠 **Home Page** - Featured destinations and testimonials
- 📞 **Contact Form** - Get in touch with form validation
- ℹ️ **About Page** - Learn about the travel guide team

### Technical Features

- **Eloquent Models** - Proper model structure with type-casting
- **Form Request Validation** - Server-side validation
- **Blade Components** - Reusable UI components
- **Route Model Binding** - Automatic model resolution
- **Database Seeders** - Sample data for testing
- **Factory Classes** - Generate test data
- **Modern Frontend** - Vite + Tailwind CSS v4

## Project Structure

```
travel-guide/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── PageController.php       # Static pages
│   │       └── DestinationController.php # Destination routes
│   ├── Models/
│   │   ├── Destination.php              # Destination model
│   │   └── User.php
│   └── Providers/
├── database/
│   ├── factories/
│   │   └── DestinationFactory.php       # Generate test data
│   ├── migrations/
│   │   └── *_create_destinations_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── DestinationSeeder.php        # Sample destinations
├── resources/
│   ├── css/
│   │   └── app.css                      # Tailwind CSS
│   ├── js/
│   │   ├── app.js
│   │   └── bootstrap.js                 # Axios setup
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php            # Main layout
│       ├── destinations/
│       │   ├── index.blade.php
│       │   └── show.blade.php
│       ├── home.blade.php
│       ├── about.blade.php
│       └── contact.blade.php
└── routes/
    └── web.php                          # Application routes
```

## Laravel Best Practices Implemented

✅ **Routing** - RESTful resource controllers with route grouping
✅ **Controllers** - Single responsibility with proper type hints
✅ **Models** - Eloquent models with proper casting and fillable attributes
✅ **Migrations** - Database schema versioning
✅ **Seeders** - Sample data population
✅ **Factories** - Test data generation
✅ **Validation** - Server-side form validation
✅ **Blade Templates** - Component-based views
✅ **Environment Configuration** - Proper .env usage
✅ **Frontend Assets** - Vite integration with Tailwind CSS
✅ **Code Style** - Laravel coding standards

## Testing

Run the test suite:

```bash
# Run all tests
composer test

# Or using Pest directly
php artisan test
```

## Deployment

### Production Checklist

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Generate application key: `php artisan key:generate`
4. Run migrations: `php artisan migrate --force`
5. Optimize: `php artisan optimize`
6. Build assets: `npm run build`

### Recommended Platforms

- **[Laravel Forge](https://forge.laravel.com)** - Server management
- **[Laravel Vapor](https://vapor.laravel.com)** - Serverless deployment
- **[Laravel Cloud](https://cloud.laravel.com)** - Scalable hosting
- **[Netlify](https://netlify.com)** - For static frontend (with API)

## Resources & Documentation

- [Laravel Documentation](https://laravel.com/docs/12.x)
- [Laravel Starter Kits](https://laravel.com/docs/12.x/starter-kits)
- [Tailwind CSS Documentation](https://tailwindcss.com)
- [Pest PHP Testing](https://pestphp.com)
- [Vite Documentation](https://vitejs.dev)

## Contributing

Contributions are welcome! Please follow Laravel's coding standards and submit pull requests for any enhancements.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

Built with ❤️ using Laravel 12.x
