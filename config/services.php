<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'exchange_rates' => [
        'api_key' => env('EXCHANGE_RATE_API_KEY'),
    ],

    'news' => [
        'sources' => [
            ['id' => 'bbc-world', 'name' => 'BBC World', 'url' => 'https://feeds.bbci.co.uk/news/world/rss.xml', 'category' => 'Global Trade'],
            ['id' => 'bbc-business', 'name' => 'BBC Business', 'url' => 'https://feeds.bbci.co.uk/news/business/rss.xml', 'category' => 'Economy'],
            ['id' => 'guardian-world', 'name' => 'The Guardian', 'url' => 'https://www.theguardian.com/world/rss', 'category' => 'Global Trade'],
            ['id' => 'dw-world', 'name' => 'Deutsche Welle', 'url' => 'https://rss.dw.com/xml/rss-en-world', 'category' => 'Global Trade'],
            ['id' => 'france24-world', 'name' => 'France 24', 'url' => 'https://www.france24.com/en/rss', 'category' => 'Global Trade'],
            ['id' => 'freightwaves', 'name' => 'FreightWaves', 'url' => 'https://www.freightwaves.com/feed/', 'category' => 'Supply Chain'],
            ['id' => 'gcaptain', 'name' => 'gCaptain', 'url' => 'https://gcaptain.com/feed/', 'category' => 'Maritime'],
            ['id' => 'splash247', 'name' => 'Splash247', 'url' => 'https://splash247.com/feed/', 'category' => 'Shipping'],
        ],
    ],

];
