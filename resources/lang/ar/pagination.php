<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Pagination Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used by the paginator library to build
    | the simple pagination links. You are free to change them to anything
    | you want to customize your views to better match your application.
    |
    */

    'previous' => '« السابق',
    'next' => 'التالي »',
    'records' => [
        'processing' => 'جار التحميل...',
        'noRecords' => 'لا توجد نتائج.',

    ],
    'toolbar' => [
        'pagination'=> [
            'items'=>[
                'default' => [
                    'first' => 'الأولى',
                    'prev' => 'السابق',
                    'next' => 'التالي',
                    'last' => 'الأخيرة',
                    'more' => 'المزيد',
                    'input' => 'رقم الصفحة',
                    'select' => 'عدد العناصر في الصفحة',
                ],
                'info' => 'عرض {{start}} - {{end}} من {{total}} سجل',
            ],
        ],
    ]
];
