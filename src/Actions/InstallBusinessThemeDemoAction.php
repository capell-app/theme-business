<?php

declare(strict_types=1);

namespace Capell\ThemeStudio\Business\Actions;

use Capell\FoundationTheme\Contracts\InstallsThemeDemo;
use Capell\FoundationTheme\Data\ThemeDemoInstallData;
use Capell\FoundationTheme\Support\Demo\ThemeDemoPageInstaller;
use Capell\ThemeStudio\Business\Support\Demo\BusinessDemoContent;
use Lorisleiva\Actions\Concerns\AsObject;

final class InstallBusinessThemeDemoAction implements InstallsThemeDemo
{
    use AsObject;

    public function handle(ThemeDemoInstallData $data): int
    {
        return ThemeDemoPageInstaller::run($data, 'business', 'Business', new BusinessDemoContent);
    }
}
