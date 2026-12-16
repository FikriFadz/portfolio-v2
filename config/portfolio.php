<?php

return [
    'name'     => 'Fikri Fadzil',
    'brand'    => 'Fikri.Dev',
    'title'    => 'Website Developer',
    'since'    => 2026,
    'location' => 'Selangor, Malaysia',
    'email'    => env('PORTFOLIO_EMAIL', 'fikrifadzil28@gmail.com'),
    'whatsapp' => ['url' => 'https://wa.me/60183675135', 'label' => '+60 18-367 5135'],
    'experience_years' => 3,
    'public_repos' => [
        'count' => 21,
        'suffix' => '+',
        'snapshot_at' => '2026-12',
    ],

    'images' => [
        'hero'     => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1900&q=80',
        'portrait' => 'https://images.unsplash.com/photo-1531891437562-4301cf35b7e4?auto=format&fit=crop&w=900&q=80',
        'about'    => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=900&q=80',
    ],

    'projects' => [
        ['title' => 'Admin Dashboard', 'text' => 'A dashboard for a small business to track sales and customers.',
         'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1000&q=80',
         'stack' => ['React', 'Node.js', 'MongoDB'], 'progress' => 88, 'url' => null],
        ['title' => 'Shop Online', 'text' => 'An online shop with payment, cart, and order tracking.',
         'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a455?auto=format&fit=crop&w=1000&q=80',
         'stack' => ['Next.js', 'Stripe', 'Tailwind'], 'progress' => 72, 'url' => null],
        ['title' => 'API & Automation', 'text' => 'An API that sends data automatically between two systems.',
         'image' => 'https://images.unsplash.com/photo-1555949963-aa79dcee981c?auto=format&fit=crop&w=1000&q=80',
         'stack' => ['Python', 'FastAPI', 'Docker'], 'progress' => 95, 'url' => null],
        ['title' => 'Mobile App', 'text' => 'A simple app for tracking daily tasks and goals.',
         'image' => 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=1000&q=80',
         'stack' => ['Flutter', 'Firebase'], 'progress' => 64, 'url' => null],
    ],

    'skills' => [
        ['level' => 'A+', 'title' => 'JavaScript',    'text' => 'React, Vue, and modern web apps.',      'icon' => 'M8 6l-5 6 5 6M16 6l5 6-5 6'],
        ['level' => 'A',  'title' => 'HTML & CSS',    'text' => 'Layout, design, and responsive pages.', 'icon' => 'M4 4h16v16H4zM4 10h16M10 4v16'],
        ['level' => 'A',  'title' => 'Backend',       'text' => 'Node.js, Python, and database work.',   'icon' => 'M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z'],
        ['level' => 'B+', 'title' => 'Git & CI/CD',   'text' => 'Version control and deployment.',       'icon' => 'M4 7h16v12H4zM4 7l8 6 8-6'],
        ['level' => 'A',  'title' => 'Responsive UI', 'text' => 'Works on phone, tablet, and desktop.',  'icon' => 'M12 2v20M2 12h20M6 6l12 12M18 6L6 18'],
        ['level' => 'A+', 'title' => 'Performance',   'text' => 'Fast loading and clean code.',          'icon' => 'M3 3v18h18M7 15l4-5 3 3 4-6'],
        ['level' => 'A',  'title' => 'REST & API',    'text' => 'Build and connect services.',           'icon' => 'M4 6h16v12H4zM8 10h8'],
        ['level' => 'B+', 'title' => 'Debugging',     'text' => 'Find and fix problems quickly.',        'icon' => 'M12 3a9 9 0 100 18 9 9 0 000-18zM12 7v5l3 2'],
    ],

    'stats' => [
        ['id' => 'projects', 'count' => null, 'suffix' => '', 'label' => 'PROJECTS'],
        ['id' => 'public-repos', 'count' => null, 'suffix' => '+', 'label' => 'PUBLIC REPOS · DEC 2026 SNAPSHOT'],
        ['id' => 'experience', 'count' => null, 'suffix' => '+', 'label' => 'YEARS EXPERIENCE'],
    ],

    'socials' => [
        ['label' => 'GitHub',   'text' => 'GH', 'url' => 'https://github.com/FikriFadz'],
        ['label' => 'LinkedIn', 'text' => 'IN', 'url' => 'https://www.linkedin.com/in/fikri-fadzil/'],
    ],

    'nav' => [
        ['id' => 'home',    'label' => 'Home',    'icon' => 'M3 11l9-7 9 7M5 10v10h14V10'],
        ['id' => 'library', 'label' => 'Library', 'icon' => 'M4 5h16v14H4zM4 9h16M9 9v10'],
        ['id' => 'skills',  'label' => 'Skills',  'icon' => 'M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z'],
        ['id' => 'about',   'label' => 'About',   'icon' => 'M12 4a4 4 0 100 8 4 4 0 000-8zM4 21c0-4 3.6-7 8-7s8 3 8 7'],
        ['id' => 'contact', 'label' => 'Contact', 'icon' => 'M4 6h16v12H4zM4 7l8 6 8-6'],
    ],
];
