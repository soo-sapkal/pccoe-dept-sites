<?php
/**
 * Central configuration, navigation taxonomy, and metadata defaults
 * for the PCCOE Department of E&TC Engineering portal.
 */

define('SITE_BASE_URL', 'https://entc.pccoepune.com');
define('ASSET_VERSION', '20261223a');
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
            ['href' => 'team.php', 'label' => 'Our Team'],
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
            ['href' => 'phdacademics.php', 'label' => 'PhD Academics'],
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
            ['href' => 'sig.php', 'label' => 'Special Interest Groups'],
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
            ['href' => 'entc-etsa.php', 'label' => 'Electronics & Telecommunication Students Association'],
            ['href' => 'ieee-stc.php', 'label' => 'E & TC - IEEE Student Chapter'],
            ['href' => 'stactivities.php', 'label' => 'Student Activities'],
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
 * Legacy sidebar variants. Unlisted pages use the department menu.
 */
$ENTC_SIDEBAR_PAGES = [
    'phdacademics.php' => 'alternate',
    'syllabi.php' => 'alternate',
    'mtech-entc.php' => 'mtech',
    'mtech-coordinator-desk.php' => 'mtech',
    'mtech-academics.php' => 'mtech',
    'mtech-achievements.php' => 'mtech',
    'mtech-activities.php' => 'mtech',
    'mtech-industry-interaction.php' => 'mtech',
    'mtech-infrastructure.php' => 'mtech',
    'mtech-research.php' => 'mtech',
    'mtech-staff.php' => 'mtech',
    'mtech-testimonials.php' => 'mtech',
    'mtech-student-satisfaction.php' => 'mtech',
    'phd-coordinator-desk.php' => 'phd',
    'phd-coursework.php' => 'phd',
    'phd-infrastructure.php' => 'phd',
    'phd-entc.php' => 'phd',
    'phd-center.php' => 'phd',
    'phd-guides.php' => 'phd',
];

$ENTC_SIDEBAR_SECTIONS['general'] = [
    ['Home', 'index.php', true],
    ['About us', [
        ['About Department', 'about.php'],
        ['HOD Desk', 'hod-desk.php'],
        ['Infrastructure', 'infrastructure.php'],
        ['Board of Studies', 'board-of-studies.php'],
    ]],
    ['People', [
        ['Faculty Profile', 'faculty-profile.php'],
        ['Admin Staff Profile', 'admin-staff.php'],
        ['Faculty & Staff Achievements', 'staff-achievements.php'],
        ['Staff Satisfaction Index', 'staff-satisfaction.php'],
    ]],
    ['Academics', [
        ['B. Tech E&TC Engineering', 'btech-entc.php'],
        ['M. Tech E&TC Engineering', 'mtech-coordinator-desk.php'],
        ['Ph. D E&TC Engineering', 'phd-entc.php'],
        ['Syllabi', 'syllabi.php'],
    ]],
    ['Research', [
        ['Research and Innovation', 'research-innovation.php'],
        ['Publications and Patents', 'publications-patents.php'],
        ['Workshops', 'workshops.php'],
        ['Proposals and Funding', 'proposals-funding.php'],
    ]],
    ['Industry Interaction', 'industry-interaction.php', true],
    ['Student Corner', [
        ['Student Development and Welfare', 'student-development-welfare.php'],
        ['Student Achievements', 'student-achievements.php'],
        ['Art Circle', 'art-circle.php'],
        ['Student Satisfaction Index', 'student-satisfaction-index.php'],
        ['IEEE SPS Student Branch Chapter', 'ieee-sps-chapter.php'],
    ]],
    ['Downloads', 'downloads.php', true],
    ['Contact', 'contact.php', true],
];

$ENTC_SIDEBAR_SECTIONS['alternate'] = [
    ['Home', 'index.php'],
    ['About us', [
        ['About Department', 'about.php'],
        ['HOD Desk', 'hod-desk.php'],
        ['Infrastucture', 'infrastructure.php'],
        ['Board Of Studies', 'board-of-studies.php'],
    ]],
    ['People', [
        ['Faculty Profile', 'faculty-profile.php'],
        ['Admin Profile', 'admin-staff.php'],
        ['Faculty & Admin Achievements', 'staff-achievements.php'],
        ['Staff Satisfaction Index', 'staff-satisfaction.php'],
    ]],
    ['Academics', [
        ['B. Tech E&TC', 'btech-entc.php'],
        ['M. Tech E&TC', 'mtech-coordinator-desk.php'],
        ['Ph. D E&TC', 'phd-entc.php'],
        ['Syllabi', 'syllabi.php'],
    ]],
    ['Research', [
        ['Research & Innovation', 'research-innovation.php'],
        ['Publication & Patents', 'publications-patents.php'],
        ['Workshops', 'workshops.php'],
    ]],
    ['Industry Interaction', 'industry-interaction.php', true],
    ['Student Corner', [
        ['Professional Chapter', 'ieee-sps-chapter.php'],
        ['ENTC Student Association', 'entc-etsa.php'],
        ['SDW', 'student-development-welfare.php'],
        ['Student Achievements', 'student-achievements.php'],
        ['Art Circle', 'art-circle.php'],
        ['Student Satisfaction Index', 'student-satisfaction-index.php'],
    ]],
    ['Downloads', 'downloads.php', true],
    ['Contact', 'contact.php', true],
];

$ENTC_SIDEBAR_SECTIONS['mtech'] = [
    ['About M.Tech VLSI and Embedded System', 'mtech-entc.php'],
    ['Coordinator\'s Desk', 'mtech-coordinator-desk.php'],
    ['M.Tech Faculty', 'mtech-staff.php'],
    ['Academics', 'mtech-academics.php'],
    ['Research and Development', 'mtech-research.php'],
    ['Industry Institute Interaction', 'mtech-industry-interaction.php'],
    ['Activities', 'mtech-activities.php'],
    ['Infrastructure and Facilities', 'mtech-infrastructure.php'],
    ['Achievements', 'mtech-achievements.php'],
    ['Student Satisfaction Index', 'mtech-student-satisfaction.php'],
    ['Feedback and Testimonials', 'mtech-testimonials.php'],
];

$ENTC_SIDEBAR_SECTIONS['phd'] = [
    ['Ph.D. Home', 'phd-entc.php'],
    ['E&TC Engineering Ph.D.', 'phd-center.php'],
    ['Coordinator Desk', 'phd-coordinator-desk.php'],
    ['Ph.D. Guides & Vacancy', 'phd-guides.php'],
    ['Coursework Details', 'phd-coursework.php'],
    ['Infrastructure & Facilities', 'phd-infrastructure.php'],
    ['Downloads & Notices', 'downloads.php'],
];
