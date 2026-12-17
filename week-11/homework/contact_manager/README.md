# Contact Manager — OOP & MVC Refactoring (Homework 11)

## Architecture Overview
- **Front Controller (`public/index.php`)**: Single entry point that initializes sessions, registers the `spl_autoload_register()` PSR-4 class loader, and dispatches routes.
- **Database Singleton (`app/core/Database.php`)**: Ensures only one PDO connection instance is created per HTTP request.
- **Router (`app/core/Router.php`)**: Maps HTTP methods and routes (`/`, `/create`, `/store`, `/edit`, `/update`, `/delete`) to `ContactController` actions.
- **Models (`app/models/Model.php`, `ContactModel.php`)**: Encapsulates all prepared-statement SQL queries (`SELECT`, `INSERT`, `UPDATE`, `DELETE`).
- **Controllers (`app/controllers/ContactController.php`)**: Handles validation, coordinates model calls, and passes data to views.
- **Views (`app/views/`)**: Pure HTML/PHP presentation templates separated from business logic.

## Setup Instructions
1. Ensure Apache and MySQL are running in XAMPP.
2. Create a database named `contact_manager` in phpMyAdmin (the `contacts` table is auto-created on first run).
3. Open `http://localhost/INS3064-24070557/week-11/homework/contact_manager/public/index.php` in your browser.