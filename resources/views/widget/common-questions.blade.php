@php
    use Capell\ThemeBusiness\Support\WidgetContent;

    /**
     * common-questions — what people ask before they call. Each answer opens
     * by itself, with the browser's own disclosure and no script.
     */
    $heading = WidgetContent::text($widget->getMeta('heading')) ?: __('capell-theme-business::sections.questions.heading');
    $summary = WidgetContent::text($widget->getMeta('summary'));
    $questions = collect(WidgetContent::rows($widget->getMeta('questions'), 'question'))
        ->filter(static fn (array $entry): bool => filled($entry['answer'] ?? null))
        ->take(30);
@endphp

@if ($questions->isNotEmpty())
    <section
        id="common-questions"
        class="rco-shell rco-section"
        data-widget="common-questions"
    >
        <div class="rco-section-inner rco-section-inner--split">
            <div class="rco-section-head">
                <h2>{{ $heading }}</h2>

                @if ($summary !== '')
                    <p class="rco-section-summary">{{ $summary }}</p>
                @endif
            </div>

            <div class="rco-questions">
                @foreach ($questions as $entry)
                    <details class="rco-question">
                        <summary>{{ $entry['question'] }}</summary>
                        <p>{{ $entry['answer'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
@endif
