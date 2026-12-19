<?php
if (!defined('GEMINI_API_KEY')) {
    define('GEMINI_API_KEY', getenv('GEMINI_API_KEY') ?: '');
}

$dbHost = getenv('DB_HOST') ?: 'db.fr-roub1.bengt.wasmernet.com';
$dbPort = (int)(getenv('DB_PORT') ?: 20184);
$dbName = getenv('DB_NAME') ?: 'db_57e05827';
$dbUser = getenv('DB_USERNAME') ?: (getenv('DB_USER') ?: '');
$dbPass = getenv('DB_PASSWORD') ?: (getenv('DB_PASS') ?: '');

if (!defined('DB_HOST')) { define('DB_HOST', $dbHost); }
if (!defined('DB_PORT')) { define('DB_PORT', $dbPort); }
if (!defined('DB_NAME')) { define('DB_NAME', $dbName); }
if (!defined('DB_USER')) { define('DB_USER', $dbUser); }
if (!defined('DB_PASS')) { define('DB_PASS', $dbPass); }
