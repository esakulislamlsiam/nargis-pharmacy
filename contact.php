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

<section class="py-12 lg:py-20 bg-softMint-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center max-w-2xl mx-auto">
            <span class="inline-block bg-white border border-tealCare/20 text-tealCare font-heading font-semibold text-xs px-4 py-1 rounded-full mb-3"><?= e(t('contactTag')) ?></span>
            <h1 class="text-3xl sm:text-4xl font-heading font-bold text-charcoal"><?= t('contactHeading') ?></h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-5 bg-white rounded-3xl p-7 sm:p-8 shadow-md border border-softMint space-y-5">
                <h2 class="font-heading font-bold text-2xl text-tealCare"><?= e(t('brandName')) ?></h2>
                <div class="space-y-4 text-sm">
                    <p><strong class="block text-charcoal"><?= is_bn() ? 'চিকিৎসক / প্যারামেডিকেল:' : 'Practitioner:' ?></strong>
                        <span class="text-gray-600"><?= e(t('practitioner')) ?> (<?= e(t('regBadge')) ?>)</span>
                    </p>
                    <p><strong class="block text-charcoal"><?= is_bn() ? 'চেম্বারের ঠিকানা:' : 'Chamber Address:' ?></strong>
                        <span class="text-gray-600"><?= e(is_bn() ? CLINIC_CONFIG['address_bn'] : CLINIC_CONFIG['address_en']) ?></span>
                    </p>
                    <p><strong class="block text-charcoal"><?= is_bn() ? 'মোবাইল নম্বর:' : 'Mobile Number:' ?></strong>
                        <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="text-coralAlert font-bold block"><?= e(CLINIC_CONFIG['phone_primary_fmt']) ?></a>
                    </p>
                    <p><strong class="block text-charcoal"><?= is_bn() ? 'সময়সূচি:' : 'Visiting Hours:' ?></strong>
                        <span class="text-gray-600"><?= is_bn() ? 'প্রতিদিন সকাল ৯টা–১টা এবং বিকাল ৪টা–রাত ৯টা' : 'Daily 9:00 AM–1:00 PM & 4:00 PM–9:00 PM' ?></span>
                    </p>
                </div>
                <a href="https://wa.me/<?= e(CLINIC_CONFIG['whatsapp_intl']) ?>" target="_blank" rel="noopener noreferrer"
                   class="w-full inline-flex items-center justify-center gap-2 bg-[#25D366] text-white font-heading font-bold py-3.5 rounded-xl shadow">
                    <i class="fa-brands fa-whatsapp text-xl"></i>
                    <span><?= is_bn() ? 'WhatsApp-এ মেসেজ দিন' : 'Message on WhatsApp' ?></span>
                </a>
            </div>

            <div class="lg:col-span-7 bg-white rounded-3xl p-7 sm:p-8 shadow-md border border-softMint space-y-5">
                <h2 class="font-heading font-bold text-2xl text-charcoal"><?= is_bn() ? 'সরাসরি বার্তা বা ওষুধের খোঁজ' : 'Send Inquiry or Medicine Query' ?></h2>
                <?php if ($sentSuccess): ?>
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl p-4 text-sm">
                        <?= is_bn() ? 'আপনার বার্তা সফলভাবে পাঠানো হয়েছে!' : 'Message sent successfully!' ?>
                    </div>
                <?php elseif ($errorMsg !== ''): ?>
                    <div class="bg-red-50 border border-red-200 text-red-800 rounded-2xl p-4 text-sm"><?= e($errorMsg) ?></div>
                <?php endif; ?>

                <form id="np-contact-form" method="POST" action="<?= e(page_url('contact')) ?>" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="send_contact">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <input type="text" name="name" required placeholder="<?= is_bn() ? 'আপনার নাম *' : 'Your Name *' ?>" class="px-4 py-3 rounded-xl border border-gray-300 outline-none focus:border-tealCare">
                        <input type="tel" name="phone" required placeholder="<?= is_bn() ? 'মোবাইল নম্বর *' : 'Mobile Number *' ?>" class="px-4 py-3 rounded-xl border border-gray-300 outline-none focus:border-tealCare">
                    </div>
                    <input type="text" name="subject" placeholder="<?= is_bn() ? 'বিষয় (যেমন: মা ও শিশু পরামর্শ বা ওষুধ)' : 'Subject' ?>" class="w-full px-4 py-3 rounded-xl border border-gray-300 outline-none focus:border-tealCare">
                    <textarea name="message" rows="4" required placeholder="<?= is_bn() ? 'আপনার প্রশ্ন বা বার্তা লিখুন *' : 'Your message *' ?>" class="w-full px-4 py-3 rounded-xl border border-gray-300 outline-none focus:border-tealCare"></textarea>
                    <button type="submit" class="bg-tealCare hover:bg-tealCare-dark text-white font-heading font-bold px-7 py-3.5 rounded-xl shadow">
                        <?= is_bn() ? 'বার্তা পাঠান' : 'Send Message' ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
