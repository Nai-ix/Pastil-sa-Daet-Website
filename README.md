# Pastil sa Daet Website

A website for **Pastil sa Daet**, a local food business in Daet, Camarines Norte. This repository contains the PHP/MySQL customer-facing site and admin application.

## Project Status

🟡 **PHP/MySQL application.** The customer-facing site and admin application are integrated. Configure a local PHP/MySQL environment and verify the flows before deployment.

## Project Structure

```text
.
├── index.php                  # Redirects to the customer-facing site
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

The root `index.php` redirects to `costumer/index.php`. The customer-facing pages and backend features are part of the PHP application.

## Pages and Features

The `costumer/` directory includes the home page, menu, sign-in and account pages, contact, order history and details, and related customer pages. The `admin/` directory contains dashboard and management pages for products, orders, customers, messages, and gallery items.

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
6. Open `http://localhost/Pastil-sa-Daet-Website/` in your browser. The root redirects to the customer-facing site. Adjust the URL if you use a different project folder or local server.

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
- `config/mail.php` and `config/admin.php` are ignored by Git. Keep credentials and generated admin settings out of commits.
- Some business details and delivery partner links are still placeholders and need confirmation.
- `.htaccess` enables PHP processing for the customer-facing `.html` pages that contain PHP code.
