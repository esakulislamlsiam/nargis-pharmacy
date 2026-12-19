<?php
declare(strict_types=1);

function get_pharmacy_services(): array
{
    return [
        [
            'id'       => 'mother-child',
            'icon'     => 'fa-solid fa-hands-holding-child',
            'icon_cls' => 'bg-softMint text-tealCare group-hover:bg-tealCare group-hover:text-white',
            'title_bn' => 'মা ও শিশুর স্বাস্থ্যসেবা',
            'title_en' => 'Mother & Child Healthcare',
            'desc_bn'  => 'গর্ভকালীন প্রাথমিক পরামর্শ, নবজাতক ও শিশুদের জ্বর, সর্দি-কাশি, ডায়রিয়া ও পুষ্টি বিষয়ক যত্ন।',
            'desc_en'  => 'Antenatal primary guidance, newborn and child care for fever, cough/cold, and nutrition.',
            'tags_bn'  => ['গর্ভকালীন যত্ন', 'নবজাতক ও শিশু', 'পুষ্টি পরামর্শ'],
            'tags_en'  => ['Antenatal Care', 'Newborn & Child', 'Nutrition'],
        ],
        [
            'id'       => 'primary-care',
            'icon'     => 'fa-solid fa-stethoscope',
            'icon_cls' => 'bg-softMint text-tealCare group-hover:bg-tealCare group-hover:text-white',
            'title_bn' => 'প্রাথমিক চিকিৎসা ও পরামর্শ',
            'title_en' => 'Primary Care & Consultation',
            'desc_bn'  => 'সাধারণ রোগের প্রাথমিক নির্ণয়, রক্তচাপ/ডায়াবেটিস পরীক্ষা, ব্যবস্থাপত্র ও নিয়মিত ফলো-আপ।',
            'desc_en'  => 'Initial assessment, BP/blood glucose check, primary management, and regular follow-ups.',
            'tags_bn'  => ['রক্তচাপ ও ডায়াবেটিস', 'জ্বর ও ব্যথা', 'নিয়মিত ফলো-আপ'],
            'tags_en'  => ['BP & Diabetes Check', 'Fever & Pain', 'Follow-up'],
        ],
        [
            'id'       => 'pharmacy',
            'icon'     => 'fa-solid fa-capsules',
            'icon_cls' => 'bg-softMint text-tealCare group-hover:bg-tealCare group-hover:text-white',
            'title_bn' => 'মেডিসিন ও ফার্মেসি সেবা',
            'title_en' => 'Genuine Medicine & Pharmacy',
            'desc_bn'  => 'নার্গিস ফার্মেসি থেকে আসল ও মানসম্মত ওষুধ সরবরাহ এবং সঠিক সেবনবিধি বুঝিয়ে দেওয়া।',
            'desc_en'  => 'Authentic, properly stored medicines from Nargis Pharmacy with clear dosage guidance.',
            'tags_bn'  => ['আসল ওষুধ', 'সঠিক সেবনবিধি', 'সাশ্রয়ী মূল্য'],
            'tags_en'  => ['Authentic Medicines', 'Dosage Guidance', 'Affordable'],
        ],
        [
            'id'       => 'emergency',
            'icon'     => 'fa-solid fa-kit-medical',
            'icon_cls' => 'bg-red-50 text-coralAlert group-hover:bg-coralAlert group-hover:text-white',
            'title_bn' => 'জরুরি প্রাথমিক সহায়তা',
            'title_en' => 'Emergency First Aid & Referral',
            'desc_bn'  => 'যেকোনো জরুরি অবস্থায় প্রাথমিক সেবা, ড্রেসিং, স্যালাইন ও প্রয়োজনে বিশেষজ্ঞ ডাক্তারের কাছে রেফারেন্স।',
            'desc_en'  => 'First aid, wound dressing, hydration support, and timely referral to specialist physicians.',
            'tags_bn'  => ['ড্রেসিং ও ফার্স্ট এইড', 'নেবুলাইজেশন', 'বিশেষজ্ঞ রেফারেন্স'],
            'tags_en'  => ['Dressing & First Aid', 'Nebulization', 'Specialist Referral'],
        ],
    ];
}

function get_time_slots(): array
{
    return [
        'morning' => ['bn' => 'সকাল (৯:০০ – দুপুর ১:০০)', 'en' => 'Morning (9:00 AM – 1:00 PM)', 'capacity' => 15],
        'evening' => ['bn' => 'বিকাল (৪:০০ – রাত ৯:০০)', 'en' => 'Evening (4:00 PM – 9:00 PM)', 'capacity' => 18],
    ];
}

function get_faqs(): array
{
    return [
        [
            'q_bn' => 'মা ও শিশুদের জন্য কি আলাদা সময়সূচি আছে?',
            'q_en' => 'Are there dedicated consultation hours for mothers and children?',
            'a_bn' => 'প্রতিদিন সকাল ৯টা–১টা এবং বিকাল ৪টা–রাত ৯টা পর্যন্ত মা ও শিশুদের অগ্রাধিকার দিয়ে সেবা দেওয়া হয়।',
            'a_en' => 'Mothers and children receive priority care daily from 9 AM–1 PM and 4 PM–9 PM.',
        ],
        [
            'q_bn' => 'জরুরি প্রয়োজনে কি ফোনে পরামর্শ পাওয়া যায়?',
            'q_en' => 'Can I call for urgent guidance before visiting?',
            'a_bn' => 'হ্যাঁ, যেকোনো জরুরি প্রয়োজনে বা আসার আগে 01737-323512 নম্বরে কল বা WhatsApp করতে পারেন।',
            'a_en' => 'Yes, you may call or WhatsApp 01737-323512 before visiting or for urgent advice.',
        ],
        [
            'q_bn' => 'জটিল রোগের ক্ষেত্রে কি বিশেষজ্ঞ ডাক্তারের পরামর্শ দেওয়া হয়?',
            'q_en' => 'Do you refer complex cases to specialist doctors?',
            'a_bn' => 'হ্যাঁ, প্রাথমিক চিকিৎসার পাশাপাশি জটিল কোনো লক্ষণ দেখা দিলে সঠিক বিশেষজ্ঞ চিকিৎসক ও হাসপাতালে রেফার করা হয়।',
            'a_en' => 'Yes, whenever specialized evaluation is needed, patients are promptly referred to appropriate specialists.',
        ],
    ];
}
