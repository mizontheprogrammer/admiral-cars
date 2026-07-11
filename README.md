# Admiral Motors

Admiral Motors is a responsive PHP and MySQL sports-car selling website made by the Admirals group for an educational final project.

## Features

- Buyer registration, demo email confirmation, login, logout, cart, checkout, and payment-method selection
- Searchable and filterable sports-car catalogue
- Admin account management and inventory management
- Remaining-inventory report and per-user audit log
- Responsive Bootstrap interface with custom CSS

## Run locally with XAMPP

1. Copy this folder into `C:\xampp\htdocs\`.
2. In XAMPP Control Panel, start **Apache** and **MySQL**.
3. Go to `http://localhost/phpmyadmin`.
4. Import [database/admiral_motors_db.sql](database/admiral_motors_db.sql).
5. Import [database/catalogue_update.sql](database/catalogue_update.sql) to add the full 10-car catalogue.
6. Open `http://localhost/PHPFINALPROJECT/index.php`.

The default XAMPP configuration uses MySQL user `root` with no password. If yours differs, edit [config/database.php](config/database.php).

## Test accounts

| Role | Email | Password |
|---|---|---|
| Admin | admin@admiralmotors.test | password |
| Buyer | buyer@admiralmotors.test | password |

These accounts are for local demonstration only. Change their passwords before deploying the project.

## Demo email confirmation

Registration shows a confirmation link directly on screen. This is intentional for local development. A production version can send the same link through an SMTP mail service.

## Upload to GitHub

1. Create an empty repository on GitHub.
2. Open a terminal inside this folder.
3. Run:

```powershell
git init
git add .
git commit -m "Initial Admiral Motors project"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/YOUR-REPOSITORY.git
git push -u origin main
```

Do not upload real production database passwords or email-service credentials.

## Hosting notes

Use a PHP/MySQL host such as InfinityFree, AwardSpace, or paid shared hosting with cPanel.

1. Create a MySQL database and user in the hosting dashboard.
2. Import `admiral_motors_db.sql`, then `catalogue_update.sql`, through the host's phpMyAdmin.
3. Upload all project files to `public_html`.
4. Update `config/database.php` with the host database name, user, password, and hostname.
5. Open the domain in a browser and test registration, login, cart, and the admin dashboard.

## Important

This website is for educational purposes only and is a requirement for our final project.
