# CircuitCTF PHP MVC Conversion

This is a PHP MVC conversion of the uploaded TSX/Tailwind CircuitCTF mobile design.

## Included

- PHP MVC structure
- MySQL `database/schema.sql`
- Database-backed models and controllers
- No hardcoded mock challenge/participant arrays in PHP
- SVG-only UI icons through the reusable `svg_icon()` helper
- No seeded participant accounts in `schema.sql`
- Preserved mobile-first dark circuit UI
- Register/login flow
- Challenge hub and category filters
- Challenge detail, flag submission, hints, attachments
- Profile score/rank/category breakdown
- Admin dashboard, leaderboard, challenge list, challenge creation, QR screen

## Setup

1. Create/import the database:

```sql
SOURCE database/schema.sql;
```

Or import `database/schema.sql` using phpMyAdmin.

2. Edit database credentials in:

```text
config/config.php
```

Default values:

```php
DB_HOST = 127.0.0.1
DB_NAME = circuitctf
DB_USER = root
DB_PASS = ''
```

3. Run on XAMPP/Apache by placing this folder inside `htdocs` or your web root.

4. Open:

```text
http://localhost/circuitctf_php_mvc/index.php?page=auth&action=login
```

## Default account from the database seed

Admin:

```text
admin
```

There are no seeded participants. Use the registration page to add participant accounts.

## Deployment notes

- Replace placeholder files in `public/uploads/challenges/` with real challenge assets.
- Update `system_settings.qr_url` and `system_settings.qr_label` in the Admin QR page.
- Flags are validated server-side from the `challenges.flag` database column.
- Category icon names are stored in `categories.icon_key` and rendered as inline SVG by `svg_icon()`.
- All challenge, category, hint, solve, submission, service, QR, and user data are stored in MySQL.
