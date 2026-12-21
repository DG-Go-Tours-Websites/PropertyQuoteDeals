<?php

$free = ['Is it really free?', 'Yes. It costs you nothing to send a request and get quotes. You only pay the company you choose, for the work you agree with them.'];
$decline = ['Do I have to accept a quote?', 'No. You can say no to all of them.'];

return [
    'home' => [
        $free,
        ['Who does the work?', 'A local company, not Property Quote Deals. We match you with companies and pass on your request.'],
        ['How many quotes will I get?', 'Up to 3. Sometimes there may be fewer, if fewer companies cover your area.'],
        $decline,
        ['Are the companies checked?', "Yes. We check every company before it joins. Always ask a company about insurance and what's included before you agree a price."],
        ['Which areas do you cover?', "We're based in the Midlands and work with local companies in Westmeath and nearby counties. We also match people with companies in other parts of Ireland."],
        ['What happens to my details?', "We send them to up to 3 local companies so they can contact you with a quote. We don't sell them to anyone else."],
    ],
    'drain' => [
        $free,
        ['How much will it cost?', 'It depends on the problem, the drain and the time of day. Some simple unblocking starts from around €80. Surveys, repairs and emergency call-outs usually cost more. Comparing up to 3 quotes is the easiest way to see a fair price.'],
        ['Who does the work?', 'A local drain company, not Property Quote Deals. We match you with companies and pass on your request.'],
        ['How many quotes will I get?', "Up to 3. Sometimes there may be fewer, if fewer companies cover your area. Tell us on the form if it's an emergency and we'll flag it as urgent."],
        $decline,
        ['Is a blocked drain my responsibility?', "In general, a drain that serves only your home is the homeowner's responsibility. If neighbours are affected too, the problem may be in the public sewer, so contact Uisce Éireann. If you rent, tell your landlord as well."],
        ['What happens to my details?', "We send them to up to 3 local drain companies so they can contact you with a quote. We don't sell them to anyone else."],
    ],
    'pest' => [
        $free,
        ['How much does pest control cost?', "It depends on the pest, how big the problem is and the type of property. Many companies visit first, then give a price. Comparing up to 3 quotes is the easiest way to see what's fair."],
        ['Who does the work?', 'A local pest control company, not Property Quote Deals. We match you with companies and pass on your request.'],
        ['How many quotes will I get?', 'Up to 3. Sometimes there may be fewer, if fewer companies cover your area or deal with that pest.'],
        $decline,
        ['Are the treatments safe for children and pets?', 'Companies should use approved products and explain any steps you need to take. Tell us on the form if there are children or pets in the house, and ask each company what products they use.'],
        ['Will I need more than one visit?', "It depends on the pest. A wasp nest is often one visit. Rats, mice and bed bugs often need follow-ups. Ask each company what's included in the price."],
    ],

    'stairlift' => [
        $free,
        ['How much will it cost?', 'It depends on the type of lift and your stairs. Seated stairlifts for straight stairs are advertised from around €2,300 + VAT by one company. Wheelchair platform lifts and curved stairlifts are made to measure, so companies usually survey first. Comparing up to 3 quotes is the easiest way to see a fair price.'],
        ['Can I get a grant or help with the cost?', 'You may be able to get a grant. Check with your local council (for Westmeath, Westmeath County Council). The Housing Adaptation Grant for People with a Disability can cover works such as stairlifts and adaptations for wheelchair access. The Mobility Aids Grant and the Housing Aid for Older People grant may also help, depending on your situation. Grants are means-tested and not guaranteed. Apply before you start any work. You may also be able to claim a VAT refund on aids for people with disabilities, including stairlifts. Check with Revenue.'],
        ['Who does the work?', 'A local stairlift company, not Property Quote Deals. We match you with companies and pass on your request.'],
        ['How many quotes will I get?', 'Up to 3. Sometimes there may be fewer, if fewer companies cover your area.'],
        $decline,
        ['Will someone visit my home first?', 'Often, yes. Companies usually visit and survey your stairs before giving a final price.'],
        ["What if I'm not sure which type of lift I need?", 'Pick "Not sure" on the form. An occupational therapist (through the HSE or privately) can assess what\'s best for you or your family member. The companies can also talk you through the options.'],
        ['What happens to my details?', "We send them to up to 3 local stairlift companies so they can contact you with a quote. We don't sell them to anyone else."],
    ],
    'wetroom' => [
        $free,
        ['How much will it cost?', 'It depends on the size of the room, the floor and the fittings. Companies usually visit and measure first, then give a price. Comparing up to 3 quotes is the easiest way to see a fair price.'],
        ['Can I get a grant or help with the cost?', 'You may be able to get a grant. Check with your local council (for Westmeath, Westmeath County Council). The Housing Adaptation Grant for People with a Disability can cover works such as accessible showers and adaptations for wheelchair access. The Mobility Aids Grant and the Housing Aid for Older People grant may also help, depending on your situation. Grants are means-tested and not guaranteed. Apply before you start any work.'],
        ['Who does the work?', 'A local wet room company, not Property Quote Deals. We match you with companies and pass on your request.'],
        ['How many quotes will I get?', 'Up to 3. Sometimes there may be fewer, if fewer companies cover your area.'],
        $decline,
        ['Will someone visit my home first?', 'Often, yes. Companies usually visit, measure up and check the floor before giving a final price.'],
        ['Can a wet room be fitted upstairs?', 'Sometimes. It depends on the floor and the drainage, so the companies will check when they visit.'],
        ['Do I need an assessment for a wet room for accessibility?', 'It can help. An occupational therapist (through the HSE or privately) can advise on what layout suits you or your family member. A council grant may also need one.'],
        ['What happens to my details?', "We send them to up to 3 local wet room companies so they can contact you with a quote. We don't sell them to anyone else."],
    ],
];
