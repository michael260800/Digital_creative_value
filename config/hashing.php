<?php

return [
    'default' => env('HASH_DRIVER', 'bcrypt'),
    'bcrypt' => [
        'rounds' => env('BCRYPT_ROUNDS', 12),
        'verify' => true,
    ],
    'argon' => [
        'memory' => 65536,
        'threads' => 1,
        'time' => 4,
        'verify' => true,
    ],
    'scrypt' => [
        'length' => 64,
        'memory' => 15,
        'factor' => 2,
        'blocks' => 8,
        'parallelization' => 1,
        'verify' => true,
    ],
];
