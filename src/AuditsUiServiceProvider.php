<?php

namespace Kobalt\AuditsUi;

use Livewire\Livewire;
use Kobalt\AuditsUi\Http\Livewire\TraceBack;
use Illuminate\Support\Facades\Blade;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class AuditsUiServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('audits-ui')
            ->hasConfigFile()
            ->hasRoute('web')
            ->hasAssets()
            ->hasViews();
            //->hasMigration('create_audits-ui_table')
            //->hasCommand(AuditsUiCommand::class);

        Blade::componentNamespace('Kobalt\\AuditsUi\\View\\Components', 'audits-ui');
    }
}
