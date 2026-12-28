<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\Support\Demo;

use Capell\Core\Enums\LayoutEnum;
use Capell\Core\Enums\PageTypeEnum;
use Capell\FoundationTheme\Contracts\ProvidesThemeDemoContent;
use Capell\FoundationTheme\Enums\FoundationSectionWidgetComponentEnum;
use Capell\FoundationTheme\Support\Demo\ThemeDemoMedia;
use Capell\FoundationTheme\Support\Demo\ThemeDemoPageDefinition;
use Capell\ThemeBusiness\Enums\WidgetComponentEnum;

/**
 * Complete, vertical-authentic demo content for the Business theme: a
 * fictional plumbing-and-electrical local-service business, "Rapid Response
 * Plumbing & Electrical", consistent across all seven Foundation surfaces and
 * a page for each of its services (see BusinessDemoServices).
 *
 * Business is layout-native (see BusinessThemeServiceProvider): it registers
 * no ThemeRenderer or section renderers, so every surface renders through
 * the shared `x-capell::layout` + layout-builder container pipeline. Each
 * surface below seeds a `containers` payload (a 'main' container carrying
 * the shared `page-content` widget plus one bespoke Business widget instance
 * per signature section that surface's {@see sectionCopy()} carries) plus
 * the matching `widgets` blueprint `ThemeDemoPageInstaller` dispatches
 * through `Capell\LayoutBuilder\Support\Creator\WidgetCreator` before writing
 * the containers onto the page's Layout, mirroring
 * `PlatformDemoContent`'s exact wiring shape.
 */
final class BusinessDemoContent implements ProvidesThemeDemoContent
{
    private const string BRAND = 'Rapid Response Plumbing & Electrical';

    private const string PHONE_NUMBER = '0808 157 0192';

    private const string EMAIL_ADDRESS = 'quotes@rapidresponse-plumbing.example';

    private const string ADDRESS = "Unit 4, Canal Yard\nMill Lane, Riverside RS1 4DP";

    private const string FORM_HANDLE = 'business-quote';

    /** Two of the pictures are under CC BY 2.0, which asks for this credit, with the licence's address, on the pages that show them. */
    private const string PICTURE_CREDIT = 'Photographs of the copper pipes: Kevin L Neff and Tony Webster, CC BY 2.0, https://creativecommons.org/licenses/by/2.0/';

    /** @var list<array{name: string, postcode: string}> */
    private const array AREAS = [
        ['name' => 'Riverside', 'postcode' => 'RS1'],
        ['name' => 'Maple Heights', 'postcode' => 'MH4'],
        ['name' => 'Old Town', 'postcode' => 'OT2'],
        ['name' => 'Harborview', 'postcode' => 'HV6'],
        ['name' => 'Fenwick Park', 'postcode' => 'FP3'],
        ['name' => 'Northgate', 'postcode' => 'NG9'],
    ];

    /**
     * Bespoke Business section types that {@see sectionCopy()} may contain
     * and that this class turns into real, seeded
     * widget instances. Opening hours is Foundation's section.
     *
     * @var array<string, WidgetComponentEnum|FoundationSectionWidgetComponentEnum>
     */
    private const array BESPOKE_SECTION_WIDGETS = [
        'hero' => WidgetComponentEnum::Hero,
        'emergency-availability-banner' => WidgetComponentEnum::EmergencyAvailabilityBanner,
        'service-area-map-grid' => WidgetComponentEnum::ServiceAreaMapGrid,
        'before-after-comparison' => WidgetComponentEnum::BeforeAfterComparison,
        'quote-path-stepper' => WidgetComponentEnum::QuotePathStepper,
        'accreditation-insurance-strips' => WidgetComponentEnum::AccreditationInsuranceStrips,
        'review-proof-wall' => WidgetComponentEnum::ReviewProofWall,
        'pricing-guide-table' => WidgetComponentEnum::PricingGuideTable,
        'team-on-the-road-cards' => WidgetComponentEnum::TeamOnTheRoadCards,
        'common-questions' => WidgetComponentEnum::CommonQuestions,
        'opening-hours' => FoundationSectionWidgetComponentEnum::OpeningHours,
    ];

    /**
     * What each section is called in the editor's list of sections.
     *
     * @var array<string, string>
     */
    private const array SECTION_NAMES = [
        'hero' => 'Quote hero',
        'emergency-availability-banner' => 'Opening hours and promises',
        'service-area-map-grid' => 'Areas we cover',
        'before-after-comparison' => 'Before and after',
        'quote-path-stepper' => 'How to get a quote',
        'accreditation-insurance-strips' => 'Accreditations and insurance',
        'review-proof-wall' => 'Customer reviews',
        'pricing-guide-table' => 'Price guide',
        'team-on-the-road-cards' => 'Meet the team',
        'common-questions' => 'Questions people ask',
        'opening-hours' => 'Opening hours',
    ];

