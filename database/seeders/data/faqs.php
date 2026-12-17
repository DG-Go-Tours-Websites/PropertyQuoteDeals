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
];
