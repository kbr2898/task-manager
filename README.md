# Task Manager (Laravel 12)

A full-stack task management web application built with **Laravel 12**, **Laravel Breeze**, **Blade**, and **Tailwind CSS**, featuring per-user task isolation and policy-based authorization.

## Features

- **Authentication:** Registration, login, email verification, password reset, and profile management via Laravel Breeze.
- **Task CRUD:** Create, edit, mark pending/completed, and delete tasks with due dates and validation.
- **Authorization:** Policy-enforced ownership checks (`TaskPolicy`) so users can only view, update, or delete their own tasks.
- **Testing:** Feature tests covering authentication, profile management, and task CRUD/authorization.

## Tech Stack

- **Backend:** PHP 8.2+, Laravel 12
- **Frontend:** Blade, Tailwind CSS, Vite
- **Database:** SQLite / MySQL / PostgreSQL
- **Testing:** PHPUnit

## Getting Started

1. **Clone the repository**
   ```bash
   git clone https://github.com/kbr2898/task-manager.git
   cd task-manager
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure environment & database**
   ```bash
   cp .env.example .env
   php artisan key:generate
   php artisan migrate
   ```

4. **Run the app**
   ```bash
   npm run build
   php artisan serve
   ```

5. **Run tests**
   ```bash
   php artisan test
   ```

## License

This project is licensed under the [MIT License](LICENSE).
