<?php

namespace Webkul\Culqi\Http\Controllers;

use GuzzleHttp\Exception\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Webkul\Checkout\Facades\Cart;
use Webkul\Sales\Models\Order;
use Webkul\Sales\Repositories\OrderRepository;
use Webkul\Sales\Repositories\OrderTransactionRepository;
use Webkul\Sales\Transformers\OrderResource;

class OrderController extends Controller
{
    /**
     * Session key holding the Culqi Order created for the current cart.
     */
    protected const SESSION_KEY = 'culqi_order';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(
        protected OrderRepository $orderRepository,
        protected OrderTransactionRepository $orderTransactionRepository
    ) {}

    /**
     * Pre-create a Culqi Order for the current cart. Required before opening
     * the checkout widget for the payment methods that don't tokenize
     * (billetera, banca móvil, agente, cuotéalo, PagoEfectivo) — they
     * confirm the payment asynchronously against this order id instead.
     *
     * The order id, amount and currency are remembered server side, so
     * place() can only accept this exact order for this exact cart total.
     *
     * @return JsonResponse
     */
    public function store()
    {
        $cart = Cart::getCart();

        if (
            ! $cart
            || ! $cart->is_active
        ) {
            return $this->errorResponse();
        }

        try {
            $this->validateOrder($cart);

            $cart = $this->freshCart();

            if (! $cart) {
                return $this->errorResponse();
            }

            $culqiOrder = $this->createCulqiOrder($cart);

            session()->put(static::SESSION_KEY, [
                'id'       => $culqiOrder['id'],
                'cart_id'  => $cart->id,
                'amount'   => $this->amountInCents($cart),
                'currency' => $cart->cart_currency_code,
            ]);

            return response()->json(['order_id' => $culqiOrder['id']]);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * Place the Bagisto order once the widget confirms a Culqi Order was
     * generated (i.e., the customer picked a non-card/Yape method and saw
     * the payment instructions). The order stays pending until the
     * `order.status.changed` webhook confirms it was actually paid.
     *
     * @return JsonResponse
     */
    public function place()
    {
        return $this->withCartLock(Cart::getCart(), function ($cart) {
            $culqiOrderId = (string) request()->input('order_id');

            try {
                $this->validateOrder($cart);

                $cart = $this->freshCart();

                if (! $cart) {
                    return $this->errorResponse();
                }

                $this->validateOrder($cart);
            } catch (\Exception $e) {
                return $this->errorResponse($e->getMessage());
            }

            if (! $this->matchesStoredCulqiOrder($culqiOrderId, $cart)) {
                return $this->errorResponse(trans('culqi::app.errors.cart-changed'));
            }

            try {
                return $this->savePendingOrder($culqiOrderId, $cart);
            } catch (\Throwable $e) {
                report($e);

                return $this->errorResponse();
            }
        });
    }

    /**
     * The Culqi Order the widget reports must be the one created by store() for
     * this cart, and the cart total must not have changed since — otherwise a
     * cheap Culqi Order could be used to "pay" for a more expensive cart.
     *
     * @param  \Webkul\Checkout\Contracts\Cart  $cart
     */
    protected function matchesStoredCulqiOrder(string $culqiOrderId, $cart): bool
    {
        $stored = session()->get(static::SESSION_KEY);

        $matches = $culqiOrderId !== ''
            && is_array($stored)
            && hash_equals((string) $stored['id'], $culqiOrderId)
            && (int) $stored['cart_id'] === (int) $cart->id
            && (int) $stored['amount'] === $this->amountInCents($cart)
            && $stored['currency'] === $cart->cart_currency_code;

        if (! $matches) {
            Log::channel('culqi')->warning('Culqi order rejected: it does not match the order created for this cart', [
                'cart_id'         => $cart->id,
                'received_id'     => $culqiOrderId,
                'stored'          => $stored,
                'cart_amount'     => $this->amountInCents($cart),
                'cart_currency'   => $cart->cart_currency_code,
            ]);
        }

        return $matches;
    }

    /**
     * Create the order on Culqi's side.
     *
     * @param  \Webkul\Checkout\Contracts\Cart  $cart
     * @return array
     */
    protected function createCulqiOrder($cart)
    {
        try {
            $response = $this->client()->post('https://api.culqi.com/v2/orders', [
                'json' => [
                    'amount'          => $this->amountInCents($cart),
                    'currency_code'   => $cart->cart_currency_code,
                    'description'     => 'Order for cart #'.$cart->id,
                    'order_number'    => 'cart-'.$cart->id.'-'.now()->timestamp,
                    'client_details'  => [
                        'first_name'   => $cart->billing_address->first_name,
                        'last_name'    => $cart->billing_address->last_name,
                        'email'        => $cart->billing_address->email,
                        'phone_number' => $cart->billing_address->phone,
                    ],
                    'expiration_date' => now()->addDay()->timestamp,
                    'confirm'         => false,
                ],
            ]);
        } catch (RequestException $e) {
            $body = $e->getResponse()
                ? json_decode((string) $e->getResponse()->getBody(), true)
                : null;

            throw new \Exception($body['user_message'] ?? trans('culqi::app.errors.something-went-wrong'));
        }

        $culqiOrder = json_decode((string) $response->getBody(), true);

        if (empty($culqiOrder['id'])) {
            throw new \Exception(trans('culqi::app.errors.something-went-wrong'));
        }

        return $culqiOrder;
    }

    /**
     * Create the Bagisto order as pending payment and record the Culqi
     * order id so the webhook can find it again once the payment resolves.
     *
     * @param  string  $culqiOrderId
     * @param  \Webkul\Checkout\Contracts\Cart  $cart
     * @return JsonResponse
     */
    protected function savePendingOrder($culqiOrderId, $cart)
    {
        $order = $this->orderRepository->create((new OrderResource($cart))->jsonSerialize());

        $this->orderRepository->update(['status' => Order::STATUS_PENDING_PAYMENT], $order->id);

        $this->orderTransactionRepository->create([
            'transaction_id' => $culqiOrderId,
            'status'         => 'pending',
            'type'           => 'order',
            'amount'         => $order->grand_total,
            'payment_method' => 'culqi',
            'order_id'       => $order->id,
            // No invoice exists yet — this transaction only turns into a
            // real invoice once the order.status.changed webhook confirms
            // payment (see WebhookController).
            'invoice_id'     => 0,
            'data'           => json_encode([
                'culqi_order_id' => $culqiOrderId,
                'amount'         => $this->amountInCents($cart),
                'currency_code'  => $cart->cart_currency_code,
            ]),
        ]);

        session()->forget(static::SESSION_KEY);

        Cart::deActivateCart();

        session()->flash('order_id', $order->id);

        return response()->json(['success' => true]);
    }
}
