<?php
declare(strict_types=1);

return [
    'brand' => [
        'name'      => 'Orizzonti Design',
        'short'     => 'Orizzonti',
        'tagline'   => 'Manufacturers, Exporters & Wholesalers of Luxury Scarves, Bags & Home Textiles',
        'domain'    => 'orizzonti.co.in',
        'url'       => 'https://www.orizzonti.co.in',
        'webmail'   => 'https://orizzonti.co.in/webmail',
        'logo'      => 'assets/images/brand/logo.png',
        'favicon'   => 'assets/images/brand/favicon.ico',
        'founded'   => 2000,
    ],

    'contact' => [
        'phones' => [
            ['display' => '+91-88007 11622', 'href' => 'tel:+918800711622'],
            ['display' => '+91-96503 65252', 'href' => 'tel:+919650365252'],
        ],
        'whatsapp' => '918800711622',
        'emails' => [
            'info@orizzonti.co.in',
            'as.orizzontiitalia@hotmail.com',
        ],
        'enquiry_recipient' => 'as.orizzontiitalia@hotmail.com',
        'enquiry_cc'        => 'angelwebgroup@gmail.com',
        'offices' => [
            'india' => [
                'title'   => 'India Office',
                'company' => 'Orizzonti Design',
                'lines'   => [
                    'K-2/5, DLF City, Phase-II',
                    'Gurugram (Gurgaon), Haryana 122002, India',
                ],
                'phones'  => ['+91-88007 11622', '+91-96503 65252'],
                'emails'  => ['info@orizzonti.co.in', 'as.orizzontiitalia@hotmail.com'],
                'hubs'    => ['Delhi', 'Dubai'],
                'map_query' => 'K-2/5, DLF City, Phase-II, Gurugram, Haryana 122002, India',
            ],
            'uk' => [
                'title'   => 'UK Office',
                'company' => 'Orizzonti House',
                'lines'   => [
                    'United Kingdom Representation',
                ],
                'phones'  => ['+44 7887 950197'],
                'emails'  => ['asahni@hotmail.co.uk'],
                'hubs'    => ['London', 'Milan'],
            ],
        ],
    ],

    'terms' => [
        'Confirmed purchase orders cannot be cancelled once production begins.',
        'Payment terms as agreed with the Purchase Order.',
        'All yarns and dyes are eco-friendly, AZO-free, and PCB-free.',
    ],

    'nav' => [
        ['label' => 'Home', 'href' => 'index.php', 'slug' => 'home'],
        ['label' => 'About Us', 'href' => 'about-us.php', 'slug' => 'about'],
        [
            'label'    => 'Collections',
            'href'     => 'plain-scarves.php',
            'slug'     => 'collections',
            'children' => [
                ['label' => 'Scarves',        'href' => 'plain-scarves.php', 'slug' => 'scarves'],
                ['label' => 'Canvas Bags',    'href' => 'canvas-bag.php',    'slug' => 'canvas-bags'],
                ['label' => 'Leather Bags',   'href' => 'leather-bag.php',   'slug' => 'leather-bags'],
                ['label' => 'Cushion Covers', 'href' => 'cushion_cover.php', 'slug' => 'cushion-covers'],
                ['label' => 'Carpets',        'href' => 'carpets.php',       'slug' => 'carpets'],
                ['label' => 'Rugs',           'href' => 'rugs.php',          'slug' => 'rugs'],
            ],
        ],
        ['label' => 'Enquire Now', 'href' => 'enquiry.php', 'slug' => 'enquiry'],
        ['label' => 'Contact Us',  'href' => 'contact-us.php', 'slug' => 'contact'],
    ],

    'seo' => [
        'default_title'       => 'Orizzonti Design — Luxury Scarves, Bags & Home Textiles Exporter',
        'default_description' => 'Orizzonti Design is a premier manufacturer, exporter, and wholesaler of silk, linen, modal, viscose & woollen scarves, waxed canvas & leather bags, cushion covers, carpets, and rugs serving EU, UK, and global retailers.',
    ],
];
