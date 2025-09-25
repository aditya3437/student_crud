# 🎓 Student CRUD App (Laravel 10)

A simple **Student Management System** built with **Laravel 10**, demonstrating CRUD operations with validation, search, and profile photo upload using Laravel Storage.

---

## 🚀 Features
- Create, Read, Update, Delete (CRUD) Students
- Validation using **Form Request**
- Search students by name/email
- Upload & update profile photo (with validation `image|max:2048`)
- Store images using **Laravel Storage (public disk)**
- Responsive UI with Bootstrap

---

## 🛠️ Tech Stack
- **Backend:** Laravel 10, PHP 8+
- **Database:** MySQL
- **Frontend:** Blade, Bootstrap 5
- **Storage:** Laravel Filesystem (public disk)

---

## Demo
<img width="1916" height="1010" alt="Screenshot 2025-09-25 231549" src="https://github.com/user-attachments/assets/fbe3c59c-6867-473c-a601-11713612d79e" />


### 1️⃣ Clone the repository
```bash
git clone https://github.com/your-username/student-crud.git
cd student-crud

2️⃣ Install dependencies
composer install
npm install && npm run dev

3️⃣ Configure Environment

Copy .env.example to .env and update your database credentials:

cp .env.example .env


Generate application key:

php artisan key:generate

4️⃣ Run migrations
php artisan migrate

5️⃣ Link Storage
php artisan storage:link

6️⃣ Serve the Application
php artisan serve


Now visit 👉 http://127.0.0.1:8000/students
