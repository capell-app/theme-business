<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\Support;

use Capell\Core\Facades\CapellCore;
use Capell\Core\Support\Security\PublicUrlSanitizer;
use Illuminate\Support\Facades\Storage;

/** Reads what an owner filled in: words are trimmed, and anything else counts as empty. */
final class WidgetContent
{
    /** Where pictures uploaded in this theme's sections are kept. */
    public const string DISK = 'public';

    public static function text(mixed $value): string
    {
        return is_string($value) || is_int($value) || is_float($value) ? trim((string) $value) : '';
    }

    /**
     * The entries of a list that have at least one of these words.
     *
     * @return list<array<array-key, mixed>>
     */
    public static function rows(mixed $value, string ...$words): array
    {
        return array_values(array_filter(
            is_array($value) ? $value : [],
            static fn (mixed $row): bool => is_array($row)
                && array_filter($words, static fn (string $word): bool => self::text($row[$word] ?? null) !== '') !== [],
        ));
    }

    /** The address of a picture uploaded for this entry, else the address that was typed or seeded. */
    public static function picture(mixed $upload, mixed $address): ?string
    {
        $path = self::text($upload);

        return PublicUrlSanitizer::sanitize($path === '' ? $address : self::uploaded($path));
    }

    /** Up to two letters that stand for a person without a photograph. */
    public static function initials(string $name): string
    {
        $words = preg_split('/\s+/u', trim($name), flags: PREG_SPLIT_NO_EMPTY) ?: [];
        $chosen = count($words) > 1 ? [$words[0], $words[array_key_last($words)]] : $words;

        return implode('', array_map(static fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)), $chosen));
    }

    /** The form the owner chose, by its handle. Empty when none was chosen, or nothing on this site can draw one. */
    public static function form(mixed $handle): string
    {
        return CapellCore::isPackageAvailable('capell-app/form-builder') ? self::text($handle) : '';
    }

    /** Without the site's own address in front: Core refuses a full one on a site without https. */
    private static function uploaded(string $path): string
    {
        $address = Storage::disk(self::DISK)->url($path);
        $site = rtrim(url('/'), '/') . '/';

        return str_starts_with($address, $site) ? '/' . substr($address, strlen($site)) : $address;
    }
}
