<?php
declare(strict_types=1);

$prefillService = $prefillService ?? ($_GET['service'] ?? '');
$selectedDate   = $selectedDate ?? ($_POST['date'] ?? date('Y-m-d'));
$bookedCounts   = $bookedCounts ?? count_booked_slots($selectedDate);
$timeSlots      = get_time_slots();
$services       = get_pharmacy_services();
?>
<div class="bg-white rounded-2xl border border-paperBorder shadow-sm overflow-hidden">
    <div class="px-6 py-5 sm:px-8 border-b border-paperBorder bg-apothecary-soft flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
            <h2 class="text-xl sm:text-2xl font-heading font-bold text-ink"><?= e(t('appHeading')) ?></h2>
            <p class="text-inkMuted text-sm mt-0.5"><?= e(t('appSub')) ?></p>
        </div>
        <span class="text-xs font-semibold text-apothecary bg-white border border-paperBorder px-3 py-1.5 rounded-lg self-start sm:self-center">
            <?= is_bn() ? 'ডিজিটাল সিরিয়াল স্লিপ' : 'Digital Serial Slip' ?>
        </span>
    </div>

    <form id="np-booking-form" action="<?= e(page_url('appointment')) ?>" method="POST" class="p-6 sm:p-8 space-y-5">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="book_appointment">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-heading font-semibold text-ink text-sm mb-1.5">
                    <?= is_bn() ? 'রোগীর নাম *' : 'Patient Name *' ?>
                </label>
                <input type="text" name="name" required
                       placeholder="<?= is_bn() ? 'রোগীর নাম লিখুন' : 'Enter full name' ?>"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 bg-white focus:border-apothecary outline-none">
            </div>
            <div>
                <label class="block font-heading font-semibold text-ink text-sm mb-1.5">
                    <?= is_bn() ? 'মোবাইল নম্বর *' : 'Mobile Number *' ?>
                </label>
                <input type="tel" name="phone" required pattern="^(\+?88)?01[3-9]\d{8}$"
                       placeholder="017XXXXXXXX"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 bg-white focus:border-apothecary outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block font-heading font-semibold text-ink text-sm mb-1.5">
                    <?= is_bn() ? 'তারিখ *' : 'Date *' ?>
                </label>
                <input type="date" name="date" required min="<?= date('Y-m-d') ?>" value="<?= e($selectedDate) ?>"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 bg-white focus:border-apothecary outline-none">
            </div>
            <div>
                <label class="block font-heading font-semibold text-ink text-sm mb-1.5">
                    <?= is_bn() ? 'কখন আসবেন? *' : 'Session *' ?>
                </label>
                <select name="time_slot" class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 bg-white focus:border-apothecary outline-none">
                    <?php foreach ($timeSlots as $k => $meta):
                        $rem = max(0, $meta['capacity'] - ($bookedCounts[$k] ?? 0));
                    ?>
                        <option value="<?= e($k) ?>">
                            <?= e(is_bn() ? $meta['bn'] : $meta['en']) ?> (<?= is_bn() ? 'খালি: ' . bn_digits($rem) : $rem . ' left' ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block font-heading font-semibold text-ink text-sm mb-1.5">
                    <?= is_bn() ? 'কী ধরনের সেবা?' : 'Service' ?>
                </label>
                <select name="service" id="np-service-select" class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 bg-white focus:border-apothecary outline-none">
                    <?php foreach ($services as $srv):
                        $title = is_bn() ? $srv['title_bn'] : $srv['title_en'];
                    ?>
                        <option value="<?= e($title) ?>" <?= $prefillService === $srv['id'] || $prefillService === $title ? 'selected' : '' ?>>
                            <?= e($title) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div>
            <label class="block font-heading font-semibold text-ink text-sm mb-1.5">
                <?= is_bn() ? 'রোগীর বয়স ও মূল সমস্যা (সংক্ষেপে) *' : 'Patient Age & Main Problem *' ?>
            </label>
            <input type="text" name="issue" required
                   placeholder="<?= is_bn() ? 'যেমন: বাচ্চার বয়স ৫ বছর, ২ দিন ধরে জ্বর ও কাশি' : 'e.g. Child 5 yrs, fever and cough for 2 days' ?>"
                   class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 bg-white focus:border-apothecary outline-none">
        </div>

        <p class="text-xs text-inkMuted flex items-center gap-2">
            <i class="fa-solid fa-lock text-apothecary"></i>
            <span><?= is_bn() ? 'আপনার নাম ও রোগের তথ্য কেবল চিকিৎসার প্রয়োজনেই রাখা হয় এবং গোপন থাকে।' : 'Your details are kept strictly confidential for treatment only.' ?></span>
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
            <button type="submit" class="w-full bg-apothecary hover:bg-apothecary-dark text-white font-heading font-bold text-sm sm:text-base py-3 rounded-lg transition-colors flex items-center justify-center gap-2">
                <i class="fa-solid fa-ticket"></i>
                <span><?= is_bn() ? 'সিরিয়াল কনফার্ম করুন' : 'Confirm Serial' ?></span>
            </button>
            <button type="button" id="np-quick-wa-btn" class="w-full bg-[#1F8A4C] hover:bg-[#186E3C] text-white font-heading font-bold text-sm sm:text-base py-3 rounded-lg transition-colors flex items-center justify-center gap-2">
                <i class="fa-brands fa-whatsapp text-lg"></i>
                <span><?= is_bn() ? 'সরাসরি WhatsApp-এ পাঠান' : 'Send on WhatsApp' ?></span>
            </button>
        </div>
    </form>
</div>
