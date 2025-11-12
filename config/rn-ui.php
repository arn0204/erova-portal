<?php

return [

    'controls' => [
        /*
         * The default value for the `autocomplete` attribute. Use `null` to omit the attribute completely.
         */
        'autocomplete' => 'off',

        'select' => [
            'selectize' => [
                /*
                 * The default determines if a hook class is added to <select> components by default.
                 */
                'default' => true,

                /*
                 * Customise what hook class is used when selectize is enabled on an element.
                 */
                'class'   => 'auto-sz',
            ],
        ],
    ],

];
