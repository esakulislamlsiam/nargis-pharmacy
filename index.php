<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'home';
$pageTitle  = t('brandName') . ' | ' . t('practitioner');
$services   = get_pharmacy_services();
$faqs       = get_faqs();
$portrait   = asset_url(CLINIC_CONFIG['portrait_path']);
$cardImg    = asset_url(CLINIC_CONFIG['card_path']);

require __DIR__ . '/includes/header.php';
?>

<!-- ==================== WARM HUMAN HERO ==================== -->
<section class="py-10 lg:py-16 bg-paper border-b border-paperBorder">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex flex-wrap items-center gap-2 text-xs font-heading font-semibold text-apothecary bg-apothecary-soft border border-apothecary/20 px-3 py-1.5 rounded-md">
                    <span><?= e(is_bn() ? CLINIC_CONFIG['address_bn'] : CLINIC_CONFIG['address_en']) ?></span>
                    <span class="text-apothecary/40">•</span>
                    <span><?= e(t('regBadge')) ?></span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-heading font-bold text-ink leading-[1.24]">
                    <?= t('heroTitle') ?>
                </h1>

                <p class="text-base sm:text-lg text-inkMuted leading-relaxed max-w-2xl">
                    <?= e(t('heroSub')) ?>
                </p>

                <!-- Practical Info Strip inside Hero -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                    <div class="bg-white border border-paperBorder rounded-lg p-3.5">
                        <span class="text-[11px] text-inkMuted block"><?= is_bn() ? 'যোগ্যতা' : 'Qualification' ?></span>
                        <strong class="text-sm font-heading text-ink"><?= e(is_bn() ? CLINIC_CONFIG['qualification_bn'] : CLINIC_CONFIG['qualification_en']) ?></strong>
                    </div>
                    <div class="bg-white border border-paperBorder rounded-lg p-3.5">
                        <span class="text-[11px] text-inkMuted block"><?= is_bn() ? 'বিশেষ প্রশিক্ষণ' : 'Special Training' ?></span>
                        <strong class="text-sm font-heading text-ink"><?= e(is_bn() ? 'মা ও শিশুর স্বাস্থ্যসেবা' : 'Mother & Child Care') ?></strong>
                    </div>
                    <div class="bg-white border border-paperBorder rounded-lg p-3.5">
                        <span class="text-[11px] text-inkMuted block"><?= is_bn() ? 'প্রতিদিনের সময়' : 'Daily Hours' ?></span>
                        <strong class="text-sm font-heading text-apothecary"><?= is_bn() ? '৯টা–১টা, ৪টা–৯টা' : '9AM–1PM, 4PM–9PM' ?></strong>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="#home-booking" class="inline-flex items-center justify-center gap-2 bg-apothecary hover:bg-apothecary-dark text-white font-heading font-semibold text-sm sm:text-base px-6 py-3 rounded-lg transition-colors">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span><?= e(t('heroCtaBook')) ?></span>
                    </a>
                    <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="inline-flex items-center justify-center gap-2 bg-white hover:bg-stone-50 text-brickAlert border border-brickAlert/40 font-heading font-semibold text-sm sm:text-base px-5 py-3 rounded-lg transition-colors">
                        <i class="fa-solid fa-phone"></i>
                        <span><?= e(t('heroCtaCall')) ?></span>
                    </a>
                    <a href="<?= e(page_url('track')) ?>" class="inline-flex items-center gap-1.5 text-inkMuted hover:text-apothecary font-heading font-semibold text-sm px-3 py-2">
                        <span><?= e(t('heroCtaTrack')) ?> →</span>
                    </a>
                </div>
            </div>

            <!-- Candid Chamber Photo with Clean Frame & Bottom Caption -->
            <div class="lg:col-span-5">
                <figure class="bg-white border border-paperBorder rounded-xl p-3 shadow-sm max-w-sm mx-auto">
                    <div class="overflow-hidden rounded-lg aspect-[3/4] bg-stone-100">
                        <img src="<?= e($portrait) ?>"
                             alt="<?= e(t('practitioner')) ?> — <?= e(t('brandName')) ?>"
                             class="practitioner-portrait w-full h-full object-cover object-top">
                    </div>
                    <figcaption class="pt-3 px-1 pb-1 flex items-center justify-between gap-3">
                        <div>
                            <strong class="block font-heading text-base text-ink"><?= e(t('practitioner')) ?></strong>
                            <span class="block text-xs text-inkMuted"><?= e(is_bn() ? CLINIC_CONFIG['training_bn'] : CLINIC_CONFIG['training_en']) ?></span>
                        </div>
                        <span class="text-[11px] font-heading font-semibold bg-paper border border-paperBorder text-apothecary px-2.5 py-1 rounded shrink-0">
                            <?= e(CLINIC_CONFIG['reg_no']) ?>
                        </span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>

