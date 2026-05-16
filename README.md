# Custom Web File Manager

A modern web-based file manager built with Laravel, Vue.js, and Inertia.js. This application provides a user-friendly interface for managing files and directories with support for file uploads, organization, and access control.

## Features

- User authentication and authorization
- File upload and management
- Directory organization
- File preview and operations
- User-friendly web interface

## Prerequisites

Before you begin, ensure you have the following installed:

- **PHP** 8.1 or higher
- **Composer** (PHP dependency manager)
- **Node.js** 16+ and **npm** or **yarn**
- **SQLite**, **MySQL**, or **PostgreSQL** (for database)
- **Git** (for version control)

## Installation

Follow these steps to set up the project locally:

### 1. Clone the Repository

```bash
git clone https://github.com/yourusername/custom-web-file-manager.git
cd custom-web-file-manager
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Node Dependencies

```bash
npm install
# or
yarn install
```

### 4. Set Up Environment Configuration

Copy the example environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 5. Configure Database

Edit the `.env` file and set your database credentials:

```env
DB_CONNECTION=sqlite
DB_DATABASE=database.sqlite
```

Or for MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=file_manager
DB_USERNAME=root
DB_PASSWORD=
```

Create the database file (if using SQLite):

```bash
touch database/database.sqlite
```

### 6. Run Database Migrations

```bash
php artisan migrate
```

### 7. (Optional) Seed the Database

```bash
php artisan db:seed
```

## Running the Application

### Development Environment

Open two terminal windows and run:

**Terminal 1 - Start the Laravel Development Server:**

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

**Terminal 2 - Build and Watch Frontend Assets:**

```bash
npm run dev
# or
yarn dev
```

### Production Build

```bash
npm run build
# or
yarn build
```

Then start the application:

```bash
php artisan serve
```

Or use a production server like Nginx or Apache.

## Project Structure

```
├── app/                    # Application code
│   ├── Http/              # Controllers and middleware
│   ├── Models/            # Database models
│   └── Providers/         # Service providers
├── database/              # Database migrations and seeders
├── resources/             # Frontend assets
│   ├── css/              # Stylesheets
│   ├── js/               # JavaScript and Vue components
│   │   ├── Components/   # Reusable Vue components
│   │   ├── Layouts/      # Layout components
│   │   └── Pages/        # Page components
│   └── views/            # Blade templates
├── routes/                # Application routes
├── storage/               # File storage
└── public/                # Public assets and uploaded files
```

## Testing

Run the test suite:

```bash
php artisan test
```

## Common Commands

- **Clear application cache:** `php artisan cache:clear`
- **Clear config cache:** `php artisan config:clear`
- **Run migrations:** `php artisan migrate`
- **Reset database:** `php artisan migrate:refresh`
- **Seed database:** `php artisan db:seed`
- **Create admin user:** `php artisan tinker` (then use User factory)

## Troubleshooting

### Port 8000 Already in Use

Use a different port:

```bash
php artisan serve --port=8080
```

### Permission Denied Errors

Ensure storage and bootstrap directories are writable:

```bash
chmod -R 755 storage bootstrap/cache
```

### Database Errors

Make sure your `.env` file has correct database credentials and the database file/database exists.

### Node Modules Issues

Clear npm cache and reinstall:

```bash
npm cache clean --force
rm -rf node_modules package-lock.json
npm install
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
