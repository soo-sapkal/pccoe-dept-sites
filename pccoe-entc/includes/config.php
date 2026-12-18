<?php
/**
 * Central configuration, navigation taxonomy, and metadata defaults
 * for the PCCOE Department of E&TC Engineering portal.
 */

define('SITE_BASE_URL', 'https://entc.pccoepune.com');
define('ASSET_VERSION', '20261218c');
define('DEPT_EMAIL', 'hod.entc@pccoepune.org');
define('ADMIN_EMAIL', 'pccoeadmin@gmail.com');
define('DEFAULT_OG_IMAGE', SITE_BASE_URL . '/assets/images/pccoe-campus-social-preview.png');
define('DEFAULT_FAVICON', 'assets/images/pccoe-logo.png');

/**
 * Primary navigation bar structure.
 */
$ENTC_NAV_ITEMS = [
    [
        'type'  => 'link',
        'href'  => 'index.php',
        'label' => 'Home',
        'icon'  => 'fa-solid fa-house-chimney',
        'nav'   => 'index.php',
    ],
    [
        'type'     => 'group',
        'group'    => 'about',
        'href'     => 'about.php',
        'label'    => 'About us',
        'children' => [
            ['href' => 'about.php',            'label' => 'About Department'],
            ['href' => 'hod-desk.php',         'label' => 'HOD Desk'],
            ['href' => 'infrastructure.php',   'label' => 'Infrastructure'],
            ['href' => 'board-of-studies.php', 'label' => 'Board of Studies'],
        ],
    ],
    [
        'type'     => 'group',
        'group'    => 'people',
        'href'     => 'faculty-profile.php',
        'label'    => 'People',
        'children' => [
            ['href' => 'faculty-profile.php',    'label' => 'Faculty Profile'],
            ['href' => 'admin-staff.php',        'label' => 'Admin Staff Profile'],
            ['href' => 'staff-achievements.php', 'label' => 'Faculty & Staff Achievements'],
            ['href' => 'staff-satisfaction.php', 'label' => 'Staff Satisfaction'],
        ],
    ],
    [
        'type'     => 'group',
        'group'    => 'academics',
        'href'     => 'btech-entc.php',
        'label'    => 'Academics',
        'children' => [
            ['href' => 'btech-entc.php', 'label' => 'B. Tech E&TC Engineering'],
            ['href' => 'mtech-entc.php', 'label' => 'M. Tech E&TC Engineering'],
            ['href' => 'phd-entc.php',   'label' => 'Ph.D E&TC Engineering'],
            ['href' => 'syllabi.php',    'label' => 'Syllabi'],
        ],
    ],
    [
        'type'     => 'group',
        'group'    => 'research',
        'href'     => 'research-innovation.php',
        'label'    => 'Research',
        'children' => [
            ['href' => 'research-innovation.php',  'label' => 'Research and Innovation'],
            ['href' => 'publications-patents.php', 'label' => 'Publications and Patents'],
            ['href' => 'workshops.php',            'label' => 'Workshops'],
            ['href' => 'proposals-funding.php',    'label' => 'Proposals and Funding'],
        ],
    ],
    [
        'type'  => 'link',
        'href'  => 'ipr.php',
        'label' => 'IPR',
        'nav'   => 'ipr.php',
    ],
    [
        'type'  => 'link',
        'href'  => 'industry-interaction.php',
        'label' => 'Industry Interaction',
        'nav'   => 'industry-interaction.php',
    ],
    [
        'type'     => 'group',
        'group'    => 'student',
        'href'     => 'student-development-welfare.php',
        'label'    => 'Student Corner',
        'children' => [
            ['href' => 'student-development-welfare.php', 'label' => 'Student Development and Welfare'],
            ['href' => 'student-achievements.php',        'label' => 'Student Achievements'],
            ['href' => 'etsa.php',                        'label' => 'ETSA'],
            ['href' => 'art-circle.php',                  'label' => 'Art Circle'],
            ['href' => 'student-satisfaction-index.php',  'label' => 'Student Satisfaction Index'],
            ['href' => 'ieee-sps-chapter.php',            'label' => 'IEEE SPS Student Branch Chapter'],
            ['href' => 'etsa-isf-activities.php',         'label' => 'ETSA ISF Student Activities'],
        ],
    ],
    [
        'type'  => 'link',
        'href'  => 'downloads.php',
        'label' => 'Downloads',
        'nav'   => 'downloads.php',
    ],
    [
        'type'  => 'link',
        'href'  => 'contact.php',
        'label' => 'Contact',
        'nav'   => 'contact.php',
    ],
];

/**
 * Internal page sidebar configurations keyed by section slug.
 */
