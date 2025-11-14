<?php

namespace App\Providers;

use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;
use Illuminate\Support\ServiceProvider;

class FirebaseServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('firebase', function ($app) {
            // Correct the path to point to the Firebase credentials file directly in storage
            $credentialsPath = storage_path('firebase_credential.json');

            // Check if the file exists at the given path (for debugging purposes)
            if (!file_exists($credentialsPath)) {
                throw new \Exception('Firebase credentials file not found at: ' . $credentialsPath);
            }

            // Pass the credentials file path directly to the Factory
            return (new Factory)
                ->withServiceAccount($credentialsPath)
                ->createAuth();  // Only need authentication for login
        });
    }

    public function boot()
    {
        //
    }
}
