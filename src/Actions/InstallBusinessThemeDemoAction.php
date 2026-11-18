<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\Actions;

use Capell\FoundationTheme\Contracts\InstallsThemeDemo;
use Capell\FoundationTheme\Data\ThemeDemoInstallData;
use Capell\FoundationTheme\Support\Demo\ThemeDemoPageInstaller;
use Capell\ThemeBusiness\Support\Demo\BusinessDemoContent;
use Lorisleiva\Actions\Concerns\AsFake;
use Lorisleiva\Actions\Concerns\AsObject;

final class InstallBusinessThemeDemoAction implements InstallsThemeDemo
{
    use AsFake;
    use AsObject;

    public function handle(ThemeDemoInstallData $data): int
    {
        return ThemeDemoPageInstaller::run($data, 'business', 'Trades and Local Services', new BusinessDemoContent);
    }
}
