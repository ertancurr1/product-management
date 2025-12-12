# Product Management System

A PHP OOP learning project demonstrating:

- Abstract classes and inheritance
- Polymorphism (no if-else for product types)
- PSR-4 autoloading
- PDO database operations
- MVC-like architecture

## Tech Stack

- PHP 8.2
- MySQL/MariaDB
- HTML/CSS/JavaScript (Vanilla)

## Product Types

| Type      | Special Attribute     |
| --------- | --------------------- |
| DVD       | Size (MB)             |
| Book      | Weight (KG)           |
| Furniture | Dimensions (HxWxL cm) |

## Setup

1. Clone the repository
2. Run `composer install`
3. Import `database/schema.sql` into MySQL
4. Configure `config/database.php`
5. Start Apache and MySQL
6. Visit `http://localhost/product-management/public/`

## Author

Ertan Curri - [ertancurri.com](https://ertancurri.com)