<!-- ==================== ABOUT & CHAMBER VISITING CARD ==================== -->
<section id="about" class="py-14 bg-white border-b border-paperBorder">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 space-y-4">
            <span class="text-xs font-heading font-bold uppercase tracking-wider text-amberEarth"><?= e(t('aboutTag')) ?></span>
            <h2 class="text-2xl sm:text-3xl font-heading font-bold text-ink"><?= e(t('aboutHeading')) ?></h2>
            <p class="text-inkMuted leading-relaxed text-base"><?= e(t('aboutText')) ?></p>

            <div class="pt-2 flex flex-wrap gap-6 text-sm border-t border-paperBorder">
                <div>
                    <span class="text-xs text-inkMuted block"><?= is_bn() ? 'সকালের চেম্বার' : 'Morning' ?></span>
                    <strong class="font-heading text-ink"><?= is_bn() ? 'সকাল ৯:০০ – দুপুর ১:০০' : '9:00 AM – 1:00 PM' ?></strong>
                </div>
                <div>
                    <span class="text-xs text-inkMuted block"><?= is_bn() ? 'বিকাল ও সন্ধ্যা' : 'Evening' ?></span>
                    <strong class="font-heading text-ink"><?= is_bn() ? 'বিকাল ৪:০০ – রাত ৯:০০' : '4:00 PM – 9:00 PM' ?></strong>
                </div>
                <div>
                    <span class="text-xs text-inkMuted block"><?= is_bn() ? 'সরাসরি যোগাযোগ' : 'Direct Phone' ?></span>
                    <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="font-heading font-bold text-brickAlert hover:underline">
                        <?= e(CLINIC_CONFIG['phone_primary_fmt']) ?>
                    </a>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="bg-paper border border-paperBorder rounded-xl p-3">
                <img src="<?= e($cardImg) ?>" alt="Mubashir Husen Manna Visiting Card" class="w-full rounded-lg object-cover aspect-[4/3]">
                <p class="text-xs text-inkMuted mt-2 px-1">
                    <?= is_bn() ? 'চেম্বার কার্ড: ভাটিপাড়া বাজার, নার্গিস ফার্মেসি' : 'Chamber Card: Vatipara Bazar, Nargis Pharmacy' ?>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ==================== EDITORIAL NUMBERED SERVICES SECTION ==================== -->
