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

    <!-- Google Fonts: Hind Siliguri, Noto Sans Bengali & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        tealCare: {
                            DEFAULT: '#00796B',
                            light: '#00897B',
                            dark: '#005B4F',
                        },
                        softMint: {
                            DEFAULT: '#E0F2F1',
                            light: '#F2FAF9',
                        },
                        coralAlert: {
                            DEFAULT: '#D32F2F',
                            dark: '#B71C1C',
                        },
                        charcoal: '#212121',
                    }
                }
            }
        }
    </script>

    <style>
        body.lang-bn { font-family: 'Noto Sans Bengali', 'Hind Siliguri', sans-serif; color: #212121; }
        body.lang-bn h1, body.lang-bn h2, body.lang-bn h3, body.lang-bn h4, body.lang-bn .font-heading { font-family: 'Hind Siliguri', sans-serif; }
        body.lang-en { font-family: 'Inter', sans-serif; color: #212121; }
        body.lang-en h1, body.lang-en h2, body.lang-en h3, body.lang-en h4, body.lang-en .font-heading { font-family: 'Plus Jakarta Sans', sans-serif; }

        .hero-pattern {
            background-color: #F2FAF9;
            background-image: radial-gradient(rgba(0, 121, 107, 0.1) 1px, transparent 1px);
            background-size: 24px 24px;
        }

        .nav-link { position: relative; transition: color 0.2s ease; }
        .nav-link.active { color: #00796B; font-weight: 700; }
        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -7px;
            left: 0;
            right: 0;
            height: 3px;
            background: #00796B;
            border-radius: 999px;
        }

        .practitioner-portrait { transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1); }
        .practitioner-portrait:hover { transform: scale(1.025); }

        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; padding: 0 !important; }
            .print-only-card { box-shadow: none !important; border: 2px solid #00796B !important; }
        }
    </style>
