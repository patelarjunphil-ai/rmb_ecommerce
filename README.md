# CodeIgniter 4 POS System

This project is a Point of Sale (POS) system built with CodeIgniter 4, following the specifications provided in the documentation.

## Project Status

**Complete:** All the application files, including the Controller, Model, Service, Views, Routes, and Database Seeder, have been created as per the provided documentation.

**Incomplete:** The database setup could not be completed due to limitations in the current environment.

## Database Setup Issue

The database could not be created and seeded because the environment lacks the necessary tools:

*   **PHP:** The `php` command is not available, which prevents the use of CodeIgniter's command-line tool, `spark`. This means I was unable to run migrations (`php spark migrate`) or the database seeder (`php spark db:seed ProductSeeder`).
*   **SQLite:** The `sqlite3` command-line tool is not available, which prevents the manual creation of an SQLite database.

### To complete the setup in your local environment:

1.  **Ensure you have PHP and SQLite installed.**
2.  **Run the migrations:** Open your terminal in the project root and run the command:
    ```
    php spark migrate
    ```
3.  **Seed the database:** Run the following command to populate the `products` table with sample data:
    ```
    php spark db:seed ProductSeeder
    ```

Once the database is set up, the application should be fully functional.
