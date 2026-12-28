<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\Support\Demo;

/** The six jobs of the demo business. The tiles, the price list, the menus and the page for each job all read this. */
final class BusinessDemoServices
{
    /**
     * Each job by the last part of its address. One picture opens the page, and the other stands beside its text.
     *
     * @var array<string, array{job: string, price: string, notes: string, picture: string, textPicture: string, pictureAlt: string, title: string, summary: string, content: string, prices: list<array{job: string, price: string, notes: string}>, reviewBy: string, questions: list<array{question: string, answer: string}>}>
     */
    public const array ALL = [
        'burst-pipes' => [
            'job' => 'Burst or leaking pipe',
            'price' => 'from £120',
            'notes' => 'Made safe on the first visit',
            'picture' => 'listing-1',
            'textPicture' => 'contact-1',
            'pictureAlt' => 'A shut-off valve on copper water pipes',
            'title' => 'Burst and leaking pipes',
            'summary' => 'We stop the water first, then mend or replace the pipe. Most leaks are fixed on the first visit.',
            'content' => '<h2>What we do</h2><p>Turn off the stopcock if you can reach it, then ring us. While we are on the way we tell you what to move and what to leave alone.</p><ul><li>Find the leak, also behind a wall or under a floor</li><li>Mend the joint or put in a new length of pipe</li><li>Test the pipe under pressure before we close anything up</li><li>Leave a drying fan with you if a floor or wall is wet</li></ul>',
            'prices' => [
                ['job' => 'Leaking joint, easy to reach', 'price' => 'from £120', 'notes' => 'Up to an hour'],
                ['job' => 'New length of pipe', 'price' => 'from £165', 'notes' => 'Copper or plastic, up to 2 metres'],
                ['job' => 'Leak behind a wall or floor', 'price' => 'from £240', 'notes' => 'Finding it included'],
            ],
            'reviewBy' => 'Priya N.',
            'questions' => [
                ['question' => 'Where is my stopcock?', 'answer' => 'Often under the kitchen sink, by the front door or under the stairs. Turn it clockwise. If it is stuck, leave it and ring us.'],
                ['question' => 'Will my insurance pay?', 'answer' => 'Many home policies pay for the damage, and some for finding the leak. We give you photos and a written report to send them.'],
            ],
        ],
        'boilers' => [
            'job' => 'Boiler service or repair',
            'price' => 'from £90',
            'notes' => 'Most makes, same-day visits',
            'picture' => 'listing-2',
            'textPicture' => 'first-screen',
            'pictureAlt' => 'A thermostatic valve on a white radiator',
            'title' => 'Boilers and heating',
            'summary' => 'No heating or hot water? We come the same day, and carry the common parts for most makes.',
            'content' => '<h2>What we do</h2><p>Tell us the make and the code on the display when you ring. It often tells us which part to bring.</p><ul><li>Yearly service, with the record your warranty asks for</li><li>Repairs to boilers, pumps, valves and controls</li><li>Radiators that stay cold, leak or bang</li><li>A straight answer when a repair is not worth the money</li></ul>',
            'prices' => [
                ['job' => 'Yearly boiler service', 'price' => '£90', 'notes' => 'About an hour'],
                ['job' => 'Boiler repair', 'price' => 'from £110', 'notes' => 'Parts priced before we fit them'],
                ['job' => 'New radiator valve', 'price' => 'from £85', 'notes' => 'Valve included'],
            ],
            'reviewBy' => 'Grace L.',
            'questions' => [
                ['question' => 'How often does a boiler need a service?', 'answer' => 'Once a year. Most warranties ask for it, and a small fault costs less when it is found early.'],
                ['question' => 'Which makes do you work on?', 'answer' => 'Most gas boilers sold in the last 20 years. Tell us the make and model when you ring and we will say straight away.'],
            ],
        ],
        'consumer-units' => [
            'job' => 'New consumer unit',
            'price' => 'from £480',
            'notes' => 'Test certificate included',
            'picture' => 'detail-2',
            'textPicture' => 'listing-3',
            'pictureAlt' => 'A small consumer unit with its cover open and its switches showing',
            'title' => 'New consumer units',
            'summary' => 'An old fuse box swapped for a modern unit in a day, tested, and with the certificate in your hand.',
            'content' => '<h2>What we do</h2><p>We check the wiring before we give you the price, so there is no surprise on the day. The power is off for about four hours.</p><ul><li>A check of every circuit in the house</li><li>A new unit with a safety switch on each circuit</li><li>Clear labels, so you know what each switch does</li><li>The certificate, by email and on paper</li></ul>',
            'prices' => [
                ['job' => 'Unit with up to 6 circuits', 'price' => 'from £480', 'notes' => 'Unit and certificate included'],
                ['job' => 'Unit with up to 12 circuits', 'price' => 'from £620', 'notes' => 'Unit and certificate included'],
                ['job' => 'Check of the wiring only', 'price' => 'from £150', 'notes' => 'Written report'],
            ],
            'reviewBy' => 'Tom W.',
            'questions' => [
                ['question' => 'How do I know if I need a new unit?', 'answer' => 'Fuse wire, a wooden back or no test button are good reasons to have it looked at. We tell you honestly if yours is fine.'],
                ['question' => 'How long will the power be off?', 'answer' => 'About four hours. We agree the day with you, and can keep a fridge or freezer running from a spare lead.'],
            ],
        ],
        'sockets-and-lights' => [
            'job' => 'Sockets, switches and lights',
            'price' => 'from £70',
            'notes' => 'Faults traced and put right',
            'picture' => 'listing-3',
            'textPicture' => 'detail-2',
            'pictureAlt' => 'A white double wall socket with two switches',
            'title' => 'Sockets, switches and lights',
            'summary' => 'A dead socket, a switch that crackles or a new light over the table. Small jobs are welcome.',
            'content' => '<h2>What we do</h2><p>Put a few small jobs on one list. We charge for the time, so three jobs in one visit cost much less than three visits.</p><ul><li>Faults traced, and explained in plain words</li><li>Sockets moved or added, with charging points if you like</li><li>Lights and dimmers fitted, inside and out</li><li>Everything tested before we leave</li></ul>',
            'prices' => [
                ['job' => 'Swap a socket or switch', 'price' => 'from £70', 'notes' => 'Plain white fitting included'],
                ['job' => 'Add a double socket', 'price' => 'from £110', 'notes' => 'From a circuit close by'],
                ['job' => 'Fit a light', 'price' => 'from £80', 'notes' => 'Your light or one of ours'],
            ],
            'reviewBy' => 'Marcus D.',
            'questions' => [
                ['question' => 'A socket is warm. Is that dangerous?', 'answer' => 'It can be. Stop using it, switch off its circuit at the consumer unit and ring us.'],
                ['question' => 'Can you fit a light I have bought?', 'answer' => 'Yes, if it is safe to use here and has its fittings. Send us a photo first.'],
            ],
        ],
        'taps-and-valves' => [
            'job' => 'Tap or valve replacement',
            'price' => 'from £75',
            'notes' => 'Common taps are on the van',
            'picture' => 'proof-1',
            'textPicture' => 'cta-1',
            'pictureAlt' => 'Water running from a chrome basin tap',
            'title' => 'Taps and valves',
            'summary' => 'Dripping, stiff or worn out. We mend the tap when that makes sense, and replace it when it does not.',
            'content' => '<h2>What we do</h2><p>Send a photo of the tap from above and from the side. Then we can usually bring the right washer, or a new tap that fits.</p><ul><li>New washers and cartridges</li><li>Kitchen and bathroom taps fitted</li><li>Shut-off valves under the sink, so the next job needs no stopcock</li><li>Toilet valves that keep running</li></ul>',
            'prices' => [
                ['job' => 'New washer or cartridge', 'price' => 'from £75', 'notes' => 'Both taps, one visit'],
                ['job' => 'Fit a new tap', 'price' => 'from £95', 'notes' => 'Tap not included'],
                ['job' => 'New toilet valve', 'price' => 'from £85', 'notes' => 'Valve included'],
            ],
            'reviewBy' => 'Grace L.',
            'questions' => [
                ['question' => 'Mend it or buy a new one?', 'answer' => 'A good tap is worth a new cartridge. If parts are no longer made, a new tap costs you less over time.'],
                ['question' => 'Can I buy the tap myself?', 'answer' => 'Yes. Tell us which one before you order it and we check that it fits your sink and your water pressure.'],
            ],
        ],
        'emergencies' => [
            'job' => 'Emergency call-out',
            'price' => 'from £65',
            'notes' => 'Taken off the bill if you go ahead',
            'picture' => 'proof-2',
            'textPicture' => 'listing-1',
            'pictureAlt' => 'Three pipe wrenches on a workshop floor',
            'title' => 'Emergency call-out',
            'summary' => 'Water coming through the ceiling or no power at night? Ring us. A person answers at any hour.',
            'content' => '<h2>Before we get there</h2><p>If you smell gas, leave the house and ring the gas emergency line first.</p><ul><li>For a leak, turn off the stopcock and open the cold taps</li><li>For sparks or a burning smell, switch off the power at the consumer unit</li><li>Keep children and pets out of the room</li><li>Take a photo for your insurance if it is safe</li></ul>',
            'prices' => [
                ['job' => 'Call-out in opening hours', 'price' => 'no charge', 'notes' => 'You pay for the job only'],
                ['job' => 'Evening or weekend, first hour', 'price' => '£65', 'notes' => 'Taken off the bill if you go ahead'],
                ['job' => 'Each half hour after that', 'price' => '£35', 'notes' => 'We ask before we carry on'],
            ],
            'reviewBy' => 'Priya N.',
            'questions' => [
                ['question' => 'How fast can you be here?', 'answer' => 'Usually within the hour in the areas we cover. We tell you the time when you ring, and call if anything changes.'],
                ['question' => 'What counts as an emergency?', 'answer' => 'Water you cannot stop, no power, or anything that is not safe to leave until morning. If it can wait, we say so and save you the charge.'],
            ],
        ],
    ];

    public static function url(string $key): string
    {
        return '/theme-business-' . $key;
    }

    /**
     * @param  array<string, string>  $pictures  the address of each picture by its name
     * @return list<array<string, string|null>> a row of the price section for every job, or for all but one
     */
    public static function rows(array $pictures, ?string $except = null): array
    {
        $rows = [];

        foreach (self::ALL as $key => $service) {
            if ($key !== $except) {
                $rows[] = [
                    'job' => $service['job'],
                    'price' => $service['price'],
                    'notes' => $service['notes'],
                    'picture' => $pictures[$service['picture']] ?? null,
                    'pictureAlt' => $service['pictureAlt'],
                    'url' => self::url($key),
                ];
            }
        }

        return $rows;
    }

    /** @return list<array{label: string, url: string}> */
    public static function links(): array
    {
        return array_map(
            static fn (string $key): array => ['label' => self::ALL[$key]['title'], 'url' => self::url($key)],
            array_keys(self::ALL),
        );
    }
}