</head>
<body class="lang-<?= e(APP_LANG) ?> bg-white text-charcoal antialiased pb-20 md:pb-0 flex flex-col min-h-screen"
      data-static-mode="<?= $isStatic ? '1' : '0' ?>"
      data-lang="<?= e(APP_LANG) ?>"
      data-wa-number="<?= e(CLINIC_CONFIG['whatsapp_intl']) ?>">

    <!-- ==================== TOP LIVE STATUS BAR ==================== -->
    <div class="bg-tealCare-dark text-white text-xs py-2 px-4 no-print border-b border-white/10">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border text-[11px] font-medium <?= e($status['badge_cls']) ?>">
                    <span class="w-2 h-2 rounded-full <?= e($status['dot_cls']) ?>"></span>
                    <span><?= e(is_bn() ? $status['label_bn'] : $status['label_en']) ?></span>
                </span>
            </div>
            <div class="hidden sm:flex items-center gap-4 text-teal-50">
                <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="hover:text-amber-200 transition-colors font-semibold flex items-center gap-1.5">
                    <i class="fa-solid fa-phone-volume text-amber-300"></i>
                    <span><?= e(CLINIC_CONFIG['phone_primary_fmt']) ?></span>
                </a>
                <span class="text-white/30">|</span>
                <span><i class="fa-solid fa-location-dot text-amber-300 mr-1"></i><?= e(is_bn() ? CLINIC_CONFIG['address_bn'] : CLINIC_CONFIG['address_en']) ?></span>
            </div>
        </div>
    </div>

    <!-- ==================== STICKY NAVBAR ==================== -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md shadow-sm border-b border-softMint no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <a href="<?= e(page_url('home')) ?>" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-xl bg-tealCare text-white flex items-center justify-center shadow-md group-hover:scale-105 transition-transform shrink-0">
                        <i class="fa-solid fa-notes-medical text-xl"></i>
                    </div>
                    <div class="leading-tight">
                        <span class="block font-heading font-bold text-lg sm:text-xl text-tealCare"><?= e(t('brandName')) ?></span>
                        <span class="block text-xs text-gray-500 font-medium"><?= e(t('practitioner')) ?> • <?= e(CLINIC_CONFIG['reg_no']) ?></span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center space-x-6 font-heading font-semibold text-sm xl:text-[15px] text-gray-700">
                    <a href="<?= e(page_url('home')) ?>" class="nav-link <?= $activePage === 'home' ? 'active' : '' ?> hover:text-tealCare"><?= e(t('navHome')) ?></a>
                    <a href="<?= e(page_url('home')) ?>#about" class="nav-link hover:text-tealCare"><?= e(t('navAbout')) ?></a>
                    <a href="<?= e(page_url('services')) ?>" class="nav-link <?= $activePage === 'services' ? 'active' : '' ?> hover:text-tealCare"><?= e(t('navServices')) ?></a>
                    <a href="<?= e(page_url('appointment')) ?>" class="nav-link <?= $activePage === 'appointment' ? 'active' : '' ?> hover:text-tealCare"><?= e(t('navAppointment')) ?></a>
                    <a href="<?= e(page_url('track')) ?>" class="nav-link <?= $activePage === 'track' ? 'active' : '' ?> hover:text-tealCare"><?= e(t('navTrack')) ?></a>
                    <a href="<?= e(page_url('contact')) ?>" class="nav-link <?= $activePage === 'contact' ? 'active' : '' ?> hover:text-tealCare"><?= e(t('navContact')) ?></a>
                </nav>

                <div class="flex items-center gap-2.5">
                    <a href="<?= e(lang_switch_url(is_bn() ? 'en' : 'bn', $activePage)) ?>"
                       class="inline-flex items-center gap-1.5 bg-softMint-light hover:bg-tealCare hover:text-white text-tealCare border border-tealCare/20 font-heading font-semibold text-xs sm:text-sm px-3.5 py-2 rounded-full transition-all shadow-sm">
                        <i class="fa-solid fa-globe text-sm"></i>
                        <span><?= is_bn() ? 'EN' : 'বাংলা' ?></span>
                    </a>
                    <a href="<?= e(page_url('appointment')) ?>" class="hidden md:inline-flex items-center gap-2 bg-tealCare hover:bg-tealCare-dark text-white font-heading font-semibold text-sm px-5 py-2.5 rounded-full shadow-md hover:shadow-lg transition-all">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span><?= e(t('navCta')) ?></span>
                    </a>
                    <button id="mobile-menu-btn" type="button" aria-label="Toggle Menu" class="lg:hidden p-2 rounded-xl text-tealCare hover:bg-softMint transition-colors">
                        <i id="menu-icon" class="fa-solid fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Dropdown -->
        <div id="mobile-menu" class="hidden lg:hidden bg-white border-t border-softMint shadow-lg">
            <div class="px-4 py-4 space-y-1.5 font-heading font-semibold">
                <a href="<?= e(page_url('home')) ?>" class="block px-4 py-2.5 rounded-xl hover:bg-softMint text-charcoal"><?= e(t('navHome')) ?></a>
                <a href="<?= e(page_url('services')) ?>" class="block px-4 py-2.5 rounded-xl hover:bg-softMint text-charcoal"><?= e(t('navServices')) ?></a>
                <a href="<?= e(page_url('appointment')) ?>" class="block px-4 py-2.5 rounded-xl hover:bg-softMint text-tealCare"><?= e(t('navAppointment')) ?></a>
                <a href="<?= e(page_url('track')) ?>" class="block px-4 py-2.5 rounded-xl hover:bg-softMint text-charcoal"><?= e(t('navTrack')) ?></a>
                <a href="<?= e(page_url('contact')) ?>" class="block px-4 py-2.5 rounded-xl hover:bg-softMint text-charcoal"><?= e(t('navContact')) ?></a>
                <?php if (!$isStatic): ?>
                    <a href="admin.php" class="block px-4 py-2.5 rounded-xl hover:bg-softMint text-gray-500 text-sm border-t border-gray-100 mt-2 pt-3">
                        <i class="fa-solid fa-lock mr-1"></i> <?= is_bn() ? 'চেম্বার অ্যাডমিন' : 'Chamber Admin' ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="flex-grow">