    /** Weekdays and Saturday mornings; the strip works "open now" out from these. */
    private const array HOURS = [
        ['days' => ['mon', 'tue', 'wed', 'thu', 'fri'], 'opens' => '7:30', 'closes' => '18:00'],
        ['days' => ['sat'], 'opens' => '8:00', 'closes' => '13:00'],
    ];

    /**
     * @return array<int, ThemeDemoPageDefinition>
     */
    public function definitions(string $themeKey, string $themeName, string $baseUrl): array
    {
        $media = ThemeDemoMedia::groupedForTheme($themeKey);

        return [
            $this->homepage($themeKey, $media),
            $this->directory($themeKey, $media),
            $this->detail($themeKey, $media),
            $this->contact($themeKey, $media),
            $this->empty($themeKey, $media),
            $this->notFound($themeKey, $media),
            $this->cta($themeKey, $media),
            ...array_map($this->service(...), array_keys(BusinessDemoServices::ALL)),
        ];
    }

    /**
     * The real, per-surface section copy this demo seeds, keyed by
     * `surface`, in the order it renders as bespoke widgets (via
     * {@see bespokeSectionsForSurface()}).
     *
     * @return list<array<string, mixed>>
     */
    public function sectionCopy(string $surface): array
    {
        $themeKey = 'business';
        $media = ThemeDemoMedia::groupedForTheme($themeKey);

        return match ($surface) {
            'homepage' => [
                $this->heroSection(media: $media),
                $this->availabilitySection(),
                $this->pricingSection(
                    heading: 'What we fix, and what it costs',
                    summary: 'Guide prices with labour and VAT included. You get a fixed price before we start.',
                    variant: 'tiles',
                    media: $media,
                ),
                $this->reviewSection(
                    heading: 'What local customers say',
                    summary: '',
                    variant: 'featured',
                    withScore: true,
                ),
                $this->beforeAfterSection(
                    heading: 'Before and after',
                    summary: 'Drag the handle to compare.',
                    media: $media,
                ),
                $this->quotePathSection(
                    heading: 'How a quote works',
                    summary: 'You know the price before anyone picks up a tool.',
                    variant: 'horizontal',
                    withContact: false,
                ),
                $this->serviceAreaSection(variant: 'postcode'),
                $this->teamSection(
                    heading: 'Who comes to your door',
                    summary: 'We tell you who is coming and when they set off.',
                ),
                $this->accreditationSection(),
                $this->questionsSection(),
                $this->closingSection(),
            ],
            'directory' => [
                $this->pageHeroSection(
                    heading: 'Services and prices',
                    summary: 'Guide prices for the jobs we are asked for most, with labour and VAT included. You get a fixed price before we start.',
                    backLabel: 'Home',
                    backUrl: '/theme-business',
                ),
                $this->pricingSection(heading: 'Guide prices by job', summary: '', variant: 'tiles', media: $media, withListLink: false),
                $this->serviceAreaSection(variant: 'postcode'),
                $this->reviewSection(heading: 'What local customers say', summary: '', variant: 'featured'),
                $this->accreditationSection(variant: 'detailed'),
                $this->closingSection(),
            ],
            'detail' => [
                $this->pageHeroSection(
                    heading: 'A burst pipe under the sink, fixed before lunch',
                    summary: 'How one Tuesday morning call went, from the first ring to a dry floor.',
                    backLabel: 'Burst and leaking pipes',
                    backUrl: BusinessDemoServices::url('burst-pipes'),
                    pictureUrl: $media['cta'][0] ?? null,
                    pictureAlt: 'The valves, copper pipes and waste under a sink',
                ),
                $this->reviewSection(
                    heading: 'What the customer said',
                    summary: '',
                    variant: 'featured',
                    by: 'Priya N.',
                ),
                $this->teamSection(
                    heading: 'Who did the job',
                    summary: '',
                    variant: 'credentials',
                    only: 'Aisha Bello',
                ),
                $this->pricingSection(heading: 'Other jobs we do', summary: '', variant: 'tiles', media: $media, except: 'burst-pipes', limit: 3),
                $this->closingSection(),
            ],
            'contact' => [
                $this->pageHeroSection(
                    heading: 'Get a quote',
                    summary: 'Tell us what needs fixing. We ring back with a price, usually within the hour.',
                    backLabel: 'Home',
                    backUrl: '/theme-business',
                    primaryUrl: null,
                    withPhone: false,
                ),
                [
                    ...$this->quotePathSection(heading: 'What happens next', summary: '', variant: 'form'),
                    'form_handle' => self::FORM_HANDLE,
                    'quoteUrl' => null,
                ],
                [
                    'type' => 'opening-hours',
                    'heading' => 'Opening hours',
                    'rows' => [
                        ['day' => 'Monday to Friday', 'hours' => '7:30 to 18:00'],
                        ['day' => 'Saturday', 'hours' => '8:00 to 13:00'],
                        ['day' => 'Sunday', 'hours' => 'Closed'],
                    ],
                    'note' => 'Emergencies are answered day and night, on Sundays too.',
                    'notesHeading' => 'Where we are',
                    'notes' => [
                        ['title' => 'The workshop', 'description' => 'Unit 4, Canal Yard, Mill Lane, Riverside RS1 4DP. Ring before you come: we are often out on a job.'],
                        ['title' => 'Where we work', 'description' => implode(', ', array_column(self::AREAS, 'name')) . '.'],
                    ],
                ],
                $this->accreditationSection(),
            ],
            'empty' => [
                $this->pageHeroSection(
                    heading: 'Nobody is free in that area today',
                    summary: 'Ring us and we will find the first free slot, or send the form and we call you back.',
                    backLabel: 'Services and prices',
                    backUrl: '/theme-business-directory',
                ),
                $this->serviceAreaSection(summary: 'We work in these places every week.'),
            ],
            // This page also stands for other faults, each with its own title and words. So it opens with those, not a hero.
            'not-found' => [
                $this->availabilitySection(variant: 'compact'),
                $this->pricingSection(heading: 'What we fix, and what it costs', summary: '', variant: 'tiles', media: $media, limit: 3),
                $this->closingSection(),
            ],
            'cta' => [
                $this->pageHeroSection(
                    heading: 'Get a same-day quote',
                    summary: 'Most customers get a firm price on the phone in under five minutes.',
                    backLabel: 'Home',
                    backUrl: '/theme-business',
                    pictureUrl: $media['hero'][0] ?? null,
                    pictureAlt: 'A pipe wrench on weathered boards',
                ),
                $this->quotePathSection(
                    heading: 'How a quote works',
                    summary: 'You know the price before anyone picks up a tool.',
                    variant: 'horizontal',
                    withContact: false,
                ),
                $this->reviewSection(
                    heading: 'What local customers say',
                    summary: '',
                    variant: 'featured',
                ),
                $this->closingSection(),
            ],
            default => $this->serviceSections($surface, $media),
        };
    }

