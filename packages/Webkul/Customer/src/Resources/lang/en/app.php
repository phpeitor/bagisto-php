<?php

return [
    'validations' => [
        'captcha' => [
            'captcha' => 'Something went wrong! Please try again.',
            'required' => 'Please select CAPTCHA',
        ],

        'vat-id' => [
            'invalid-format' => 'Invalid Vat Format',
            'invalid-pe'     => 'Enter a valid RUC (11 digits), DNI (8 digits) or foreigner ID card (9 to 12 characters).',
        ],
    ],
];
