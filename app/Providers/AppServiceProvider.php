<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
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
        $this->useRequestHostForViteHot();
    }

    /**
     * En mode dev (fichier hot présent), utilise l'hôte de la requête pour l'URL Vite.
     * Permet d'afficher le site depuis le téléphone (même WiFi) sans page blanche.
     */
    protected function useRequestHostForViteHot(): void
    {
        $hotPath = public_path('hot');
        if (! is_file($hotPath)) {
            return;
        }

        try {
            $host = request()->getHost();
            if ($host === '') {
                return;
            }
            $host = explode(':', $host)[0];
        } catch (\Throwable) {
            return;
        }

        $url = trim((string) file_get_contents($hotPath));
        $parsed = parse_url($url);
        $port = $parsed['port'] ?? 5173;
        $scheme = $parsed['scheme'] ?? request()->getScheme();
        $newUrl = "{$scheme}://{$host}:{$port}";

        $dynamicHotPath = storage_path('framework/vite-hot');
        $dir = dirname($dynamicHotPath);
        if (! is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        file_put_contents($dynamicHotPath, $newUrl);
        Vite::useHotFile($dynamicHotPath);
    }
}