    /**
     * @param  array<string, list<string>>  $media
     * @return array<string, string> the address of each picture by its file name
     */
    private static function pictures(array $media): array
    {
        $pictures = [];

        foreach (array_merge(...array_values($media)) as $url) {
            $pictures[pathinfo($url, PATHINFO_FILENAME)] = $url;
        }

        return $pictures;
    }

    /**
     * @param  array{hero: list<string>, listing: list<string>, detail: list<string>, proof: list<string>, contact: list<string>, cta: list<string>}  $media
     */
    private function homepage(string $themeKey, array $media): ThemeDemoPageDefinition
    {
        return new ThemeDemoPageDefinition(
            surface: 'homepage',
            name: self::BRAND . ' Home',
            title: self::BRAND,
            slug: 'theme-' . $themeKey,
            content: '',
            renderData: [
                'summary' => 'Rapid Response Plumbing & Electrical fixes burst pipes, wiring faults and broken boilers across Riverside and the areas around it.',
                'navigation' => $this->navigation(),
                'footer' => $this->footer(),
            ],
            type: PageTypeEnum::Home,
            layout: LayoutEnum::Home,
            containers: $this->containers('homepage'),
            widgets: $this->widgets('homepage'),
        );
    }

    /**
     * @param  array{hero: list<string>, listing: list<string>, detail: list<string>, proof: list<string>, contact: list<string>, cta: list<string>}  $media
     */
    private function directory(string $themeKey, array $media): ThemeDemoPageDefinition
    {
        return new ThemeDemoPageDefinition(
            surface: 'directory',
            name: self::BRAND . ' Service Areas',
            title: 'Services and prices',
            slug: 'theme-' . $themeKey . '-directory',
            content: '',
            renderData: [
                'summary' => 'The areas Rapid Response Plumbing & Electrical covers, with typical prices by job.',
                'navigation' => $this->navigation(),
                'footer' => $this->footer(),
            ],
            layout: LayoutEnum::Results,
            containers: $this->containers('directory'),
            widgets: $this->widgets('directory'),
        );
    }

