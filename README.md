# Pastil sa Daet Website

A website for **Pastil sa Daet**, a local food business in Daet, Camarines Norte. This repository contains the PHP/MySQL customer-facing site and admin application.

## Project Status

🟡 **PHP/MySQL application.** The customer-facing site and admin application are integrated. Configure a local PHP/MySQL environment and verify the flows before deployment.

## Project Structure

```text
.
├── admin-login.php            # Admin sign-in entry point
├── admin/                     # Admin dashboard and management pages
├── assets/
│   ├── bootstrap/
│   ├── images/
│   ├── js/
│   └── styles/
├── config/                    # Local database and example mail settings
├── costumer/                  # Customer-facing PHP pages (directory name as-is)
├── db/                        # Database schema and initial data
├── include/                   # Shared PHP auth, mail, order, and layout helpers
├── scss/                      # Bootstrap theme source
├── tools/                     # Local setup utilities
├── .htaccess                  # Enables PHP processing for .html pages
├── package.json
└── README.md
```

The customer site starts at `costumer/index.php`; there is no root `index.php` redirect. The folder is named `costumer` in the repository, so keep that spelling in local URLs and links.

## Pages and Features

The `costumer/` directory includes the home page, menu, sign-in and account pages, contact, order history and details, and related customer pages. The `admin/` directory contains dashboard and management pages for products, orders, customers, messages, and gallery items.

## Tech Stack

- HTML, CSS, and vanilla JavaScript
- PHP with MySQL/MariaDB
- Bootstrap 5 (customer pages use the local themed styles; admin pages load Bootstrap 5.3.3 from jsDelivr), Sass, PostCSS, and Autoprefixer
- Database schema and initial data in `db/pastil_db.sql`

## Getting Started

### Run the PHP application locally

1. Install a local PHP/MySQL environment such as XAMPP, with Apache and MySQL/MariaDB.
2. Place the repository in the local web server's document root (for example, `htdocs` in XAMPP).
3. Start Apache and MySQL.
4. Import `db/pastil_db.sql` using a database tool such as phpMyAdmin.
   - **Warning:** The SQL file contains `DROP TABLE IF EXISTS` statements. Importing it into an existing `pastil_db` will replace those tables and their data.
5. Set the local database connection values in `config/db.php`. Do not commit credentials.
6. Open `http://localhost/Pastil-sa-Daet-Website/costumer/` for the customer site. Adjust the URL if you use a different project folder or local server.
7. Open `http://localhost/Pastil-sa-Daet-Website/admin-login.php` for the admin sign-in page.

To enable email features, configure a local `config/mail.php` using `config/mail.example.php` as a reference and enable PHP's cURL extension for SMTP. Keep real mail credentials private. Admin pages load Bootstrap from jsDelivr, so those pages also need an internet connection to load the framework.

To create or change the admin login, run `php tools/set-admin-password.php` from the project root using your local PHP CLI. For XAMPP on Windows, the PHP executable is commonly at `D:\xampp\php\php.exe`. The script saves credentials to `config/admin.php`, which should remain private.

### Deployment

This application requires a PHP-capable web server and a MySQL/MariaDB database. GitHub Pages only hosts static files and cannot run the PHP pages or database-backed features; use a PHP/MySQL hosting provider for a live deployment.

### Build custom CSS (optional)

If you modify SCSS files, run:

```bash
npm install
npm run build:css
```

## Roadmap

### Included in the repository

- PHP customer-facing pages and shared backend helpers
- MySQL schema and initial data
- Admin login and dashboard/management pages
- Menu filtering and customer order-related pages

### Remaining

- Configure and verify the customer and admin flows in a local PHP/MySQL environment
- Confirm business details and delivery partner names/URLs
- Replace remaining placeholder food images and content
- Test email configuration and production deployment

## Notes

- Customer-facing pages in `costumer/` use shared PHP layout and backend helpers from `include/`.
- Keep credentials in local configuration files and generated admin settings out of commits.
- Some business details and delivery partner links are still placeholders and need confirmation.
- `.htaccess` is required when using Apache to process PHP code inside customer-facing `.html` pages.
