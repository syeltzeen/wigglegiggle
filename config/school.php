<?php

return [
    // Area shown next to the name, e.g. "Bandar Baru Bangi". Leave empty until the location is announced.
    'area' => env('SCHOOL_AREA'),

    'opening' => env('SCHOOL_OPENING', 'Early 2027'),

    // Opening hours shown across the site.
    'hours' => env('SCHOOL_HOURS', '7:30 am to 6:30 pm'),
    'days' => env('SCHOOL_DAYS', 'Monday to Friday'),

    // WhatsApp number in international format without "+", e.g. 60123456789.
    // Empty = the WhatsApp button shows a "demo" note instead of opening a chat.
    'whatsapp' => env('SCHOOL_WHATSAPP'),

    'email' => env('SCHOOL_EMAIL'),

    'address' => env('SCHOOL_ADDRESS'),
];
