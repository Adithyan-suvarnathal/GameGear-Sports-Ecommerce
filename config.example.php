<?php

ob_start();
session_start();

define('DB_SERVER', 'localhost');
define('DB_USER', 'your_database_username');
define('DB_DATABASE', 'gamegare');
define('DB_PASSWORD', 'your_database_password');
define('DB_TYPE', 'mysql');

define('SITE_TITLE', 'GAMEGEAR');
define('SITE_TAG_LINE', 'Sports Accessories E-Commerce');

define('SITE_CONTACT', 'your_contact_number');
define('SITE_EMAIL_INFO', 'your_email');

define('BASE_URL', 'http://localhost/gamegear/');

require_once 'app/Main.php';
require_once 'app/Controller.php';
require_once 'app/Admin.php';