<?php

namespace Webkul\Culqi\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Cache;
use Webkul\Checkout\Facades\Cart;

class Controller extends BaseController
{
    use DispatchesJobs, ValidatesRequests;

    /**
     * Seconds a cart stays locked while it's being charged / turned into an order.
     */
    protected const CART_LOCK_SECONDS = 60;

    /**
     * Validate the cart before charging/placing the order.
     *
     * @param  \Webkul\Checkout\Contracts\Cart  $cart
     * @return void
     */
    protected function validateOrder($cart)
    {
        $minimumOrderAmount = (float) core()->getConfigData('sales.order_settings.minimum_order.minimum_order_amount') ?: 0;

        if (! Cart::haveMinimumOrderAmount()) {
            throw new \Exception(trans('shop::app.checkout.cart.minimum-order-message', ['amount' => core()->currency($minimumOrderAmount)]));
        }

        if (
            $cart->haveStockableItems()
            && ! $cart->shipping_address
        ) {
            throw new \Exception(trans('shop::app.checkout.cart.check-shipping-address'));
        }

        if (! $cart->billing_address) {
            throw new \Exception(trans('shop::app.checkout.cart.check-billing-address'));
        }

        if (
            $cart->haveStockableItems()
            && ! $cart->selected_shipping_rate
        ) {
            throw new \Exception(trans('shop::app.checkout.cart.specify-shipping-method'));
        }

        if (! $cart->payment) {
            throw new \Exception(trans('shop::app.checkout.cart.specify-payment-method'));
        }
    }

    /**
     * Recalculate the cart totals and return the fresh cart, so the amount sent
     * to Culqi is always the same one the Bagisto order will be created with.
     *
     * @return \Webkul\Checkout\Contracts\Cart|null
     */
    protected function freshCart()
    {
        Cart::collectTotals();

        return Cart::getCart();
    }

    /**
     * Cart grand total in cents, the unit Culqi works with.
     *
     * @param  \Webkul\Checkout\Contracts\Cart  $cart
     */
    protected function amountInCents($cart): int
    {
        return (int) round($cart->grand_total * 100);
    }

    /**
     * Run the callback holding an exclusive lock on the cart, so two concurrent
     * requests (double click, two tabs) can't charge or place the same cart twice.
     * The cart's active flag is re-read from the database once the lock is held.
     *
     * @param  \Webkul\Checkout\Contracts\Cart|null  $cart
     * @return \Illuminate\Http\JsonResponse
     */
    protected function withCartLock($cart, callable $callback)
    {
        if (! $cart) {
            return $this->errorResponse();
        }

        $lock = Cache::lock('culqi-cart-'.$cart->id, static::CART_LOCK_SECONDS);

        if (! $lock->get()) {
            return $this->errorResponse(trans('culqi::app.errors.in-progress'), 409);
        }

        try {
            $cart->refresh();

            if (! $cart->is_active) {
                return $this->errorResponse();
            }

            return $callback($cart);
        } finally {
            $lock->release();
        }
    }

    /**
     * JSON error response for the storefront widget.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function errorResponse(?string $message = null, int $status = 400)
    {
        return response()->json([
            'message' => $message ?: trans('culqi::app.errors.something-went-wrong'),
        ], $status);
    }

    /**
     * HTTP client authenticated against Culqi's API.
     */
    protected function client(): Client
    {
        return new Client([
            'timeout' => 30,
            'headers' => [
                'Authorization' => 'Bearer '.core()->getConfigData('sales.payment_methods.culqi.secret_key'),
                'Content-Type'  => 'application/json',
            ],
        ]);
    }

    /**
     * Prepare invoice data for the order.
     *
     * @param  Order  $order
     * @return array
     */
    protected function prepareInvoiceData($order)
    {
        $invoiceData = ['order_id' => $order->id];

        foreach ($order->items as $item) {
            $invoiceData['invoice']['items'][$item->id] = $item->qty_to_invoice;
        }

        return $invoiceData;
    }
}
