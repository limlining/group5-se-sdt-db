# AESS Laravel project — setup notes

This package keeps the existing `aess_db.sql` schema unchanged.

## 1. Put the project in Laragon

1. Extract this folder into `C:\laragon\www\AESS`.
2. Start Apache and MySQL in Laragon.
3. Open phpMyAdmin and import the existing `aess_db.sql` into a database named `aess_db`.
4. Keep your existing `.env` if you already have one. If this is a fresh setup, copy `.env.example` to `.env`.

## 2. Configure `.env`

Set the database values to match your local MySQL account:

```env
APP_NAME="AESS - Autism Early Screening Support System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://aess.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aess_db
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

For Gmail SMTP, use a Google App Password (not your normal Gmail password):

```env
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-gmail-address@gmail.com
MAIL_PASSWORD=your-16-character-google-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-gmail-address@gmail.com
MAIL_FROM_NAME="AESS - Autism Early Screening Support System"
```

Do not commit `.env` or share your Gmail App Password.

## 3. Install and clear Laravel caches

Run these commands in the `AESS` project directory:

```bash
composer install
php artisan key:generate
php artisan optimize:clear
```

If `.env` already has a valid `APP_KEY`, do not regenerate it.

## 4. Run

With Laragon Auto Virtual Hosts enabled, open:

```text
http://aess.test
```

Alternatively, run:

```bash
php artisan serve
```

and open `http://127.0.0.1:8000`.

## Important database compatibility notes

- Do **not** run `php artisan migrate` for this existing database. The supplied SQL dump is the source of truth and this code uses its existing tables.
- The child profile is saved in `children`; the parent BPPOKU form is stored as JSON in `parent_profiles.profile_data`; parent voice metadata is saved in `parent_voice_records`; password reset tokens use `password_resets`.
- The provided SQL does not contain an email-verification status column or verification-token table. Therefore, this version does not claim to enforce verified email accounts. True persistent email verification requires a database field/table. The password-reset email is fully styled to match the AESS visual identity and uses the existing `password_resets` table.
- The supplied SQL also does not contain M-CHAT screening or communication-board log tables. Those modules cannot be made database-persistent without their corresponding schema. Existing routes/views outside the user-account/profile workflow are retained but are not represented as completed database modules here.
