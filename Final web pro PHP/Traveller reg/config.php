<?php
/** Config - TRAVELLER REGISTRATION section */
define('SECTION', 'traveller_registration');
define('NID_ALLOWED_LENGTHS', '/^(?:\d{10}|\d{13}|\d{17})$/');   // 10, 13 or 17 digits
define('MIN_PASSWORD_LENGTH', 8);

// Loads DB connection + helpers (database name / user / password are in ../config.php)
require_once dirname(__DIR__) . '/config.php';
