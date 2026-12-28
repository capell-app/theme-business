@props(['name'])

{{-- Plain line drawings on a 24 by 24 grid. Each one stands beside the words it goes with, so it is hidden from readers. --}}
<svg
    {{ $attributes->class(['rco-icon']) }}
    width="24"
    height="24"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="1.9"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
    focusable="false"
>
    @switch ($name)
        @case ('hours')
            <circle
                cx="12"
                cy="12"
                r="8.5"
            />
            <path d="M12 7.2V12l3.2 2" />
            @break
        @case ('response')
            <path d="M3 7.5h10v8.5H3zM13 10.5h4l3.5 3v2.5H13z" />
            <circle
                cx="7.5"
                cy="17"
                r="1.8"
            />
            <circle
                cx="16.5"
                cy="17"
                r="1.8"
            />
            @break
        @case ('price')
            <path d="M12.2 3.5H20v7.8l-8.7 8.7-7.8-7.8z" />
            <circle
                cx="16"
                cy="8"
                r="1.3"
            />
            @break
        @case ('guarantee')
            <path
                d="M12 3.2l7.5 2.7v5.6c0 4.6-3.1 7.8-7.5 9.3-4.4-1.5-7.5-4.7-7.5-9.3V5.9z"
            />
            <path d="M8.6 12l2.4 2.4 4.4-4.6" />
            @break
        @case ('insurance')
            <path d="M6 3.5h9l3.5 3.5v13.5H6z" />
            <path d="M9 9.5h4M9 13h6M9 16.5h6" />
            @break
        @case ('phone')
            <path
                d="M6.2 3.8h3l1.5 4-2 1.5a11.5 11.5 0 0 0 5.2 5.2l1.5-2 4 1.5v3c0 1.2-1 2.1-2.2 2C10.2 18.4 5.6 13.8 4.2 6c-.1-1.2.8-2.2 2-2.2z"
            />
            @break
        @default
            <path
                d="M12 21s-6.5-5.6-6.5-10.9a6.5 6.5 0 0 1 13 0C18.5 15.4 12 21 12 21z"
            />
            <circle
                cx="12"
                cy="10"
                r="2.3"
            />
    @endswitch
</svg>
