# Pastil sa Daet Website

A web project for **Pastil sa Daet**, a local food business in Daet, Camarines Norte. This repository contains the **complete frontend/static website** (all 17 pages). A backend will be added in future updates.

## Project Status

🟡 **Frontend Complete** – All 17 pages are built and all navigation links are wired up. Backend integration is the next phase.

## Project Overview

The goal of this project is to build a website where customers can learn about Pastil sa Daet, browse the menu, and place orders online. The current version covers the full UI — from account creation and sign-in to ordering, order tracking, promotions, and support pages.

## Project Structure

```text
.
├── index.html
├── pages/
│   ├── account/       # Sign-in, registration, and password reset
│   ├── info/          # About, contact, FAQ, and policy pages
│   └── orders/        # Menu, order history, and order states
├── assets/
│   ├── css/           # Shared styles and generated Bootstrap styles
│   ├── images/
│   ├── js/
│   └── vendor/
│       └── bootstrap/
├── scss/              # Bootstrap theme source
├── package.json
└── README.md
```

`index.html` stays at the repository root as the GitHub Pages entry point. Internal links use relative paths so the site also works when published from a repository subpath.

## Pages

### Core Pages
| File | Page | Description |
|------|------|-------------|
| `index.html` | Home | Landing page with featured items and delivery partner links |
| `pages/orders/menu.html` | Menu & Order | Filterable menu with order summary panel |
| `pages/info/about.html` | About Us | Story and information about Pastil sa Daet |
| `pages/info/contact.html` | Contact | Contact form with business info |
| `pages/account/signin.html` | Sign In | User sign-in with forgot-password link |
| `pages/account/createAccount.html` | Create Account | New user registration form |
| `pages/orders/myorders.html` | My Orders | Order history with filter tabs and order detail links |
| `pages/info/privacypolicy.html` | Privacy Policy | Full 10-section policy with table of contents |

### Additional Pages
| File | Page | Description |
|------|------|-------------|
| `pages/info/faq.html` | FAQ | Filterable accordion FAQ by category |
| `pages/info/newspromos.html` | News & Promos | Filterable card grid for news and promotions |
| `pages/account/forgotpassword.html` | Forgot Password | Password reset request form |
| `pages/orders/orderdetails.html` | Order Details | Individual order view with 4-step progress tracker |
| `pages/orders/deliveryapps.html` | Delivery Apps | Delivery partner links and pick-up fallback info |
| `pages/orders/orderplaced.html` | Order Placed | Order confirmation screen |
| `pages/info/messagesent.html` | Message Sent | Contact form submission confirmation |
| `pages/account/accountcreated.html` | Account Created | Welcome screen after successful registration |
| `pages/account/resetlinksent.html` | Reset Link Sent | Email confirmation screen after password reset request |

## Tech Stack

**Frontend (current):**
- HTML5, CSS3, JavaScript (Vanilla)
- Bootstrap 5.3.8
- Sass + PostCSS / Autoprefixer
- Custom CSS → `assets/css/style.css`
- Compiled Bootstrap overrides → `assets/css/bootstrap-custom-prefixed.css`
- JS → `assets/js/script.js` (uses a reusable `setupRadioFilter()` helper for all category filter UIs)

**Planned:**
- Backend (Node.js / Express or PHP)
- Database (MySQL or SQLite)
- User authentication & session management
- Dynamic menu, cart, and order management
- Admin / staff dashboard

## Getting Started

### View the Website

1. Clone or download this repository.
2. Open `index.html` in your browser, or publish the repository root with GitHub Pages.

No server setup is required — this is a static frontend project.

### Build Custom CSS (Optional)

If you modify any SCSS files, regenerate the CSS with:

```bash
npm install
npm run build:css
```

## Roadmap

### ✅ Done
- All 17 frontend pages built
- All navigation and footer links wired up
- Reusable JS radio-filter system (`setupRadioFilter`)
- Privacy Policy with anchored table of contents
- FAQ with category filtering
- News & Promos with category filtering
- Confirmation screens (order placed, message sent, account created, reset link sent)

### 🔲 Up Next
- [ ] Cart logic — `Add` buttons update order summary via `localStorage`
- [ ] Backend integration (auth, orders, menu data)
- [ ] Database for users, orders, and menu items
- [ ] Dynamic menu and order management
- [ ] Admin / staff dashboard
- [ ] Real food photos (replace `assets/images/photoplaceholder.png`)
- [ ] Fill in business details (address, hours, phone, email)
- [ ] Confirm delivery partner names and URLs for `deliveryapps.html`
- [ ] Deployment

## Notes

- **No backend yet** — all forms use `event.preventDefault()` and show a client-side status message.
- **Intentional placeholders:** delivery partner links in `pages/orders/deliveryapps.html` use `href="#"` (real URLs not confirmed); staff/admin sign-in link in `pages/account/signin.html` uses `href="#"` (no admin page yet); business info (address, hours, phone, email) are placeholder text across several pages.
- Shared layout (header, footer, navbar) is repeated across all pages — keep them consistent when updating.
- CSS rule: `@media` queries are always placed at the bottom of `assets/css/style.css`.
