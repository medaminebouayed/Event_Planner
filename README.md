# 🐝 Event Hive — Advanced Event Planning Platform

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css)
![AlpineJS](https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpine.js)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

> **Event Hive** is a state-of-the-art event management platform designed to bridge the gap between high-fidelity design and production-ready code. Built with the TALL-ish stack (Laravel, Tailwind, Alpine.js), it offers a premium user experience with robust backend management.

---

## 🌟 Key Features

### 🎨 immersive Public Experience
*   **Multiple Homepage Variations**:
    *   **Classic Welcome**: Cinematic hero section with integrated search and event highlighting.
    *   **Business & Stats (Home 2)**: Data-driven layout featuring live event counters and modern card designs.
    *   **College Pulse (Home 3)**: Specialized vibrant layout tailored for educational and campus events.
*   **Advanced Discovery System**:
    *   **Unified Filtering**: Consistent search and category filtering across all homepage variants.
    *   **Smart Pagination**: Custom-styled, Tailwind-based pagination ensuring smooth navigation through event lists.
*   **Interactive Details**: Rich event detail pages with dynamic recommendations ("You might also like...").

### 👤 User Features (Member Area)
*   **Seamless Registration**: Quick and secure signup/login process.
*   **Event Booking**: Instant booking system with visual confirmation modals.
*   **Personal Dashboard**:
    *   **My Registrations**: Track all booked events with status updates.
    *   **Ticket Management**: Cancel bookings directly from the user dashboard.
*   **Profile Management**: specialized profile editing suite with security settings and account deletion.

### 🛡️ Administrator Suite
*   **Command Center Dashboard**: High-level overview of platform statistics.
*   **Event Management (CRUD)**:
    *   Create, Edit, and Delete events with rich media support (image uploads).
    *   Status management (Active/Draft).
*   **Category Ecosystem**: flexible category management to organize events effectively.
*   **User & Registration Oversight**: Monitor user signups and manage attendee lists for every event.

---

## 🛠️ Technology Stack

This project leverages modern web technologies to deliver performance and aesthetics:

### Backend
*   **Framework**: [Laravel 12](https://laravel.com)
*   **Language**: PHP 8.2+
*   **Database**: MySQL / MariaDB

### Frontend
*   **Templating**: Laravel Blade Components
*   **Styling**: [Tailwind CSS 3.0](https://tailwindcss.com) (Custom Configuration)
*   **Interactivity**: [Alpine.js](https://alpinejs.dev) (Modals, Dropdowns, States)
*   **Icons**: Heroicons & Custom SVG Assets

### Tools & Packages
*   **Breeze**: Lightweight authentication scaffolding.
*   **Spatie Laravel Permission**: Robust implementation of Roles & Permissions (Admin vs User).

---

## 📥 Installation & Setup

Follow these steps to set up the project locally.

### Prerequisites
Ensure you have the following installed:
*   PHP >= 8.2
*   Composer
*   Node.js & NPM
*   MySQL

### Step-by-Step Guide

1.  **Clone the Repository**
    ```bash
    git clone https://github.com/medaminebouayed/Event_Planner.git
    cd Event_Planner
    ```

2.  **Install PHP Dependencies**
    ```bash
    composer install
    ```

3.  **Install Frontend Dependencies**
    ```bash
    npm install
    ```

4.  **Environment Configuration**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    *Open `.env` and configure your database setup (DB_DATABASE, DB_USERNAME, etc.).*

5.  **Run Migrations & Seeders**
    *This will set up the database structure and create default roles.*
    ```bash
    php artisan migrate --seed
    ```

6.  **Start Development Servers**
    *You need two terminal windows running:*
    
    *Terminal 1 (Vite Asset Compilation)*:
    ```bash
    npm run dev
    ```
    
    *Terminal 2 (Laravel Server)*:
    ```bash
    php artisan serve
    ```

7.  **Access the App**
    Open your browser and visit: `http://localhost:8000`

---

## 📂 Project Structure

A quick look at the core directories:

```
app/
├── Http/Controllers/   # Logic for Events, Registrations, Categories, etc.
├── Models/             # Eloquent models (Event, User, Categorie, etc.)
└── Providers/          # App configuration (AppServiceProvider for Pagination)

resources/
├── views/
│   ├── admin/          # Administrator dashboard & CRUD views
│   ├── components/     # Reusable Blade UI components (Buttons, Cards, Modals)
│   ├── layouts/        # Base layouts (guest, app, navigation)
│   ├── vendor/         # Custom published views (Pagination)
│   ├── welcome.blade.php   # Main Landing Page
│   ├── homepage-2.blade.php # Business Variant
│   └── homepage-3.blade.php # College Variant
```

---

## 🎨 Design Systems & Customization

### Pagination
The project uses a custom Tailwind-styled pagination view located at `resources/views/vendor/pagination/custom.blade.php`. This replaces the default framework pagination with a modern, pill-shaped design.

### Filtering Logic
A unified filtering approach is implemented in the `EventController`. It handles search queries and category selection seamlessly across all homepage variants, preserving state via query strings.

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

<p align="center">
  <b>Event Hive</b> — Crafted with ❤️ by [Bouayed Mohamed Amine]
</p>
