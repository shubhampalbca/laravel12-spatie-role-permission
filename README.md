# Laravel 12 Roles & Permissions Setup

## 📌 Overview

This project implements Role & Permission management in Laravel 12. It allows you to control user access based on assigned roles and permissions.

---

## ⚙️ Installation Steps

### 1. Clone the Repository

```bash
git clone <your-repo-url>
cd <project-folder>
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure Database

Update your `.env` file:

```
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

### 5. Run Migrations

```bash
php artisan migrate
```

---

## 🌱 Seeding Admin User

Run the following command to create default admin user:

```bash
php artisan db:seed

```

---

## 🚀 Run Project

### Start Laravel Server

```bash
php artisan serve
```

### Start Vite (Frontend Assets)

```bash
npm run dev
```

---

## 🔐 Roles & Permissions

### Features:

* Create Roles (Admin, User, etc.)
* Assign Permissions to Roles
* Assign Roles to Users
* Middleware-based access control

### Example Roles:

* Admin
* Editor
* User

### Example Permissions:

* role-list
* role-create
* role-edit
* role-delete

---

## 📂 Project Structure

```
app/
 ├── Models/
 ├── Http/
 │   ├── Controllers/
 │   ├── Middleware/
 ├── Providers/

database/
 ├── migrations/
 ├── seeders/

routes/
 ├── web.php
```

---

## 🛡️ Middleware Usage Example

```php
Route::group(['middleware' => ['auth']], function () {
    Route::resource('roles', RoleController::class);
});
```

---

## 🧪 Testing Admin Login

After seeding, use admin credentials (defined in seeder file) to login.

---

## 📌 Notes

* Ensure database is connected before running migrations
* Seeder must be executed to create initial admin
* Use proper permissions before accessing routes

---

## 👨‍💻 Author

Shubham Pal
