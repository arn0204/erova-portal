<?php

return [
    /*
     * Available vendor options: bootstrap-3, bootstrap-4, bootstrap-5
     */
    'vendor' => 'bootstrap-5',

    'defaults' => [
        'button' => [
            'block' => true,
        ],
    ],

    'extensions' => [
        'helper' => RidgeonNetwork\Formed\Extensions\Helper::class,
    ],

    'handlers' => [
        'button'   => [
            'class'      => RidgeonNetwork\Formed\Elements\Button::class,
            'extensions' => [],
        ],
        'checkbox' => [
            'class'      => RidgeonNetwork\Formed\Elements\Checkbox::class,
            'extensions' => [],
        ],
        'form'     => [
            'class'      => RidgeonNetwork\Formed\Elements\Form::class,
            'extensions' => [],
        ],
        'input'    => [
            'class'      => RidgeonNetwork\Formed\Elements\Input::class,
            'extensions' => ['helper'],
        ],
        'select'   => [
            'class'      => RidgeonNetwork\Formed\Elements\Select::class,
            'extensions' => ['helper'],
        ],
    ],

    'handler_redirects' => [
        'binary' => 'select.binary',
        'noYes'  => 'select.noYes',
        'yesNo'  => 'select.yesNo',
        'open'   => 'form.create',
        'submit' => 'button.submit',
    ],

    'enable_placeholders' => true,

    'placeholders' => [

    ],

    'selectize' => [
        'enable' => false,

        'auto' => false,

        'class' => 'auto-sz',

        'whitelist' => [

        ],

        'blacklist' => [

        ],
    ],

    'html' => [
        'helper' => [
            'prefix' => ' <small class="form-text text-muted">',
            'suffix' => '</small>',
        ],
    ],

    'types' => [
        'email' => 'email',

        'hidden' => 'hidden',

        'number' => 'number',

        'password'              => 'password',
        'password_confirmation' => 'password',

        'select' => 'select',

        'submit' => 'submit',

        'text' => 'text',

        'textarea' => 'textarea',

        'image' => 'file',

        'phone' => 'input',
    ],

    'vendors' => [
        'bootstrap-3' => RidgeonNetwork\Formed\Templates\Bootstrap3::class,
        'bootstrap-4' => RidgeonNetwork\Formed\Templates\Bootstrap4::class,
        'bootstrap-5' => RidgeonNetwork\Formed\Templates\Bootstrap5::class,
    ],

    'vendor_specific' => [
        'bootstrap-4' => [
            // Toggle whether custom checkbox elements are used vs native browser
            'custom_checkbox' => false,
            'custom_radio'    => false,
        ],
    ],
];
