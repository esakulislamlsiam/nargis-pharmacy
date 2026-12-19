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

<!-- ==================== HERO SECTION ==================== -->
<section class="hero-pattern py-12 lg:py-20 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 bg-white border border-tealCare/20 text-tealCare font-heading font-semibold text-xs sm:text-sm px-4 py-1.5 rounded-full shadow-sm mb-5">
                    <i class="fa-solid fa-certificate text-tealCare"></i>
                    <span><?= e(t('regBadge')) ?></span>
                    <span class="text-gray-300">|</span>
                    <span><?= e(is_bn() ? CLINIC_CONFIG['address_bn'] : CLINIC_CONFIG['address_en']) ?></span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-heading font-bold text-charcoal leading-tight mb-5">
                    <?= t('heroTitle') ?>
                </h1>

                <p class="text-base sm:text-lg text-gray-700 leading-relaxed mb-8 max-w-2xl mx-auto lg:mx-0">
                    <strong class="text-tealCare font-bold"><?= e(t('practitioner')) ?></strong>
                    <span class="text-gray-500 text-sm">(<?= e(CLINIC_CONFIG['practitioner_en']) ?>)</span> —
                    <span><?= e(t('heroSub')) ?></span>
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3.5">
                    <a href="#home-booking" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-tealCare hover:bg-tealCare-dark text-white font-heading font-semibold text-base px-7 py-3.5 rounded-full shadow-lg hover:shadow-xl transition-all">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span><?= e(t('heroCtaBook')) ?></span>
                    </a>
                    <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-white hover:bg-red-50 text-coralAlert border-2 border-coralAlert font-heading font-semibold text-base px-6 py-3 rounded-full shadow-sm transition-all">
                        <i class="fa-solid fa-phone-volume"></i>
                        <span><?= e(t('heroCtaCall')) ?></span>
                    </a>
                    <a href="<?= e(page_url('track')) ?>" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 text-tealCare font-heading font-semibold text-sm px-4 py-3 rounded-full hover:bg-white/80 transition-all">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span><?= e(t('heroCtaTrack')) ?></span>
                    </a>
                </div>
            </div>

            <!-- Professional Practitioner Studio Portrait Card -->
            <div class="lg:col-span-5 flex justify-center">
                <div class="relative w-full max-w-sm">
                    <div class="absolute -inset-4 bg-gradient-to-tr from-tealCare/20 via-softMint to-emerald-100 rounded-[2.5rem] blur-md opacity-80"></div>
                    <div class="relative bg-white rounded-[2rem] shadow-2xl border border-softMint p-3.5">
                        <div class="relative rounded-2xl overflow-hidden bg-softMint-light aspect-[3/4] border border-tealCare/10">
                            <img src="<?= e($portrait) ?>"
                                 alt="<?= e(t('practitioner')) ?>"
                                 class="practitioner-portrait w-full h-full object-cover object-top">
                            <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-tealCare-dark/95 via-tealCare/70 to-transparent pt-14 pb-4 px-4 text-white text-center">
                                <h3 class="font-heading font-bold text-xl"><?= e(t('practitioner')) ?></h3>
                                <p class="text-xs text-teal-100 mt-0.5"><?= e(is_bn() ? CLINIC_CONFIG['training_bn'] : CLINIC_CONFIG['training_en']) ?></p>
                            </div>
                        </div>

                        <div class="absolute -top-3 -left-2 sm:-left-6 bg-white border border-tealCare/20 shadow-lg rounded-2xl px-3.5 py-2 flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-softMint text-tealCare flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-user-nurse text-sm"></i>
                            </div>
                            <span class="font-heading font-bold text-xs text-charcoal"><?= e(is_bn() ? CLINIC_CONFIG['qualification_bn'] : CLINIC_CONFIG['qualification_en']) ?></span>
                        </div>

                        <div class="absolute -bottom-3 -right-2 sm:-right-5 bg-white border border-coralAlert/25 shadow-lg rounded-2xl px-3.5 py-2 flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-red-50 text-coralAlert flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-location-dot text-sm"></i>
                            </div>
                            <span class="font-heading font-bold text-xs text-charcoal"><?= e(is_bn() ? CLINIC_CONFIG['address_bn'] : CLINIC_CONFIG['address_en']) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== QUICK TRUST BAR (4 CARDS) ==================== -->
