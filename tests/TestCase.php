<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        Notification::fake();
        Storage::fake('public');
        $this->ensureViteManifest();
    }

    /**
     * Create a minimal Vite manifest so views using @vite can render in tests.
     */
    private function ensureViteManifest(): void
    {
        $buildDir = public_path('build');

        if (is_file($buildDir.'/manifest.json')) {
            return;
        }

        if (! is_dir($buildDir)) {
            mkdir($buildDir, 0777, true);
        }

        file_put_contents(
            $buildDir.'/manifest.json',
            json_encode([
                'resources/css/app.css' => ['file' => 'assets/app.css', 'src' => 'resources/css/app.css'],
                'resources/js/app.js' => ['file' => 'assets/app.js', 'src' => 'resources/js/app.js', 'isEntry' => true],
                'resources/js/spa.js' => ['file' => 'assets/spa.js', 'src' => 'resources/js/spa.js', 'isEntry' => true],
            ])
        );
    }
}
