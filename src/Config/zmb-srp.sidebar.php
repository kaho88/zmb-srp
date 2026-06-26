<?php

return [
    'zmb-srp' => [
        'name' => 'ZMB SRP',
        'icon' => 'fas fa-shield-alt',
        'route_segment' => 'zmb-srp',
        'permission' => 'zmb-srp.request',
        'entries' => [
            [
                'name' => 'Request',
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