<section class="relative -mt-6 z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-14">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl p-5 shadow-md border border-softMint flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-softMint text-tealCare flex items-center justify-center shrink-0"><i class="fa-solid fa-graduation-cap text-xl"></i></div>
            <div>
                <h3 class="font-heading font-bold text-charcoal text-base"><?= is_bn() ? 'যোগ্যতা' : 'Qualification' ?></h3>
                <p class="text-sm text-gray-600 mt-1"><?= e(is_bn() ? CLINIC_CONFIG['qualification_bn'] : CLINIC_CONFIG['qualification_en']) ?></p>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-md border border-softMint flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-softMint text-tealCare flex items-center justify-center shrink-0"><i class="fa-solid fa-hands-holding-child text-xl"></i></div>
            <div>
                <h3 class="font-heading font-bold text-charcoal text-base"><?= is_bn() ? 'বিশেষ প্রশিক্ষণ' : 'Special Training' ?></h3>
                <p class="text-sm text-gray-600 mt-1"><?= e(is_bn() ? CLINIC_CONFIG['training_bn'] : CLINIC_CONFIG['training_en']) ?></p>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-md border border-softMint flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-softMint text-tealCare flex items-center justify-center shrink-0"><i class="fa-solid fa-id-card text-xl"></i></div>
            <div>
                <h3 class="font-heading font-bold text-charcoal text-base"><?= is_bn() ? 'নিবন্ধন নম্বর' : 'Registration' ?></h3>
                <p class="text-sm text-gray-600 mt-1 font-semibold"><?= e(CLINIC_CONFIG['reg_no']) ?></p>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-md border border-softMint flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-red-50 text-coralAlert flex items-center justify-center shrink-0"><i class="fa-solid fa-prescription-bottle-medical text-xl"></i></div>
            <div>
                <h3 class="font-heading font-bold text-charcoal text-base"><?= is_bn() ? 'চেম্বার' : 'Chamber' ?></h3>
                <p class="text-sm text-gray-600 mt-1"><?= e(is_bn() ? CLINIC_CONFIG['address_bn'] : CLINIC_CONFIG['address_en']) ?></p>
            </div>
        </div>
    </div>
</section>

<!-- ==================== ABOUT & VISITING CARD ==================== -->
<section id="about" class="py-12 lg:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-softMint-light rounded-3xl p-6 sm:p-10 border border-softMint shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 space-y-4">
                <span class="inline-block bg-white border border-tealCare/20 text-tealCare font-heading font-semibold text-xs sm:text-sm px-4 py-1 rounded-full">
                    <?= e(t('aboutTag')) ?>
                </span>
                <h2 class="text-2xl sm:text-3xl font-heading font-bold text-charcoal"><?= e(t('aboutHeading')) ?></h2>
                <p class="text-gray-700 leading-relaxed text-base"><?= e(t('aboutText')) ?></p>
            </div>
            <div class="lg:col-span-5">
                <div class="bg-white p-3 rounded-2xl shadow-md border border-tealCare/15">
                    <img src="<?= e($cardImg) ?>" alt="Mubashir Husen Manna Visiting Card" class="w-full rounded-xl object-cover aspect-[4/3]">
                    <p class="text-center text-xs text-gray-500 mt-2 font-medium">
                        <?= is_bn() ? 'অফিসিয়াল ভিজিটিং কার্ড • ভাটিপাড়া বাজার, নার্গিস ফার্মেসি' : 'Official Chamber Card • Vatipara Bazar, Nargis Pharmacy' ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== 4 CORE SERVICES GRID ==================== -->
<section class="py-14 lg:py-20 bg-softMint-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="inline-block bg-white border border-tealCare/20 text-tealCare font-heading font-semibold text-sm px-4 py-1 rounded-full mb-3"><?= e(t('servicesTag')) ?></span>
            <h2 class="text-3xl sm:text-4xl font-heading font-bold text-charcoal"><?= t('servicesHeading') ?></h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($services as $srv):
                $title = is_bn() ? $srv['title_bn'] : $srv['title_en'];
                $desc  = is_bn() ? $srv['desc_bn'] : $srv['desc_en'];
                $tags  = is_bn() ? $srv['tags_bn'] : $srv['tags_en'];
            ?>
                <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl border border-softMint transition-all group flex flex-col justify-between">
                    <div>
                        <div class="w-14 h-14 rounded-2xl <?= e($srv['icon_cls']) ?> flex items-center justify-center mb-5 transition-colors">
                            <i class="<?= e($srv['icon']) ?> text-2xl"></i>
                        </div>
                        <h3 class="font-heading font-bold text-lg text-charcoal mb-2"><?= e($title) ?></h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4"><?= e($desc) ?></p>
                        <div class="flex flex-wrap gap-1.5 mb-4">
                            <?php foreach ($tags as $tg): ?>
                                <span class="text-[11px] bg-softMint-light text-tealCare px-2.5 py-0.5 rounded-full font-medium"><?= e($tg) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <a href="<?= e(page_url('appointment', ['service' => $srv['id']])) ?>"
                       class="inline-flex items-center gap-1.5 text-tealCare font-heading font-bold text-sm hover:underline">
                        <span><?= is_bn() ? 'সিরিয়াল নিন' : 'Book Serial' ?></span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ==================== VISITING HOURS & SERIAL INFO CARD ==================== -->
