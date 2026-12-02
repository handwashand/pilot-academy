<?php

/*
 * The People screens: users (form, list, their tabs, the progress export) and
 * partner companies. Keys mirror in every language (see
 * StudentSiteTranslationTest).
 */

return [
    'users' => [
        'password' => 'Password',
        'password_help' => 'Leave blank to keep the current password when editing.',
        'badges' => 'Badges',
        'no_badges' => 'No badges yet.',
        'company_help' => 'The partner this user belongs to (leave empty for admins).',
        'role' => 'Role',
        'role_help' => 'Admins run the platform. Creators manage the training for their own products only. Learners take courses.',
        'role_own_superadmin' => 'You cannot take the Superadmin role off your own account. Another superadmin can.',
        'products' => 'Products / modules',
        'products_help' => 'The products this creator owns the training for. They cannot see any other product\'s courses.',
        'product_filter' => 'Product / module',
        'all_users' => 'All users',
        'admins' => 'Admins',
        'creators' => 'Creators',
        'learners' => 'Learners',
        'permissions' => 'Extra permissions',
        'permissions_help' => 'Granted per account. These are not included in the Admin or Creator roles by default.',
        'permissions_superadmin' => 'A superadmin has every right below without ticking it.',
        'manage_languages' => 'Manage languages',
        'manage_translations' => 'Manage translations',
        'check_mail' => 'Check mail delivery',
        'use_descript_translation' => 'Use Descript video translation',
        'use_descript_course' => 'Translate a whole course’s videos at once with Descript (also needs the right above)',
        'use_deepl_translation' => 'Draft translations with DeepL',
        'use_ai_translation' => 'Draft translations with AI (ChatGPT, DeepSeek or Claude)',
        'download_videos' => 'Download lesson videos',
        'use_recycle_bin' => 'Open the recycle bin and restore deleted content (admins only)',
        'delete_certificates' => 'Delete certificates for good (admins only)',
        'view_security_log' => 'View the security log (admins only)',
        'lessons_done' => 'Lessons done',
        'last_login' => 'Last login',
        'export' => 'Export learner progress',
        'access_link' => 'Access link',
        'access_link_heading' => 'Personal access link',
        'copy_link' => 'Copy link',
        'copied' => 'Copied!',
        'access_link_help' => 'Send this link to the user. Opening it signs them in without a password, and their progress is saved to this account.',
        'csv' => [
            'name' => 'Name',
            'email' => 'Email',
            'partner' => 'Partner',
            'lessons_completed' => 'Lessons completed',
            'certificates' => 'Certificates',
            'last_activity' => 'Last activity',
            'last_login' => 'Last login',
            'joined' => 'Joined',
        ],
    ],

    'tabs' => [
        'started' => 'Started',
        'completed' => 'Completed',
        'action' => 'Action',
        'details' => 'Details',
    ],

    'companies' => [
        'name' => 'Partner name',
        'region' => 'Region',
        'region_help' => 'e.g. EMEA, LATAM, CIS',
        'industry' => 'Industry',
        'industry_help' => 'e.g. Logistics, Construction',
        'members' => 'Members',
        'certified' => 'Certified',
        'certified_tip' => 'Students with at least one valid certificate, out of total members.',
    ],
];
