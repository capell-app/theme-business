<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\Support;

use Capell\Frontend\Facades\Frontend;
use Capell\LayoutBuilder\Models\Widget;
use Capell\LayoutBuilder\Support\CapellLayoutManager;
use Capell\LayoutBuilder\Support\LayoutContainerVisibility;
use Capell\LayoutBuilder\Support\LayoutWidgetData;
use Generator;

/** The sections of the page being drawn, in reading order. Reads only what was loaded to draw it. */
final class PageSections
{
    /** @return Generator<int, array{array{string, string, int}, Widget|null}> container, key and occurrence, with the section */
    public static function placed(): Generator
    {
        foreach (LayoutContainerVisibility::visible(Frontend::layout()?->containers) as $container => $content) {
            foreach (LayoutWidgetData::normalizeMany(is_array($content) ? $content['widgets'] ?? [] : []) as $placed) {
                $place = [(string) $container, (string) LayoutWidgetData::key($placed), LayoutWidgetData::occurrence($placed)];

                yield [$place, CapellLayoutManager::getStoredContainerWidget(...$place)];
            }
        }
    }
}
