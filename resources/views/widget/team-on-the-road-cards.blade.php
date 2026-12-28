@php
    use Capell\ThemeBusiness\Support\WidgetContent;

    /**
     * team-on-the-road-cards — the people who come to the door.
     *
     * Two variants, branched on the payload's `variant`: "default" (photo,
     * name, role, one line) and "credentials" (adds each person's own
     * qualifications). Without a photo the person's initials stand in.
     */
    $heading = WidgetContent::text($widget->getMeta('heading')) ?: __('capell-theme-business::sections.team.heading');
    $summary = WidgetContent::text($widget->getMeta('summary'));
    $variant = $widget->getMeta('variant', 'default');
    $members = collect(WidgetContent::rows($widget->getMeta('members'), 'name'))->take(20);
@endphp

@if ($members->isNotEmpty())
    <section
        id="team-on-the-road-cards"
        class="rco-shell rco-section rco-section--panel"
        data-widget="team-on-the-road-cards"
        data-variant="{{ $variant }}"
    >
        <div class="rco-section-inner">
            <div class="rco-section-head">
                <h2>{{ $heading }}</h2>

                @if ($summary !== '')
                    <p class="rco-section-summary">{{ $summary }}</p>
                @endif
            </div>

            <ul class="rco-team-grid">
                @foreach ($members as $member)
                    @php
                        $safeMemberPhoto = WidgetContent::picture(data_get($member, 'photoUpload'), data_get($member, 'photo'));
                    @endphp

                    <li class="rco-team-card">
                        @if ($safeMemberPhoto !== null)
                            <x-capell::image-source
                                :image="$safeMemberPhoto"
                                alt=""
                                width="160"
                                height="160"
                                loading="lazy"
                                decoding="async"
                                class="rco-team-photo"
                            />
                        @else
                            <span
                                class="rco-team-photo rco-team-initials"
                                aria-hidden="true"
                                >{{ WidgetContent::initials((string) data_get($member, 'name')) }}</span
                            >
                        @endif
                        <div class="rco-team-copy">
                            <h3>{{ data_get($member, 'name', '') }}</h3>

                            @if (filled(data_get($member, 'role')))
                                <p class="rco-team-role">{{ data_get($member, 'role') }}</p>
                            @endif

                            @if (filled(data_get($member, 'bio')))
                                <p class="rco-team-bio">{{ data_get($member, 'bio') }}</p>
                            @endif

                            @if ($variant === 'credentials' && filled(data_get($member, 'credentials')))
                                <ul class="rco-team-credentials">
                                    @foreach ((array) data_get($member, 'credentials', []) as $credential)
                                        <li>{{ $credential }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
