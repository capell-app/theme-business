@props(['week'])

<dl class="rco-week">
    @foreach ($week as $row)
        <div>
            <dt>{{ $row['days'] }}</dt>
            <dd>
                {{ $row['hours'] !== '' ? $row['hours'] : __('capell-theme-business::sections.availability.day_off') }}
            </dd>
        </div>
    @endforeach
</dl>
