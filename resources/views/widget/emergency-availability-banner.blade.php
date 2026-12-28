{{-- The rules (hours, time zone, telephone number, what is left out) live in the AvailabilityStrip class component. --}}
<x-capell-theme-business::availability-strip
    :widget="$widget"
    :container-key="(string) ($containerKey ?? '')"
    :occurrence="(int) ($occurrence ?? 1)"
/>