<section class="py-14 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-tealCare text-white rounded-3xl p-8 sm:p-10 shadow-xl grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div class="space-y-4">
                <div class="inline-flex items-center gap-2 bg-white/15 px-3.5 py-1 rounded-full text-xs font-heading font-semibold">
                    <i class="fa-regular fa-clock text-amber-300"></i>
                    <span><?= e(t('scheduleTag')) ?></span>
                </div>
                <h2 class="font-heading font-bold text-2xl sm:text-3xl"><?= e(t('scheduleHeading')) ?></h2>
                <div class="space-y-3 text-sm sm:text-base text-teal-50">
                    <div class="flex items-center justify-between border-b border-white/20 pb-2">
                        <span><?= is_bn() ? 'সকালের সময়' : 'Morning Session' ?></span>
                        <span class="font-heading font-bold text-amber-200"><?= is_bn() ? 'সকাল ৯টা – দুপুর ১টা' : '9:00 AM – 1:00 PM' ?></span>
                    </div>
                    <div class="flex items-center justify-between border-b border-white/20 pb-2">
                        <span><?= is_bn() ? 'বিকালের সময়' : 'Afternoon/Evening' ?></span>
                        <span class="font-heading font-bold text-amber-200"><?= is_bn() ? 'বিকাল ৪টা – রাত ৯টা' : '4:00 PM – 9:00 PM' ?></span>
                    </div>
                    <p class="text-xs text-teal-100/80 pt-1">
                        <?= is_bn() ? '* প্রয়োজন অনুযায়ী সময়সূচি পরিবর্তিত হতে পারে; আসার আগে ফোনে নিশ্চিত হওয়া উত্তম।' : '* Calling ahead is recommended before visiting for urgent cases.' ?>
                    </p>
                </div>
            </div>

            <div class="bg-white text-charcoal rounded-2xl p-6 shadow-md space-y-4">
                <div>
                    <span class="text-xs font-heading font-semibold text-gray-500 uppercase tracking-wide"><?= is_bn() ? 'চেম্বারের ঠিকানা' : 'Chamber Address' ?></span>
                    <p class="font-heading font-bold text-lg text-tealCare mt-0.5"><?= e(t('brandName')) ?></p>
                    <p class="text-sm text-gray-600"><?= e(is_bn() ? CLINIC_CONFIG['address_bn'] : CLINIC_CONFIG['address_en']) ?></p>
                </div>
                <div class="border-t border-gray-100 pt-3">
                    <span class="text-xs font-heading font-semibold text-gray-500"><?= is_bn() ? 'সিরিয়াল ও পরামর্শের জন্য' : 'Serial & Helpline' ?></span>
                    <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="block font-heading font-bold text-2xl text-coralAlert hover:underline mt-0.5">
                        <i class="fa-solid fa-phone mr-2 text-lg"></i><?= e(CLINIC_CONFIG['phone_primary_fmt']) ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== SMART APPOINTMENT FORM ==================== -->
<section id="home-booking" class="py-14 lg:py-20 bg-softMint-light">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php require __DIR__ . '/includes/booking_widget.php'; ?>
    </div>
</section>

<!-- ==================== FAQ ACCORDION ==================== -->
<section class="py-14 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <span class="inline-block bg-softMint text-tealCare font-heading font-semibold text-xs px-4 py-1 rounded-full mb-3">FAQ</span>
            <h2 class="text-3xl font-heading font-bold text-charcoal">
                <?= is_bn() ? 'সাধারণ <span class="text-tealCare">প্রশ্ন ও উত্তর</span>' : 'Frequently Asked <span class="text-tealCare">Questions</span>' ?>
            </h2>
        </div>
        <div class="space-y-3">
            <?php foreach ($faqs as $idx => $faq): ?>
                <div class="bg-softMint-light rounded-2xl border border-softMint overflow-hidden">
                    <button type="button" data-faq-btn class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-heading font-bold text-charcoal hover:text-tealCare">
                        <span><?= e(is_bn() ? $faq['q_bn'] : $faq['q_en']) ?></span>
                        <i class="fa-solid fa-chevron-down faq-icon text-tealCare transition-transform <?= $idx === 0 ? 'rotate-180' : '' ?>"></i>
                    </button>
                    <div class="px-6 pb-5 text-sm text-gray-700 leading-relaxed <?= $idx === 0 ? '' : 'hidden' ?>">
                        <?= e(is_bn() ? $faq['a_bn'] : $faq['a_en']) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
