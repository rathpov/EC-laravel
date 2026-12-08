<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Kreait\Firebase\Factory;
use RuntimeException;

class FirebaseServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Factory::class, function () {
            $base64 = config('services.firebase.credentials_base64');

            if (empty($base64)) {
                throw new RuntimeException('Missing FIREBASE_CREDENTIALS_BASE64.');
            }

            $decoded = base64_decode($base64, true);
            $credentials = json_decode($decoded ?: '', true);

            if (!is_array($credentials) || empty($credentials['private_key'])) {
                throw new RuntimeException('Invalid Firebase credentials JSON.');
            }

            $factory = (new Factory)->withServiceAccount($credentials);

            $databaseUrl = config('services.firebase.database_url');
            if (!empty($databaseUrl)) {
                $factory = $factory->withDatabaseUri($databaseUrl);
            }

            return $factory;
        });
    }
}