<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;

trait CreatesApplication
{
    public function createApplication()
    {
        foreach ([
            'APP_ENV',
            'APP_MAINTENANCE_DRIVER',
            'BCRYPT_ROUNDS',
            'BROADCAST_CONNECTION',
            'CACHE_STORE',
            'DB_CONNECTION',
            'DB_DATABASE',
            'DB_URL',
            'MAIL_MAILER',
            'QUEUE_CONNECTION',
            'SESSION_DRIVER',
            'PULSE_ENABLED',
            'TELESCOPE_ENABLED',
            'NIGHTWATCH_ENABLED',
        ] as $key) {
            $value = $_ENV[$key] ?? getenv($key);

            if ($value !== false) {
                $_ENV[$key] = $_SERVER[$key] = $value;
                putenv("{$key}={$value}");
            }
        }

        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        return $app;
    }
}
