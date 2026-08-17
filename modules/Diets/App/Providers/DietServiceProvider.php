<?php

namespace Modules\Diets\App\Providers;

use Illuminate\Support\ServiceProvider;
use Kontur\Dashboard\App\Facades\Modules;
use Kontur\Dashboard\App\Modules\Menu\MenuItem;
use Kontur\Dashboard\App\Modules\Module;

class DietServiceProvider extends ServiceProvider
{
    public function register(): void
    {

    }

    public function boot(): void
    {
        $module = new Module(
            id: 'diets',
            name: 'Рационы питания',
            sidebarItems: [
                new MenuItem(
                    name: settings('name', 'diets', 'Рационы питания'),
                    routeName: 'admin.diets.index',
                    icon: '<i class="bi bi-calendar-week"></i>',
                )
            ],
        );

        Modules::register($module);

        $this->loadRoutesFrom(__DIR__ . '/../../routes/web.php');
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');
    }
}
