<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

/**
 * Registers every mini-project under app/Projects/<Name>/. A project exists when its folder holds a
 * project.php manifest; deleting the folder removes the project.
 */
class ProjectsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        foreach (self::manifests() as $manifest) {
            $this->app->register($manifest['provider']);
        }
    }

    /**
     * @return array<string, array{slug: string, title: string, entry: ?string, public: bool, provider: class-string}>
     */
    public static function manifests(): array
    {
        $manifests = [];

        foreach (glob(app_path('Projects/*/project.php')) ?: [] as $file) {
            $manifest = require $file;
            $manifests[$manifest['slug']] = $manifest;
        }

        return $manifests;
    }
}