$ENTC_SIDEBAR_SECTIONS = [
    'about' => [
        'title' => 'About Us',
        'icon'  => 'fa-solid fa-building-columns',
        'items' => [
            ['href' => 'about.php',            'label' => 'About Department'],
            ['href' => 'hod-desk.php',         'label' => 'HOD Desk'],
            ['href' => 'infrastructure.php',   'label' => 'Infrastructure'],
            ['href' => 'board-of-studies.php', 'label' => 'Board of Studies'],
        ],
        'show_quick_links' => true,
    ],
    'people' => [
        'title' => 'People',
        'icon'  => 'fa-solid fa-users',
        'items' => [
            ['href' => 'faculty-profile.php',    'label' => 'Faculty Profile'],
            ['href' => 'admin-staff.php',        'label' => 'Admin Staff Profile'],
            ['href' => 'staff-achievements.php', 'label' => 'Faculty & Staff Achievements'],
            ['href' => 'staff-satisfaction.php', 'label' => 'Staff Satisfaction'],
        ],
        'show_quick_links' => true,
    ],
    'academics' => [
        'title' => 'Academics',
        'icon'  => 'fa-solid fa-graduation-cap',
        'items' => [
            ['href' => 'btech-entc.php', 'label' => 'B. Tech E&TC Engineering'],
            ['href' => 'mtech-entc.php', 'label' => 'M. Tech E&TC Engineering'],
            ['href' => 'phd-entc.php',   'label' => 'Ph.D E&TC Engineering'],
            ['href' => 'syllabi.php',    'label' => 'Syllabi'],
        ],
    ],
    'mtech' => [
        'title' => 'M.Tech E&TC',
        'icon'  => 'fa-solid fa-graduation-cap',
        'items' => [
            ['href' => 'mtech-entc.php',                 'label' => 'About M.Tech'],
            ['href' => 'mtech-coordinator-desk.php',     'label' => "Coordinator's Desk"],
            ['href' => 'mtech-staff.php',                'label' => 'M.Tech Faculty & Staff'],
            ['href' => 'mtech-academics.php',            'label' => 'Academics & Toppers'],
            ['href' => 'mtech-research.php',             'label' => 'Research & Development'],
            ['href' => 'mtech-industry-interaction.php', 'label' => 'Industry Interaction'],
            ['href' => 'mtech-activities.php',           'label' => 'M.Tech Activities'],
            ['href' => 'mtech-infrastructure.php',       'label' => 'Infrastructure & Facilities'],
            ['href' => 'mtech-achievements.php',         'label' => 'Achievements'],
            ['href' => 'mtech-student-satisfaction.php', 'label' => 'Student Satisfaction Index'],
            ['href' => 'mtech-testimonials.php',         'label' => 'Feedback & Testimonials'],
        ],
    ],
    'phd' => [
        'title' => 'Ph.D. Research Centre',
        'icon'  => 'fa-solid fa-atom',
        'items' => [
            ['href' => 'phd-entc.php',             'label' => 'Ph.D. Home'],
            ['href' => 'phd-center.php',           'label' => 'E&TC Engineering Ph.D.'],
            ['href' => 'phd-coordinator-desk.php', 'label' => 'Coordinator Desk'],
            ['href' => 'phd-guides.php',           'label' => 'Ph.D. Guides & Vacancy'],
            ['href' => 'phd-coursework.php',       'label' => 'Coursework Details'],
            ['href' => 'phd-infrastructure.php',   'label' => 'Infrastructure & Facilities'],
            ['href' => 'downloads.php',            'label' => 'Downloads & Notices'],
        ],
    ],
    'research' => [
        'title' => 'Research',
        'icon'  => 'fa-solid fa-microscope',
        'items' => [
            ['href' => 'research-innovation.php',  'label' => 'Research and Innovation'],
            ['href' => 'publications-patents.php', 'label' => 'Publications and Patents'],
            ['href' => 'workshops.php',            'label' => 'Workshops'],
            ['href' => 'proposals-funding.php',    'label' => 'Proposals and Funding'],
        ],
        'show_quick_links' => true,
    ],
    'student' => [
        'title' => 'Student Corner',
        'icon'  => 'fa-solid fa-user-graduate',
        'items' => [
            ['href' => 'student-development-welfare.php', 'label' => 'Student Development & Welfare'],
            ['href' => 'student-achievements.php',        'label' => 'Student Achievements'],
            ['href' => 'etsa.php',                        'label' => 'ETSA'],
            ['href' => 'art-circle.php',                  'label' => 'Art Circle'],
            ['href' => 'student-satisfaction-index.php',  'label' => 'Student Satisfaction Index'],
            ['href' => 'ieee-sps-chapter.php',            'label' => 'IEEE SPS Student Branch'],
            ['href' => 'etsa-isf-activities.php',         'label' => 'ETSA ISF Activities'],
        ],
        'show_quick_links' => true,
    ],
    'portal' => [
        'title' => 'Department Portal',
        'icon'  => 'fa-solid fa-compass',
        'items' => [
            ['href' => 'index.php',                'label' => 'Department Home'],
            ['href' => 'ipr.php',                  'label' => 'IPR Cell'],
            ['href' => 'industry-interaction.php', 'label' => 'Industry Interaction'],
            ['href' => 'downloads.php',            'label' => 'Downloads & Reports'],
            ['href' => 'contact.php',              'label' => 'Contact Us'],
        ],
        'show_quick_links' => false,
    ],
];
