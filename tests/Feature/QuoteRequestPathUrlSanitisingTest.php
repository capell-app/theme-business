<?php

declare(strict_types=1);

use Capell\ThemeBusiness\View\Components\QuoteRequestPath;
use Illuminate\Support\Facades\View;

beforeEach(function (): void {
    View::addNamespace('capell-theme-business', dirname(__DIR__, 2) . '/resources/views');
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
    $component = new QuoteRequestPath(
        phoneNumber: '+441234567890',
        emailAddress: 'quotes@example.com',
        quoteUrl: $quoteUrl,
    );

    return $component->render()->with([
        'path' => $component->path,
        'quoteUrl' => $component->quoteUrl,
        'phoneNumber' => $component->phoneNumber,
        'emailAddress' => $component->emailAddress,
    ])->render();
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
