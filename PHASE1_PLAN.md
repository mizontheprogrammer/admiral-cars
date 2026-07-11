# Admiral Motors — Phase 1 Plan

## Project details

- **Group name:** Admirals
- **Company and website name:** Admiral Motors
- **Style:** Modern minimalist, inspired by clean Apple-like layouts
- **Theme colours:** White and navy blue
- **Primary products:** Sports cars
- **Group members:** Eugene Matilac, Arjay Mendoza, Misha Recente, and Zyon Ronquillo

## Folder structure

```text
PHPFINALPROJECT/
├── assets/
│   ├── css/                 # Stylesheets (Phase 2)
│   ├── images/              # Logo and car visuals
│   └── js/                  # Browser scripts, if needed (Phase 2)
├── includes/                # Shared header, navigation, and footer (Phase 2)
├── pages/                   # Buyer-facing pages (Phase 2)
├── admin/                   # Seller/admin pages (Phase 2)
├── config/                  # Database and email configuration (Phase 4)
├── database/                # SQL file (Phase 3)
├── uploads/                 # Uploaded car photos (Phase 4)
├── index.html               # Homepage (Phase 2)
└── PHASE1_PLAN.md           # This plan
```

## Page list and planned files

| Area | Planned file | Purpose |
|---|---|---|
| Public | `index.html` | Homepage and featured sports cars |
| Public | `pages/store.html` | Sports-car catalogue and categories |
| Public | `pages/cart.html` | Selected cars and order summary |
| Public | `pages/checkout.html` | Buyer information and review order |
| Public | `pages/payment.html` | Payment selection screen (no payment API) |
| Public | `pages/about.html` | Admiral Motors information and group members |
| Account | `pages/register.html` | Buyer registration form |
| Account | `pages/login.html` | Buyer/admin sign-in form |
| Admin | `admin/dashboard.html` | Seller/admin overview |
| Admin | `admin/users.html` | Admin user management layout |
| Admin | `admin/inventory.html` | Car inventory/stocks management layout |
| Admin | `admin/reports.html` | Remaining inventory and audit-log layout |
| Shared | `includes/header.html` | Reusable site header and navigation |
| Shared | `includes/footer.html` | Reusable footer and required disclaimer |
| Styling | `assets/css/style.css` | Custom responsive Admiral Motors styles |

The `.html` files will be converted to `.php` only in Phase 4, when the database and dynamic functionality are added.

## Navigation plan

### Buyer navigation

`Home` → `Store` → `About` → `Cart` → `Login` / `Register`

- The cart icon links to **Cart** from every buyer page.
- **Checkout** and **Payment** are reached from the cart flow.
- The main navigation uses the Admiral Motors logo on the left.

### Seller/admin navigation

`Dashboard` → `Admin Users` → `Inventory` → `Reports` → `Logout`

- Admin links will appear only after a successful admin login in Phase 4.
- Reports will contain remaining inventory and the logged-in user's activity/audit log.

## Shared footer

Every page will display the group name, Admiral Motors branding, and this exact disclaimer:

> “This website is for educational purposes only and is a requirement for our final project.”

## Included visual assets

- `assets/images/admiral-motors-logo.png`
- `assets/images/sports-car-hero.png`
