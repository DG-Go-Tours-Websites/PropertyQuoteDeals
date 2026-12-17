<?php

// Landing page copy and enquiry questions, from "Property Quote Deal – Website Content".

$points = fn (string $trade) => [
    ['title' => 'Free to Use', 'text' => 'No obligation to accept a quote.'],
    ['title' => 'Up to 3 Quotes', 'text' => "From local {$trade} companies."],
    ['title' => 'Local to You', 'text' => 'Companies that cover Mullingar, Westmeath, the Midlands and across Ireland.'],
];
$why = fn (string $trade) => [
    ['title' => 'One Form, Not Lots of Calls', 'text' => "Fill in one short form instead of ringing round {$trade} companies."],
    ['title' => 'Up to 3 Quotes to Compare', 'text' => 'See different prices and timings side by side.'],
    ['title' => 'Checked Local Companies', 'text' => 'We check every company before it joins.'],
    ['title' => 'Free, With No Pressure', 'text' => 'You only pay the company you choose, and you never have to accept a quote.'],
];
$consent = fn (string $trade) => "I agree that Property Quote Deals can send my details to up to 3 local {$trade} companies so they can contact me with a quote. I have read the Privacy Policy.";
$card = fn (string $title, string $text) => compact('title', 'text');

return [
    'drain' => [
        'name' => 'Drain Cleaning', 'slug' => 'drain-cleaning', 'subdomain' => 'draincleaning', 'accent' => 'drain', 'sort' => 1,
        'seo_title' => 'Drain Cleaning Quotes Ireland | Up to 3 Free Quotes',
        'seo_description' => 'Blocked drain? Get up to 3 free quotes from local drain cleaning companies covering Mullingar, Westmeath, the Midlands and across Ireland.',
        'image' => 'images/drain-hero',
        'content' => [
            'card_text' => 'Blocked sinks, toilets and outside drains, CCTV surveys and septic tanks.',
            'card_list' => 'Drain unblocking · Drain jetting · CCTV surveys · Repairs and relining · Septic tanks · Grease traps',
            'quote_label' => 'Get Drain Quotes',
            'h1' => 'Drain Cleaning Quotes Ireland',
            'headline' => 'Blocked Drain? Get Up to 3 Free Quotes From Local Drain Companies',
            'subheading' => "Tell us what's wrong. We'll match you with local, vetted drain companies. They send you their quotes and you pick the one you like.",
            'intro' => '',
            'why' => $why('drain'),
            'points' => $points('drain cleaning'),
            'form_heading' => 'Get Your Free Drain Quotes',
            'services_heading' => 'Drain Jobs Our Companies Can Help With',
            'cards' => [
                $card('Drain Unblocking', 'Blocked sinks, baths, showers, toilets, gullies and manholes cleared quickly.'),
                $card('Drain Cleaning & Jetting', 'High-pressure water jetting clears grease, silt, limescale, wipes and roots.'),
                $card('CCTV Drain Surveys', 'A camera finds cracks, roots and collapsed pipes. Handy when buying or selling a house.'),
                $card('Repairs & No-Dig Relining', 'Many damaged pipes can be repaired from the inside, without digging up your driveway.'),
                $card('Septic Tank Emptying', "Emptying, cleaning and checks for homes that aren't on the mains."),
                $card('Grease Trap Cleaning', 'Emptying and cleaning for restaurants, cafés and takeaways.'),
            ],
            'also' => 'Also: smelly drains · Business and landlord drain work',
            'steps' => [
                $card("Tell Us What's Wrong", 'Answer a few quick questions about your drain.'),
                $card('We Match You With Local Companies', 'We send your request to up to 3 local drain companies that cover your area.'),
                $card('Compare and Choose', 'The companies contact you with their quotes. Pick one, or none.'),
            ],
            'price_heading' => 'How Much Does Drain Cleaning Cost?',
            'price_text' => "It depends on the problem, how easy the drain is to reach and when you need someone. One Westmeath company advertises drain cleaning and sewer unblocking from €80. CCTV surveys, repairs and emergency call-outs can cost more.\n\nThe best way to know is to compare quotes. Your quote may be higher or lower than this starting price.",
            'final_heading' => 'Ready to Get Your Drain Sorted?',
            'final_text' => "Tell us what's wrong and we'll match you with local drain companies.",
            'cross_text' => 'Got pests too?',
        ],
        'form' => [
            'intro' => 'Answer a few quick questions. It takes about 2 minutes.',
            'problem_label' => 'What do you need help with?',
            'problems' => ['Blocked sink, bath or shower', 'Blocked or slow toilet', 'Blocked outside drain or gully', 'Bad smell', 'Drain keeps blocking', 'CCTV drain survey', 'Septic tank', 'Drain repair or relining', 'Grease trap (business)', 'Not sure'],
            'property_types' => ['House', 'Apartment', 'Business', 'Rental (landlord)', 'Rental (tenant)', 'Other'],
            'urgencies' => ['Emergency, sewage or water backing up now', 'Today or tomorrow', 'In the next few days', 'In the next 2 weeks', 'Just getting prices'],
            'safety_note' => '',
            'questions' => [],
            'consent' => $consent('drain cleaning'),
        ],
    ],
    'pest' => [
        'name' => 'Pest Control', 'slug' => 'pest-control', 'subdomain' => 'pestcontrol', 'accent' => 'pest', 'sort' => 2,
        'seo_title' => 'Pest Control Quotes Ireland | Up to 3 Free Quotes',
        'seo_description' => 'Rats, mice, wasps, ants or bed bugs? Get up to 3 free quotes from local pest control companies in the Midlands and across Ireland.',
        'image' => 'images/pest-hero',
        'content' => [
            'card_text' => 'Rats, mice, wasps, ants, bed bugs and more.',
            'card_list' => 'Rats · Mice · Wasps · Ants · Bed bugs · Cockroaches · Fleas · Birds',
            'quote_label' => 'Get Pest Control Quotes',
            'h1' => 'Pest Control Quotes Ireland',
            'headline' => 'Got Pests? Get Up to 3 Free Quotes From Local Pest Control Companies',
            'subheading' => "Rats, mice, wasps, ants, bed bugs and more. Tell us what you've found. We'll match you with local, vetted companies. They send you their quotes and you pick the one you like.",
            'intro' => '',
            'why' => $why('pest control'),
            'points' => $points('pest control'),
            'form_heading' => 'Get Your Free Pest Control Quotes',
            'services_heading' => 'Pests Our Companies Can Help With',
            'cards' => [
                $card('Rats & Mice', "Companies find how they're getting in, treat the problem and advise on keeping them out."),
                $card('Wasps & Wasp Nests', 'Safe treatment of nests in attics, soffits, sheds and gardens.'),
                $card('Ants', 'Black garden ants, flying ants and other types in kitchens and around the house.'),
                $card('Bed Bugs & Fleas', 'Treatment for homes, rentals and B&Bs, with advice on preparing the room.'),
                $card('Cockroaches & Silverfish', 'Treatment for homes and food businesses.'),
                $card('Flies, Moths & Woodworm', 'Houseflies, cluster flies, clothes moths, carpet beetles and woodworm.'),
                $card('Bird Control & Wildlife', 'Humane deterrents and netting for pigeons and gulls. Some companies also deal with rabbits and foxes.'),
                $card('Business Pest Control', 'One-off call-outs and regular visits for restaurants, shops, offices and landlords.'),
            ],
            'also' => '',
            'steps' => [
                $card("Tell Us What You've Found", 'Answer a few quick questions about the pest and where it is.'),
                $card('We Match You With Local Companies', 'We send your request to up to 3 local pest control companies that cover your area.'),
                $card('Compare and Choose', 'The companies contact you with their quotes, and many will visit first. Pick one, or none.'),
            ],
            'price_heading' => 'How Much Does Pest Control Cost?',
            'price_text' => "It depends on the pest, how far it has spread, the size of the property and whether more than one visit is needed.\n\nThe best way to know is to compare quotes. Ask each company what the price covers and whether follow-up visits are included.",
            'final_heading' => 'Ready to Get Rid of Your Pests?',
            'final_text' => "Tell us what you've found and we'll match you with local pest control companies.",
            'cross_text' => 'Blocked drain too?',
        ],
        'form' => [
            'intro' => 'Answer a few quick questions. It takes about 2 minutes.',
            'problem_label' => 'What are you dealing with?',
            'problems' => ['Rats', 'Mice', 'Wasps', 'Ants', 'Bed bugs', 'Cockroaches', 'Fleas', 'Flies', 'Moths or carpet beetles', 'Silverfish', 'Woodworm', 'Birds', 'Other wildlife', 'Not sure'],
            'property_types' => ['House', 'Apartment', 'Business', 'Rental (landlord)', 'Rental (tenant)', 'Farm', 'Other'],
            'urgencies' => ['Today if possible', 'In the next 2 or 3 days', 'This week', 'In the next 2 weeks', 'Just getting prices'],
            'safety_note' => 'If anyone has had a serious allergic reaction to a sting or bite, call 112 or 999 straight away.',
            'questions' => [
                ['key' => 'location_in_property', 'label' => 'Where is the problem?', 'type' => 'chips', 'required' => true, 'options' => ['Kitchen', 'Other rooms', 'Attic or roof space', 'Under floors or in walls', 'Garden or shed', 'Outside wall or roof', 'Farm or yard', 'Not sure']],
                ['key' => 'how_long', 'label' => "How long you've had the problem", 'type' => 'text', 'required' => false, 'options' => []],
                ['key' => 'children_pets', 'label' => 'Children or pets in the home', 'type' => 'select', 'required' => false, 'options' => ['Children', 'Pets', 'Children and pets', 'Neither']],
            ],
            'consent' => $consent('pest control'),
        ],
    ],
];
