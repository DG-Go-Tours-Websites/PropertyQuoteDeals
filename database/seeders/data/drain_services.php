<?php

$s = require __DIR__.'/build.php';
$process = ["Tell us what's wrong", 'Local drain companies contact you to confirm the details', 'You compare quotes and book the one you choose'];
$benefits = ['The right equipment for the blockage', 'A company can check why it happened', 'You can compare prices and timings'];

return [
    $s('drain-unblocking', 'Drain unblocking', 'Blocked sinks, showers, toilets, gullies and manholes.', 'A local company can clear the blockage and tell you whether there may be a bigger problem in the pipe.', ['Water draining slowly or not at all', 'Gurgling from plugholes or toilets', 'Water rising in an outside gully or manhole'], ['Overflows and bad smells'], $process, $benefits),
    $s('drain-jetting', 'Drain cleaning and jetting', 'High-pressure water jetting for grease, silt, limescale, wipes and roots.', 'Jetting cleans the inside of the pipe. A company will advise whether it suits your pipe and problem.', ['A drain that keeps blocking', 'Grease or silt build-up'], ['Recurring blockages'], $process, $benefits),
    $s('cctv-drain-surveys', 'CCTV drain surveys', 'A camera survey to find cracks, roots and collapsed pipes.', 'Useful when a drain keeps blocking, or before buying or selling a house. Ask whether a written report and footage are included.', ['Repeated blockages with no clear cause', 'Damp or sinking ground near a drain run', 'Buying an older property'], ['Hidden pipe damage'], $process, $benefits),
    $s('drain-repairs-relining', 'Drain repairs and relining', 'Repairs to damaged pipes, including no-dig relining where suitable.', 'Many damaged pipes can be repaired from the inside. A survey usually comes first to confirm what is possible.', ['A survey shows cracks or joints out of line', 'Roots in the pipe', 'Repeat blockages'], ['Leaks and ground movement'], $process, $benefits),
    $s('septic-tank-emptying', 'Septic tank emptying', "Emptying, cleaning and checks for homes that aren't on the mains.", 'Ask each company about their waste collection permit and what is included in the price.', ['Slow drains throughout the house', 'Smells near the tank or percolation area', 'Pooling water in the garden'], ['Overflow and percolation damage'], $process, $benefits),
    $s('grease-trap-cleaning', 'Grease trap cleaning', 'Emptying and cleaning for restaurants, cafés and takeaways.', 'Regular cleaning helps avoid blocked kitchen drains. Ask what records the company provides.', ['Slow kitchen drains', 'Strong smells from the trap'], ['Blocked drains and interrupted service'], $process, $benefits),
];
