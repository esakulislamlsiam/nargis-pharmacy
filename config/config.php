<?php
declare(strict_types=1);

/**
 * Nargis Pharmacy & Chamber - Central Configuration
 */

date_default_timezone_set('Asia/Dhaka');

if (session_status() === PHP_SESSION_NONE && PHP_SAPI !== 'cli') {
    session_start();
}

if (PHP_SAPI !== 'cli' && isset($_GET['lang']) && in_array($_GET['lang'], ['bn', 'en'], true)) {
    $_SESSION['np_lang'] = $_GET['lang'];
    setcookie('np_lang', $_GET['lang'], [
        'expires'  => time() + (86400 * 30),
        'path'     => '/',
        'samesite' => 'Lax',
    ]);
}

$exportLang = getenv('NP_EXPORT_LANG');
$currentLang = ($exportLang && in_array($exportLang, ['bn', 'en'], true))
    ? $exportLang
    : ($_SESSION['np_lang'] ?? ($_COOKIE['np_lang'] ?? 'bn'));
if (!in_array($currentLang, ['bn', 'en'], true)) {
    $currentLang = 'bn';
}

define('APP_LANG', $currentLang);
define('BASE_PATH', dirname(__DIR__));
define('STORAGE_DIR', BASE_PATH . DIRECTORY_SEPARATOR . 'storage');

if (!defined('STATIC_EXPORT')) {
    define('STATIC_EXPORT', getenv('NP_STATIC_EXPORT') === '1');
}

const CLINIC_CONFIG = [
    'brand_bn'          => 'নার্গিস ফার্মেসি',
    'brand_en'          => 'Nargis Pharmacy',
    'practitioner_bn'   => 'মুবাশির হোসেন মান্না',
    'practitioner_en'   => 'Mubashir Husen Manna',
    'qualification_bn'  => 'ডিপ্লোমা ইন প্যারামেডিকেল',
    'qualification_en'  => 'Diploma in Paramedical',
    'training_bn'       => 'মা ও শিশু বিষয়ে বিশেষ প্রশিক্ষণপ্রাপ্ত',
    'training_en'       => 'Mothers & Children Special Training',
    'reg_no'            => 'S-61031',
    'phone_primary'     => '01737323512',
    'phone_primary_fmt' => '01737-323512',
    'phone_primary_bn'  => '০১৭৩৭-৩২৩৫১২',
    'whatsapp_intl'     => '8801737323512',
    'address_bn'        => 'ভাটিপাড়া বাজার, নার্গিস ফার্মেসি',
    'address_en'        => 'Vatipara Bazar, Nargis Pharmacy',
    'admin_password'    => 'manna@61031',
    'portrait_path'     => 'assets/images/manna-portrait.jpg',
    'card_path'         => 'assets/images/visiting-card.jpg',
];
