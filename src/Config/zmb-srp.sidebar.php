<?php

return [
    'zmb-srp' => [
        'name' => 'SRP',
        'icon' => 'fas fa-shield-alt',
        'route_segment' => 'zmb-srp',
        'permission' => 'zmb-srp.request',
        'entries' => [
            [
                'name' => 'Request SRP',
                'icon' => 'fas fa-file-medical',
                'route' => 'zmb-srp.request',
                'permission' => 'zmb-srp.request',
            ],
            [
                'name' => 'Approval',
                'icon' => 'fas fa-gavel',
                'route' => 'zmb-srp.admin',
                'permission' => 'zmb-srp.settle',
            ],
            [
                'name' => 'Settings',
                'icon' => 'fas fa-cogs',
                'route' => 'zmb-srp.settings',
                'permission' => 'zmb-srp.settings',
            ],
        ],
    ],
];
