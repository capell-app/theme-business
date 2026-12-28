<?php

declare(strict_types=1);

use Capell\Core\Facades\CapellCore;
use Capell\ThemeBusiness\Support\BlogAvailability;
use Capell\ThemeBusiness\Support\BookingsAvailability;
use Capell\ThemeBusiness\Support\FormBuilderAvailability;
use Capell\ThemeBusiness\View\Components\QuoteRequestPath;

/**
 * Provider-resolved optional-integration fallbacks (Wave 5 spec step 4):
 * form-builder falls back to a mailto card, bookings falls back to a phone
 * CTA, blog falls back to hiding the rail — each resolved from real PHP
 * (never `CapellCore::isPackageInstalled()` inside a public `@php` Blade
 * block; see `AssertsPublicThemeOutputSafety`'s `@php` policy).
 */
beforeEach(function (): void {
    CapellCore::clearPackages();
});

afterEach(function (): void {
    CapellCore::clearPackages();
});

function registerThemeBusinessOptionalPackage(string $packageName, string $packageDirectory): void
{
    CapellCore::registerPackage(
        $packageName,
        path: realpath(__DIR__ . '/../../../' . $packageDirectory) ?: null,
    );
}

it('reports form-builder unavailable when the package is not discoverable', function (): void {
    expect(FormBuilderAvailability::check())->toBeFalse();
});

it('reports form-builder available once the package is discoverable', function (): void {
    registerThemeBusinessOptionalPackage('capell-app/form-builder', 'form-builder');

    expect(FormBuilderAvailability::check())->toBeTrue();
});

it('reports bookings unavailable when the package is not discoverable', function (): void {
    expect(BookingsAvailability::check())->toBeFalse();
});

it('reports bookings available once the package is discoverable', function (): void {
    registerThemeBusinessOptionalPackage('capell-app/bookings', 'bookings');

    expect(BookingsAvailability::check())->toBeTrue();
});

it('reports blog unavailable when the package is not discoverable', function (): void {
    expect(BlogAvailability::check())->toBeFalse();
});

it('resolves the quote-request path to mailto when neither optional package is discoverable', function (): void {
    $component = new QuoteRequestPath(phoneNumber: '0808 157 0192', emailAddress: 'quotes@example.test', quoteUrl: '/quote');

    expect($component->path)->toBe('mailto');
});

it('resolves the quote-request path to bookings when only bookings is discoverable', function (): void {
    registerThemeBusinessOptionalPackage('capell-app/bookings', 'bookings');

    $component = new QuoteRequestPath(phoneNumber: '0808 157 0192', emailAddress: 'quotes@example.test', quoteUrl: '/quote');

    expect($component->path)->toBe('bookings');
});

it('resolves the quote-request path to form when form-builder is discoverable, even alongside bookings', function (): void {
    registerThemeBusinessOptionalPackage('capell-app/bookings', 'bookings');
    registerThemeBusinessOptionalPackage('capell-app/form-builder', 'form-builder');

    $component = new QuoteRequestPath(phoneNumber: '0808 157 0192', emailAddress: 'quotes@example.test', quoteUrl: '/quote');

    expect($component->path)->toBe('form');
});
