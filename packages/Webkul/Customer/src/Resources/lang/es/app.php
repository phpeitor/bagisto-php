<?php

return [
    'validations' => [
        'captcha' => [
            'captcha' => '¡Algo salió mal! Inténtalo de nuevo.',
            'required' => 'Seleccione CAPTCHA',
        ],

        'vat-id' => [
            'invalid-format' => 'El ID fiscal no tiene un formato válido.',
            'invalid-pe'     => 'Ingresa un RUC (11 dígitos), DNI (8 dígitos) o carné de extranjería (9 a 12 caracteres) válido.',
        ],
    ],
];
