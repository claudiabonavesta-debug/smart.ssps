# Smart Scam Prevention System for Students

## Setup

1. Create the database and tables.
   - Import `db/schema.sql` in phpMyAdmin or MySQL CLI.
2. Seed demo data.
   - Import `db/seed.sql`.
3. Update database credentials in `config/config.php` if needed.
4. Open the app in your browser:
   - `http://localhost/php/public/index.php`

## Default Admin Account

- Email: `admin@ssps.local`
- Password: `admin123`

## Notes

- Students can sign up and simulate incoming messages on the dashboard.
- Admins can add rules, publish alerts, and review scam reports.
