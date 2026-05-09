# Team Task Manager (Full-Stack)

A premium web application for managing projects, assigning tasks, and tracking team progress with role-based access control.

## 🚀 Features

- **Authentication**: Secure Signup and Login system.
- **Project Management**: Create, edit, and delete projects to group related tasks.
- **Task Tracking**: Create tasks, assign them to team members, set due dates, and track status (Pending/Done).
- **Team Management**: Admin-only view to manage team members and their roles.
- **Role-Based Access Control (RBAC)**: Distinct permissions for Admins and Members.
- **Dashboard**: Visual overview of tasks (Total, Pending, Completed, Overdue) and Recent Activity.
- **REST APIs**: Public endpoints for tasks and projects data.
- **Premium UI**: Modern design with gradients, responsive layouts, and smooth transitions.

## 🛠️ Tech Stack

- **Backend**: Laravel 11 (PHP)
- **Frontend**: Tailwind CSS, Blade Templates
- **Database**: SQL (MySQL/SQLite)
- **Authentication**: Laravel Breeze

## 📦 Installation

1. Clone the repository:
   ```bash
   git clone <repo-url>
   ```
2. Install dependencies:
   ```bash
   composer install
   npm install && npm run build
   ```
3. Set up environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Run migrations:
   ```bash
   php artisan migrate
   ```
5. Start the server:
   ```bash
   php artisan serve
   ```

## 🌐 API Endpoints

- `GET /api/tasks`: List all tasks
- `GET /api/projects`: List all projects
- `GET /api/tasks/{id}`: Get specific task details
- `GET /api/projects/{id}`: Get specific project details

## 🎨 Design

The application features a modern "Glassmorphism" inspired design with:
- Vibrant gradients for statistics.
- Rounded "Premium" components.
- Dark mode support (via Tailwind).
- Responsive mobile-first layout.

## 📄 License

MIT
