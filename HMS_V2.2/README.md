# Hospital Patient Feedback System (PHP + MySQL + Bootstrap 4.5.2)

A robust, multi-tenant database-backed rebuild of the hospital feedback form —
featuring a patient-facing hospital gateway, multi-step feedback form, and a scoped admin dashboard with "Office Use Only" reviews.

## File Structure

```
HMS_V2.0/
├── index.php                     # multi-tenant gateway → Select Hospital -> feedback-form.php?hospital_id=X
├── feedback-form.php             # the 3-step patient feedback form (all fields)
├── thank-you.php                 # success page
├── config/
│   └── database.php              # PDO connection settings (edit DB_* constants)
├── includes/
│   ├── header.php                # shared patient-facing header (sticky, bilingual toggle)
│   ├── footer.php                # shared patient-facing footer + Bootstrap JS
│   └── functions.php             # ALL reusable DB functions (insert/select/update)
├── process/
│   └── submit-feedback.php       # validates + inserts the form into MySQL
├── ajax/
│   └── save-office-use.php       # AJAX endpoint used by both admin pages
├── admin/
│   ├── login.php                 # admin login (supports SHA-256 and bcrypt for system/hospital admins)
│   ├── dashboard.php             # stat cards: total / recommend % / avg rating / today
│   ├── responses.php             # table + Office Use "Fill/Done" modal (in-page, no navigation)
│   ├── response-detail.php       # full response + Office Use section at bottom
│   ├── logout.php
│   └── includes/
│       ├── admin-header.php      # sidebar + header shared layout
│       ├── admin-footer.php
│       └── auth.php
├── assets/
│   ├── css/style.css             # single reusable theme file (colors, cards, ratings, toggles)
│   ├── js/main.js                # step wizard, emoji ratings, yes/no toggles, autosave
│   └── images/                   # put your hospital logo here as logo-placeholder.png
└── database/
    ├── schema.sql                # run this first
    └── create_admin.php          # run once in browser to create the admin login, then delete
```

## Requirements
- PHP 7.4+ (PHP 8 also works) with the `pdo_mysql` extension
- MySQL 5.7+ or MariaDB
- Any local server stack: **XAMPP**, **WAMP**, **MAMP**, or PHP's built-in server

## Setup — exact commands

### 1. Place the project
Copy the `HMS_V2.0` folder into your server's web root:
- XAMPP (Windows): `C:\xampp\htdocs\HMS_V2.0`
- XAMPP (Mac/Linux): `/Applications/XAMPP/htdocs/HMS_V2.0` or `/opt/lampp/htdocs/`

### 2. Create the database (command line)
```bash
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS hospital_feedback_system;"
mysql -u root -p hospital_feedback_system < database/schema.sql
```
(If your MySQL root user has no password, drop `-p`.)

Alternatively, using phpMyAdmin: create a database named `hospital_feedback_system`,
open the **Import** tab, and select `database/schema.sql`.

### 3. Configure the DB connection
Edit `config/database.php` if your MySQL username/password differ from the
XAMPP defaults (`root` / empty password):
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'hospital_feedback_system');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 4. Create the admin login
Start Apache + MySQL (via XAMPP control panel, or `sudo /opt/lampp/lampp start`),
then visit once in your browser:
```
http://localhost/HMS_V2.0/database/create_admin.php
```
This sets up the passwords for the predefined accounts in the SQL dump: 
- **System Admin:** username: `admin`  /  password: `Admin@123`
- **Hospital Admin:** username: `9402654235`  /  password: `Admin@123`

Then delete `database/create_admin.php` (it has no login protection).

### 5. Run it
- Multi-Tenant Patient Gateway: `http://localhost/HMS_V2.0/`
- Admin Dashboard: `http://localhost/HMS_V2.0/admin/login.php`

### Quick alternative (no XAMPP) — PHP's built-in server
```bash
cd HMS_V2.0
php -S localhost:8000
```
Then open `http://localhost:8000/` (MySQL must still be running separately).

## Notes on reusability
- Every DB operation (insert patient, insert feedback, save office-use, stats, etc.)
  lives in **one file**: `includes/functions.php`. Nothing else touches SQL directly
  except that file, `process/submit-feedback.php`, and `ajax/save-office-use.php`.
  The insertion logic uses dynamic looping to securely write into `patient`, `feedback_submission`, `ratings`, `yesno_answer`, `suggestion`, and `appreciation` tables.
- The theme (colors, card styles, star/emoji ratings, toggle switches, stepper)
  lives in **one file**: `assets/css/style.css`, using CSS variables at the top —
  change `--teal`, `--blue`, etc. once to re-theme the whole app.
- `includes/header.php` / `includes/footer.php` and `admin/includes/*` are shared
  across every page so you only edit branding/navigation in one place.
- The `hospital` table drives the `index.php` gateway, dynamically displaying active hospitals for patients to choose from. Admins are strictly scoped to only view responses from their assigned `hospital_id`.

## All form fields covered
Patient Info: UHID, Name, Age, Gender, Mobile, Email, Address, Pincode, City,
State, Country, Visit Type (OP/IP) + UHID, Admission Date, Discharge Date.
Service Feedback: 12 categories + Overall Experience, each 1–5 emoji rating.
Yes/No: Cleanliness issue (+ conditional text), Cost explained (+ conditional
text), Would recommend (+ conditional text). Choose-us reason dropdown.
Suggestions textarea. Appreciation (name, department, note). Digital
signature name + confirmation checkbox. Admin Office Use Only: Review of
Complaint, Date of Review, Corrective Action, Preventive Action, Incharge Name.
