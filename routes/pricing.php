<?php

require_once LIB_PATH . '/inventory.php';

layout('public/pricing', [
    'seo' => [
        'title' => 'All Pricing - ' . setting('site_name'),
        'description' => 'Real-time pricing for thousands of services across 100+ countries.',
        'canonical' => url('/pricing'),
        'jsonld' => [
            '@context' => 'https://schema.org',
            '@type'    => 'CollectionPage',
            'name'     => 'OTP Pricing',
            'url'      => url('/pricing'),
        ],
    ],
]);
