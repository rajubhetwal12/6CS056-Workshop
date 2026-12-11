# 6CS056 - Advanced Full Stack Development (Workshops)

Training Institute Management System built progressively with Laravel across weekly workshops.

## Branch Structure

| Branch | Workshop | Summary |
| --- | --- | --- |
| `Workshop1` | Week 1 | Laravel setup, MySQL migrations, Eloquent models, closure routes, validation, and Blade views for Student & Course CRUD |
| `Workshop2` | Week 2 | MVC refactor from `Workshop1`: Resource controllers, Form Requests, route model binding, casts & `age` accessor, Blade layout & partials |
| `Workshop3` | Week 3 | REST API from `Workshop2`: Laravel API installation, API Form Requests, Eloquent API Resources, and API resource controllers for Students & Courses |
| `Workshop4` | Week 4 | Authentication & Authorization from `Workshop2`: Registration, login/logout, auth/guest middleware, navbar component, user roles, `AdminSeeder`, Course ownership (`user_id`), and `manage-course` Gate |

## Local Setup

1. Clone this repository and switch to the desired workshop branch:
   ```sh
   git checkout Workshop1
   ```
2. Install dependencies and configure your environment:
   ```sh
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
3. Update `.env` with your local MySQL credentials for `WorkshopDB`, then run migrations:
   ```sh
   php artisan migrate
   ```
   *(On `Workshop4`, also run `php artisan db:seed` to seed the administrator account.)*
4. Start the development server:
   ```sh
   php artisan serve
   ```
