<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Settings
    |--------------------------------------------------------------------------
    |
    | Set some default values. It is possible to add all defines that can be set
    | in dompdf_config.inc.php. You can also override the entire config file.
    |
    */
    'show_warnings' => false,   // Throw an Exception on warnings from dompdf

    'public_path' => null,  // Override the public path if needed

    /*
     * Dejavu Sans font is missing glyphs for converted entities, turn it off if you need to show € and £.
     */
    'convert_entities' => true,

    'options' => [
        // ==========================================================
        // [นี่คือส่วนที่ 1 ที่เพิ่มเข้าไป]
        // ลงทะเบียนฟอนต์ภาษาไทย 'sarabun'
        // ตรวจสอบให้แน่ใจว่าคุณได้คัดลอกไฟล์ .ttf ไปไว้ใน /storage/fonts/ แล้ว
        // ==========================================================
        'font_family_defs' => [
            'sarabun' => [
                'R'  => storage_path('fonts/Sarabun-Regular.ttf'),    // Font ปกติ
                'B'  => storage_path('fonts/Sarabun-Bold.ttf'),        // Font ตัวหนา
                // (ถ้าคุณไม่มีไฟล์ Italic 2 บรรทัดล่างนี้ สามารถลบทิ้งได้)
                'I'  => storage_path('fonts/Sarabun-Italic.ttf'),      // Font ตัวเอียง
                'BI' => storage_path('fonts/Sarabun-BoldItalic.ttf'), // Font หนา+เอียง
            ],
        ],
        // ==========================================================
        
        /**
         * The location of the DOMPDF font directory
         *
         * ... (คำอธิบาย) ...
         */
        'font_dir' => storage_path('fonts'), // advised by dompdf (https://github.com/dompdf/dompdf/pull/782)

        /**
         * The location of the DOMPDF font cache directory
         *
         * ... (คำอธิบาย) ...
         */
        'font_cache' => storage_path('fonts'),

        /**
         * The location of a temporary directory.
         *
         * ... (คำอธิบาย) ...
         */
        'temp_dir' => sys_get_temp_dir(),

        /**
         * ==== IMPORTANT ====
         *
         * ... (คำอธิบาย) ...
         */
        'chroot' => realpath(base_path()),

        /**
         * Protocol whitelist
         *
         * ... (คำอธิบาย) ...
         * @var array
         */
        'allowed_protocols' => [
            'data://' => ['rules' => []],
            'file://' => ['rules' => []],
            'http://' => ['rules' => []],
            'https://' => ['rules' => []],
        ],

        /**
         * Operational artifact (log files, temporary files) path validation
         */
        'artifactPathValidation' => null,

        /**
         * @var string
         */
        'log_output_file' => null,

        /**
         * Whether to enable font subsetting or not.
         */
        'enable_font_subsetting' => false,

        /**
         * The PDF rendering backend to use
         *
         * ... (คำอธิบาย) ...
         */
        'pdf_backend' => 'CPDF',

        /**
         * html target media view which should be rendered into pdf.
         *
         * ... (คำอธิบาย) ...
         */
        'default_media_type' => 'screen',

        /**
         * The default paper size.
         *
         * ... (คำอธิบาย) ...
         */
        'default_paper_size' => 'a4',

        /**
         * The default paper orientation.
         *
         * ... (คำอธิบาย) ...
         * @var string
         */
        'default_paper_orientation' => 'portrait',

        /**
         * The default font family
         *
         * ... (คำอธิบาย) ...
         * @var string
         */
        // ==========================================================
        // [นี่คือส่วนที่ 2 ที่แก้ไข]
        // เปลี่ยนฟอนต์เริ่มต้นจาก 'serif' เป็น 'sarabun'
        // ==========================================================
        'default_font' => 'sarabun',
        // ==========================================================

        /**
         * Image DPI setting
         *
         * ... (คำอธิบาย) ...
         * @var int
         */
        'dpi' => 96,

        /**
         * Enable embedded PHP
         *
         * ... (คำอธิบาย) ...
         * @var bool
         */
        'enable_php' => false,

        /**
         * Rnable inline JavaScript
         *
         * ... (คำอธิบาย) ...
         * @var bool
         */
        'enable_javascript' => true,

        /**
         * Enable remote file access
         *
         * ... (คำอธิบาย) ...
         * @var bool
         */
        'enable_remote' => false, // [สำคัญ] ควรเป็น false เพื่อความปลอดภัย

        /**
         * List of allowed remote hosts
         *
         * ... (คำอธิบาย) ...
         * @var array|null
         */
        'allowed_remote_hosts' => null,

        /**
         * A ratio applied to the fonts height to be more like browsers' line height
         */
        'font_height_ratio' => 1.1,

        /**
         * Use the HTML5 Lib parser
         *
         * @deprecated This feature is now always on in dompdf 2.x
         *
         * @var bool
         */
        'enable_html5_parser' => true,
    ],

];
