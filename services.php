<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'services';
$pageTitle  = t('navServices') . ' | ' . t('brandName');
$services   = get_pharmacy_services();

require __DIR__ . '/includes/header.php';
?>

<section class="py-12 lg:py-20 bg-softMint-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="inline-block bg-white border border-tealCare/20 text-tealCare font-heading font-semibold text-xs px-4 py-1 rounded-full mb-3"><?= e(t('servicesTag')) ?></span>
            <h1 class="text-3xl sm:text-4xl font-heading font-bold text-charcoal"><?= t('servicesHeading') ?></h1>
        </div>

        <div class="max-w-2xl mx-auto mb-10">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input id="np-service-search" type="search"
                       placeholder="<?= is_bn() ? 'সেবা বা লক্ষণ খুঁজুন (যেমন: মা ও শিশু, জ্বর, ওষুধ)...' : 'Search services (e.g. mother, child, medicine)...' ?>"
                       class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-white border border-tealCare/20 shadow-sm focus:border-tealCare outline-none text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
            <?php foreach ($services as $srv):
                $title = is_bn() ? $srv['title_bn'] : $srv['title_en'];
                $desc  = is_bn() ? $srv['desc_bn'] : $srv['desc_en'];
                $tags  = is_bn() ? $srv['tags_bn'] : $srv['tags_en'];
                $kw    = $title . ' ' . $desc . ' ' . implode(' ', $tags) . ' ' . $srv['title_bn'] . ' ' . $srv['title_en'];
            ?>
                <div data-service-card data-keywords="<?= e($kw) ?>"
                     class="bg-white rounded-3xl p-7 shadow-sm hover:shadow-xl border border-softMint transition-all group flex flex-col justify-between">
                    <div class="flex flex-col sm:flex-row gap-5">
                        <div class="w-16 h-16 rounded-2xl <?= e($srv['icon_cls']) ?> flex items-center justify-center shrink-0 transition-colors">
                            <i class="<?= e($srv['icon']) ?> text-3xl"></i>
                        </div>
                        <div>
                            <h2 class="font-heading font-bold text-xl text-charcoal mb-2"><?= e($title) ?></h2>
                            <p class="text-gray-600 text-sm leading-relaxed mb-4"><?= e($desc) ?></p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <?php foreach ($tags as $tg): ?>
                                    <span class="text-xs bg-softMint-light text-tealCare px-3 py-1 rounded-full font-medium"><?= e($tg) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-gray-100 flex justify-end">
                        <a href="<?= e(page_url('appointment', ['service' => $srv['id']])) ?>"
                           class="inline-flex items-center gap-2 bg-tealCare hover:bg-tealCare-dark text-white font-heading font-semibold text-sm px-5 py-2.5 rounded-full transition-all">
                            <span><?= is_bn() ? 'সিরিয়াল নিন' : 'Book Serial' ?></span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