    /**
     * @param  array{hero: list<string>, listing: list<string>, detail: list<string>, proof: list<string>, contact: list<string>, cta: list<string>}  $media
     */
    private function detail(string $themeKey, array $media): ThemeDemoPageDefinition
    {
        return new ThemeDemoPageDefinition(
            surface: 'detail',
            name: self::BRAND . ' Job Story',
            title: 'A burst pipe under the sink, fixed before lunch',
            slug: 'theme-' . $themeKey . '-detail',
            content: implode('', [
                '<h2>8:00: the call</h2><p>A homeowner on Maple Street found water spreading from the cupboard under the kitchen sink. We told them where to look for the stopcock, and the water was off before we hung up.</p>',
                '<h2>8:40: at the door</h2><p>The joint on the cold feed had split. It was easy to reach, so the price was agreed there and then: £120, parts included.</p>',
                '<h2>11:30: dry and tested</h2><p>A new joint, a new shut-off valve and a pressure test. We left a fan running in the cupboard and collected it two days later.</p>',
            ]),
            renderData: [
                'page_image' => 'local-services/contact-1',
                'summary' => 'How a Rapid Response Plumbing & Electrical technician fixed an emergency burst pipe on Maple Street the same morning it was reported.',
                'navigation' => $this->navigation(),
                'footer' => $this->footer(),
            ],
            containers: $this->containers('detail'),
            widgets: $this->widgets('detail'),
        );
    }

    /**
     * @param  array{hero: list<string>, listing: list<string>, detail: list<string>, proof: list<string>, contact: list<string>, cta: list<string>}  $media
     */
    private function contact(string $themeKey, array $media): ThemeDemoPageDefinition
    {
        return new ThemeDemoPageDefinition(
            surface: 'contact',
            name: self::BRAND . ' Request A Quote',
            title: 'Get a quote',
            slug: 'theme-' . $themeKey . '-contact',
            content: '',
            renderData: [
                'summary' => 'Request a quote from Rapid Response Plumbing & Electrical and hear back from a real technician within the hour.',
                'sections' => [$this->formSection()],
                'navigation' => $this->navigation(),
                'footer' => $this->footer(),
            ],
            layout: LayoutEnum::System,
            containers: $this->containers('contact'),
            widgets: $this->widgets('contact'),
        );
    }

    /**
     * @param  array{hero: list<string>, listing: list<string>, detail: list<string>, proof: list<string>, contact: list<string>, cta: list<string>}  $media
     */
    private function empty(string $themeKey, array $media): ThemeDemoPageDefinition
    {
        return new ThemeDemoPageDefinition(
            surface: 'empty',
            name: self::BRAND . ' No Availability',
            title: 'Nobody is free in that area today',
            slug: 'theme-' . $themeKey . '-empty',
            content: '',
            renderData: [
                'summary' => 'No technicians are free in that area right now, but Rapid Response Plumbing & Electrical can still call you back.',
                'navigation' => $this->navigation(),
                'footer' => $this->footer(),
            ],
            containers: $this->containers('empty'),
            widgets: $this->widgets('empty'),
        );
    }

    /**
     * @param  array{hero: list<string>, listing: list<string>, detail: list<string>, proof: list<string>, contact: list<string>, cta: list<string>}  $media
     */
    private function notFound(string $themeKey, array $media): ThemeDemoPageDefinition
    {
        return new ThemeDemoPageDefinition(
            surface: 'not-found',
            name: self::BRAND . ' 404',
            title: 'We cannot find that page',
            slug: 'theme-' . $themeKey . '-404',
            content: sprintf('<p>%s</p>', e('It may have moved, or the address has a typing error. Call us on ' . self::PHONE_NUMBER . ' and we will help.')),
            renderData: [
                'summary' => 'That page has moved or never existed. Call Rapid Response Plumbing & Electrical instead.',
                'navigation' => $this->navigation(),
                'footer' => $this->footer(),
            ],
            type: PageTypeEnum::NotFound,
            layout: LayoutEnum::System,
            containers: $this->containers('not-found'),
            widgets: $this->widgets('not-found'),
        );
    }

    /**
     * @param  array{hero: list<string>, listing: list<string>, detail: list<string>, proof: list<string>, contact: list<string>, cta: list<string>}  $media
     */
    private function cta(string $themeKey, array $media): ThemeDemoPageDefinition
    {
        return new ThemeDemoPageDefinition(
            surface: 'cta',
            name: self::BRAND . ' Get A Quote',
            title: 'Get a same-day quote',
            slug: 'theme-' . $themeKey . '-cta',
            content: '',
            renderData: [
                'summary' => 'Get a same-day quote from Rapid Response Plumbing & Electrical. Most customers get a firm price in under five minutes.',
                'navigation' => $this->navigation(),
                'footer' => $this->footer(),
            ],
            containers: $this->containers('cta'),
            widgets: $this->widgets('cta'),
        );
    }

