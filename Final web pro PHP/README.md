# Bhromon Sathi - PHP + MySQL version

## Setup (XAMPP / WAMP / Laragon)
1. Copy this whole folder into `htdocs` (XAMPP) or `www` (WAMP).
2. Start **Apache** and **MySQL**.
3. Open phpMyAdmin -> **Import** -> choose `database.sql` (root folder). This creates the
   database `bhromon_sathi` with ALL tables + sample destinations + admin IDs.
4. If your MySQL has a password, edit `config.php` (root folder) -> `DB_USER`, `DB_PASS`.
5. Open `http://localhost/<folder-name>/login.php`

## Every section has its own `config.php` + `database.sql`
| Section folder        | Page                              | Tables it uses                         |
|-----------------------|-----------------------------------|----------------------------------------|
| (root)                | login.php, register.php           | all tables (master `database.sql`)     |
| Traveller reg         | traveller_registration.php        | travellers                             |
| Hoteller reg          | hotelreg.php                      | hotels                                 |
| admin register        | admin-register.php                | admins, authorized_admins              |
| Traveller dashboard   | traveller.php                     | destinations, bookings (+ travellers)  |
| hotel dashboard       | hotel-dashboard.php               | rooms, room_bookings (+ hotels)        |
| admin dashboard       | admin.php                         | destinations, bookings (+ travellers)  |

* Each section's `database.sql` also creates the tables it depends on, so it can be imported alone.
  All files are safe to import more than once.
* Database user/password lives only in the root `config.php`; the other `config.php` files load it
  and add their own settings (e.g. `ADMIN_SECURITY_CODE` in `admin register/config.php`).

## First admin
Admin registration needs BOTH:
* an authorized Admin ID: `ADM-1001`, `ADM-1002`, `ADM-1003` (one-time use; add more in table `authorized_admins`)
* the security code from `admin register/config.php` (default `BhromonAdmin@2026` - **change it**)

## Login
Traveller: email | Hotel Manager: email or Hotel ID (e.g. HTL-1001) | Admin: email or Admin ID.
3 wrong attempts lock that account's login for 60 seconds.
