<?php

// Compact builder for draft service pages. Each list is stored one item per line.
return fn (string $slug, string $name, string $summary, string $body, array $signs, array $problems, array $process, array $benefits) => [
    'slug' => $slug, 'name' => $name, 'summary' => $summary, 'body' => $body,
    'signs' => implode("\n", $signs), 'problems' => implode("\n", $problems),
    'process' => implode("\n", $process), 'benefits' => implode("\n", $benefits),
    'seo_title' => $name.' Quotes Ireland',
    'seo_description' => 'Get up to 3 free quotes for '.lcfirst($name).' from local companies in Ireland. No obligation.',
];
