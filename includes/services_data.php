<?php
declare(strict_types=1);

function get_pharmacy_services(): array
{
    return [
        [
            'id'       => 'mother-child',
            'num'      => '০১',
            'icon'     => 'fa-solid fa-hands-holding-child',
            'icon_cls' => 'bg-[#E9F3F0] text-[#0E5A4D]',
            'title_bn' => 'মা ও শিশুর স্বাস্থ্যসেবা',
            'title_en' => 'Mother & Child Healthcare',
            'desc_bn'  => 'গর্ভবতী মায়েদের নিয়মিত প্রেশার, ওজন ও আয়রন-ক্যালসিয়াম পরামর্শ; ছোট বাচ্চাদের জ্বর, সর্দি-কাশি, ডায়রিয়া ও খাবারের রুচি বাড়ানোর যত্ন।',
            'desc_en'  => 'Antenatal BP, weight, iron-calcium guidance for expecting mothers; gentle care for children with fever, cold, cough, diarrhea, and nutrition.',
            'tags_bn'  => ['গর্ভবতী মায়ের যত্ন', 'শিশুদের জ্বর ও কাশি', 'খাবার স্যালাইন ও পুষ্টি'],
            'tags_en'  => ['Maternal Care', 'Child Fever & Cold', 'Nutrition & ORS'],
        ],
        [
            'id'       => 'primary-care',
            'num'      => '০২',
            'icon'     => 'fa-solid fa-stethoscope',
            'icon_cls' => 'bg-[#E9F3F0] text-[#0E5A4D]',
            'title_bn' => 'প্রাথমিক চিকিৎসা, প্রেশার ও ডায়াবেটিস পরীক্ষা',
            'title_en' => 'Primary Consultation, BP & Sugar Check',
            'desc_bn'  => 'সর্দি-জ্বর, গ্যাস্ট্রিক, মাথা ব্যথা ও চর্মরোগের প্রাথমিক চিকিৎসা, পাশাপাশি তাৎক্ষণিক রক্তচাপ ও ডায়াবেটিস (ব্লাড সুগার) মাপা ও ফলো-আপ।',
            'desc_en'  => 'Primary management for fever, gastric issues, headache, and skin ailments, plus on-the-spot blood pressure and blood glucose testing.',
            'tags_bn'  => ['প্রেশার মাপা', 'ডায়াবেটিস টেস্ট', 'জ্বর ও গ্যাস্ট্রিক'],
            'tags_en'  => ['BP Check', 'Blood Glucose', 'Fever & Gastric'],
        ],
        [
            'id'       => 'pharmacy',
            'num'      => '০৩',
            'icon'     => 'fa-solid fa-capsules',
            'icon_cls' => 'bg-[#E9F3F0] text-[#0E5A4D]',
            'title_bn' => 'সঠিক ওষুধ ও সেবনবিধি বুঝিয়ে দেওয়া',
            'title_en' => 'Genuine Medicines & Clear Dosage Guidance',
            'desc_bn'  => 'নার্গিস ফার্মেসি থেকে আসল কোম্পানির মানসম্মত ওষুধ সরবরাহ এবং বয়স্ক ও মায়েরা যেন ভুল না করেন সেজন্য প্রতিটি ওষুধের নিয়ম কাগজে লিখে বুঝিয়ে দেওয়া।',
            'desc_en'  => 'Authentic medicines stored safely at Nargis Pharmacy with clear written dosage instructions so elderly patients and mothers never get confused.',
            'tags_bn'  => ['আসল কোম্পানির ওষুধ', 'সহজ ভাষায় সেবনবিধি', 'সাশ্রয়ী মূল্য'],
            'tags_en'  => ['Genuine Brands', 'Written Instructions', 'Fair Pricing'],
        ],
        [
            'id'       => 'emergency',
            'num'      => '০৪',
            'icon'     => 'fa-solid fa-kit-medical',
            'icon_cls' => 'bg-[#FBEAE8] text-[#B91C1C]',
            'title_bn' => 'জরুরি ড্রেসিং, নেবুলাইজার ও ডাক্তার রেফারেন্স',
            'title_en' => 'First Aid, Nebulizer & Specialist Referral',
            'desc_bn'  => 'হঠাৎ কেটে যাওয়া বা ক্ষতের ড্রেসিং, শ্বাসকষ্টে নেবুলাইজার দেওয়া, স্যালাইন ও জরুরি প্রাথমিক সহায়তা; জটিল অবস্থায় বড় ডাক্তারের কাছে দ্রুত রেফার করা।',
            'desc_en'  => 'Wound dressing, nebulization for breathing trouble, IV/hydration first aid, and immediate referral to specialist doctors when hospital care is needed.',
            'tags_bn'  => ['ক্ষতের ড্রেসিং', 'নেবুলাইজার সেবা', 'বিশেষজ্ঞ রেফারেন্স'],
            'tags_en'  => ['Wound Dressing', 'Nebulizer', 'Hospital Referral'],
        ],
    ];
}

function get_time_slots(): array
{
    return [
        'morning' => ['bn' => 'সকাল (৯:০০ – দুপুর ১:০০)', 'en' => 'Morning (9:00 AM – 1:00 PM)', 'capacity' => 15],
        'evening' => ['bn' => 'বিকাল (৪:০০ – রাত ৯:০০)', 'en' => 'Afternoon/Evening (4:00 PM – 9:00 PM)', 'capacity' => 18],
    ];
}

function get_faqs(): array
{
    return [
        [
            'q_bn' => 'ফার্মেসিতে আসার আগে কি ফোনে কথা বলে আসা ভালো?',
            'q_en' => 'Should I call before coming to the pharmacy?',
            'a_bn' => 'সাধারণ সময়ে সকাল ৯টা–১টা এবং বিকাল ৪টা–রাত ৯টার মধ্যে সরাসরি আসতে পারেন। তবে জরুরি রোগী বা বাচ্চাকে নিয়ে আসার আগে 01737-323512 নম্বরে কল বা সিরিয়াল দিয়ে আসলে অপেক্ষা করতে হয় না।',
            'a_en' => 'You can walk in between 9 AM–1 PM or 4 PM–9 PM. For urgent cases or bringing young children, calling 01737-323512 or booking a serial saves waiting time.',
        ],
        [
            'q_bn' => 'প্রেশার বা ডায়াবেটিস পরীক্ষা করতে কতক্ষণ লাগে?',
            'q_en' => 'How long do blood pressure or diabetes checks take?',
            'a_bn' => 'মাত্র ৫ মিনিটের মধ্যেই রক্তচাপ (BP) ও ব্লাড সুগার পরীক্ষা করে রিপোর্ট জানিয়ে দেওয়া হয়।',
            'a_en' => 'Blood pressure and blood glucose checks take just 5 minutes with immediate readings.',
        ],
        [
            'q_bn' => 'অবস্থা জটিল হলে আপনারা কি বড় ডাক্তারের কাছে পাঠান?',
            'q_en' => 'Do you refer serious cases to specialist doctors?',
            'a_bn' => 'অবশ্যই। প্রাথমিক পরীক্ষার পর যদি মনে হয় রোগীর আরও বড় পরীক্ষা বা বিশেষজ্ঞ চিকিৎসকের দরকার, আমরা তাৎক্ষণিক সঠিক হাসপাতালে বা ডাক্তারের কাছে পাঠানোর পরামর্শ দিই।',
            'a_en' => 'Always. If symptoms indicate the need for advanced tests or specialist attention, we immediately guide families to the right specialist or hospital.',
        ],
    ];
}
