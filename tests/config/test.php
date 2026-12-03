<?php

/**
 * Shared config for all test suites.
 * The module lists itself: since HumHub 1.20 a suite runs with exactly the modules listed here. Enabling it activates
 * its theme.
 */
return [
    'modules' => ['clean-theme'],
    'fixtures' => [
        'default',
    ],
];
