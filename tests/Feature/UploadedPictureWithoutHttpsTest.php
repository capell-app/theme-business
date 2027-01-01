<?php

declare(strict_types=1);

use Capell\ThemeBusiness\Support\WidgetContent;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

// Outcome: a visitor of a site without https sees the picture an editor uploaded, as on a site with it.
it('draws an uploaded picture with and without https', function (string $site): void {
    config()->set('app.url', $site);
    URL::forceRootUrl($site);
    Storage::fake('public', ['url' => $site . '/storage']);

    $html = Blade::render('<x-capell::image-source :image="$image" alt="Roof" width="800" height="450" />', ['image' => WidgetContent::picture('theme-business/roof.webp', null)]);

    expect($html)->toContain('<img')->toContain('/storage/theme-business/roof.webp');
})->with(['http://site.test', 'https://site.test']);
