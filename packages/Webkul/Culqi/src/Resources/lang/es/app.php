<?php

return [
    'checkout' => [
        'pay' => 'Pagar',
    ],

    'errors' => [
        'invalid-configs'      => 'Parece que hay un problema de configuración con el método de pago Culqi. Por favor, contacte con el propietario de la tienda para obtener ayuda.',
        'something-went-wrong' => 'Ocurrió un error con el método de pago Culqi. Por favor, contacte con el propietario de la tienda para obtener ayuda.',
        'in-progress'               => 'Tu pago ya se está procesando. Espera unos segundos y no cierres esta página.',
        'charge-not-completed'      => 'El pago no se completó. Intenta nuevamente o usa otro medio de pago.',
        'cart-changed'              => 'El total de tu carrito cambió mientras pagabas. Vuelve a presionar «Pagar» para generar un nuevo código de pago.',
        'order-failed-refunded'     => 'No pudimos registrar tu pedido y el cobro fue anulado automáticamente. No se realizó ningún cargo; intenta nuevamente.',
        'order-failed-not-refunded' => 'Tu pago se realizó, pero no pudimos registrar el pedido. Contáctanos con el comprobante de Culqi y lo resolveremos de inmediato.',
    ],
];
