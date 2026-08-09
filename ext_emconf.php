<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Announcement Widget',
    'description' => 'TYPO3 Dashboard widget that renders a configurable Markdown file as an announcement board.',
    'category' => 'be',
    'author' => '',
    'author_email' => '',
    'state' => 'stable',
    'version' => '1.0.0',
    'constraints' => [
        'depends' => [
            'typo3' => '13.4.0-14.99.99',
            'backend' => '13.4.0-14.99.99',
            'dashboard' => '13.4.0-14.99.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
];
