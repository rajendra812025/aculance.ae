<?php

return [

    'default' => [

        /*
         * Supported formats: png, eps, svg
         */
        'format' => 'png',

        /*
         * Size of the QR code
         */
        'size' => 300,

        /*
         * Margin of the QR code
         */
        'margin' => 10,

        'writer' => 'SvgWriter',
    ],

];