    private function service(string $key): ThemeDemoPageDefinition
    {
        $service = BusinessDemoServices::ALL[$key];

        return new ThemeDemoPageDefinition(
            surface: $key,
            name: self::BRAND . ' ' . $service['title'],
            title: $service['title'],
            slug: ltrim(BusinessDemoServices::url($key), '/'),
            content: $service['content'],
            renderData: [
                'summary' => $service['summary'],
                'page_image' => 'local-services/' . $service['textPicture'],
                'navigation' => $this->navigation(),
                'footer' => $this->footer(),
            ],
            containers: $this->containers($key),
            widgets: $this->widgets($key),
        );
    }

    /**
     * What a visitor asks about one job, in that order: what it is, what it costs, who says so, and how to book it.
     *
     * @param  array{hero: list<string>, listing: list<string>, detail: list<string>, proof: list<string>, contact: list<string>, cta: list<string>}  $media
     * @return list<array<string, mixed>>
     */
    private function serviceSections(string $key, array $media): array
    {
        $service = BusinessDemoServices::ALL[$key] ?? null;

        if ($service === null) {
            return [];
        }

        return [
            $this->pageHeroSection(
                heading: $service['title'],
                summary: $service['summary'],
                backLabel: 'Services and prices',
                backUrl: '/theme-business-directory',
                pictureUrl: self::pictures($media)[$service['picture']] ?? null,
                pictureAlt: $service['pictureAlt'],
            ),
            [
                'type' => 'pricing-guide-table',
                'heading' => 'What it costs',
                'summary' => 'Labour and VAT included. You get a fixed price before we start.',
                'variant' => 'default',
                'rows' => $service['prices'],
            ],
            $this->reviewSection(heading: 'What a customer said', summary: '', variant: 'featured', by: $service['reviewBy']),
            ['type' => 'common-questions', 'heading' => 'Questions people ask', 'questions' => $service['questions']],
            $this->pricingSection(heading: 'Other jobs we do', summary: '', variant: 'tiles', media: $media, except: $key, limit: 3),
            $this->closingSection(),
        ];
    }

    /** @return array<string, mixed> */
    private function pageHeroSection(
        string $heading,
        string $summary,
        string $backLabel,
        string $backUrl,
        ?string $pictureUrl = null,
        string $pictureAlt = '',
        string $primaryLabel = 'Get a quote',
        ?string $primaryUrl = '/theme-business-contact',
        bool $withPhone = true,
    ): array {
        return [
            'type' => 'hero',
            'heading' => $heading,
            'summary' => $summary,
            'backLabel' => $backLabel,
            'backUrl' => $backUrl,
            ...$primaryUrl === null ? [] : ['primaryLabel' => $primaryLabel, 'primaryUrl' => $primaryUrl],
            ...$withPhone ? ['phoneNumber' => self::PHONE_NUMBER] : [],
            ...$pictureUrl === null ? [] : ['mediaUrl' => $pictureUrl, 'mediaAlt' => $pictureAlt],
        ];
    }

