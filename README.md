# Nkokonjeru Primary School Inventory Management System

A browser-based inventory and stock management application for Nkokonjeru Primary School. Staff can view stock by category and record stock additions or sign-outs. Administrators can manage items, suppliers, categories, users, and reports.

The application is built with PHP, MySQL/MariaDB, and locally bundled Bootstrap, jQuery, and related front-end libraries. It has no Composer or Node.js installation step.

## Features

- Dashboard with item totals, stock totals, low-stock indicators, and recent activity.
- Item catalogue with categories, suppliers, and stock quantities.
- Stock additions and sign-outs with transaction activity logging.
- Low-stock and critically-low item views.
- Supplier and category management.
- User accounts with administrator and regular-user roles.
- Category-scoped views for regular users.
- Reports and order-management pages.

## Requirements

- Windows, macOS, or Linux
- Apache with PHP 7.3 or later
- PHP `mysqli` extension with `mysqli_stmt::get_result()` support (mysqlnd)
- MySQL or MariaDB
- A web browser

XAMPP is a convenient way to install Apache, PHP, and MySQL together. The project includes its front-end assets and PHPExcel library.

## Run locally with XAMPP

### 1. Place the project in the web root

Copy this project folder to XAMPP's `htdocs` directory. For example:

```text
C:\xampp\htdocs\IVS
```

Keep the folder name in mind; it determines the local URL and the `store_url` setting below.

### 2. Start Apache and MySQL

Open the XAMPP Control Panel and start **Apache** and **MySQL**.

### 3. Create and import the database

1. Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
2. Create a database named `store`.
3. Select `store`, choose **Import**, and import `database/store.sql`.
4. In phpMyAdmin's SQL tab, run the following one-time schema updates. They add the columns and activity table used by the current application:

```sql
ALTER TABLE brands
  ADD COLUMN tel1 VARCHAR(50) NOT NULL DEFAULT '' AFTER brand_name;

ALTER TABLE brands
  ADD COLUMN tel2 VARCHAR(50) NOT NULL DEFAULT '' AFTER tel1;

ALTER TABLE users
  ADD COLUMN role INT NOT NULL DEFAULT 1 AFTER email;

ALTER TABLE users
  ADD COLUMN category_id INT NOT NULL DEFAULT 0 AFTER role;

ALTER TABLE product
  ADD COLUMN max_quantity INT NOT NULL DEFAULT 0 AFTER quantity;

UPDATE product
SET max_quantity = quantity
WHERE max_quantity = 0;

CREATE TABLE IF NOT EXISTS activity_log (
  log_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  product_name VARCHAR(255) NOT NULL,
  action_type VARCHAR(50) NOT NULL,
  quantity INT NOT NULL,
  log_date DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

UPDATE users SET role = 1 WHERE user_id = 1;
```

These `ALTER TABLE` statements are for a fresh import of the included SQL file. Do not run them a second time on a database where the columns have already been added.

### 4. Configure the database connection and application URL

Edit `php_action/db_connect.php`:

```php
$localhost = "localhost";
$username = "root";
$password = "";
$dbname = "store";
$store_url = "http://localhost/IVS/";
$currency = "UGX";
```

Set `$username` and `$password` to match your local MySQL account. Set `$store_url` to the URL where you placed the project, including the folder name and trailing slash. For example, if the directory is `C:\xampp\htdocs\inventory`, use `http://localhost/inventory/`.

### 5. Open the application

Visit [http://localhost/IVS/](http://localhost/IVS/) (adjust the folder name if you used a different one).

The included SQL dump creates this initial administrator account:

- **Username:** `admin`
- **Password:** `admin`

Change the default password after the first login. The application upgrades this legacy password hash to a modern password hash after a successful login.

## Using the application

- Sign in through the home page.
- Use **Transactions** to sign out stock or add stock.
- Administrators can manage items, suppliers, categories, reports, and user accounts.
- Regular users are restricted to their assigned category.
- Stock activity appears on the dashboard.

## Project layout

| Path | Purpose |
| --- | --- |
| `index.php` | Login page |
| `dashboard.php` | Inventory totals, low-stock status, and recent activity |
| `product.php` | Item catalogue and administration |
| `transactions.php` | Stock addition and sign-out form |
| `lowstock.php` | Low-stock views |
| `brand.php`, `categories.php` | Supplier and category administration |
| `user.php`, `setting.php` | User and account settings |
| `report.php`, `orders.php` | Reports and order management |
| `php_action/` | Database connection, authentication helpers, and application actions |
| `database/store.sql` | Base MySQL schema and initial administrator |
| `assests/`, `custom/` | Bundled front-end dependencies and project styles/scripts |

## Troubleshooting

- **Database connection error:** Confirm that MySQL is running and the credentials in `php_action/db_connect.php` are correct.
- **Unknown column/table errors:** Import `database/store.sql`, then apply the schema updates in step 3.
- **Redirects to the wrong URL:** Check that `$store_url` matches the project's URL and ends with `/`.
- **Blank page or PHP errors:** Check the Apache/PHP error log and verify that `mysqli` is enabled.

The included `Dockerfile` is not a complete standalone setup; it only builds the PHP/Apache application container and does not provide a MySQL service. The XAMPP steps above are the supported quick-start path.
