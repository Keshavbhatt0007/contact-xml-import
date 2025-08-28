
# Contact Manager with XML Import

A Laravel application for managing contacts with XML import functionality.

## Requirements

- PHP >= 8.1
- Composer
- MySQL/MariaDB
- Node.js & NPM

## Installation

1. Clone the repository
```bash
git clone [<your-repository-url>](https://github.com/Keshavbhatt0007/contact-xml-import.git)
cd contact-xml-import
```

2. Install PHP dependencies
```bash
composer install
```

3. Install and compile frontend dependencies
```bash
npm install
npm run dev
```

4. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

5. Configure your database in `.env`:
```env
DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

6. Run migrations and seeders
```bash
php artisan migrate --seed
```

## Default Users

After running the seeders, you can login with these credentials:

- Admin User:
  - Email: admin@example.com
  - Password: password


## Features

- User Authentication
- Contact Management (CRUD)
- XML Contact Import
- Role-based Access Control


## XML Import Format

The system accepts XML files in the following format:

```xml
<?xml version="1.0" encoding="UTF-8"?>
<contacts>
    <contact>
        <name>John Doe</name>
        <phone>+1234567890</phone>
    </contact>
</contacts>
```
