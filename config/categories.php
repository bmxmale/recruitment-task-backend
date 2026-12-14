<?php

declare(strict_types=1);

return [
    [
        'id' => 10,
        'name' => 'Product',
        'children' => [
            [
                'id' => 12,
                'name' => 'Accounts',
                'children' => [
                    ['id' => 13, 'name' => 'Permissions', 'children' => []],
                ],
            ],
        ],
    ],
    [
        'id' => 20,
        'name' => 'Billing',
        'children' => [
            ['id' => 21, 'name' => 'Invoices', 'children' => []],
        ],
    ],
];
