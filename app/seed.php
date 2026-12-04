<?php
declare(strict_types=1);

/**
 * Starting content (English), taken from the approved prototype 5.
 * Run once by install.php. Russian and Turkish are filled by the translator.
 */
function seed_content(): void
{
    $groups = [
        'settings' => [
            'whatsapp' => '905525002044', 'phone_display' => '+90 552 500 20 44', 'phone_tel' => '+905525002044',
            'email' => 'info@selfiesmiledentalclinic.com',
            'map_query' => 'Öztaş Plaza, İnönü Blv. No: 94 M, Hacıfeyzullah, 09400 Kuşadası/Aydın',
            'google_rating' => '4.9', 'google_count' => '72',
            'instagram' => '', 'facebook' => '', 'youtube' => '', 'claude_api_key' => '', 'claude_model' => '',
        ],
        'global' => [
            'topbar_addr' => 'Kuşadası, Aydın, Türkiye',
            'nav_home' => 'Home', 'nav_about' => 'About us', 'nav_who' => 'Who We Are', 'nav_team' => 'Our Team', 'nav_clinic' => 'The Clinic',
            'nav_treatments' => 'Treatments', 'nav_packages' => 'Packages', 'nav_contact' => 'Contact',
            'header_btn' => 'Free quote on WhatsApp',
            'm_cta_title' => 'Free quote within 24 hours',
            'm_cta_sub' => 'Send a photo of your smile. A dentist replies with a written price.',
            'm_cta_btn' => 'WhatsApp us',
            'mbar_wa' => 'WhatsApp', 'mbar_wa_sub' => 'Free quote in 24 hours', 'mbar_call' => 'Call',
            'wa_default' => 'Hello, I would like a free quote for my teeth.',
            'wa_treatment' => 'Hello, I would like a free quote for {name}.',
            'btn_ask' => 'Ask on WhatsApp', 'btn_details' => 'See details',
            'lbl_all_inclusive' => 'all inclusive',
            'lbl_steps' => 'How your treatment goes', 'lbl_included' => 'What is included',
            'lbl_about_treatment' => 'About this treatment',
            'lbl_other_treatments' => 'Other treatments', 'lbl_other_packages' => 'Other packages',
            'lbl_back_treatments' => 'All treatments', 'lbl_back_packages' => 'All packages',
            'lbl_stay' => 'Stay', 'lbl_call' => 'Call us',
            'lbl_google_reviews' => '{n} reviews on Google', 'lbl_google_based' => 'Based on Google reviews',
            'lbl_google_review' => 'Google review', 'lbl_also' => 'Also available:',
            'footer_about' => 'A friendly team of dentists in Kuşadası, combining dental treatment with a relaxing Aegean holiday.',
            'footer_authorized' => 'Authorized by',
            'footer_h_treatments' => 'Treatments', 'footer_h_clinic' => 'Clinic', 'footer_h_contact' => 'Contact',
            'footer_videos' => 'Patient stories', 'footer_process' => 'How it works', 'footer_reviews' => 'Reviews', 'footer_quote' => 'Free quote',
            'footer_address' => 'Öztaş Plaza No: 94 M, İnönü Blv., Hacıfeyzullah, 09400 Kuşadası / Aydın',
            'footer_hours' => 'Open until 19:00',
            'footer_copy' => '© 2026 Selfie Smile Dental Clinic. All rights reserved.',
            'footer_privacy' => 'Privacy policy', 'footer_cookie' => 'Cookie policy', 'footer_disclaimer' => 'Disclaimer',
        ],
        'page:home' => [
            'seo_title' => 'Selfie Smile Dental Clinic Kuşadası | Hollywood Smile, Veneers & Implants',
            'seo_desc' => 'Hollywood smile, veneers and implants in Kuşadası. Your hotel, VIP transfers and translator are arranged by the clinic. Free quote on WhatsApp.',
            'hero_kicker' => '{rating} from {count} Google reviews',
            'hero_light' => 'Be proud of', 'hero_main' => 'Your Smile',
            'hero_lead' => 'Hollywood smile, veneers and implants in Kuşadası. Your hotel, VIP transfers and translator are arranged by the clinic.',
            'stat1_num' => '500+', 'stat1_label' => 'happy patients',
            'stat2_num' => '10+', 'stat2_label' => 'years of experience',
            'stat3_num' => '30+', 'stat3_label' => 'countries',
            'hero_btn' => 'Free quote on WhatsApp', 'hero_btn2' => 'See packages',
            'hero_google_note' => '{count} reviews on Google',
            'hol_title' => 'Experience a dental holiday', 'hol_sub' => 'Everything arranged from landing to flying home',
            'hol_1' => 'Airport pickup', 'hol_2' => 'Translator', 'hol_3' => 'Hotel stay', 'hol_4' => 'Treatment',
            'hol_btn' => 'Ask us on WhatsApp',
            'tr_pre' => 'What we do best', 'tr_title' => 'Treatments',
            'tr_intro' => 'Three treatments most of our international patients come for. Each card shows how long you need to stay.',
            'v_pre' => 'In their own words', 'v_title' => 'Patient stories',
            'v_intro' => 'Short videos our patients recorded after treatment. Swipe or use the arrows to watch the next one.',
            'pk_pre' => 'Hollywood Smile', 'pk_title' => 'Packages',
            'pk_intro' => 'One fixed price for your new teeth, hotel and every transfer. Flights are the only thing you book yourself.',
            'pk_note' => 'Final price is confirmed in writing after our dentist reviews your photos or X-ray.',
            'incl_pre' => 'In every package', 'incl_title' => 'Hotel, VIP transfer and translator',
            'incl_img' => 'assets/img/vip-arac.png',
            'pr_pre' => 'How it works', 'pr_title' => 'From first message to new smile',
            'pr_intro' => 'Five steps, and we handle everything between them.',
            'pr_btn' => 'Start with step 1 on WhatsApp',
            'pr_wa' => 'Hello, I would like to send a photo of my smile for a free quote.',
            'team_pre' => 'The people behind your smile', 'team_title' => 'Team & clinic',
            'team_intro' => 'You are treated by the same dentist from your first scan to your final fitting.',
            'cl_pre' => 'We strive for you to have', 'cl_title' => 'Dazzling teeth',
            'cl_p1' => 'A modern clinic in the centre of Kuşadası with digital scanning, 3D smile design and an in-house lab, so your teeth are made in days.',
            'cl_p2' => 'Our dentists and coordinators speak English, German and Turkish, and stay in touch after you go home.',
            'cl_feats' => "Digital scan & 3D smile design\nIn-house lab, crowns in days\nCoordinators speak your language",
            'cl_btn' => 'Plan your visit on WhatsApp',
            'cl_wa' => 'Hello, I would like to plan a visit to the clinic.',
            'rv_pre' => 'Clients with', 'rv_title' => 'Reasons to smile',
            'q_pre' => 'Free & no obligation', 'q_title' => 'Ready for your new smile?',
            'q_text' => 'Tell us what you would like to change. A dentist replies within 24 hours with a written price and treatment plan.',
            'q_wa' => 'WhatsApp', 'q_img' => 'assets/img/hasta-7.jpg',
        ],
        'founder' => [
            'photo' => 'assets/img/kemal.jpg', 'pre' => 'Founder & general manager', 'name' => 'Dt. Kemal Gökgöz',
            'role' => 'Dentist and health tourism consultant',
            'bio' => 'Born in Erzurum in 1993, Kemal Gökgöz graduated from the Faculty of Dentistry at the International Humanitarian University in Ukraine. He also holds a degree in health tourism and a diploma in Russian language from Ankara University, and speaks Russian and English professionally.',
        ],
        'page:about' => [
            'seo_title' => 'Who we are | Selfie Smile Dental Clinic Kuşadası',
            'seo_desc' => 'A friendly team of dentists in Kuşadası, combining dental treatment with a relaxing Aegean holiday.',
            'pre' => 'About us', 'title' => 'Who we are',
            'intro' => 'A friendly team of dentists in Kuşadası, combining dental treatment with a relaxing Aegean holiday.',
            'body' => "A modern clinic in the centre of Kuşadası with digital scanning, 3D smile design and an in-house lab, so your teeth are made in days.\n\nOur dentists and coordinators speak English, German and Turkish, and stay in touch after you go home.",
        ],
        'page:team' => [
            'seo_title' => 'Our team | Selfie Smile Dental Clinic Kuşadası',
            'seo_desc' => 'You are treated by the same dentist from your first scan to your final fitting.',
            'pre' => 'The people behind your smile', 'title' => 'Our team',
            'intro' => 'You are treated by the same dentist from your first scan to your final fitting.',
        ],
        'page:clinic' => [
            'seo_title' => 'The clinic | Selfie Smile Dental Clinic Kuşadası',
            'seo_desc' => 'A modern clinic in the centre of Kuşadası with digital scanning, 3D smile design and an in-house lab.',
            'pre' => 'About us', 'title' => 'The clinic',
            'intro' => 'A modern clinic in the centre of Kuşadası with digital scanning, 3D smile design and an in-house lab, so your teeth are made in days.',
        ],
        'page:treatments' => [
            'seo_title' => 'Treatments | Selfie Smile Dental Clinic Kuşadası',
            'seo_desc' => 'Hollywood smile, laminate veneers, dental implants and more in Kuşadası, with hotel, VIP transfer and translator arranged.',
            'pre' => 'What we do best', 'title' => 'Treatments',
            'intro' => 'Each card shows how long you need to stay.',
        ],
        'page:packages' => [
            'seo_title' => 'Hollywood Smile packages | Selfie Smile Dental Clinic Kuşadası',
            'seo_desc' => 'One fixed price for your new teeth, hotel and every transfer.',
            'pre' => 'Hollywood Smile', 'title' => 'Packages',
            'intro' => 'One fixed price for your new teeth, hotel and every transfer. Flights are the only thing you book yourself.',
        ],
        'page:contact' => [
            'seo_title' => 'Contact | Selfie Smile Dental Clinic Kuşadası',
            'seo_desc' => 'Write to us on WhatsApp or call. A dentist replies within 24 hours with a written price and treatment plan.',
            'pre' => 'Free & no obligation', 'title' => 'Contact us',
            'intro' => 'Tell us what you would like to change. A dentist replies within 24 hours with a written price and treatment plan.',
            'wa_title' => 'WhatsApp', 'wa_text' => 'Send a photo of your smile. A dentist replies with a written price.',
            'call_title' => 'Phone', 'mail_title' => 'Email', 'addr_title' => 'Address', 'hours_title' => 'Opening hours',
            'map_title' => 'Find us in Kuşadası',
        ],
    ];

    foreach ($groups as $owner => $vals) {
        foreach ($vals as $k => $v) {
            Content::set($owner, $k, 'en', $v);
        }
    }

    $steps = "Send your photos on WhatsApp\nFree plan and fixed price within 24 hours\nFly to Izmir, VIP driver to your hotel\nScan, smile design and fitting at the clinic\nAftercare on WhatsApp after you fly home";

    $tr = [
        ['Hollywood Smile', 'hollywood-smile', 'card', 'From £2,150 all inclusive', 'A full, bright smile with zirconium or E-max crowns, designed on screen before we start.', '5–7 days', 'assets/img/hasta-2.jpg', 'Patient smiling after a Hollywood smile', ''],
        ['Laminate Veneers', 'laminate-veneers', 'card', 'From £220 per tooth', 'Thin porcelain shells that change the shape and colour of your teeth with minimal preparation.', '5–6 days', 'assets/img/hasta-5.jpg', 'Patient after veneers at Selfie Smile', ''],
        ['Dental Implants', 'dental-implants', 'card', 'From £450 per implant', 'A permanent replacement for missing teeth, finished with a natural-looking crown.', '2 visits', 'assets/img/klinik-1.jpg', 'Treatment room at Selfie Smile', ''],
        ['Zirconium crowns', 'zirconium-crowns', 'chip', '', '', '', '', '', ''],
        ['Teeth whitening', 'teeth-whitening', 'chip', '', '', '', '', '', ''],
        ['All-on-4', 'all-on-4', 'chip', '', '', '', '', '', ''],
        ['Gum aesthetics', 'gum-aesthetics', 'chip', '', '', '', '', '', ''],
    ];
    foreach ($tr as [$title, $slug, $mode, $from, $text, $days, $img, $alt, $incl]) {
        Content::addItem('treatments', [
            'title' => $title, 'slug' => $slug, 'home_mode' => $mode, 'from' => $from, 'card_text' => $text, 'days' => $days,
            'image' => $img, 'image_alt' => $alt, 'detail_intro' => $text, 'detail_body' => '', 'detail_steps' => $steps,
            'detail_includes' => $incl, 'detail_image' => '', 'seo_title' => '', 'seo_desc' => $text,
        ]);
    }

    $pk = [
        ['Hollywood Smile 20', 'hollywood-smile-20', 'A bright, even smile for the front teeth you show.', '£2,150', 'tooth', '0', '',
            "20 zirconium crowns\n20 temporary crowns\n5 nights accommodation\nVIP transfer\nPanoramic X-ray\nConsultation"],
        ['Hollywood Smile 24', 'hollywood-smile-24', 'A wider smile that also covers the side teeth.', '£2,750', 'crown', '1', 'Most popular',
            "24 zirconium crowns\n24 temporary crowns\n6 nights accommodation\nVIP transfer\nPanoramic X-ray\nConsultation"],
        ['E-max Hollywood Smile 20', 'e-max-hollywood-smile-20', 'The most natural, light-catching finish.', '£3,450', 'spark', '0', '',
            "20 E-max crowns\n20 temporary crowns\n6 nights accommodation\nVIP transfer\nPanoramic X-ray\nConsultation"],
    ];
    foreach ($pk as [$title, $slug, $sub, $price, $icon, $feat, $flag, $features]) {
        Content::addItem('packages', [
            'title' => $title, 'slug' => $slug, 'sub' => $sub, 'price' => $price, 'icon' => $icon, 'featured' => $feat, 'flag' => $flag,
            'features' => $features, 'detail_intro' => $sub, 'detail_body' => '', 'detail_image' => 'assets/img/hasta-3.jpg',
            'seo_title' => '', 'seo_desc' => $sub,
        ]);
    }

    $alts = ['Patient with Dr. Kemal at Selfie Smile', 'Happy patient with Dr. Kemal giving a thumbs up', 'Patient showing his new smile with Dr. Kemal',
        'Patient with Dr. Kemal in the clinic lobby', 'Patient with Dr. Kemal in front of the smile display', 'Patient with Dr. Kemal after treatment',
        'Patient with Dr. Kemal in the clinic lounge', 'Patient with Dr. Kemal at the clinic'];
    foreach ($alts as $i => $alt) {
        Content::addItem('hero_slides', ['image' => 'assets/img/hasta-' . ($i + 1) . '.jpg', 'alt' => $alt]);
    }

    $videos = [
        ['Sarah M.', 'United Kingdom', 'Hollywood Smile', 'A new smile in six days', 'costumer-1'],
        ['Elena K.', 'Russia', 'E-max veneers', 'I saw the result before we started', 'costumer-2'],
        ['Murat A.', 'Türkiye', 'Dental implants', 'The price was clear from day one', 'costumer-3'],
        ['Thomas K.', 'Germany', 'Zirconium crowns', 'Everything was arranged for me', 'mrs-thomas'],
        ['Andrey P.', 'Kazakhstan', 'All-on-4', 'I recommend them wholeheartedly', 'costumer-4'],
        ['Laura B.', 'Netherlands', 'Laminate veneers', 'Painless and relaxed treatment', 'costumer-5'],
    ];
    foreach ($videos as [$n, $c, $cat, $q, $file]) {
        Content::addItem('videos', ['name' => $n, 'country' => $c, 'category' => $cat, 'quote' => $q,
            'video' => 'uploads/videos/' . $file . '.mp4', 'poster' => 'uploads/videos/' . $file . '.jpg']);
    }

    foreach ([
        ['car', 'Private VIP transfer', 'Met at Izmir airport and driven to the hotel and every appointment.'],
        ['hotel', 'Hotel near the clinic', 'Comfortable rooms close to the sea, breakfast included.'],
        ['chat', 'Translator and coordinator', 'One person who speaks your language, with you at every appointment.'],
    ] as [$icon, $title, $text]) {
        Content::addItem('stay_items', ['icon' => $icon, 'title' => $title, 'text' => $text]);
    }

    foreach ([
        ['Today', 'camera', 'Send your photos', 'Share a smile photo or X-ray on WhatsApp. It takes two minutes.'],
        ['Within 24 h', 'chat', 'Free plan and price', 'A dentist replies within 24 hours with a written plan and a fixed price.'],
        ['Day 1', 'plane', 'Fly to Izmir', 'Our VIP driver meets you at the airport and takes you to your hotel.'],
        ['Day 2–6', 'tooth', 'Your treatment', 'Scan, smile design and fitting at the clinic, with a translator at every visit.'],
        ['After', 'shield', 'Aftercare at home', 'Your coordinator stays in touch on WhatsApp after you fly home.'],
    ] as [$when, $icon, $title, $text]) {
        Content::addItem('steps', ['when' => $when, 'icon' => $icon, 'title' => $title, 'text' => $text]);
    }

    foreach ([
        ['Dt. Kemal Gökgöz', 'Founder & general manager', 'assets/img/kemal.jpg', '1'],
        ['Dt. Mehmet Güler', 'Dentist', 'assets/img/ekip-mehmet-guler.jpg', '0'],
        ['Dt. Necla Mirova', 'Dentist', 'assets/img/ekip-necla-mirova.jpg', '0'],
        ['Dt. Samira Elanova', 'Dentist', 'assets/img/ekip-samira-elanova.jpg', '0'],
        ['Ayşe Kömürcü', 'Clinic secretary', 'assets/img/ekip-ayse-komurcu.jpg', '0'],
    ] as [$n, $r, $p, $m]) {
        Content::addItem('team', ['name' => $n, 'role' => $r, 'photo' => $p, 'mobile_only' => $m]);
    }

    foreach ([
        ['klinik-k2.jpg', 'Bright treatment room with garden view'], ['klinik-k4.jpg', 'Patient lounge and reception'],
        ['klinik-k1.jpg', 'Treatment room'], ['klinik-k3.jpg', 'Dental unit'], ['klinik-k6.jpg', 'Öztaş Plaza, the clinic building in Kuşadası'],
    ] as [$img, $alt]) {
        Content::addItem('clinic_photos', ['image' => 'assets/img/' . $img, 'alt' => $alt]);
    }

    foreach ([
        ['Sarah M.', 'United Kingdom', 'I was nervous about treatment abroad but everything was organised. Picked up at the airport, a lovely hotel and the team explained every step.'],
        ['Thomas K.', 'Germany', 'Very professional clinic. The dentist showed me my new smile on screen before starting. The result looks completely natural.'],
        ['Lynda T.', 'Ireland', 'Clear price before I booked and no surprises at the end. Transfers were always on time. I would recommend them to anyone.'],
        ['Tiffany L.', 'Netherlands', 'Friendly team, modern clinic, and Kuşadası was a lovely bonus. Six days and I flew home with the smile I always wanted.'],
        ['Mark D.', 'Belgium', 'The translator stayed with me at every appointment. Painless and much cheaper than at home.'],
    ] as [$n, $c, $txt]) {
        Content::addItem('reviews', ['name' => $n, 'country' => $c, 'text' => $txt]);
    }
}
