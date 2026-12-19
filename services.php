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

<section class="py-12 lg:py-16 bg-paper">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div>
            <span class="text-xs font-heading font-bold uppercase tracking-wider text-amberEarth"><?= e(t('servicesTag')) ?></span>
            <h1 class="text-3xl sm:text-4xl font-heading font-bold text-ink mt-1"><?= e(t('servicesHeading')) ?></h1>
        </div>

        <div class="relative max-w-xl">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400 text-sm"></i>
            <input id="np-service-search" type="search"
                   placeholder="<?= is_bn() ? 'সেবা বা লক্ষণ খুঁজুন (যেমন: প্রেশার, শিশু, ড্রেসিং)...' : 'Search services (e.g. BP, child, dressing)...' ?>"
                   class="w-full pl-10 pr-4 py-3 rounded-lg bg-white border border-paperBorder focus:border-apothecary outline-none text-sm">
        </div>

        <div class="bg-white border border-paperBorder rounded-xl divide-y divide-paperBorder">
            <?php foreach ($services as $srv):
                $title = is_bn() ? $srv['title_bn'] : $srv['title_en'];
                $desc  = is_bn() ? $srv['desc_bn'] : $srv['desc_en'];
                $tags  = is_bn() ? $srv['tags_bn'] : $srv['tags_en'];
                $kw    = $title . ' ' . $desc . ' ' . implode(' ', $tags) . ' ' . $srv['title_bn'] . ' ' . $srv['title_en'];
            ?>
                <div data-service-card data-keywords="<?= e($kw) ?>" class="p-6 sm:p-8 flex flex-col sm:flex-row gap-5 items-start">
                    <div class="w-12 h-12 rounded-lg <?= e($srv['icon_cls']) ?> flex items-center justify-center shrink-0">
                        <i class="<?= e($srv['icon']) ?> text-xl"></i>
                    </div>
                    <div class="flex-1 space-y-2.5">
                        <h2 class="font-heading font-bold text-xl text-ink"><?= e($title) ?></h2>
                        <p class="text-sm text-inkMuted leading-relaxed"><?= e($desc) ?></p>
                        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                            <div class="flex flex-wrap gap-1.5">
                                <?php foreach ($tags as $tg): ?>
                                    <span class="text-xs bg-paper border border-paperBorder text-inkMuted px-2.5 py-0.5 rounded"><?= e($tg) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <a href="<?= e(page_url('appointment', ['service' => $srv['id']])) ?>"
                               class="inline-flex items-center gap-1.5 bg-apothecary hover:bg-apothecary-dark text-white font-heading font-semibold text-xs px-4 py-2 rounded-lg transition-colors">
                                <span><?= is_bn() ? 'সিরিয়াল নিন' : 'Book Serial' ?></span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
