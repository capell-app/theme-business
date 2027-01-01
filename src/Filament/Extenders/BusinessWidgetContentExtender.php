<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\Filament\Extenders;

use Capell\Core\Contracts\Capabilities\FormCatalogue;
use Capell\Core\Models\Site;
use Capell\LayoutBuilder\Contracts\Extenders\WidgetContentExtender;
use Capell\LayoutBuilder\Contracts\LayoutEditorState;
use Capell\LayoutBuilder\Filament\Components\Forms\Widget\WidgetPart;
use Capell\LayoutBuilder\Filament\Components\Forms\WidgetFileUpload;
use Capell\ThemeBusiness\Enums\WidgetComponentEnum;
use Capell\ThemeBusiness\Filament\Support\StoredContent;
use Capell\ThemeBusiness\Support\OpeningHours;
use Capell\ThemeBusiness\Support\WidgetContent;
use Carbon\CarbonImmutable;
use Closure;
use Filament\Facades\Filament;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;
use Livewire\Component as LivewireComponent;
use Override;

/**
 * What an owner fills in for each of this theme's sections, in the visual editor and on the widget's own screen.
 *
 * Every field may stay empty: the section then leaves that part out. A repeater saves only what it has a field for, so
 * a stored key without a field of its own is kept in a hidden one. Every rule is for a value that the owner changes, so
 * content that is older than the rule can still be saved: see {@see StoredContent}.
 */
final class BusinessWidgetContentExtender implements WidgetContentExtender
{
    /** @return list<Component> */
    #[Override]
    public function contentComponents(Schema $schema, string $component): array
    {
        return match (WidgetComponentEnum::tryFrom($component)) {
            WidgetComponentEnum::Hero => $this->hero(),
            WidgetComponentEnum::EmergencyAvailabilityBanner => $this->hoursAndPromises(),
            WidgetComponentEnum::PricingGuideTable => $this->prices(),
            WidgetComponentEnum::ReviewProofWall => $this->reviews(),
            WidgetComponentEnum::BeforeAfterComparison => $this->beforeAndAfter(),
            WidgetComponentEnum::QuotePathStepper => $this->quotePath(),
            WidgetComponentEnum::ServiceAreaMapGrid => $this->areas(),
            WidgetComponentEnum::TeamOnTheRoadCards => $this->team(),
            WidgetComponentEnum::AccreditationInsuranceStrips => $this->accreditations(),
            WidgetComponentEnum::CommonQuestions => $this->questions(),
            null => [],
        };
    }

    /** The rules of a field hold for a value that the owner changes, never for the one that is stored. */
    private static function isChanged(Field $component): bool
    {
        return ! StoredContent::isUnchanged($component);
    }

    private function isNumberOrChanged(Field $component): bool
    {
        return is_numeric($component->getRawState()) || self::isChanged($component);
    }

    /** @return list<Component> */
    private function hero(): array
    {
        return [
            $this->line('meta.heading', 'heading', 180),
            $this->paragraph('meta.summary', 'summary'),
            Grid::make(2)->schema([
                $this->line('meta.primaryLabel', 'button_label', 60),
                $this->link('meta.primaryUrl', 'button_link'),
            ]),
            $this->phone('meta.phoneNumber'),
            WidgetPart::group($this->word('reviews'), [
                Grid::make(2)->schema([
                    $this->averageRating('meta.ratingValue'),
                    $this->reviewCount('meta.reviewCount'),
                ]),
                $this->link('meta.reviewsUrl', 'reviews_link'),
            ]),
            WidgetPart::group($this->word('back'), [
                Grid::make(2)->schema([
                    $this->line('meta.backLabel', 'back_label', 60),
                    $this->link('meta.backUrl', 'back_link'),
                ]),
            ], WidgetPart::belowHomePage()),
            // The photograph beside the words is the one that any widget can have.
            WidgetPart::drawsGeneralPicture('mediaUrl'),
        ];
    }

