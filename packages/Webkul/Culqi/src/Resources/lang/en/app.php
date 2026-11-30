<?php

return [
    'checkout' => [
        'pay' => 'Pay',
    ],

    'errors' => [
        'invalid-configs'      => 'It seems there is a configuration issue with the Culqi payment method. Please contact the store owner for assistance.',
        'something-went-wrong' => 'Something went wrong with the Culqi payment method. Please contact the store owner for assistance.',
        'in-progress'               => 'Your payment is already being processed. Please wait a few seconds and do not close this page.',
        'charge-not-completed'      => 'The payment was not completed. Please try again or use another payment method.',
        'cart-changed'              => 'Your cart total changed while paying. Press "Pay" again to generate a new payment code.',
        'order-failed-refunded'     => 'We could not register your order and the charge was automatically reversed. You have not been charged; please try again.',
        'order-failed-not-refunded' => 'Your payment went through, but we could not register the order. Please contact us with your Culqi receipt and we will fix it right away.',
    ],
];
