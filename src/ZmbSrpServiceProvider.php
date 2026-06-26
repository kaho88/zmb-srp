<?php

namespace Kaho88\Seat\ZmbSrp;

use Seat\Services\AbstractSeatPlugin;

class ZmbSrpServiceProvider extends AbstractSeatPlugin
{
    public function boot()
    {
        $this->addRoutes();
        $this->addViews();
        $this->addMigrations();
        $this->addTranslations();
    }

    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/Config/zmb-srp.sidebar.php', 'package.sidebar');
        $this->registerPermissions(__DIR__ . '/Config/Permissions/zmb-srp.permissions.php', 'zmb-srp');
    }

    private function addRoutes()
    {
        if (! $this->app->routesAreCached()) {
            include __DIR__ . '/Http/routes.php';
        }
    }

    private function addViews()
    {
        $this->loadViewsFrom(__DIR__ . '/resources/views', 'zmb-srp');
    }

    private function addMigrations()
    {
        $this->loadMigrationsFrom(__DIR__ . '/database/migrations');
    }

    private function addTranslations()
    {
        $this->loadTranslationsFrom(__DIR__ . '/lang', 'zmb-srp');
    }

    public function getName(): string
    {
        return 'ZMB SRP';
    }

    public function getPackageRepositoryUrl(): string
    {
        return 'https://github.com/kaho88/zmb-srp';
    }

    public function getPackagistPackageName(): string
    {
        return 'zmb-srp';
    }

    public function getPackagistVendorName(): string
    {
        return 'kaho88';
    }
}
