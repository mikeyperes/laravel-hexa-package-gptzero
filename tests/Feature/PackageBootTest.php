<?php

namespace Tests\Feature;

use hexa_package_gptzero\Providers\GptZeroServiceProvider;
use hexa_package_gptzero\Services\GptZeroService;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/** The package starts inside the application with its service, pages and sign-in rules in place. */
final class PackageBootTest extends TestCase
{
    /** The provider loads, its settings are read and its service can be built. */
    public function test_the_package_starts(): void
    {
        $this->assertArrayHasKey(GptZeroServiceProvider::class, $this->app->getLoadedProviders());
        $this->assertNotEmpty(config('gptzero.version'));
        $this->assertInstanceOf(GptZeroService::class, app(GptZeroService::class));
        foreach (File::allFiles(dirname(__DIR__, 2).'/resources/views') as $file) {
            $name = str_replace(['/', '.blade.php'], ['.', ''], $file->getRelativePathname());
            $this->assertTrue(view()->exists('gptzero::'.$name), $name);
        }
    }

    /** Every page and paid action needs a signed-in, unlocked user whose role allows it. */
    public function test_every_route_is_behind_sign_in(): void
    {
        $checked = 0;
        foreach (app('router')->getRoutes() as $route) {
            if (! str_starts_with($route->getActionName(), 'hexa_package_gptzero\\')) {
                continue;
            }
            foreach (['auth', 'locked', 'system_lock', 'two_factor', 'role'] as $rule) {
                $this->assertContains($rule, $route->gatherMiddleware(), $route->uri());
            }
            $checked++;
        }
        $this->assertGreaterThan(0, $checked);
    }
}
