# Spare Parts Dealers Map Application

A Laravel web application for displaying authorized spare parts dealers on an interactive OpenStreetMap. Customers can find the nearest dealers to their location. Dealers register and are approved by admins before appearing on the map.

## Tech Stack

- **Backend:** Laravel 11
- **Database:** MySQL
- **Frontend:** TailwindCSS, Livewire 3, Alpine.js
- **Map:** OpenStreetMap + Leaflet.js (with marker clustering)
- **Auth:** Custom auth with roles
- **Roles:** spatie/laravel-permission

## Setup Instructions

### 1. Install PHP Dependencies

Open your terminal (Windows CMD/PowerShell where PHP is accessible via WampServer):

```bash
cd spare-parts-dealers
composer install
```

### 2. Environment Setup

```bash
copy .env.example .env
php artisan key:generate
```

### 3. Create Database

Open phpMyAdmin or MySQL terminal and create the database:

```sql
CREATE DATABASE spare_parts_dealers CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Run Migrations & Seeders

```bash
php artisan migrate
php artisan db:seed
```

### 5. Storage Link

```bash
php artisan storage:link
```

### 6. Install Frontend Dependencies

```bash
npm install
npm run build
```

### 7. Start the Application

```bash
php artisan serve
```

Visit: http://localhost:8000

## Default Accounts

| Role    | Email              | Password |
|---------|--------------------|----------|
| Admin   | admin@example.com  | password |
| Dealer  | ahmad@example.com  | password |

## Features

- **Public Map** (`/dealers-map`): Interactive map with geolocation, city search, marker clustering
- **Nearest Dealers**: Haversine formula API endpoint (`/api/dealers/nearby`)
- **Dealer Registration**: Form with interactive map location picker
- **Dealer Dashboard**: Edit shop info, phone, address, logo, map location
- **Admin Panel** (`/admin`): Dashboard stats, dealer management (approve/reject/delete), search & filter
- **API Endpoints**: `GET /api/dealers`, `GET /api/dealers/nearby`, `GET /api/dealers/{id}`

## API Usage

### Get All Approved Dealers
```
GET /api/dealers
```

### Get Nearby Dealers
```
GET /api/dealers/nearby?lat=35.7219&lng=51.3347&radius=50
```

### Get Single Dealer
```
GET /api/dealers/{id}
```
