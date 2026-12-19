<?php
declare(strict_types=1);
$isStatic = STATIC_EXPORT;
?>
    </main>

    <!-- ==================== FOOTER ==================== -->
    <footer class="bg-tealCare-dark text-white pt-12 pb-8 mt-auto no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center md:items-start justify-between gap-8 pb-8 border-b border-white/15 text-center md:text-left">
                <div class="space-y-2">
                    <h3 class="font-heading font-bold text-2xl"><?= e(t('brandName')) ?></h3>
                    <p class="text-teal-100 text-sm"><?= e(t('practitioner')) ?> | <?= e(is_bn() ? CLINIC_CONFIG['qualification_bn'] : CLINIC_CONFIG['qualification_en']) ?> | <?= e(t('regBadge')) ?></p>
                    <p class="text-teal-100 text-sm"><i class="fa-solid fa-location-dot mr-1.5 text-amber-300"></i><?= e(is_bn() ? CLINIC_CONFIG['address_bn'] : CLINIC_CONFIG['address_en']) ?></p>
                </div>

                <div class="space-y-3">
                    <div class="flex flex-wrap justify-center md:justify-end gap-4 text-sm text-teal-100">
                        <a href="<?= e(page_url('home')) ?>" class="hover:text-white"><?= e(t('navHome')) ?></a>
                        <a href="<?= e(page_url('services')) ?>" class="hover:text-white"><?= e(t('navServices')) ?></a>
                        <a href="<?= e(page_url('appointment')) ?>" class="hover:text-white"><?= e(t('navAppointment')) ?></a>
                        <a href="<?= e(page_url('track')) ?>" class="hover:text-white"><?= e(t('navTrack')) ?></a>
                        <a href="<?= e(page_url('contact')) ?>" class="hover:text-white"><?= e(t('navContact')) ?></a>
                    </div>
                    <div class="flex flex-wrap items-center justify-center md:justify-end gap-3">
                        <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="inline-flex items-center gap-2 bg-coralAlert hover:bg-coralAlert-dark text-white font-heading font-semibold px-5 py-2.5 rounded-full shadow transition-all">
                            <i class="fa-solid fa-phone"></i><span><?= e(CLINIC_CONFIG['phone_primary_fmt']) ?></span>
                        </a>
                        <a href="https://wa.me/<?= e(CLINIC_CONFIG['whatsapp_intl']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-[#25D366] hover:bg-[#1ebe5d] text-white font-heading font-semibold px-5 py-2.5 rounded-full shadow transition-all">
                            <i class="fa-brands fa-whatsapp text-lg"></i><span>WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs sm:text-sm text-teal-100/80">
                <p><?= e(t('footerCopy')) ?></p>
                <?php if (!$isStatic): ?>
                    <a href="admin.php" class="text-teal-100/80 hover:text-amber-300 transition-colors">
                        <i class="fa-solid fa-user-lock mr-1"></i><?= is_bn() ? 'অ্যাডমিন প্যানেল' : 'Admin Panel' ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </footer>

    <!-- ==================== MOBILE STICKY BOTTOM BAR ==================== -->
    <div class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white/95 backdrop-blur-md border-t border-gray-200 shadow-[0_-4px_12px_rgba(0,0,0,0.08)] px-3 py-2 no-print">
        <div class="grid grid-cols-3 gap-2">
            <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="flex items-center justify-center gap-1.5 bg-coralAlert text-white font-heading font-semibold text-xs py-2.5 rounded-xl shadow-sm">
                <i class="fa-solid fa-phone"></i><span><?= e(t('stickyCall')) ?></span>
            </a>
            <a href="<?= e(page_url('appointment')) ?>" class="flex items-center justify-center gap-1.5 bg-tealCare text-white font-heading font-semibold text-xs py-2.5 rounded-xl shadow-sm">
                <i class="fa-regular fa-calendar-check"></i><span><?= e(t('stickySerial')) ?></span>
            </a>
            <a href="https://wa.me/<?= e(CLINIC_CONFIG['whatsapp_intl']) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center gap-1.5 bg-[#25D366] text-white font-heading font-semibold text-xs py-2.5 rounded-xl shadow-sm">
                <i class="fa-brands fa-whatsapp text-base"></i><span><?= e(t('stickyWa')) ?></span>
            </a>
        </div>
    </div>

    <script src="<?= e(asset_url('assets/js/app.js')) ?>"></script>
</body>
</html>
