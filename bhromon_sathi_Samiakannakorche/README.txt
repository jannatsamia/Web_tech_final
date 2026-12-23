Bhromon Sathi - Final Project (Group 01, Section O)
CSC 3215 Web Technologies - PHP + MySQL (MVC, MySQLi procedural)

How to run (XAMPP)
1. Copy the "bhromon_sathi" folder into C:\xampp\htdocs
2. Start Apache and MySQL in XAMPP Control Panel
3. phpMyAdmin -> if an old "bhromon_sathi" database exists, open it -> Operations -> Drop the database
4. phpMyAdmin -> Import -> database.sql -> Go
5. Open http://localhost/bhromon_sathi/

Demo logins
Traveller      : shahriar / Bhromon@123   (a new traveller logs in with the email)
Hotel Manager  : HTL-1024 / Hotel@123     (a new hotel gets its Hotel ID after registration)
Admin          : admin / Admin@123

Pages (view/)
login.php                 Login for all three roles, lock after 3 wrong tries, remembers last username (cookie)
register.html             Choose account type
traveller-register.php    Traveller registration  -> users + travellers tables
hotel-register.php        Hotel registration      -> users + hotels tables
traveller-dashboard.php   Search destinations (AJAX search and category filter), book a destination, my bookings
hotel-dashboard.php       Rooms add / edit / delete (AJAX delete), hotel profile update
admin-dashboard.php       Approve bookings (AJAX), add / delete destinations, traveller list

Folders
model/        db.php (connectDB) and one model file per table
controller/   validation and logic for every page, validation.php (test_input, CSRF token)
view/         pages, CSS, JS and images

Course topics used
PHP form validation, MySQL (INSERT, SELECT, UPDATE, DELETE with prepared statements),
MVC, session, cookie, AJAX, security (password_hash, htmlspecialchars,
prepared statements, CSRF token, session_regenerate_id, HttpOnly cookie)