    /** @return list<Component> */
    private function hoursAndPromises(): array
    {
        $monday = CarbonImmutable::parse('monday')->settings(['locale' => app()->getLocale()]);
        $days = [];

        foreach (OpeningHours::DAYS as $offset => $day) {
            $days[$day] = $monday->addDays($offset)->isoFormat('dddd');
        }

        return [
            $this->list('meta.hours', 'hours', 'add_hours', [
                $this->needed(CheckboxList::make('days')->label($this->word('days'))->options($days)->columns(2))
                    ->in(static fn (CheckboxList $component): array => [...array_keys($days), ...(StoredContent::isUnchanged($component) ? (array) $component->getRawState() : [])]),
                Grid::make(2)->schema([$this->time('opens'), $this->time('closes')]),
            ])
                ->helperText($this->hoursHint(...))
                ->itemLabel(static fn (array $state): string => implode(', ', array_intersect_key($days, array_flip(array_filter((array) ($state['days'] ?? []), is_string(...)))))),
            $this->line('meta.outOfHoursText', 'out_of_hours', 80),
            Repeater::make('meta.closedDates')
                ->label($this->word('closed_dates'))
                ->helperText($this->word('closed_dates_hint'))
                ->schema([$this->needed(DatePicker::make('date')->label($this->word('closed_date')))])
                ->addActionLabel($this->word('add_closed_date'))
                ->defaultItems(0)
                ->maxItems($this->limit(50))
                ->reorderable(false),
            $this->phone('meta.phoneNumber')->helperText($this->word('strip_phone_hint')),
            WidgetPart::group($this->word('promises'), [
                $this->promise('responseTime', 'promise_response'),
                $this->promise('priceFact', 'promise_price'),
                $this->promise('guaranteeFact', 'promise_guarantee'),
                $this->promise('insuranceFact', 'promise_insurance'),
            ], static fn (Get $get): bool => $get('meta.variant') !== 'compact'),
            $this->look(['default' => 'style_hours_and_promises', 'compact' => 'style_hours_only']),
        ];
    }

    /** @return list<Component> */
    private function prices(): array
    {
        return [
            ...$this->opening(),
            $this->list('meta.rows', 'prices', 'add_price', [
                $this->needed($this->line('job', 'job', 120))->live(onBlur: true),
                $this->line('price', 'price', 60),
                $this->line('notes', 'notes', 160),
                $this->picture('pictureUpload', 'picture'),
                $this->line('pictureAlt', 'picture_alt', 180),
                $this->link('url', 'job_link'),
                Hidden::make('picture'),
            ], 'job'),
            WidgetPart::onlyWhen(
                $this->link('meta.listUrl', 'price_list_link'),
                static fn (Get $get): bool => in_array($get('meta.variant'), ['services', 'tiles'], true),
            ),
            $this->look(['services' => 'style_price_list', 'tiles' => 'style_tiles', 'default' => 'style_table', 'business-only' => 'style_table_short']),
        ];
    }

    /** @return list<Component> */
    private function reviews(): array
    {
        return [
            ...$this->opening(),
            Grid::make(2)->schema([
                $this->averageRating('meta.aggregateRating.ratingValue'),
                $this->reviewCount('meta.aggregateRating.reviewCount'),
            ]),
            $this->list('meta.reviews', 'reviews', 'add_review', [
                $this->needed($this->paragraph('quote', 'quote', 600)),
                $this->needed($this->line('author', 'author', 80))->live(onBlur: true),
                $this->line('job', 'job_and_place', 120),
                $this->wholeNumber('rating', 'stars', 1, 5),
            ], 'author'),
            $this->look(['featured' => 'style_first_large', 'default' => 'style_all_same']),
        ];
    }

    /** @return list<Component> */
    private function beforeAndAfter(): array
    {
        return [
            ...$this->opening(),
            $this->list('meta.jobs', 'jobs', 'add_job', [
                $this->needed($this->line('title', 'job', 120))->live(onBlur: true),
                $this->paragraph('summary', 'job_summary', 300),
                $this->picture('beforeUpload', 'before_picture'),
                $this->picture('afterUpload', 'after_picture'),
                $this->wholeNumber('start', 'handle_position', 10, 90)->suffix('%'),
                Hidden::make('beforeImage'),
                Hidden::make('afterImage'),
            ], 'title'),
            $this->look(['default' => 'style_two_beside', 'gallery' => 'style_gallery']),
        ];
    }

    /** @return list<Component> */
    private function quotePath(): array
    {
        return [
            ...$this->opening(),
            Select::make('meta.form_handle')
                ->label($this->word('form'))
                ->helperText($this->word('form_hint'))
                ->options($this->forms(...))
                ->visible(static fn (Get $get): bool => $get('meta.variant') === 'form'),
            WidgetPart::onlyWhen($this->list('meta.steps', 'steps', 'add_step', [
                $this->needed($this->line('title', 'step', 120))->live(onBlur: true),
                $this->paragraph('summary', 'step_summary', 300),
            ], 'title'), static fn (Get $get): bool => $get('meta.variant') !== 'band'),
            Grid::make(2)->schema([
                $this->line('meta.quoteLabel', 'button_label', 60),
                $this->link('meta.quoteUrl', 'button_link'),
            ]),
            WidgetPart::group($this->word('phone_and_email'), [
                $this->phone('meta.phoneNumber'),
                $this->line('meta.emailAddress', 'email', 190)->email(self::isChanged(...))->inputMode('email'),
            ]),
            $this->look(['horizontal' => 'style_steps_in_a_row', 'default' => 'style_steps_below', 'band' => 'style_closing_band', 'form' => 'style_form']),
        ];
    }

