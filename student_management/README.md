# Student Management (PHP + PDO)

## Requirements
- PHP 7.4+ with PDO MySQL extension
- MySQL or MariaDB

## Setup
1. Import `database.sql` into MySQL.
2. Edit `public/config.php` with your DB credentials.
3. Serve `public/` folder, e.g.:
   ```bash
   php -S 127.0.0.1:8000 -t public
   ```
4. Visit `http://127.0.0.1:8000`

Uses prepared statements for security.
