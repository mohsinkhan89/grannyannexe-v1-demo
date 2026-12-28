<?php

return [
    // Only trust proxy IPs/CIDRs controlled by the deployment operator.
    'trusted_proxies' => array_filter(array_map('trim', explode(',', env('TRUSTED_PROXIES', '')))),
    'redirects' => [
        '/contact' => '/contact-us',
        '/service/purpose-built-garden-annexes-premium-steel-frame-installation' => '/service/premium-steel-frame-granny-annexes-designed-for-independent-living',
        '/client-testimonials/12m-x-6m-luxury-granny-annexe-client-handover' => '/client-testimonials/12m-x-6m-steel-frame-garden-annexe-bespoke-garden-living',
        '/client-testimonials/9-2m-x-3-5m-contemporary-granny-annexe-client-handover' => '/client-testimonials/9-2m-x-3-5m-contemporary-granny-annexe-stylish-compact-garden-living',
    ],
    'testimonials' => [
        '12m-x-6m-steel-frame-garden-annexe-bespoke-garden-living',
        '9-2m-x-3-5m-contemporary-granny-annexe-stylish-compact-garden-living',
        '9m-x-6m-accessible-luxury-granny-annexe-client-handover',
        '6m-x-6-6m-contemporary-luxury-granny-annexe-client-handover',
        '9m-x-4m-luxury-pitched-roof-granny-annexe-client-handover',
        '13-5m-x-6-5m-luxury-two-bedroom-granny-annexe-client-handover',
        '7m-x-6-81m-two-bedroom-granny-annexe-rowley-regis',
        'stockton-on-tees-garden-annexe-project-walkthrough',
        '9-93m-x-4-70m-one-bedroom-granny-annexe-staines-client-handover',
    ],
];
