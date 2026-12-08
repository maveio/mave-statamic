<?php

namespace StatamicMave;

use Composer\InstalledVersions;
use StatamicMave\Tags\MaveTag;
use Statamic\Providers\AddonServiceProvider;
use StatamicMave\Fieldtypes\MaveFieldtype;

class ServiceProvider extends AddonServiceProvider
{
    public function __construct()
    {
        $version = InstalledVersions::getVersion('statamic/cms');
        $statamic6 = version_compare($version, '6.0.0', '>=');
        $this->vite['buildDirectory'] = $statamic6 ? 'build-v6' : 'build';
        $this->vite['hotFile'] = $statamic6 ? __DIR__ . '/../dist/vite-v6.hot' : __DIR__ . '/../dist/vite-v5.hot';

        parent::__construct(app());
    }

    protected $fieldtypes = [
        MaveFieldtype::class,
    ];

    protected $tags = [
        MaveTag::class,
    ];

    protected $vite = [
        'hotFile' => null, // set in the constructor for reasons
        'publicDirectory' => 'dist',
        'input' => [
            'resources/js/mave-fieldtype.js',
            'resources/css/mave-fieldtype.css'
        ],
    ];

    /**
     * Register any application services.
     */
    public function register()
    {
        parent::register();
        $this->mergeConfigFrom(__DIR__ . '/../config/mave.php', 'mave');
    }

    /**
     * Bootstrap any addon services.
     */
    public function bootAddon()
    {
        $this->publishes([
            __DIR__ . '/../config/mave.php' => config_path('mave.php'),
        ], 'mave-config');
    }
}