<section class="py-14 lg:py-16 bg-paper border-b border-paperBorder">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <div class="lg:col-span-4 lg:sticky lg:top-24 space-y-4">
            <span class="text-xs font-heading font-bold uppercase tracking-wider text-amberEarth"><?= e(t('servicesTag')) ?></span>
            <h2 class="text-2xl sm:text-3xl font-heading font-bold text-ink leading-snug"><?= e(t('servicesHeading')) ?></h2>
            <p class="text-sm text-inkMuted leading-relaxed">
                <?= is_bn()
                    ? 'মা, শিশু কিংবা পরিবারের বয়স্ক সদস্য—সবার জন্য সাধারণ চিকিৎসা, প্রেশার-ডায়াবেটিস পরীক্ষা ও নির্ভেজাল ওষুধ একই জায়গায়।'
                    : 'Primary consultations, BP/blood sugar checks, and genuine medicines for mothers, children, and elderly family members.' ?>
            </p>
            <div class="bg-white border border-paperBorder rounded-xl p-4 space-y-2">
                <strong class="block font-heading text-sm text-ink"><?= is_bn() ? 'আসার আগে কথা বলতে চাইলে' : 'Need Advice Before Visiting?' ?></strong>
                <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="inline-flex items-center gap-2 text-brickAlert font-heading font-bold text-base hover:underline">
                    <i class="fa-solid fa-phone"></i><span><?= e(CLINIC_CONFIG['phone_primary_fmt']) ?></span>
                </a>
            </div>
        </div>

        <div class="lg:col-span-8 divide-y divide-paperBorder bg-white border border-paperBorder rounded-xl">
            <?php foreach ($services as $srv):
                $title = is_bn() ? $srv['title_bn'] : $srv['title_en'];
                $desc  = is_bn() ? $srv['desc_bn'] : $srv['desc_en'];
                $tags  = is_bn() ? $srv['tags_bn'] : $srv['tags_en'];
            ?>
                <div class="p-6 sm:p-7 flex flex-col sm:flex-row gap-5 items-start">
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="font-heading font-bold text-sm text-amberEarth"><?= e(is_bn() ? $srv['num'] : str_replace(['০','১','২','৩','৪'], ['0','1','2','3','4'], $srv['num'])) ?></span>
                        <div class="w-11 h-11 rounded-lg <?= e($srv['icon_cls']) ?> flex items-center justify-center">
                            <i class="<?= e($srv['icon']) ?> text-lg"></i>
                        </div>
                    </div>
                    <div class="flex-1 space-y-2.5">
                        <h3 class="font-heading font-bold text-lg text-ink"><?= e($title) ?></h3>
                        <p class="text-sm text-inkMuted leading-relaxed"><?= e($desc) ?></p>
                        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                            <div class="flex flex-wrap gap-1.5">
                                <?php foreach ($tags as $tg): ?>
                                    <span class="text-xs bg-paper border border-paperBorder text-inkMuted px-2.5 py-0.5 rounded"><?= e($tg) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <a href="<?= e(page_url('appointment', ['service' => $srv['id']])) ?>"
                               class="text-xs font-heading font-bold text-apothecary hover:underline whitespace-nowrap">
                                <?= is_bn() ? 'সিরিয়াল দিন →' : 'Book Serial →' ?>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ==================== PAPER-SLIP APPOINTMENT FORM ==================== -->
<section id="home-booking" class="py-14 lg:py-16 bg-white border-b border-paperBorder">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php require __DIR__ . '/includes/booking_widget.php'; ?>
    </div>
</section>

<!-- ==================== CLEAN LINED FAQ ==================== -->
<section class="py-14 bg-paper">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <span class="text-xs font-heading font-bold uppercase tracking-wider text-amberEarth"><?= is_bn() ? 'সাধারণ জিজ্ঞাসা' : 'Common Questions' ?></span>
            <h2 class="text-2xl sm:text-3xl font-heading font-bold text-ink mt-1">
                <?= is_bn() ? 'রোগী ও অভিভাবকদের সাধারণ প্রশ্ন' : 'Questions Patients Often Ask' ?>
            </h2>
        </div>

        <div class="bg-white border border-paperBorder rounded-xl divide-y divide-paperBorder">
            <?php foreach ($faqs as $idx => $faq): ?>
                <div>
                    <button type="button" data-faq-btn class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-heading font-bold text-ink hover:text-apothecary">
                        <span><?= e(is_bn() ? $faq['q_bn'] : $faq['q_en']) ?></span>
                        <i class="fa-solid fa-chevron-down faq-icon text-xs text-apothecary transition-transform <?= $idx === 0 ? 'rotate-180' : '' ?>"></i>
                    </button>
                    <div class="px-6 pb-5 text-sm text-inkMuted leading-relaxed <?= $idx === 0 ? '' : 'hidden' ?>">
                        <?= e(is_bn() ? $faq['a_bn'] : $faq['a_en']) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
