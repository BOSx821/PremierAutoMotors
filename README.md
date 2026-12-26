# Premier Auto Motors

Premier Auto Motors is a PHP showroom and dealership application for browsing premium vehicles, booking test drives, and managing inventory.

## Features

- Vehicle inventory with brand, condition, and search filters
- Detailed vehicle pages
- Test-drive booking
- Contact and finance forms
- User registration and login
- Administrator dashboard
- Car, message, and test-drive management

## Tech Stack

- PHP
- MySQL / PDO
- HTML, CSS, and JavaScript

## Requirements

- PHP 8.0 or newer
- MySQL or MariaDB
- Apache or another PHP-capable web server
- PDO MySQL PHP extension

## Installation

1. Clone or download the project.
2. Create a MySQL database and import `database.sql`.
3. Update `config/database.php` with your local database credentials:

   ```php
   $host = '127.0.0.1';
   $database = 'showroom_db';
   $username = 'root';
   $password = '';
   ```

4. Serve the project with Apache or PHP's built-in server:

   ```bash
   php -S localhost:8000
   ```

5. Open `http://localhost:8000` in your browser.

## Project Structure

- `index.php` - Main showroom landing page
- `inventory.php` - Vehicle listing and filtering
- `car-details.php` - Individual vehicle details
- `book-test-drive.php` - Test-drive booking
- `admin/` - Administration pages
- `includes/` - Shared PHP components
- `config/database.php` - Database configuration
- `database.sql` - Database and table schema
- `assets/` - Images, styles, and JavaScript

## Database

The schema creates the `users`, `cars`, `messages`, and `test_drives` tables. Import it with:

```bash
mysql -u root -p < database.sql
```