    /** @return list<Component> */
    private function areas(): array
    {
        return [
            ...$this->opening(),
            $this->list('meta.areas', 'areas', 'add_area', [
                $this->needed($this->line('name', 'area', 80))->live(onBlur: true),
                $this->line('postcode', 'postcode', 20),
            ], 'name'),
            $this->look(['default' => 'style_names', 'postcode' => 'style_names_and_postcodes']),
        ];
    }

    /** @return list<Component> */
    private function team(): array
    {
        return [
            ...$this->opening(),
            $this->list('meta.members', 'members', 'add_member', [
                $this->needed($this->line('name', 'member_name', 80))->live(onBlur: true),
                $this->line('role', 'role', 80),
                $this->paragraph('bio', 'bio', 300),
                TagsInput::make('credentials')->label($this->word('qualifications')),
                $this->picture('photoUpload', 'photo'),
                Hidden::make('photo'),
            ], 'name'),
            $this->look(['default' => 'style_name_and_role', 'credentials' => 'style_with_qualifications']),
        ];
    }

    /** @return list<Component> */
    private function accreditations(): array
    {
        return [
            $this->line('meta.heading', 'heading', 180),
            $this->list('meta.badges', 'badges', 'add_badge', [
                $this->needed($this->line('name', 'badge_name', 120))->live(onBlur: true),
                $this->line('summary', 'badge_summary', 160),
                $this->picture('logoUpload', 'logo'),
                Hidden::make('logo'),
            ], 'name'),
            $this->paragraph('meta.note', 'note', 300),
            $this->look(['default' => 'style_names', 'detailed' => 'style_names_and_line']),
        ];
    }

    /** @return list<Component> */
    private function questions(): array
    {
        return [
            ...$this->opening(),
            $this->list('meta.questions', 'questions', 'add_question', [
                $this->needed($this->line('question', 'question', 180))->live(onBlur: true),
                $this->needed($this->paragraph('answer', 'answer', 1000)),
            ], 'question'),
        ];
    }

    /** @return list<Component> */
    private function opening(): array
    {
        return [
            $this->line('meta.heading', 'heading', 180),
            $this->paragraph('meta.summary', 'summary', 300),
        ];
    }

    /** One promise in the strip: a few words, and a line under them. */
    private function promise(string $key, string $word): Grid
    {
        return Grid::make(2)->schema([
            $this->line('meta.' . $key, $word, 40),
            $this->line('meta.' . $key . 'Detail', 'promise_detail', 60),
        ]);
    }

    private function line(string $path, string $word, int $length): TextInput
    {
        return TextInput::make($path)->label($this->word($word))->maxLength($this->limit($length));
    }

    private function paragraph(string $path, string $word, int $length = 500): Textarea
    {
        return Textarea::make($path)->label($this->word($word))->rows(3)->maxLength($this->limit($length));
    }

    /** A page of this site, a full address, an email address or a telephone number. */
    private function link(string $path, string $word): TextInput
    {
        return $this->line($path, $word, 2048)
            ->regex(static fn (Field $component): ?string => self::isChanged($component) ? '/^(?:\/(?!\/)|#|https?:\/\/|mailto:|tel:)/i' : null)
            ->validationMessages(['regex' => __('capell-theme-business::widget_form.link_invalid')]);
    }

    private function phone(string $path): TextInput
    {
        return $this->line($path, 'phone', 40)
            ->tel()
            ->regex(static fn (TextInput $component): ?string => self::isChanged($component) ? $component->getTelRegex() : null);
    }

    /** The browser's own time field needs `07:30`, so a stored `7:30` gets its nought. */
    private function time(string $name): TextInput
    {
        return $this->needed(TextInput::make($name)->label($this->word($name)))
            ->type('time')
            ->formatStateUsing(static fn (mixed $state): ?string => is_string($state) && $state !== '' ? str_pad($state, 5, '0', STR_PAD_LEFT) : null);
    }

    private function averageRating(string $path): TextInput
    {
        return TextInput::make($path)
            ->label($this->word('average_rating'))
            ->numeric($this->isNumberOrChanged(...))
            ->minValue($this->limit(0))
            ->maxValue($this->limit(5))
            // A browser refuses a stored 4.75 in steps of 0.1.
            ->step(static fn (TextInput $component): float|string => is_numeric($component->getRawState()) && round((float) $component->getRawState(), 1) !== (float) $component->getRawState() ? 'any' : 0.1);
    }

