<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';

$activePage  = 'contact';
$pageTitle   = t('navContact') . ' | ' . t('brandName');
$sentSuccess = false;
$errorMsg    = '';

if (!STATIC_EXPORT && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'send_contact') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errorMsg = is_bn() ? 'নিরাপত্তা যাচাই ব্যর্থ হয়েছে।' : 'Security check failed.';
    } else {
        $name    = trim((string) ($_POST['name'] ?? ''));
        $phone   = trim((string) ($_POST['phone'] ?? ''));
        $subject = trim((string) ($_POST['subject'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));
        if ($name === '' || $phone === '' || $message === '') {
            $errorMsg = is_bn() ? 'নাম, মোবাইল ও বার্তা আবশ্যক।' : 'Name, phone, and message are required.';
        } else {
            create_message(['name' => $name, 'phone' => $phone, 'subject' => $subject, 'message' => $message]);
            $sentSuccess = true;
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="py-12 lg:py-16 bg-paper">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div>
            <span class="text-xs font-heading font-bold uppercase tracking-wider text-amberEarth"><?= e(t('contactTag')) ?></span>
            <h1 class="text-3xl font-heading font-bold text-ink mt-1"><?= e(t('contactHeading')) ?></h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-5 bg-white rounded-xl p-6 sm:p-7 border border-paperBorder space-y-4">
                <h2 class="font-heading font-bold text-xl text-ink"><?= e(t('brandName')) ?></h2>
                <div class="space-y-3 text-sm">
                    <p><strong class="block text-ink"><?= is_bn() ? 'প্যারামেডিকেল প্র্যাকটিশনার:' : 'Practitioner:' ?></strong>
                        <span class="text-inkMuted"><?= e(t('practitioner')) ?> (<?= e(t('regBadge')) ?>)</span>
                    </p>
                    <p><strong class="block text-ink"><?= is_bn() ? 'চেম্বারের ঠিকানা:' : 'Chamber Address:' ?></strong>
                        <span class="text-inkMuted"><?= e(is_bn() ? CLINIC_CONFIG['address_bn'] : CLINIC_CONFIG['address_en']) ?></span>
                    </p>
                    <p><strong class="block text-ink"><?= is_bn() ? 'মোবাইল নম্বর:' : 'Mobile Number:' ?></strong>
                        <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="text-brickAlert font-bold block"><?= e(CLINIC_CONFIG['phone_primary_fmt']) ?></a>
                    </p>
                    <p><strong class="block text-ink"><?= is_bn() ? 'সময়সূচি:' : 'Hours:' ?></strong>
                        <span class="text-inkMuted"><?= is_bn() ? 'প্রতিদিন সকাল ৯টা–১টা এবং বিকাল ৪টা–রাত ৯টা' : 'Daily 9:00 AM–1:00 PM & 4:00 PM–9:00 PM' ?></span>
                    </p>
                </div>
                <a href="https://wa.me/<?= e(CLINIC_CONFIG['whatsapp_intl']) ?>" target="_blank" rel="noopener noreferrer"
                   class="w-full inline-flex items-center justify-center gap-2 bg-[#1F8A4C] text-white font-heading font-bold text-sm py-3 rounded-lg">
                    <i class="fa-brands fa-whatsapp text-lg"></i>
                    <span><?= is_bn() ? 'WhatsApp-এ কথা বলুন' : 'Message on WhatsApp' ?></span>
                </a>
            </div>

            <div class="lg:col-span-7 bg-white rounded-xl p-6 sm:p-7 border border-paperBorder space-y-4">
                <h2 class="font-heading font-bold text-xl text-ink"><?= is_bn() ? 'কোনো কিছু জানতে চাইলে লিখুন' : 'Ask About Medicines or Chamber Care' ?></h2>
                <?php if ($sentSuccess): ?>
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-lg p-4 text-sm">
                        <?= is_bn() ? 'আপনার বার্তা পাঠানো হয়েছে! শীঘ্রই উত্তর দেওয়া হবে।' : 'Message sent! We will reply shortly.' ?>
                    </div>
                <?php elseif ($errorMsg !== ''): ?>
                    <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 text-sm"><?= e($errorMsg) ?></div>
                <?php endif; ?>

                <form id="np-contact-form" method="POST" action="<?= e(page_url('contact')) ?>" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="send_contact">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <input type="text" name="name" required placeholder="<?= is_bn() ? 'আপনার নাম *' : 'Your Name *' ?>" class="px-3.5 py-2.5 rounded-lg border border-stone-300 outline-none focus:border-apothecary">
                        <input type="tel" name="phone" required placeholder="<?= is_bn() ? 'মোবাইল নম্বর *' : 'Mobile Number *' ?>" class="px-3.5 py-2.5 rounded-lg border border-stone-300 outline-none focus:border-apothecary">
                    </div>
                    <input type="text" name="subject" placeholder="<?= is_bn() ? 'বিষয় (যেমন: ওষুধের খোঁজ বা মা ও শিশু পরামর্শ)' : 'Subject' ?>" class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 outline-none focus:border-apothecary">
                    <textarea name="message" rows="4" required placeholder="<?= is_bn() ? 'আপনার প্রশ্ন বা বার্তা লিখুন *' : 'Your message *' ?>" class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 outline-none focus:border-apothecary"></textarea>
                    <button type="submit" class="bg-apothecary hover:bg-apothecary-dark text-white font-heading font-bold text-sm px-6 py-3 rounded-lg">
                        <?= is_bn() ? 'বার্তা পাঠান' : 'Send Message' ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
