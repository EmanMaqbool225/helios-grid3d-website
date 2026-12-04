# Lumiere Paris v2 — Fine Dining and Smart Menu Platform

An ultra-wide full-stack web platform built with PHP and MySQL for fine dining restaurants, featuring full-bleed hero imagery, smart table ordering, reservations, loyalty points, table QR cards, and a live kitchen display.

## Live Demo

https://eman-pro.alwaysdata.net/lumiere-paris-v2/

## Key Features and Pages

- `index.php`: Full-bleed panoramic hero showcase with six high-resolution images, thin gold progress indicators, and glass navigation arrows.
- `menu.php`: Smart menu featuring eight French dishes and beverages with instant search, allergen details, and a table order cart.
- `halls.php`: Gallery of dining halls and private suites.
- `reservations.php`: Table and private suite reservation booking page.
- `account.php` and `login.php`: VIP guest portal with one-click demo access and loyalty points.
- `qr-tables.php`: Smart QR cards generated for each dining table.
- `kitchen.php`: Live kitchen display system (KDS) for incoming orders.
- `track-order.php`: Real-time order status tracking.
- `admin/login.php`: Private administration panel for managing platform content.

## Local Setup (XAMPP)

1. Move the `lumiere-paris-v2` folder into `C:\xampp\htdocs\lumiere-paris-v2`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/lumiere-paris-v2/` in your browser.
4. Import the project database file in phpMyAdmin if tables are not created automatically.

### Demo Credentials

- **Demo VIP Guest Account:** Use the demo VIP login button in the top bar or sign in with `guest@lumiere.paris` / `demo1234`.
- **Admin Panel:** Open `http://localhost/lumiere-paris-v2/admin/login.php` and sign in with `admin` / `admin123`.

## Deployment on AlwaysData

- **Live URL:** https://eman-pro.alwaysdata.net/lumiere-paris-v2/
- Upload the project files to the web directory and configure the MySQL host, database name, username, and password in the project configuration file.