    /**
     * The form on the contact page. It is made only where Form Builder is installed.
     *
     * @return array<string, mixed>
     */
    private function formSection(): array
    {
        return [
            'type' => 'form',
            'form_handle' => self::FORM_HANDLE,
            'form_name' => 'Tell us about the job',
            'form_description' => 'The quote costs nothing, and you can say no.',
            'success_message' => 'Thank you. We have your message and will ring you back, usually within the hour.',
            'fields' => [
                ['name' => 'name', 'label' => 'Your name', 'type' => 'text', 'required' => true, 'autocomplete' => 'name'],
                ['name' => 'phone', 'label' => 'Phone number', 'type' => 'text', 'required' => true, 'autocomplete' => 'tel'],
                ['name' => 'postcode', 'label' => 'Postcode', 'type' => 'text', 'required' => true, 'autocomplete' => 'postal-code'],
                ['name' => 'message', 'label' => 'What needs fixing?', 'type' => 'textarea', 'required' => true],
            ],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function containers(string $surface): array
    {
        $widgets = [];

        $afterHero = false;

        foreach ($this->bespokeSectionsInReadingOrder($surface) as $bespokeSection) {
            if ($bespokeSection === 'page-content') {
                $widgets[] = $afterHero
                    ? ['widget_key' => 'page-content', 'occurrence' => 1, 'meta' => ['page_content' => ['content']]]
                    : ['widget_key' => 'page-content', 'occurrence' => 1];

                continue;
            }

            $afterHero = ($bespokeSection['meta']['type'] ?? null) === 'hero';
            $widgets[] = ['widget_key' => $bespokeSection['key'], 'occurrence' => 1];
        }

        return [
            'header' => [
                'meta' => ['navigation' => $this->navigation()],
                'widgets' => [],
            ],
            'main' => [
                'meta' => ['html_class' => 'rco-shell'],
                'widgets' => $widgets,
            ],
            'footer' => [
                'meta' => ['footer' => $this->footer()],
                'widgets' => [],
            ],
        ];
    }

    /**
     * @return list<array{method: string, args?: array<array-key, mixed>}>
     */
    private function widgets(string $surface): array
    {
        $widgets = [];

        foreach ($this->bespokeSectionsInReadingOrder($surface) as $bespokeSection) {
            $widgets[] = $bespokeSection === 'page-content'
                ? ['method' => 'pageContentWidget']
                : [
                    'method' => 'bespokeContentWidget',
                    'args' => [
                        $bespokeSection['key'],
                        $bespokeSection['name'],
                        $bespokeSection['component'],
                        $bespokeSection['meta'],
                    ],
                ];
        }

        return $widgets;
    }

    /**
     * The page's widgets in reading order. The shared page-content widget
     * comes first, except after a hero: the hero owns the page's h1, so the
     * page-content widget that follows it prints its content without the
     * page title (see {@see containers()}).
     *
     * @return list<'page-content'|array{key: string, name: string, component: string, meta: array<string, mixed>}>
     */
    private function bespokeSectionsInReadingOrder(string $surface): array
    {
        $sections = $this->bespokeSectionsForSurface($surface);
        $leading = [];

        if (($sections[0]['meta']['type'] ?? null) === 'hero') {
            $leading[] = array_shift($sections);
        }

        return [...$leading, 'page-content', ...$sections];
    }

    /**
     * @return list<array{key: string, name: string, component: string, meta: array<string, mixed>}>
     */
    private function bespokeSectionsForSurface(string $surface): array
    {
        $bespokeSections = [];
        $occurrenceByType = [];

        foreach ($this->sectionCopy($surface) as $section) {
            $type = $section['type'] ?? null;

            if (! is_string($type) || ! array_key_exists($type, self::BESPOKE_SECTION_WIDGETS)) {
                continue;
            }

            $occurrenceByType[$type] = ($occurrenceByType[$type] ?? 0) + 1;
            $occurrence = $occurrenceByType[$type];
            $component = self::BESPOKE_SECTION_WIDGETS[$type];

            $bespokeSections[] = [
                'key' => sprintf('business-%s-%s-%d', $type, $surface, $occurrence),
                'name' => $this->sectionName($section, $surface),
                'component' => $component->value,
                'meta' => $section,
            ];
        }

        return $bespokeSections;
    }

    /**
     * The name an editor sees. The home page's sections have the plain name; on another page its own name follows.
     *
     * @param  array<string, mixed>  $section
     */
    private function sectionName(array $section, string $surface): string
    {
        $type = is_string($section['type'] ?? null) ? $section['type'] : '';
        $name = ($section['variant'] ?? null) === 'band' ? 'Get in touch' : (self::SECTION_NAMES[$type] ?? $type);

        return $surface === 'homepage' ? $name : sprintf('%s, %s page', $name, str_replace('-', ' ', $surface));
    }

    /**
     * @param  array{hero: list<string>, listing: list<string>, detail: list<string>, proof: list<string>, contact: list<string>, cta: list<string>}  $media
     * @return array<string, mixed>
     */
    private function heroSection(array $media): array
    {
        return [
            'type' => 'hero',
            'heading' => 'Plumbers and electricians for homes in Riverside',
            'summary' => 'Burst pipe, no hot water or no power? We are usually with you within the hour, and you get a fixed price before any work starts.',
            'primaryLabel' => 'Get a quote',
            'primaryUrl' => '/theme-business-contact',
            'phoneNumber' => self::PHONE_NUMBER,
            'ratingValue' => 4.8,
            'reviewCount' => 212,
            'reviewsUrl' => '/theme-business#review-proof-wall',
            'mediaUrl' => $media['contact'][0] ?? $media['listing'][0] ?? null,
            'mediaAlt' => 'A torch flame soldering a joint on a copper water pipe',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function availabilitySection(string $variant = 'default'): array
    {
        return [
            'type' => 'emergency-availability-banner',
            'variant' => $variant,
            'hours' => self::HOURS,
            'outOfHoursText' => 'Emergencies answered all night',
            'priceFact' => 'Fixed price',
            'priceFactDetail' => 'Agreed before work starts',
            'guaranteeFact' => '12-month guarantee',
            'guaranteeFactDetail' => 'On parts and labour',
            'insuranceFact' => 'Insured and registered',
            'insuranceFactDetail' => 'Cover up to £5 million',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function serviceAreaSection(string $heading = 'Areas we cover', string $summary = 'A van is usually with you the same day. Just outside? Ask us.', string $variant = 'default'): array
    {
        return [
            'type' => 'service-area-map-grid',
            'heading' => $heading,
            'summary' => $summary,
            'variant' => $variant,
            'businessName' => self::BRAND,
            'areas' => self::AREAS,
        ];
    }

    /**
     * @param  array{hero: list<string>, listing: list<string>, detail: list<string>, proof: list<string>, contact: list<string>, cta: list<string>}  $media
     * @return array<string, mixed>
     */
    private function beforeAfterSection(string $heading, string $summary, array $media): array
    {
        return [
            'type' => 'before-after-comparison',
            'heading' => $heading,
            'summary' => $summary,
            'variant' => 'default',
            'jobs' => [
                [
                    'title' => 'A seized basin tap',
                    'summary' => 'New cartridges in, the old valve freed, and full flow again in 40 minutes.',
                    'beforeImage' => $media['detail'][0] ?? null,
                    'afterImage' => $media['proof'][0] ?? null,
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function quotePathSection(string $heading, string $summary, string $variant = 'default', bool $withContact = true): array
    {
        return [
            'type' => 'quote-path-stepper',
            'heading' => $heading,
            'summary' => $summary,
            'variant' => $variant,
            ...$withContact ? [
                'phoneNumber' => self::PHONE_NUMBER,
                'emailAddress' => self::EMAIL_ADDRESS,
                'quoteUrl' => '/theme-business-contact',
            ] : [],
            'steps' => [
                ['title' => 'Tell us what has happened', 'summary' => 'Call or send the form, with a photo if you can. The quote costs nothing.'],
                ['title' => 'Get a fixed price', 'summary' => 'We write the price down before we start, and it does not change.'],
                ['title' => 'We fix it and tidy up', 'summary' => 'You pay when it works and you are happy with it.'],
            ],
        ];
    }

    /**
     * The band that closes the home page: the one place at the end to get in touch.
     *
     * @return array<string, mixed>
     */
    private function closingSection(): array
    {
        return [
            'type' => 'quote-path-stepper',
            'variant' => 'band',
            'heading' => 'Tell us what needs fixing',
            'summary' => 'Send the form for a price, or ring us if it cannot wait.',
            'quoteUrl' => '/theme-business-contact',
            'quoteLabel' => 'Get a quote',
            'phoneNumber' => self::PHONE_NUMBER,
            'emailAddress' => self::EMAIL_ADDRESS,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function questionsSection(): array
    {
        return [
            'type' => 'common-questions',
            'heading' => 'Questions people ask',
            'summary' => 'Something else on your mind? Ask when you call.',
            'questions' => [
                ['question' => 'Is there a call-out charge?', 'answer' => 'Not during opening hours. At night and at weekends the first hour is £65, and we take it off the bill if you go ahead with the job.'],
                ['question' => 'What does the guarantee cover?', 'answer' => 'Parts and labour for 12 months. If the same fault comes back, we come back and put it right at no charge.'],
                ['question' => 'How do I pay?', 'answer' => 'By card or bank transfer once the work is done. For jobs over £1,000 we ask for a quarter when you book.'],
                ['question' => 'What should I do in an emergency until you arrive?', 'answer' => 'For a leak, turn off the stopcock, which is often under the kitchen sink. For a fault with sparks or a burning smell, switch off the power at the consumer unit. If you smell gas, leave the house and ring the gas emergency line first.'],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function accreditationSection(string $variant = 'default', string $note = 'Rapid Response is a made up business. So are the names, reviews and prices on these pages.'): array
    {
        return [
            'type' => 'accreditation-insurance-strips',
            'heading' => 'Registered and insured',
            'variant' => $variant,
            'badges' => [
                ['name' => 'Riverside Gas Engineers Register', 'summary' => 'Gas work, checked every year.'],
                ['name' => 'Harbour Guild of Electricians', 'summary' => 'Every installation tested and signed off.'],
                ['name' => 'Fair Traders of Riverside', 'summary' => 'Prices and complaints handled openly.'],
                ['name' => 'Insured to £5 million', 'summary' => 'Your home is covered while we work in it.'],
            ],
            'note' => $note,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function reviewSection(string $heading, string $summary, string $variant = 'default', bool $withScore = false, ?string $by = null): array
    {
        $reviews = [
            ['author' => 'Priya N.', 'job' => 'burst pipe, Maple Heights', 'rating' => 5, 'quote' => 'Called at 7am about a burst pipe and someone was at my door before 8. Fixed, cleaned up, and gone within the hour.'],
            ['author' => 'Tom W.', 'job' => 'new consumer unit, Old Town', 'rating' => 5, 'quote' => 'Tidy work, and the price matched the quote exactly.'],
            ['author' => 'Grace L.', 'job' => 'boiler repair, Riverside', 'rating' => 5, 'quote' => 'Used them twice now. The same engineer came both times, which was a nice touch.'],
            ['author' => 'Marcus D.', 'job' => 'socket fault, Northgate', 'rating' => 4, 'quote' => 'Quick and professional. I had to wait until the next morning, but it was an evening call.'],
        ];

        return [
            'type' => 'review-proof-wall',
            'heading' => $heading,
            'summary' => $summary,
            'variant' => $variant,
            'businessName' => self::BRAND,
            ...$withScore ? ['aggregateRating' => ['ratingValue' => 4.8, 'reviewCount' => 212]] : [],
            'reviews' => array_values(array_filter($reviews, static fn (array $review): bool => $by === null || $review['author'] === $by)),
        ];
    }

    /**
     * @param  array<string, list<string>>  $media
     * @return array<string, mixed>
     */
    private function pricingSection(
        string $heading,
        string $summary,
        string $variant,
        array $media,
        bool $withListLink = true,
        ?string $except = null,
        ?int $limit = null,
    ): array {
        return [
            'type' => 'pricing-guide-table',
            'heading' => $heading,
            'summary' => $summary,
            'variant' => $variant,
            'businessName' => self::BRAND,
            ...$withListLink ? ['listUrl' => '/theme-business-directory'] : [],
            'rows' => array_slice(BusinessDemoServices::rows(self::pictures($media), $except), 0, $limit),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function teamSection(string $heading, string $summary, string $variant = 'default', ?string $only = null): array
    {
        $members = [
            ['name' => 'Daniel Okafor', 'role' => 'Lead plumber', 'bio' => '14 years on the tools, most of them on boilers.', 'credentials' => ['Riverside Gas Engineers Register', 'Boiler repairs']],
            ['name' => 'Sam Whitfield', 'role' => 'Senior electrician', 'bio' => 'Rewires, consumer units and faults nobody else can find.', 'credentials' => ['Harbour Guild of Electricians', 'Consumer units']],
            ['name' => 'Aisha Bello', 'role' => 'Emergency engineer', 'bio' => 'Runs the night and weekend call-outs across the region.', 'credentials' => ['Riverside Gas Engineers Register', 'First aid training']],
        ];

        return [
            'type' => 'team-on-the-road-cards',
            'heading' => $heading,
            'summary' => $summary,
            'variant' => $variant,
            'members' => array_values(array_filter($members, static fn (array $member): bool => $only === null || $member['name'] === $only)),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function navigation(): array
    {
        return [
            'brand' => self::BRAND,
            'brandName' => self::BRAND,
            'mark' => 'RR',
            'homeUrl' => '/theme-business',
            'items' => [
                [
                    'label' => 'Services',
                    'url' => '/theme-business-directory',
                    'children' => BusinessDemoServices::links(),
                ],
                ['label' => 'Reviews', 'url' => '/theme-business#review-proof-wall'],
                ['label' => 'Our team', 'url' => '/theme-business#team-on-the-road-cards'],
                ['label' => 'Questions', 'url' => '/theme-business#common-questions'],
            ],
            'phoneNumber' => self::PHONE_NUMBER,
            'ctaLabel' => 'Get a quote',
            'ctaUrl' => '/theme-business-contact',
            'consultationUrl' => '/theme-business-contact',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function footer(): array
    {
        $columns = [
            ['heading' => 'Services', 'title' => 'Services', 'links' => BusinessDemoServices::links()],
            [
                'heading' => 'Prices',
                'title' => 'Prices',
                'links' => [
                    ['label' => 'Get a quote', 'url' => '/theme-business-contact'],
                    ['label' => 'Services and prices', 'url' => '/theme-business-directory'],
                    ['label' => 'Areas we cover', 'url' => '/theme-business-directory#service-area-map-grid'],
                    ['label' => 'Questions', 'url' => '/theme-business#common-questions'],
                ],
            ],
            [
                'heading' => 'About us',
                'title' => 'About us',
                'links' => [
                    ['label' => 'Our team', 'url' => '/theme-business#team-on-the-road-cards'],
                    ['label' => 'Reviews', 'url' => '/theme-business#review-proof-wall'],
                    ['label' => 'A recent job', 'url' => '/theme-business-detail'],
                ],
            ],
        ];

        return [
            'brand' => self::BRAND,
            'brandName' => self::BRAND,
            'summary' => 'Plumbing and electrical repairs in Riverside and the areas around it.',
            'items' => $columns,
            'columns' => $columns,
            'phoneNumber' => self::PHONE_NUMBER,
            'emailAddress' => self::EMAIL_ADDRESS,
            'address' => self::ADDRESS,
            'hours' => self::HOURS,
            'areasLabel' => 'Areas we cover:',
            'areas' => self::AREAS,
            'legal' => self::PICTURE_CREDIT,
        ];
    }
}
