<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Blog System - Laravel 11

A simple blog application with user authentication, roles/permissions, posts, comments, an admin panel, caching, middleware logging, Social login (Google/Facebook), and a mobile-friendly REST API.

### Features
- Authentication with Breeze (Blade)
- Social login via Socialite (Google, Facebook)
- Roles & Permissions via spatie/laravel-permission (Admin, User)
- Posts CRUD with soft deletes, comments CRUD
- Admin panel (manage users, posts) protected by `role:admin`
- Caching and eager loading for performance
- Custom middleware for user activity logging
- Custom service provider with view composer (recent posts)
- REST API (Sanctum) for posts and comments
- Basic tests for core flows

### Requirements
- PHP 8.2+
- Composer
- Node 20.19+ (for Vite build)
- Database (MySQL/SQLite)

### Setup
1) Install dependencies
```
composer install
npm install
npm run build
```

2) Configure environment
- Copy `.env.example` to `.env`
- Set DB credentials
- Add Socialite credentials (see OAuth Setup below)

3) Generate key and migrate
```
php artisan key:generate
php artisan migrate --seed
```

4) Run
```
php artisan serve
```

### OAuth Setup (Google & Facebook Login)

#### Google OAuth Setup

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select an existing one
3. Enable **Google+ API** (or Google Identity API)
4. Go to **Credentials** → **Create Credentials** → **OAuth client ID**
5. Choose **Web application**
6. Add authorized redirect URI: `http://localhost:8000/auth/google/callback` (or your domain + `/auth/google/callback`)
7. Copy the **Client ID** and **Client Secret**
8. Add to your `.env` file:
   ```
   GOOGLE_CLIENT_ID=your_client_id_here
   GOOGLE_CLIENT_SECRET=your_client_secret_here
   ```
   Note: Redirect URI is auto-generated from `APP_URL`, or set manually:
   ```
   GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
   ```

#### Facebook OAuth Setup

1. Go to [Facebook Developers](https://developers.facebook.com/)
2. Create a new app or select an existing one
3. Add **Facebook Login** product
4. Go to **Settings** → **Basic**
5. Add **Valid OAuth Redirect URIs**: `http://localhost:8000/auth/facebook/callback` (or your domain + `/auth/facebook/callback`)
6. Copy the **App ID** and **App Secret**
7. Add to your `.env` file:
   ```
   FACEBOOK_CLIENT_ID=your_app_id_here
   FACEBOOK_CLIENT_SECRET=your_app_secret_here
   ```
   Note: Redirect URI is auto-generated from `APP_URL`, or set manually:
   ```
   FACEBOOK_REDIRECT_URI=http://localhost:8000/auth/facebook/callback
   ```

**Note:** For production, replace `localhost:8000` with your actual domain. Social login buttons will appear on the login and register pages once credentials are configured.

### Test Accounts

After running `php artisan migrate --seed`, the following test accounts are available:

**Admin Account:**
- Email: `admin@example.com`
- Password: `password`
- Role: Admin (can access admin panel, manage users and posts)

**Regular User Account:**
- Email: `user@example.com`
- Password: `password`
- Role: User (can create, edit, and delete own posts)

### Usage
- Web UI:
  - Visit `/` and register/login
  - Posts: `/posts`
  - Admin Panel: `/admin` (admin role required)
  - Social login: `/auth/google/redirect`, `/auth/facebook/redirect`

- API (Sanctum):
  - GET `/api/posts`
  - GET `/api/posts/{id}`
  - Authenticated: POST `/api/posts`, PUT `/api/posts/{id}`, DELETE `/api/posts/{id}`
  - Authenticated: POST `/api/posts/{id}/comments`

### Testing
```
php artisan test
```


