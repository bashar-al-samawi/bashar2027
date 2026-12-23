<?php
// lang.php - ملف الترجمة
function get_lang_strings($lang = 'ar') {
    $strings = [
        'ar' => [
            'profile'      => 'نبذة شخصية',
            'toolkit'      => 'المهارات التقنية',
            'academic'     => 'التعليم',
            'projects'     => 'المشاريع',
            'print'        => 'طباعة / PDF',
            'location'     => 'ذمار، اليمن',
            'university'   => 'جامعة ذمار',
            'tech_skills'  => 'لغات البرمجة والتطوير',
            'soft_skills'  => 'المهارات الشخصية',
            'languages'    => 'اللغات',
            'current'      => 'الحالي',
            'graduate'     => 'خريج',
            'visit'        => 'زيارة المشروع ←',
            'rights'       => 'جميع الحقوق محفوظة.',
            'lang_ar'      => 'العربية',
            'lang_en'      => 'English'
        ],
        'en' => [
            'profile'      => 'PROFILE',
            'toolkit'      => 'TECHNICAL SKILLS',
            'academic'     => 'EDUCATION',
            'projects'     => 'PROJECTS',
            'print'        => 'Print / PDF',
            'location'     => 'Dhamar, Yemen',
            'university'   => 'Dhamar University',
            'tech_skills'  => 'Programming & Development',
            'soft_skills'  => 'Soft Skills',
            'languages'    => 'Languages',
            'current'      => 'Current',
            'graduate'     => 'Graduate',
            'visit'        => 'Visit Project →',
            'rights'       => 'All rights reserved.',
            'lang_ar'      => 'العربية',
            'lang_en'      => 'English'
        ]
    ];
    return $strings[$lang] ?? $strings['ar'];
}
?>