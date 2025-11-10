<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'bernalle_shop');
define('DB_USER', 'root');
define('DB_PASS', '');
define('APP_NAME','برنال اتومات | فروشگاه سیستم‌های امنیتی');
define('BASE_URL', rtrim((isset($_SERVER['HTTPS'])?'https':'http').'://'.$_SERVER['HTTP_HOST'], '/'));
define('UPLOAD_DIR', __DIR__ . '/uploads');

define('ZARINPAL_MERCHANT','');
define('ZARINPAL_SANDBOX', true);

define('KAVENEGAR_API','');

define('TELEGRAM_BOT_TOKEN','');
define('TELEGRAM_ADMIN_ID','');
define('TELEGRAM_API','https://api.telegram.org/bot'.TELEGRAM_BOT_TOKEN.'/');

if (session_status() === PHP_SESSION_NONE) session_start();
date_default_timezone_set('Asia/Tehran');
?>