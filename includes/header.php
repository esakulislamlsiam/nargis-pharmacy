<?php
declare(strict_types=1);

$activePage = $activePage ?? 'home';
$pageTitle  = $pageTitle ?? (t('brandName') . ' | ' . t('practitioner'));
$status     = get_chamber_status();
$isStatic   = STATIC_EXPORT;
?>
<!DOCTYPE html>
<html lang="<?= e(APP_LANG) ?>" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e(t('practitioner') . ' — ' . t('heroSub') . ' ' . t('regBadge')) ?>">

    <!-- Google Fonts: Hind Siliguri, Noto Sans Bengali & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        paper: '#FAF8F2',
                        paperBorder: '#E5DFD3',
                        apothecary: {
                            DEFAULT: '#0E5A4D',
                            dark: '#094137',
                            soft: '#E9F3F0',
                        },
                        amberEarth: '#B86B2B',
                        brickAlert: '#B91C1C',
                        ink: '#1F2421',
                        inkMuted: '#565F5A',
                    }
                }
            }
        }
    </script>

    <style>
        body.lang-bn { font-family: 'Noto Sans Bengali', 'Hind Siliguri', sans-serif; color: #1F2421; }
        body.lang-bn h1, body.lang-bn h2, body.lang-bn h3, body.lang-bn h4, body.lang-bn .font-heading { font-family: 'Hind Siliguri', sans-serif; }
        body.lang-en { font-family: 'Inter', sans-serif; color: #1F2421; }
        body.lang-en h1, body.lang-en h2, body.lang-en h3, body.lang-en h4, body.lang-en .font-heading { font-family: 'Inter', sans-serif; }

        .nav-link { position: relative; transition: color 0.15s ease; }
        .nav-link.active { color: #0E5A4D; font-weight: 700; }
        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 0;
            right: 0;
            height: 2px;
            background: #0E5A4D;
        }

        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; padding: 0 !important; }
            .print-only-card { box-shadow: none !important; border: 2px solid #0E5A4D !important; }
        }
    </style>
</head>
<body class="lang-<?= e(APP_LANG) ?> bg-paper text-ink antialiased pb-20 md:pb-0 flex flex-col min-h-screen"
      data-static-mode="<?= $isStatic ? '1' : '0' ?>"
      data-lang="<?= e(APP_LANG) ?>"
      data-wa-number="<?= e(CLINIC_CONFIG['whatsapp_intl']) ?>">

    <!-- ==================== SIMPLE CHAMBER NOTICE BAR ==================== -->
    <div class="bg-apothecary-dark text-stone-100 text-xs py-2 px-4 no-print">
        <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full <?= $status['open'] ? 'bg-emerald-400' : 'bg-amber-300' ?>"></span>
                <span><?= e(is_bn() ? $status['label_bn'] : $status['label_en']) ?></span>
            </div>
            <div class="hidden sm:flex items-center gap-4">
                <span><?= e(is_bn() ? CLINIC_CONFIG['address_bn'] : CLINIC_CONFIG['address_en']) ?></span>
                <span class="text-white/30">•</span>
                <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="font-semibold text-amber-200 hover:underline">
                    <?= e(CLINIC_CONFIG['phone_primary_fmt']) ?>
                </a>
            </div>
        </div>
    </div>

    <!-- ==================== CLEAN HEADER NAVBAR ==================== -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-sm border-b border-paperBorder no-print">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-18 py-3">
                <a href="<?= e(page_url('home')) ?>" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-apothecary text-white flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-plus text-lg"></i>
                    </div>
                    <div class="leading-tight">
                        <span class="block font-heading font-bold text-lg sm:text-xl text-ink"><?= e(t('brandName')) ?></span>
                        <span class="block text-xs text-inkMuted"><?= e(t('practitioner')) ?> • <?= e(t('regBadge')) ?></span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center space-x-6 font-heading font-semibold text-sm text-inkMuted">
                    <a href="<?= e(page_url('home')) ?>" class="nav-link <?= $activePage === 'home' ? 'active' : '' ?> hover:text-apothecary"><?= e(t('navHome')) ?></a>
                    <a href="<?= e(page_url('home')) ?>#about" class="nav-link hover:text-apothecary"><?= e(t('navAbout')) ?></a>
                    <a href="<?= e(page_url('services')) ?>" class="nav-link <?= $activePage === 'services' ? 'active' : '' ?> hover:text-apothecary"><?= e(t('navServices')) ?></a>
                    <a href="<?= e(page_url('appointment')) ?>" class="nav-link <?= $activePage === 'appointment' ? 'active' : '' ?> hover:text-apothecary"><?= e(t('navAppointment')) ?></a>
                    <a href="<?= e(page_url('track')) ?>" class="nav-link <?= $activePage === 'track' ? 'active' : '' ?> hover:text-apothecary"><?= e(t('navTrack')) ?></a>
                    <a href="<?= e(page_url('contact')) ?>" class="nav-link <?= $activePage === 'contact' ? 'active' : '' ?> hover:text-apothecary"><?= e(t('navContact')) ?></a>
                </nav>

                <div class="flex items-center gap-2.5">
                    <a href="<?= e(lang_switch_url(is_bn() ? 'en' : 'bn', $activePage)) ?>"
                       class="inline-flex items-center gap-1.5 bg-paper hover:bg-apothecary-soft text-ink border border-paperBorder font-heading font-semibold text-xs px-3 py-2 rounded-lg transition-colors">
                        <i class="fa-solid fa-globe text-apothecary"></i>
                        <span><?= is_bn() ? 'English' : 'বাংলা' ?></span>
                    </a>
                    <a href="<?= e(page_url('appointment')) ?>" class="hidden md:inline-flex items-center gap-2 bg-apothecary hover:bg-apothecary-dark text-white font-heading font-semibold text-sm px-4 py-2 rounded-lg transition-colors">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span><?= e(t('navCta')) ?></span>
                    </a>
                    <button id="mobile-menu-btn" type="button" aria-label="Toggle Menu" class="lg:hidden p-2 rounded-lg text-ink hover:bg-paper transition-colors">
                        <i id="menu-icon" class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Dropdown -->
        <div id="mobile-menu" class="hidden lg:hidden bg-white border-t border-paperBorder">
            <div class="px-4 py-3 space-y-1 font-heading font-semibold text-sm">
                <a href="<?= e(page_url('home')) ?>" class="block px-3 py-2.5 rounded-lg hover:bg-paper"><?= e(t('navHome')) ?></a>
                <a href="<?= e(page_url('services')) ?>" class="block px-3 py-2.5 rounded-lg hover:bg-paper"><?= e(t('navServices')) ?></a>
                <a href="<?= e(page_url('appointment')) ?>" class="block px-3 py-2.5 rounded-lg hover:bg-paper text-apothecary"><?= e(t('navAppointment')) ?></a>
                <a href="<?= e(page_url('track')) ?>" class="block px-3 py-2.5 rounded-lg hover:bg-paper"><?= e(t('navTrack')) ?></a>
                <a href="<?= e(page_url('contact')) ?>" class="block px-3 py-2.5 rounded-lg hover:bg-paper"><?= e(t('navContact')) ?></a>
                <?php if (!$isStatic): ?>
                    <a href="admin.php" class="block px-3 py-2.5 rounded-lg hover:bg-paper text-inkMuted text-xs border-t border-paperBorder mt-1 pt-2.5">
                        <?= is_bn() ? 'চেম্বার অ্যাডমিন' : 'Chamber Admin' ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="flex-grow">
