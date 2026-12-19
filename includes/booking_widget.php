<?php
declare(strict_types=1);

$prefillService = $prefillService ?? ($_GET['service'] ?? '');
$selectedDate   = $selectedDate ?? ($_POST['date'] ?? date('Y-m-d'));
$bookedCounts   = $bookedCounts ?? count_booked_slots($selectedDate);
$timeSlots      = get_time_slots();
$services       = get_pharmacy_services();
?>
<div class="bg-white rounded-3xl shadow-xl border border-softMint overflow-hidden">
    <div class="bg-gradient-to-r from-tealCare-dark via-tealCare to-tealCare-light text-white p-6 sm:p-8 text-center">
        <span class="inline-flex items-center gap-2 bg-white/15 text-amber-200 text-xs font-heading font-semibold px-3 py-1 rounded-full mb-2">
            <i class="fa-solid fa-ticket"></i>
            <span><?= is_bn() ? 'তাৎক্ষণিক ডিজিটাল সিরিয়াল টোকেন' : 'Instant Digital Serial Token' ?></span>
        </span>
        <h2 class="text-2xl sm:text-3xl font-heading font-bold"><?= e(t('appHeading')) ?></h2>
        <p class="text-teal-100 text-sm sm:text-base mt-1"><?= e(t('appSub')) ?></p>
    </div>

    <form id="np-booking-form" action="<?= e(page_url('appointment')) ?>" method="POST" class="p-6 sm:p-10 space-y-5">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="book_appointment">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-heading font-semibold text-charcoal text-sm mb-1.5">
                    <?= is_bn() ? 'রোগীর নাম *' : 'Patient Name *' ?>
                </label>
                <input type="text" name="name" required
                       placeholder="<?= is_bn() ? 'আপনার পূর্ণ নাম লিখুন' : 'Enter full name' ?>"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-tealCare focus:ring-2 focus:ring-tealCare/20 outline-none">
            </div>
            <div>
                <label class="block font-heading font-semibold text-charcoal text-sm mb-1.5">
                    <?= is_bn() ? 'মোবাইল নম্বর *' : 'Mobile Number *' ?>
                </label>
                <input type="tel" name="phone" required pattern="^(\+?88)?01[3-9]\d{8}$"
                       placeholder="017XXXXXXXX"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-tealCare focus:ring-2 focus:ring-tealCare/20 outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block font-heading font-semibold text-charcoal text-sm mb-1.5">
                    <?= is_bn() ? 'তারিখ *' : 'Date *' ?>
                </label>
                <input type="date" name="date" required min="<?= date('Y-m-d') ?>" value="<?= e($selectedDate) ?>"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-tealCare focus:ring-2 focus:ring-tealCare/20 outline-none">
            </div>
            <div>
                <label class="block font-heading font-semibold text-charcoal text-sm mb-1.5">
                    <?= is_bn() ? 'পছন্দের সময় *' : 'Preferred Session *' ?>
                </label>
                <select name="time_slot" class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white focus:border-tealCare focus:ring-2 focus:ring-tealCare/20 outline-none">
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
                <label class="block font-heading font-semibold text-charcoal text-sm mb-1.5">
                    <?= is_bn() ? 'সেবার ধরন' : 'Service Category' ?>
                </label>
                <select name="service" id="np-service-select" class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white focus:border-tealCare focus:ring-2 focus:ring-tealCare/20 outline-none">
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
            <label class="block font-heading font-semibold text-charcoal text-sm mb-1.5">
                <?= is_bn() ? 'বয়স ও সমস্যা (সংক্ষেপে) *' : 'Age & Brief Problem *' ?>
            </label>
            <input type="text" name="issue" required
                   placeholder="<?= is_bn() ? 'যেমন: শিশু, ৫ বছর, জ্বর ও সর্দি' : 'e.g. Child, 5 yrs, fever and cough' ?>"
                   class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-tealCare focus:ring-2 focus:ring-tealCare/20 outline-none">
        </div>

        <div class="flex items-center gap-2.5 bg-softMint-light text-tealCare px-4 py-3 rounded-xl text-xs sm:text-sm font-medium border border-tealCare/15">
            <i class="fa-solid fa-lock text-base shrink-0"></i>
            <span><?= is_bn() ? 'আপনার সকল তথ্য ও রোগের বিবরণ সম্পূর্ণ গোপন রাখা হয়।' : 'All personal and medical details are kept strictly confidential.' ?></span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
            <button type="submit" class="w-full bg-tealCare hover:bg-tealCare-dark text-white font-heading font-bold text-base py-3.5 rounded-xl shadow-md transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-ticket"></i>
                <span><?= is_bn() ? 'সিরিয়াল বুক করুন ও টোকেন নিন' : 'Confirm & Get Serial Token' ?></span>
            </button>
            <button type="button" id="np-quick-wa-btn" class="w-full bg-[#25D366] hover:bg-[#1ebe5d] text-white font-heading font-bold text-base py-3.5 rounded-xl shadow-md transition-all flex items-center justify-center gap-2">
                <i class="fa-brands fa-whatsapp text-xl"></i>
                <span><?= is_bn() ? 'সরাসরি WhatsApp-এ পাঠান' : 'Send Directly on WhatsApp' ?></span>
            </button>
        </div>
    </form>
</div>
