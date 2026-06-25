<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Copiar imágenes de resources a public
        $this->copyImagesToPublic();
    }

    private function copyImagesToPublic(): void
    {
        $sourceDir = resource_path('image');
        $destDir = public_path('images');

        if (!is_dir($sourceDir)) {
            return;
        }

        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $files = scandir($sourceDir);
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }

            $source = $sourceDir . DIRECTORY_SEPARATOR . $file;
            $dest = $destDir . DIRECTORY_SEPARATOR . $file;

            if (is_file($source) && !file_exists($dest)) {
                copy($source, $dest);
            }
        }
    }
}
