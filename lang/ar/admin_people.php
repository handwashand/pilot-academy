<?php

/*
 * The People screens: users (form, list, their tabs, the progress export) and
 * partner companies. Keys mirror in every language (see
 * StudentSiteTranslationTest).
 */

return [
    'users' => [
        'password' => 'كلمة المرور',
        'password_help' => 'اتركه فارغًا للإبقاء على كلمة المرور الحالية عند التعديل.',
        'badges' => 'الشارات',
        'no_badges' => 'لا شارات بعد.',
        'company_help' => 'الشريك الذي ينتمي إليه هذا المستخدم (اتركه فارغًا للمسؤولين).',
        'role' => 'الدور',
        'role_help' => 'المسؤولون يديرون المنصة. ومنشئو المحتوى يديرون تدريب منتجاتهم وحدها. والمتعلّمون يحضرون الدورات.',
        'role_own_superadmin' => 'لا يمكنك إزالة دور المسؤول الأعلى من حسابك. يمكن لمسؤول أعلى آخر فعل ذلك.',
        'products' => 'المنتجات / الوحدات',
        'products_help' => 'المنتجات التي يملك هذا المنشئ تدريبها. ولا يستطيع رؤية دورات أي منتج آخر.',
        'product_filter' => 'المنتج / الوحدة',
        'all_users' => 'كل المستخدمين',
        'admins' => 'المسؤولون',
        'creators' => 'منشئو المحتوى',
        'learners' => 'المتعلّمون',
        'permissions' => 'صلاحيات إضافية',
        'permissions_help' => 'تُمنح لكل حساب على حدة. وهي غير مشمولة بدور المسؤول أو منشئ المحتوى افتراضيًا.',
        'permissions_superadmin' => 'يملك المسؤول الأعلى كل الصلاحيات أدناه دون تحديدها.',
        'manage_languages' => 'إدارة اللغات',
        'manage_translations' => 'إدارة الترجمات',
        'check_mail' => 'فحص تسليم البريد',
        'use_descript_translation' => 'استخدام ترجمة فيديو Descript',
        'use_descript_course' => 'ترجمة كل فيديوهات الدورة دفعة واحدة عبر Descript (يتطلب أيضًا الصلاحية أعلاه)',
        'use_deepl_translation' => 'توليد مسودات الترجمة عبر DeepL',
        'use_ai_translation' => 'توليد مسودات الترجمة بالذكاء الاصطناعي (ChatGPT أو DeepSeek أو Claude)',
        'download_videos' => 'تنزيل فيديوهات الدروس',
        'use_recycle_bin' => 'فتح سلة المحذوفات واستعادة المحتوى المحذوف (للمسؤولين فقط)',
        'delete_certificates' => 'حذف الشهادات نهائيًا (للمسؤولين فقط)',
        'view_security_log' => 'عرض سجل الأمان (للمسؤولين فقط)',
        'lessons_done' => 'الدروس المنجزة',
        'last_login' => 'آخر تسجيل دخول',
        'export' => 'تصدير تقدّم المتعلّمين',
        'access_link' => 'رابط الدخول',
        'access_link_heading' => 'رابط الدخول الشخصي',
        'copy_link' => 'نسخ الرابط',
        'copied' => 'تم النسخ!',
        'access_link_help' => 'أرسل هذا الرابط إلى المستخدم. فتحه يسجّل دخوله دون كلمة مرور، ويُحفظ تقدّمه في هذا الحساب.',
        'csv' => [
            'name' => 'الاسم',
            'email' => 'البريد الإلكتروني',
            'partner' => 'الشريك',
            'lessons_completed' => 'الدروس المكتملة',
            'certificates' => 'الشهادات',
            'last_activity' => 'آخر نشاط',
            'last_login' => 'آخر تسجيل دخول',
            'joined' => 'تاريخ الانضمام',
        ],
    ],

    'tabs' => [
        'started' => 'بدأ',
        'completed' => 'أكمل',
        'action' => 'الإجراء',
        'details' => 'التفاصيل',
    ],

    'companies' => [
        'name' => 'اسم الشريك',
        'region' => 'المنطقة',
        'region_help' => 'مثل EMEA أو LATAM أو CIS',
        'industry' => 'القطاع',
        'industry_help' => 'مثل الخدمات اللوجستية أو الإنشاءات',
        'members' => 'الأعضاء',
        'certified' => 'الحاصلون على شهادات',
        'certified_tip' => 'الطلاب الذين لديهم شهادة سارية واحدة على الأقل، من إجمالي الأعضاء.',
    ],
];
