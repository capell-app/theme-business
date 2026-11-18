<?php

declare(strict_types=1);

use Capell\ThemeBusiness\Health\ThemeBusinessHealthCheck;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

it('finds the committed screenshots from the monorepo checkout', function (): void {
    expect((new ThemeBusinessHealthCheck)->missingScreenshotFiles())->toBe([]);
});

it('finds the shipped screenshots when the package is installed under vendor', function (): void {
    $packageRoot = dirname(__DIR__, 2);
    $installed = sys_get_temp_dir() . '/capell-health-' . Str::random(8) . '/app/vendor/capell-app/theme-business';
    mkdir($installed . '/src/Health', 0777, true);
    symlink($packageRoot . '/docs', $installed . '/docs');

    // Load a copy of the check from the installed location, under its own
    // namespace, so __DIR__ is the vendor path an application would have.
    $namespace = 'InstalledLayout' . Str::random(8);
    file_put_contents(
        $installed . '/src/Health/ThemeBusinessHealthCheck.php',
        str_replace('namespace Capell\\ThemeBusiness\\Health;', 'namespace ' . $namespace . ';', (string) file_get_contents($packageRoot . '/src/Health/ThemeBusinessHealthCheck.php')),
    );
    require $installed . '/src/Health/ThemeBusinessHealthCheck.php';
    $class = $namespace . '\\ThemeBusinessHealthCheck';

    try {
        /** @var ThemeBusinessHealthCheck $check A namespaced copy of the same class. */
        $check = new $class;

        expect($check->missingScreenshotFiles())->toBe([]);
    } finally {
        unlink($installed . '/docs');
        (new Filesystem)->deleteDirectory(dirname($installed, 4));
    }
});
