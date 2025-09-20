# Task Manager

A full-featured task management application built with Laravel (backend) and Vue.js (frontend). Organize tasks into projects, reorder tasks, and manage your workflow efficiently.

## Requirements

- PHP >= 8.1
- Composer
- Node.js & npm
- MySQL or SQLite (configurable in `.env`)
- XAMPP or similar local server (optional)

## Installation & Setup

1. **Clone the repository**

    ```sh
    cd task-manager
    ```

2. **Install PHP dependencies**

    ```sh
    composer install
    ```

3. **Install JS dependencies**

    ```sh
    npm install
    ```

5. **Generate application key**

    ```sh
    php artisan key:generate
    ```

6. **Configure your database**
    - Your DB is already configured to be an sqlite Database so there's little to no configuring needed

7. **Run migrations**

    ```sh
    php artisan migrate
    ```

8. **Seed sample data**

    ```sh
    php artisan db:seed
    ```

    This will create sample projects and tasks.

9. **Build frontend assets**

    ```sh
    npm run build
    ```

    For development, use:

    ```sh
    npm run dev
    ```

10. **Start the server**
    ```sh
    php artisan serve
    ```
    Or use XAMPP to serve the project from the `public` directory.

## Main Functionalities

### Projects

- **Create Project:** Add new projects via the Create Project modal.
- **Delete Project:** Remove projects with confirmation.
- **Sidebar Navigation:** Switch between projects using the sidebar.

### Tasks

- **Add Task:** Create tasks within a selected project.
- **Edit Task:** Update task details via the Edit Task modal.
- **Delete Task:** Remove tasks from a project.
- **Reorder Tasks:** Drag and drop to reorder tasks within a project.
- **View All Tasks:** See all tasks across projects or filter by project.



