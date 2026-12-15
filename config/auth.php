<?php

// Two separate logins: members and administrators.
return [
    'defaults' => [
        'guard' => 'member',
        'passwords' => 'members',
    ],

    'guards' => [
        'member' => ['driver' => 'session', 'provider' => 'members'],
        'admin'  => ['driver' => 'session', 'provider' => 'admins'],
    ],

    'providers' => [
        'members' => ['driver' => 'eloquent', 'model' => App\Models\Member::class],
        'admins'  => ['driver' => 'eloquent', 'model' => App\Models\Admin::class],
    ],

    'passwords' => [
        'members' => [
            'provider' => 'members',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,
];
