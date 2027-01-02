<?php
declare(strict_types=1);

use Kundiama\Core\Env;

return [
    'name' => Env::get(
        'APP_NAME',
        'KUNDIAMA Tecnologia & Inovação'
    ),

    'envoirment' => Env::get('APP_ENV', 'production'),

    'debug' => filter_var(Env::get('APP_URL', 'http://localhost'),'/'),

    'timezone' => Env::get('APP_LOCALE', 'pt_AO'),
];
