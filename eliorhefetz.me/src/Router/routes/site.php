<?php
return [
    '' => [
        'view'        => 'index',
        'title'       => 'Elior Hefetz | Portfolio',
        'description' => 'Software Engineering Student & Web Developer specializing in ERP Systems and Business Automation.',
        'assets'      => [
            'css' => [
                '/assets/css/menu.css',
                '/assets/css/footer.css',
                '/assets/css/index.css',
            ],
            'js'  => [
                '/assets/js/menu.js',
                '/assets/js/index.js',
            ],
        ],
    ],

    'index' => [
        'view'        => 'index',
        'title'       => 'Elior Hefetz | Portfolio',
        'description' => 'Software Engineering Student & Web Developer specializing in ERP Systems and Business Automation.',
        'assets'      => [
            'css' => [
                '/assets/css/menu.css',
                '/assets/css/footer.css',
                '/assets/css/index.css',
            ],
            'js'  => [
                '/assets/js/menu.js',
                '/assets/js/index.js',
            ],
        ],
    ],

    'code-lab' => [
        'view'        => 'code-lab',
        'title'       => 'Elior Hefetz | Code Lab',
        'description' => 'Runnable demos, code showcases, and technical experiments by Elior Hefetz.',
        'assets'      => [
            'css' => [
                '/assets/css/menu.css',
                '/assets/css/footer.css',
                '/assets/css/code-lab.css',
            ],
            'js'  => [
                '/assets/js/menu.js',
                '/assets/js/code-lab.js',
            ],
        ],
    ],

    'privacy-policy' => [
        'view'        => 'privacy-policy',
        'title'       => 'Privacy Policy',
        'description' => 'Privacy Policy for eliorhefetz.me, including information about contact form submissions, cookies, analytics, and data handling.',
        'assets'      => [
            'css' => [
                '/assets/css/menu.css',
                '/assets/css/footer.css',
                '/assets/css/privacy-policy.css',
            ],
            'js'  => [
                '/assets/js/menu.js',
            ],
        ],
    ],


    'terms-of-use' => [
        'view'        => 'terms-of-use',
        'title'       => 'Terms of Use',
        'description' => 'Terms of Use for eliorhefetz.me, including permitted use, content ownership, disclaimers, and contact terms.',
        'assets'      => [
            'css' => [
                '/assets/css/menu.css',
                '/assets/css/footer.css',
                '/assets/css/terms.css',
            ],
            'js'  => [
                '/assets/js/menu.js',
            ],
        ],
    ],
    
    'accessibility-statement' => [
    'view'        => 'accessibility-statement',
    'title'       => 'Accessibility Statement',
    'description' => 'Accessibility Statement for eliorhefetz.me, including accessibility features, keyboard support, display adjustments, and contact information for accessibility issues.',
    'assets'      => [
        'css' => [
            '/assets/css/menu.css',
            '/assets/css/footer.css',
            '/assets/css/accessibility-statement.css',
        ],
        'js'  => [
            '/assets/js/menu.js',
        ],
    ],
],
    
    'contact-submit' => [
        'method' => 'POST',
        'api'    => '../Http/contact-submit.php',
    ],
];