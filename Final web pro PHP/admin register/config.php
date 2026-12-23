<?php
/** Config - ADMIN REGISTRATION section */
define('SECTION', 'admin_registration');
define('MIN_PASSWORD_LENGTH', 8);

// Secret code that a new admin must know. CHANGE THIS before using the site!
define('ADMIN_SECURITY_CODE', 'BhromonAdmin@2026');

require_once dirname(__DIR__) . '/config.php';
