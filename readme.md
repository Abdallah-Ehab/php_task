# PHP User CRUD

User authentication and CRUD system in **Native PHP** and **OOP PHP**.
**Stack:** PHP, MySQL (PDO), Bootstrap, Sessions

## Project Structure

```
native/
  db_connection.php      # PDO database connection
  form_handler.php       # Handles register/login/edit form submissions
  register.php           # Registration page
  login.php              # Login page
  logout.php             # Session destroy & redirect
  profile.php            # Logged-in user profile
  admin_dashboard.php    # Admin panel
  edit_user.php          # Edit user details
  sql_injection_demo.php # SQL injection vulnerability demo
oop/
  index.php              # OOP entry point & DB class
  all_users.php          # Lists all users
style/
  navbar.php             # Shared navbar
  bootstrap_css.php      # Bootstrap CSS
  bootstrap_js.php       # Bootstrap JS
```

## Database Setup

```sql
CREATE DATABASE php_user_crud;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## How to Run

1. Place project folder in server root (`htdocs` / `www`).
2. Update credentials in `native/db_connection.php`.
3. Create the database and run the SQL above.
4. Open: `http://localhost/php_user_crud/native/register.php` or `http://localhost/php_user_crud/oop/index.php`