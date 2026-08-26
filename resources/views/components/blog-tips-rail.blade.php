{{--
    Renders nothing when the optional blog package is not installed or
    there are no items — decided by
    `Capell\ThemeBusiness\View\Components\BlogTipsRail`'s constructor,
    never by this Blade file.
--}}
@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;
@endphp

@if ($available)
    <div class="rco-blog-rail">
        <h3>{{ $heading }}</h3>
        <ul class="rco-blog-rail-list">
            @foreach ($items as $item)
                @php
                    $safeTipUrl = PublicUrlSanitizer::sanitize(data_get($item, 'url', '#')) ?? '#';
                @endphp

                <li>
                    <a href="{{ $safeTipUrl }}">
                        {{ data_get($item, 'title', '') }}
                    </a>
                    <p>{{ data_get($item, 'summary', '') }}</p>
                </li>
            @endforeach
        </ul>
    </div>
@endif