    private function reviewCount(string $path): TextInput
    {
        return $this->wholeNumber($path, 'review_count', 0);
    }

    private function wholeNumber(string $path, string $word, int $least, ?int $most = null): TextInput
    {
        return TextInput::make($path)
            ->label($this->word($word))
            ->integer($this->isNumberOrChanged(...))
            ->minValue($this->limit($least))
            ->maxValue($this->limit($most));
    }

    /**
     * Marks a field as one that has to be filled in.
     *
     * @template TField of Field
     *
     * @param  TField  $field
     * @return TField
     */
    private function needed(Field $field): Field
    {
        return $field->required(self::isChanged(...));
    }

    /** @param  array<string, string>  $options  the stored variant and the word for it */
    private function look(array $options): WidgetPart
    {
        return WidgetPart::look(Select::make('meta.variant')
            ->label($this->word('style'))
            ->options(array_map($this->word(...), $options))
            ->in(static fn (Select $component): array => [...array_keys($options), ...(StoredContent::isUnchanged($component) ? [$component->getRawState()] : [])])
            ->default(array_key_first($options))
            ->selectablePlaceholder(false)
            ->native(false)
            ->live());
    }

    /** @param  list<Component>  $fields */
    private function list(string $path, string $word, string $addWord, array $fields, ?string $titleField = null): Repeater
    {
        $list = Repeater::make($path)
            ->label($this->word($word))
            ->schema($fields)
            ->addActionLabel($this->word($addWord))
            ->defaultItems(0)
            ->maxItems($this->limit(50))
            ->reorderable()
            ->collapsed();

        return $titleField === null
            ? $list
            : $list->itemLabel(static fn (array $state): ?string => WidgetContent::text($state[$titleField] ?? null) ?: null);
    }

    private function picture(string $name, string $word): WidgetFileUpload
    {
        return WidgetFileUpload::make($name)
            ->label($this->word($word))
            ->disk(WidgetContent::DISK)
            ->directory('theme-business')
            ->visibility('public')
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/avif']);
    }

    /** @return array<string, string> the name of each form by its handle; none without a package that has forms */
    private function forms(Select $component, LivewireComponent $livewire): array
    {
        $site = $livewire instanceof LayoutEditorState ? $livewire->getSite() : null;
        $chosen = WidgetContent::text($component->getRawState());
        // A form that has been removed since stays chosen until the owner picks another.
        $forms = $chosen === '' ? [] : [$chosen => $chosen];

        foreach (resolve(FormCatalogue::class)->forms($site instanceof Site ? $site->id : null) as $form) {
            $forms[$form->key] = $form->name;
        }

        return $forms;
    }

    /** Which time zone "open now" follows, and where that is chosen. */
    private function hoursHint(LivewireComponent $livewire): HtmlString|string
    {
        $site = $livewire instanceof LayoutEditorState ? $livewire->getSite() : null;

        if (! $site instanceof Site) {
            // The widget's own screen belongs to no site, so it names one only when there is no other.
            $sites = Site::query()->limit(2)->get();
            $site = $sites->count() === 1 ? $sites->first() : null;
        }

        if (! $site instanceof Site) {
            return $this->word('hours_hint');
        }

        $zone = OpeningHours::chosenZone($site);
        $hint = $zone === null
            ? $this->word('hours_hint_no_zone')
            : (string) __('capell-theme-business::widget_form.hours_hint_zone', ['zone' => str_replace('_', ' ', $zone)]);
        $resource = Filament::getCurrentOrDefaultPanel()?->getModelResource($site);

        if ($resource === null || ! $resource::canEdit($site)) {
            return $hint;
        }

        return new HtmlString(sprintf(
            '%s <a href="%s" target="_blank" rel="noopener" class="fi-link underline">%s</a>',
            e($hint),
            e($resource::getUrl('edit', ['record' => $site])),
            e($this->word($zone === null ? 'choose_zone' : 'change_zone')),
        ));
    }

    /** A limit that a stored value may pass, or a stored list may already be past. */
    private function limit(?int $limit): Closure
    {
        return static fn (Field $component): ?int => match (true) {
            $limit === null => null,
            $component instanceof Repeater => max($limit, StoredContent::rows($component)),
            default => self::isChanged($component) ? $limit : null,
        };
    }

    private function word(string $key): string
    {
        return (string) __('capell-theme-business::widget_form.' . $key);
    }
}
