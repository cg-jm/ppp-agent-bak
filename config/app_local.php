<?php
/*
 * Local configuration file to provide any overrides to your app.php configuration.
 * Copy and save this file as app_local.php and make changes as required.
 * Note: It is not recommended to commit files with credentials such as app_local.php
 * into source code version control.
 */
return [

    'debug' => filter_var(env('DEBUG', false), FILTER_VALIDATE_BOOLEAN),

    'Security' => [
        'salt' => env('SECURITY_SALT', '684f42caf094ca42bfa4060cd94f02db3afca432c1ec87782b0e5ef4aad33c64'),
    ],

    'Datasources' => [
        'default' => [
            'host' => 'localhost',
            'username' => 'mrnssqhscz',
            'password' => 'XsNKbr6yNu',
            'database' => 'mrnssqhscz',
            'url' => env('DATABASE_URL', null),
        ],

      
    ],

    'EmailTransport' => [
        'default' => [
            'host' => 'smtp.gmail.com',
            'port' => 587,
            'username' => 'noreply@onebet.vip',
            'password' => '0n3b3tn0r3ply!',
            'client' => null,
            'tls' => true,
            'url' => env('EMAIL_TRANSPORT_DEFAULT_URL', null),
        ],
    ],
    'MyBet'    => [
        'system_id'         => 'TEST',
        'system_password'   => 'ac*UCc";r7UGnB{s',
        'clerk_id'          =>  'ANY',
        'base_url'          => 'https://api.truebookies.com/betservices',
        'main_url'          => 'https://www.sellatuparley.com/'
    ]
];
