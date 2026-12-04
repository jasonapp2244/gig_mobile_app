<?php

namespace Tests\Unit;

use App\Services\FirebaseService;
use Tests\TestCase;

/** Push notifications read the same key file as Google sign-in (FIREBASE_CREDENTIALS), with the old file as fallback. */
class FirebaseServiceCredentialsTest extends TestCase
{
    public function test_uses_firebase_credentials_when_the_file_exists(): void
    {
        $relative = 'storage/framework/testing-firebase-key.json';
        file_put_contents(base_path($relative), '{}');

        try {
            config(['firebase.projects.app.credentials' => $relative]);
            $this->assertSame(base_path($relative), FirebaseService::credentialsPath());

            config(['firebase.projects.app.credentials' => base_path($relative)]);
            $this->assertSame(base_path($relative), FirebaseService::credentialsPath());
        } finally {
            @unlink(base_path($relative));
        }
    }

    public function test_falls_back_to_the_old_file_when_setting_is_missing_or_wrong(): void
    {
        $fallback = storage_path(FirebaseService::FALLBACK_CREDENTIALS);

        config(['firebase.projects.app.credentials' => 'app/firebase/does-not-exist.json']);
        $this->assertSame($fallback, FirebaseService::credentialsPath());

        config(['firebase.projects.app.credentials' => null]);
        $this->assertSame($fallback, FirebaseService::credentialsPath());
    }
}
