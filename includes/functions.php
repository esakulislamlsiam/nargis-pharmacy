<?php
declare(strict_types=1);

function e(?string $val): string
{
    return htmlspecialchars((string) $val, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function is_bn(): bool
{
    return APP_LANG === 'bn';
}

function bn_digits(string|int|float $input): string
{
    $str = (string) $input;
    if (!is_bn()) {
        return $str;
    }
    return str_replace(['0','1','2','3','4','5','6','7','8','9'], ['০','১','২','৩','৪','৫','৬','৭','৮','৯'], $str);
}

function page_url(string $slug, array $params = []): string
{
    $ext = STATIC_EXPORT ? '.html' : '.php';
    $file = ($slug === 'home' ? 'index' : $slug) . $ext;
    return empty($params) ? $file : $file . '?' . http_build_query($params);
}

function asset_url(string $relPath): string
{
    $clean = ltrim($relPath, '/');
    return (STATIC_EXPORT && !is_bn()) ? '../' . $clean : $clean;
}

function lang_switch_url(string $targetLang, string $activePage = 'home'): string
{
    if (STATIC_EXPORT) {
        $file = ($activePage === 'home' ? 'index' : $activePage) . '.html';
        return is_bn() ? 'en/' . $file : '../' . $file;
    }
    $currentFile = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
    $query = $_GET ?? [];
    $query['lang'] = $targetLang;
    return $currentFile . '?' . http_build_query($query);
}

/**
 * Morning 9 AM - 1 PM, Afternoon/Evening 4 PM - 9 PM
 */
function get_chamber_status(): array
{
    $hour = (int) date('G');
    $isOpen = ($hour >= 9 && $hour < 13) || ($hour >= 16 && $hour < 21);

    if ($isOpen) {
        return [
            'open'      => true,
            'label_bn'  => 'চেম্বার এখন খোলা (সকাল ৯টা–১টা, বিকাল ৪টা–রাত ৯টা)',
            'label_en'  => 'Chamber Open Now (9 AM–1 PM, 4 PM–9 PM)',
            'badge_cls' => 'bg-emerald-500/20 text-emerald-100 border-emerald-400/40',
            'dot_cls'   => 'bg-emerald-400 animate-pulse',
        ];
    }

    return [
        'open'      => false,
        'label_bn'  => 'সকাল ৯টা–১টা ও বিকাল ৪টা–রাত ৯টা (অনলাইন সিরিয়াল চলছে)',
        'label_en'  => 'Hours: 9 AM–1 PM & 4 PM–9 PM (Online Serial Open)',
        'badge_cls' => 'bg-white/15 text-teal-50 border-white/25',
        'dot_cls'   => 'bg-amber-300',
    ];
}

function csrf_token(): string
{
    if (PHP_SAPI === 'cli') {
        return 'cli-token';
    }
    if (empty($_SESSION['np_csrf'])) {
        $_SESSION['np_csrf'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['np_csrf'];
}

function verify_csrf(?string $token): bool
{
    if (empty($token) || empty($_SESSION['np_csrf'])) {
        return false;
    }
    return hash_equals($_SESSION['np_csrf'], $token);
}

function normalize_bd_phone(string $phone): string
{
    $digits = preg_replace('/\D+/', '', $phone) ?? '';
    if (str_starts_with($digits, '880') && strlen($digits) === 13) {
        $digits = '0' . substr($digits, 3);
    }
    return $digits;
}

function is_valid_bd_phone(string $phone): bool
{
    return (bool) preg_match('/^01[3-9]\d{8}$/', normalize_bd_phone($phone));
}

function status_meta(string $status): array
{
    return match ($status) {
        'confirmed' => ['bn' => 'নিশ্চিতকৃত (Confirmed)', 'en' => 'Confirmed', 'cls' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
        'completed' => ['bn' => 'সম্পন্ন হয়েছে', 'en' => 'Completed', 'cls' => 'bg-blue-100 text-blue-800 border-blue-200'],
        'cancelled' => ['bn' => 'বাতিল', 'en' => 'Cancelled', 'cls' => 'bg-red-100 text-red-800 border-red-200'],
        default     => ['bn' => 'অপেক্ষমাণ (Pending)', 'en' => 'Pending Review', 'cls' => 'bg-amber-100 text-amber-800 border-amber-200'],
    };
}
