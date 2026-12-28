@props(['score'])

{{-- Five stars, filled as far as the rating goes. The words beside or on them say the rating. --}}
<span
    {{ $attributes->class(['rco-stars']) }}
    style="--rco-stars-filled: {{ $score->percent() }}%"
    aria-hidden="true"
    >★★★★★</span
>
