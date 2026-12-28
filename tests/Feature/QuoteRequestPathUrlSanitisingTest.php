<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;

beforeEach(function (): void {
    View::addNamespace('capell-theme-business', dirname(__DIR__, 2) . '/resources/views');
    Blade::componentNamespace('Capell\\ThemeBusiness\\View\\Components', 'capell-theme-business');
    Blade::anonymousComponentPath(dirname(__DIR__, 2) . '/resources/views/components', 'capell-theme-business');
});

/*
|--------------------------------------------------------------------------
| CMS-authored quote URLs must never reach public HTML unsanitised
|--------------------------------------------------------------------------
|
| QuoteRequestPath's constructor resolves a provider-supplied `$quoteUrl`
| via PublicUrlSanitizer before components/quote-request-path.blade.php
| ever renders it into an `href`. A `javascript:` scheme must be rejected;
| a legitimate `https://` URL must survive.
*/

const BUSINESS_HOSTILE_URL = 'javascript:alert(1)';
const BUSINESS_LEGITIMATE_URL = 'https://capell.test/quote';

function renderBusinessQuoteRequestPath(string $quoteUrl): string
{
    return Blade::render('<x-capell-theme-business::quote-request-path phone-number="+441234567890" email-address="quotes@example.com" :quote-url="$quoteUrl" />', ['quoteUrl' => $quoteUrl]);
}

it('drops a javascript: scheme url from the rendered quote request path', function (): void {
    $html = renderBusinessQuoteRequestPath(BUSINESS_HOSTILE_URL);

    expect($html)
        ->not->toContain('javascript:')
        ->not->toContain('alert(1)');
});

it('keeps a legitimate https url in the rendered quote request path', function (): void {
    $html = renderBusinessQuoteRequestPath(BUSINESS_LEGITIMATE_URL);

    expect($html)->toContain('href="' . BUSINESS_LEGITIMATE_URL . '"');
});
