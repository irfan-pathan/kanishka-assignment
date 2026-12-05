# TaskFlow: Task Management System

Laravel Developer Practical Assessment for Kanishka Software Pvt. Ltd.

Administrators and employees use TaskFlow to create, assign, track and work on tasks. Each task follows the workflow **Pending → In Progress → Testing → Completed**, can have image attachments and keeps an activity history.

- **Framework:** Laravel 13, PHP 8.3+
- **Database:** MySQL 8
- **UI:** Laravel Blade + Tailwind CSS (built with Vite)

---

## 1. Setup

### Requirements
- PHP 8.3+ with `pdo_mysql`, `fileinfo` and `gd` enabled
- Composer 2
- Node.js 20+ and npm
- MySQL 8

### Steps

```bash
# 1. Install dependencies
composer install
npm install

# 2. Environment
cp .env.example .env
php artisan key:generate

# 3. Create the database
mysql -u root -e "CREATE DATABASE kanishka_tasks CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4. Run migrations and seed sample data
php artisan migrate --seed

# 5. Build front-end assets
npm run build

# 6. Start the app
php artisan serve
```

Open **http://127.0.0.1:8000**. It redirects to the login page.

To reset the database later: `php artisan migrate:fresh --seed`

### Database configuration (`.env`)

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kanishka_tasks
DB_USERNAME=root
DB_PASSWORD=
```

The MySQL connection is set to use the **InnoDB** engine in `config/database.php`. Some local setups such as WAMP default to MyISAM, which breaks the migrations and ignores foreign keys.

### PHP upload limits

The app allows up to 5 images of 5 MB each per upload. If your `php.ini` has lower limits, larger images are rejected. To allow the full size, set:

```ini
upload_max_filesize = 6M
post_max_size = 32M
```

---

## 2. Sample login credentials

All accounts use the password **`password`**.

| Role | Name | Email |
|---|---|---|
| Administrator | Aisha Admin | `admin@gmail.com` |
| Administrator | Rahul Manager | `manager@gmail.com` |
| Employee | Priya Sharma | `priya@gmail.com` |
| Employee | Arjun Mehta | `arjun@gmail.com` |
| Employee | Sneha Patil | `sneha@gmail.com` |
| Employee (deactivated) | Former Employee | `former@gmail.com` (cannot use the app) |

The seeder also creates 12 sample tasks with different statuses, priorities and visibility settings.

---

## 3. Web routes

| Screen | Route |
|---|---|
| Login | `GET /login` |
| Task list (search, filters, status counters) | `GET /tasks` |
| Create task | `GET /tasks/create` |
| Task details (status, assignee, images, activity) | `GET /tasks/{id}` |
| Edit task (admins also assign / reassign here) | `GET /tasks/{id}/edit` |
| Change status | `PATCH /tasks/{id}/status` |
| Upload / view images | `POST /tasks/{id}/attachments`, `GET /tasks/{id}/attachments/{attachmentId}` |

---

## 4. Business rules

### Who can see a task
- **Administrator:** every task.
- **Employee:** tasks they created, tasks assigned to them, and tasks with **Team** visibility.
- **Private** tasks (the default) are visible only to the creator, the assignee and admins. **Team** tasks can be viewed by every employee, but not changed.


---

## 5. Database design

```
users (id, name, email, password, role, is_active, …)
  ├──< tasks.created_by
  └──< tasks.assigned_to   (nullable)

tasks (id, title, description, status, priority, visibility, due_date,
       created_by, assigned_to, completed_at, timestamps, deleted_at)
  ├──< task_attachments (task_id, uploaded_by, path, original_name)
  └──< task_activities  (task_id, user_id, action, old_value, new_value, created_at)
```

- `created_by` and `assigned_to` are separate, because the person who raised a task and the person responsible for it can be different, and the permissions depend on both.
- `task_activities` records every create, edit, status change, reassignment and image upload, and is shown on the task page.

---

## 6. Security

- Session login with CSRF protection. The session is regenerated on login and cleared on logout.
- Permissions are checked on the server in `TaskPolicy` for every action, not only by hiding buttons.
- Images are stored in private storage (`storage/app/private`), not in `public/`. They are served through the controller, which checks that the user can view the task.
- Uploads must be JPG, PNG, GIF or WEBP, max 5 MB each and max 5 at a time. SVG is not allowed.

---

## AI usage note

- **Tool:** Claude (Claude Code, Anthropic) was used as a coding assistant.
- **Used for:** seeders , Blade views from my requirements, and drafting this README and little bit in image store part.
