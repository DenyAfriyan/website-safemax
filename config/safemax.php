<?php

$office = [
    'phones' => [
        '+622122467888' => '(021) 2246-7888',
        '+622122469888' => '(021) 2246-9888',
    ],
    'email' => 'info@safemax.co.id',
    'street' => 'Graha Komando Jl Raya Cipinang Indah, Jl. Raya Kalimalang No.1, RT.13/RW.7, Pd. Klp., Kec. Duren Sawit',
    'city' => 'Kota Jakarta Timur',
    'region' => 'Daerah Khusus Ibukota Jakarta',
    'postal_code' => '13420',
    'maps_url' => 'https://maps.app.goo.gl/Bvu9BQRSyaKZUkyH8',
    'maps_embed_url' => 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d495.6576390423817!2d106.9225515!3d-6.24741!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e698db1d8879461%3A0x9abb382ccc9efb01!2sPT%20Safemax%20Indonesia!5e0!3m2!1sid!2sid',
];

$warehousePin = rawurlencode('-6.168215747632342,106.94709526012942');
$address = "{$office['street']}, {$office['city']}, {$office['region']} {$office['postal_code']}";

return [
    'office' => $office,
    'office_address' => $address,
    'warehouse_address' => 'Green Sedayu Biz Park Cakung Blok GS 8A No.50, RT.7/RW.6, Cakung Tim., Kec. Cakung, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13910',
    'warehouse' => [
        'maps_url' => 'https://www.google.com/maps/search/?api=1&query='.$warehousePin,
        'maps_embed_url' => 'https://www.google.com/maps?q='.$warehousePin.'&z=18&output=embed',
    ],
    'project_contact_image' => 'services/project-meeting.jpg',
    'home_images' => [
        'about' => 'services/terminal-jetty.jpg',
        'footer' => 'services/steel-erection.jpg',
        'team' => 'services/safemax-team.jpg',
    ],
    'service_videos' => [
        'design-engineering' => 'videos/mechanical-design.mp4',
        'procurement' => 'videos/material-equipment.mp4',
        'electrical' => 'videos/electrical-engineering.mp4',
    ],
    'services' => [
        ['design-engineering', 'catalog.design-engineering.title', 'catalog.design-engineering.summary', 'services/pipe-rack'],
        ['procurement', 'catalog.procurement.title', 'catalog.procurement.summary', 'services/material-yard'],
        ['electrical', 'catalog.electrical.title', 'catalog.electrical.summary', 'services/electrical-site'],
        ['commissioning', 'catalog.commissioning.title', 'catalog.commissioning.summary', 'services/commissioning'],
        ['construction', 'catalog.construction.title', 'catalog.construction.summary', 'services/pipe-lift'],
        ['manpower', 'catalog.manpower.title', 'catalog.manpower.summary', 'services/field-crew'],
    ],
    'featured_projects' => ['terminal-lpg-tuban', 'pltgu-jawa-1', 'gudang-garam', 'smelter-manyar'],
    'projects' => [
        'paiton-unit-7-8' => [
            'title' => 'catalog.paiton-unit-7-8.title',
            'description' => 'catalog.paiton-unit-7-8.description',
            'category' => 'catalog.paiton-unit-7-8.category',
            'location' => 'catalog.paiton-unit-7-8.location',
            'date' => 'catalog.paiton-unit-7-8.date',
            'image' => 'projects/paiton-plant',
            'gallery' => ['projects/paiton-spray-test', 'projects/paiton-crew'],
            'body' => 'catalog.paiton-unit-7-8.body',
        ],
        'pltgu-jawa-1' => [
            'title' => 'catalog.pltgu-jawa-1.title',
            'description' => 'catalog.pltgu-jawa-1.description',
            'category' => 'catalog.pltgu-jawa-1.category',
            'location' => 'catalog.pltgu-jawa-1.location',
            'date' => 'catalog.pltgu-jawa-1.date',
            'featured_image' => 'projects/jawa-main',
            'image' => 'projects/jawa-construction',
            'gallery' => ['projects/jawa-spray-test', 'projects/jawa-2'],
            'body' => 'catalog.pltgu-jawa-1.body',
        ],
        'gudang-garam' => [
            'title' => 'catalog.gudang-garam.title',
            'description' => 'catalog.gudang-garam.description',
            'category' => 'catalog.gudang-garam.category',
            'location' => 'catalog.gudang-garam.location',
            'date' => 'catalog.gudang-garam.date',
            'featured_image' => 'projects/gudang-lifting',
            'image' => 'projects/gudang-installation',
            'gallery' => ['projects/gudang-tank', 'projects/gudang-pipeline'],
            'body' => 'catalog.gudang-garam.body',
        ],
        'smelter-manyar' => [
            'title' => 'catalog.smelter-manyar.title',
            'description' => 'catalog.smelter-manyar.description',
            'category' => 'catalog.smelter-manyar.category',
            'location' => 'catalog.smelter-manyar.location',
            'date' => 'catalog.smelter-manyar.date',
            'featured_image' => 'projects/smelter-main',
            'image' => 'projects/smelter-briefing',
            'gallery' => ['projects/smelter-team', 'projects/smelter-cables'],
            'body' => 'catalog.smelter-manyar.body',
        ],
        'terminal-lpg-tuban' => [
            'title' => 'catalog.terminal-lpg-tuban.title',
            'description' => 'catalog.terminal-lpg-tuban.description',
            'category' => 'catalog.terminal-lpg-tuban.category',
            'location' => 'catalog.terminal-lpg-tuban.location',
            'date' => 'catalog.terminal-lpg-tuban.date',
            'image' => 'projects/tuban-offshore',
            'gallery' => ['projects/tuban-onshore', 'projects/tuban-piping'],
            'body' => 'catalog.terminal-lpg-tuban.body',
        ],
    ],
    'experience' => [
        ['2026', 'catalog.experience_2026.title', 'catalog.experience_2026.description'],
        ['2025', 'catalog.experience_2025.title', 'catalog.experience_2025.description'],
        ['2024', 'catalog.experience_2024.title', 'catalog.experience_2024.description'],
        ['2023', 'catalog.experience_2023.title', 'catalog.experience_2023.description'],
        ['2022', 'catalog.experience_2022.title', 'catalog.experience_2022.description'],
    ],
    'clients' => [
        ['eliama' => 'Eliama', 'minimax' => 'Minimax', 'nauli' => 'Nauli Mitra Strategic', 'pln-np' => 'PLN Nusantara Power', 'guardfire' => 'Guardfire'],
        ['jel' => 'Jurong Engineering Limited', 'sumitomo' => 'Sumitomo Indonesia', 'pln' => 'PLN', 'kaliraya' => 'Kaliraya Sari', 'rayya' => 'Rayya Komudata'],
        ['pradhana' => 'Pradhana Konstruksi', 'eti' => 'Enviromate Technology International', 'lestari' => 'Lestari Banten Energi', 'tib' => 'TIB Power Services', 'hamon' => 'Hamon', 'bekasi' => 'Bekasi Power'],
    ],
    'faq' => [
        'catalog.faq_1.question' => 'catalog.faq_1.answer',
        'catalog.faq_2.question' => 'catalog.faq_2.answer',
        'catalog.faq_3.question' => 'catalog.faq_3.answer',
        'catalog.faq_4.question' => 'catalog.faq_4.answer',
        'catalog.faq_5.question' => 'catalog.faq_5.answer',
        'catalog.faq_6.question' => 'catalog.faq_6.answer',
    ],
];
