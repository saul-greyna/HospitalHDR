<?php

namespace App\Providers;

use App\Support\JsonLd\PageSchema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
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
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // El grafo JSON-LD de las páginas estáticas: si el controlador no pasó
        // nodos propios (páginas de médico), se calcula desde la ruta actual.
        View::composer('components.main', function ($view): void {
            if (! empty($view->getData()['jsonld'])) {
                return;
            }

            $nodes = PageSchema::forRequest();

            if ($nodes !== []) {
                $view->with('jsonld', $nodes);
            }
        });
    }
}
