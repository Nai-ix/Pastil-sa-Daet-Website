# Pastil sa Daet Website

A website for **Pastil sa Daet**, a local food business in Daet, Camarines Norte. This repository contains the original static frontend and the merged PHP/MySQL customer and admin application.

## Project Status

🟡 **Frontend and backend are in the repository.** The static HTML pages remain available, while the PHP application in `costumer/` loads menu and other data from MySQL. The admin pages are in `admin/`. Configure a local PHP/MySQL environment and test the application before deployment.

## Project Structure

```text
.
├── index.html                 # Original static frontend entry point
├── pages/                     # Original 17-page static frontend
├── costumer/                  # PHP customer-facing application
├── admin/                     # PHP admin dashboard and management pages
├── admin-login.php
├── include/                   # Shared PHP auth, mail, order, and layout helpers
├── config/
│   ├── db.php                 # Database connection settings
│   └── mail.example.php       # Example mail settings
├── db/
│   └── pastil_db.sql          # Database schema and initial data
├── assets/                    # Shared styles, scripts, images, and Bootstrap files
├── scss/                      # Bootstrap theme source
├── tools/
│   └── set-admin-password.php # Creates local admin credentials
├── package.json
└── README.md
```

The static website starts at the root `index.html`. The PHP application starts at `costumer/index.php`; use this entry point to try the database-backed site.

## Pages and Features

The original static pages are under `pages/` and include account, information, and order screens. The PHP customer application in `costumer/` includes the home page, menu, sign-in, contact, order history and details, and related customer pages. The `admin/` directory contains dashboard and management pages for products, orders, customers, messages, and gallery items.

## Tech Stack

- HTML, CSS, and vanilla JavaScript
- PHP with MySQL/MariaDB
- Bootstrap 5.3.8, Sass, PostCSS, and Autoprefixer
- Database schema and initial data in `db/pastil_db.sql`

## Getting Started

### Run the PHP application locally

1. Install a local PHP/MySQL environment such as XAMPP, with Apache and MySQL/MariaDB.
2. Place the repository in the local web server's document root (for example, `htdocs` in XAMPP).
3. Start Apache and MySQL.
4. Import `db/pastil_db.sql` using a database tool such as phpMyAdmin.
   - **Warning:** The SQL file contains `DROP TABLE IF EXISTS` statements. Importing it into an existing `pastil_db` will replace those tables and their data.
5. Set the local database connection values in `config/db.php`. Do not commit credentials.
6. Open `http://localhost/Pastil-sa-Daet-Website/costumer/index.php` in your browser. Adjust the URL if you use a different project folder or local server.

To enable email features, configure a local `config/mail.php` using `config/mail.example.php` as a reference. Keep real mail credentials private.

To create or change the admin login, run `php tools/set-admin-password.php` from the project root using your local PHP CLI. For XAMPP on Windows, the PHP executable is commonly at `D:\xampp\php\php.exe`. The script saves credentials to `config/admin.php`, which should remain private.

### Build custom CSS (optional)

If you modify SCSS files, run:

```bash
npm install
npm run build:css
```

## Roadmap

### Included in the repository

- Original 17-page static frontend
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

- The static pages in `pages/` and the PHP application in `costumer/` coexist; the root `index.html` is not the PHP application's entry point.
- `config/mail.php` and `config/admin.php` are ignored by Git. Keep credentials and generated admin settings out of commits.
- Some business details and delivery partner links are still placeholders and need confirmation.
- Shared PHP helpers are in `include/`. Shared page layout is also repeated across the static HTML pages; keep those versions consistent when editing them.
- In `assets/css/style.css`, `@media` queries are kept at the bottom of the file.
