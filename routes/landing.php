<?php

require_once LIB_PATH . '/inventory.php';

$why  = json_decode((string) setting('why_us'), true) ?: [];
$tst  = json_decode((string) setting('testimonials'), true) ?: [];
$faq  = json_decode((string) setting('faq'), true) ?: [];

$jsonld = [
    [
        '@context' => 'https://schema.org', '@type' => 'WebSite',
        'name' => setting('site_name', 'OTPVerify'),
        'url' => url('/'),
        'description' => setting('site_description'),
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => url('/pricing') . '?q={query}',
            'query-input' => 'required name=query',
        ],
    ],
    [
        '@context' => 'https://schema.org', '@type' => 'FAQPage',
        'mainEntity' => array_map(fn($q) => [
            '@type' => 'Question',
            'name' => $q[0] ?? '',
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1] ?? ''],
        ], $faq),
    ],
];

layout('public/landing', [
    'seo' => [
        'jsonld' => $jsonld[0],
        'title'  => setting('site_name', 'OTPVerify') . ' - ' . setting('site_tagline'),
    ],
    'why'  => $why,
    'tst'  => $tst,
    'faq'  => $faq,
    'jsonld_extra' => $jsonld[1],
]);
