<?php
return [
    'blocks' => [
        'links'        => 'قائمة',
        'main_image'   => 'صورة الترويج',
        'promocode'    => 'بروموكود',
        'courses'      => 'دورات',
        'footer'       => 'فوتر',
        'texted_image' => 'نص مع صورة خلفية',
        //        'text' => 'نص',
    ],
    'types'  => [
        'abandoned_carts'            => 'السلات المتروكة',
        'new_emplayee'            => 'موظف جديد',
        'abandoned_favorites'        => 'المفضلة المتروكة',
        'discount'                   => 'خصم',
        'verification'               => 'تحقق',
        'test'                       => 'اختبار',
        'approval'                   => 'قبول اشتراك',
        \App\Models\Trainer::class   => 'قبول الصانع المحتوى',
        \App\Models\Affiliate::class => 'قبول المسوق',
        'welcome'                    => 'ايميل ترحيبي عند التسجيل',
        'payment'                    => 'عملية دفع',
        'reset_password'             => 'اعادة ضبط كلمة المرور',
    ],
];