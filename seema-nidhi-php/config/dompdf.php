<?php

return [
    'defaults' => [
        'public_path' => null,
        'options' => [
            'font_cache'           => storage_path('fonts/'),
            'font_dir'             => storage_path('fonts/'),
            'temp_dir'             => sys_get_temp_dir(),
            'chroot'               => realpath(base_path()),
            'allowed_protocols'    => ['data://' => ['rules' => []]],
            'enable_font_subsetting'=> false,
            'pdf_backend'          => 'CPDF',
            'default_media_type'   => 'screen',
            'default_paper_size'   => 'a4',
            'default_paper_orientation' => 'portrait',
            'default_font'         => 'serif',
            'dpi'                  => 96,
            'enable_php'           => false,
            'enable_javascript'    => true,
            'enable_remote'        => true,
            'enable_html5_parser'  => true,
        ],
    ],
];
