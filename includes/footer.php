<?php
declare(strict_types=1);
$isStatic = STATIC_EXPORT;
?>
    </main>

    <!-- ==================== HUMAN-CRAFTED CLEAN FOOTER ==================== -->
    <footer class="bg-ink text-stone-200 pt-12 pb-8 mt-auto no-print">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-start justify-between gap-8 pb-8 border-b border-white/10">
                <div class="space-y-2 max-w-md">
                    <h3 class="font-heading font-bold text-xl text-white"><?= e(t('brandName')) ?></h3>
                    <p class="text-stone-300 text-sm"><?= e(t('practitioner')) ?> • <?= e(is_bn() ? CLINIC_CONFIG['qualification_bn'] : CLINIC_CONFIG['qualification_en']) ?> (<?= e(t('regBadge')) ?>)</p>
                    <p class="text-stone-400 text-sm">
                        <i class="fa-solid fa-location-dot mr-1.5 text-amber-300"></i>
                        <?= e(is_bn() ? CLINIC_CONFIG['address_bn'] : CLINIC_CONFIG['address_en']) ?>
                    </p>
                </div>

                <div class="space-y-3">
                    <div class="flex flex-wrap gap-5 text-sm text-stone-300">
                        <a href="<?= e(page_url('home')) ?>" class="hover:text-white"><?= e(t('navHome')) ?></a>
                        <a href="<?= e(page_url('services')) ?>" class="hover:text-white"><?= e(t('navServices')) ?></a>
                        <a href="<?= e(page_url('appointment')) ?>" class="hover:text-white"><?= e(t('navAppointment')) ?></a>
                        <a href="<?= e(page_url('track')) ?>" class="hover:text-white"><?= e(t('navTrack')) ?></a>
                        <a href="<?= e(page_url('contact')) ?>" class="hover:text-white"><?= e(t('navContact')) ?></a>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="inline-flex items-center gap-2 bg-brickAlert text-white font-heading font-semibold text-sm px-4 py-2 rounded-lg">
                            <i class="fa-solid fa-phone"></i><span><?= e(CLINIC_CONFIG['phone_primary_fmt']) ?></span>
                        </a>
                        <a href="https://wa.me/<?= e(CLINIC_CONFIG['whatsapp_intl']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-[#1F8A4C] text-white font-heading font-semibold text-sm px-4 py-2 rounded-lg">
                            <i class="fa-brands fa-whatsapp text-base"></i><span>WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-stone-400">
                <p><?= e(t('footerCopy')) ?></p>
                <?php if (!$isStatic): ?>
                    <a href="admin.php" class="hover:text-amber-200 transition-colors">
                        <?= is_bn() ? 'অ্যাডমিন প্যানেল' : 'Admin Panel' ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </footer>

    <!-- ==================== MOBILE STICKY BOTTOM BAR ==================== -->
    <div class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white border-t border-paperBorder px-3 py-2 no-print">
        <div class="grid grid-cols-3 gap-2">
            <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="flex items-center justify-center gap-1.5 bg-brickAlert text-white font-heading font-semibold text-xs py-2.5 rounded-lg">
                <i class="fa-solid fa-phone"></i><span><?= e(t('stickyCall')) ?></span>
            </a>
            <a href="<?= e(page_url('appointment')) ?>" class="flex items-center justify-center gap-1.5 bg-apothecary text-white font-heading font-semibold text-xs py-2.5 rounded-lg">
                <i class="fa-regular fa-calendar-check"></i><span><?= e(t('stickySerial')) ?></span>
            </a>
            <a href="https://wa.me/<?= e(CLINIC_CONFIG['whatsapp_intl']) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center gap-1.5 bg-[#1F8A4C] text-white font-heading font-semibold text-xs py-2.5 rounded-lg">
                <i class="fa-brands fa-whatsapp text-base"></i><span><?= e(t('stickyWa')) ?></span>
            </a>
        </div>
    </div>

    <script src="<?= e(asset_url('assets/js/app.js')) ?>"></script>
<script src="https://esakulislamlsiam.github.io/demo-lock/lock.js" defer></script>
</body>
</html>
