<?php

namespace Kobalt\AuditsUi;

use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Kobalt\AuditsUi\Http\Livewire\TraceBack;
use Livewire\Livewire;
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
            ->hasTranslations()
            ->hasViews();
            //->hasMigration('create_audits-ui_table')
            //->hasCommand(AuditsUiCommand::class);

        Blade::componentNamespace('Kobalt\\AuditsUi\\View\\Components', 'audits-ui');
    }

    public function packageBooted()
    {
        Gate::define('viewAuditsUi', function (User $user) {
            foreach (config('audits-ui.users_can_view') as $email) {
                if (Str::endsWith($user->email, $email)) {
                    return true;
                }
            }
        });
    }
}
