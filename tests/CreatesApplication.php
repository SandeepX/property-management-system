<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;

trait CreatesApplication
{
    /**
     * Creates the application.
     *
     * @return Application
     */
    public function createApplication()
    {
        // PHPUnit writes <env> overrides to $_ENV/getenv(). Containers with
        // variables_order=EGPCS also populate $_SERVER from the runtime
        // environment, and Laravel's Env repository prefers $_SERVER. Sync the
        // phpunit.xml testing values before bootstrapping the application.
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
