<?php

// Business settings. Values are placeholders until confirmed; change them in .env.
return [

    'currency' => 'JOD',

    'delivery_fee' => (float) env('WISHLY_DELIVERY_FEE', 3.000),

    'governorates' => [
        'Amman', 'Irbid', 'Zarqa', 'Balqa', 'Madaba', 'Mafraq',
        'Jerash', 'Ajloun', 'Karak', 'Tafilah', 'Maan', 'Aqaba',
    ],

    'wishlist_limit' => 30,

    'group_gift' => [
        'deadline_days' => (int) env('WISHLY_GROUP_GIFT_DAYS', 14),
        'reminder_days_before' => 3,
        'min_contribution' => 1.000,
    ],

    'payment_hold_minutes' => 30,

    'subscription' => [
        'trial_days' => (int) env('WISHLY_TRIAL_DAYS', 90),
        'price' => (float) env('WISHLY_SUBSCRIPTION_PRICE', 10.000),
        'reminder_days_before' => 3,
    ],

    'occasion_reminder_days_before' => 3,

    // Amounts must be multiples of this (Stripe three-decimal currency rule).
    'amount_step' => 0.010,

];
