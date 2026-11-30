<?php

namespace Webkul\Culqi\Http\Controllers;

use GuzzleHttp\Exception\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Webkul\Checkout\Facades\Cart;
use Webkul\Sales\Models\Order;
use Webkul\Sales\Repositories\InvoiceRepository;
use Webkul\Sales\Repositories\OrderRepository;
use Webkul\Sales\Repositories\OrderTransactionRepository;
use Webkul\Sales\Transformers\OrderResource;

class ChargeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(
        protected OrderRepository $orderRepository,
        protected InvoiceRepository $invoiceRepository,
        protected OrderTransactionRepository $orderTransactionRepository
    ) {}

    /**
     * Charge the Culqi token and, on success, place the order.
     *
     * @return JsonResponse
     */
    public function store()
    {
        return $this->withCartLock(Cart::getCart(), function ($cart) {
            try {
                $this->validateOrder($cart);

                // Totals are recalculated BEFORE charging, so the amount charged is
                // exactly the one the order is created with.
                $cart = $this->freshCart();

                if (! $cart) {
                    return $this->errorResponse();
                }

                $this->validateOrder($cart);

                $charge = $this->createCharge((string) request()->input('token_id'), $cart);
            } catch (\Exception $e) {
                return $this->errorResponse($e->getMessage());
            }

            // From here on the customer's money is already taken: if the order can't
            // be created, the charge is refunded instead of leaving it orphaned.
            try {
                $order = $this->orderRepository->create((new OrderResource($cart))->jsonSerialize());
            } catch (\Throwable $e) {
                report($e);

                $refunded = $this->refundCharge($charge, 'Order creation failed: '.$e->getMessage());

                return $this->errorResponse(trans($refunded
                    ? 'culqi::app.errors.order-failed-refunded'
                    : 'culqi::app.errors.order-failed-not-refunded'));
            }

            $this->completeOrder($order, $charge);

            Cart::deActivateCart();

            session()->flash('order_id', $order->id);

            return response()->json(['success' => true]);
        });
    }

    /**
     * Create a charge on Culqi using the tokenized card.
     *
     * @param  string  $tokenId
     * @param  \Webkul\Checkout\Contracts\Cart  $cart
     * @return array
     */
    protected function createCharge($tokenId, $cart)
    {
        if (! $tokenId) {
            throw new \Exception(trans('culqi::app.errors.something-went-wrong'));
        }

        try {
            $response = $this->client()->post('https://api.culqi.com/v2/charges', [
                'json' => [
                    'amount'        => $this->amountInCents($cart),
                    'currency_code' => $cart->cart_currency_code,
                    'email'         => $cart->billing_address->email,
                    'source_id'     => $tokenId,
                    'description'   => 'Order for cart #'.$cart->id,
                    'metadata'      => ['cart_id' => (string) $cart->id],
                ],
            ]);
        } catch (RequestException $e) {
            $body = $e->getResponse()
                ? json_decode((string) $e->getResponse()->getBody(), true)
                : null;

            Log::channel('culqi')->warning('Culqi charge declined', [
                'cart_id' => $cart->id,
                'code'    => $body['code'] ?? null,
                'message' => $body['merchant_message'] ?? $e->getMessage(),
            ]);

            throw new \Exception($body['user_message'] ?? trans('culqi::app.errors.something-went-wrong'));
        }

        $charge = json_decode((string) $response->getBody(), true);

        // A finished sale comes back as 201 + object "charge". Anything else (e.g. a
        // 200 with action_code REVIEW asking for 3DS authentication) is not a
        // completed payment and must not turn into an order.
        if (
            $response->getStatusCode() !== 201
            || ($charge['object'] ?? null) !== 'charge'
            || empty($charge['id'])
        ) {
            Log::channel('culqi')->warning('Culqi charge not completed', [
                'cart_id'     => $cart->id,
                'status'      => $response->getStatusCode(),
                'action_code' => $charge['action_code'] ?? null,
            ]);

            throw new \Exception($charge['user_message'] ?? trans('culqi::app.errors.charge-not-completed'));
        }

        return $charge;
    }

    /**
     * Mark the freshly created order as paid: link the Culqi charge to it,
     * then move it to processing and invoice it. The customer already paid
     * and the order exists, so failures here are logged for the admin to
     * finish by hand instead of being reported to the customer as an error.
     *
     * @param  \Webkul\Sales\Contracts\Order  $order
     * @return void
     */
    protected function completeOrder($order, array $charge)
    {
        try {
            $transaction = $this->orderTransactionRepository->create([
                'transaction_id' => $charge['id'],
                'status'         => $charge['outcome']['type'] ?? 'paid',
                'type'           => 'charge',
                'amount'         => $charge['amount'] / 100,
                'payment_method' => 'culqi',
                'order_id'       => $order->id,
                'invoice_id'     => 0,
                'data'           => json_encode([
                    'charge_id'      => $charge['id'],
                    'amount'         => $charge['amount'],
                    'currency_code'  => $charge['currency_code'] ?? null,
                    'reference_code' => $charge['reference_code'] ?? null,
                    'outcome'        => $charge['outcome'] ?? null,
                ]),
            ]);

            $this->orderRepository->update(['status' => Order::STATUS_PROCESSING], $order->id);

            $order->refresh();

            if ($order->canInvoice()) {
                $invoice = $this->invoiceRepository->create($this->prepareInvoiceData($order));

                $this->orderTransactionRepository->update(['invoice_id' => $invoice->id], $transaction->id);
            }
        } catch (\Throwable $e) {
            report($e);

            Log::channel('culqi')->critical('Culqi charge succeeded but the order could not be completed — finish it manually', [
                'order_id'  => $order->id,
                'charge_id' => $charge['id'],
                'error'     => $e->getMessage(),
            ]);
        }
    }

    /**
     * Refund a whole charge on Culqi.
     */
    protected function refundCharge(array $charge, string $reason): bool
    {
        try {
            $this->client()->post('https://api.culqi.com/v2/refunds', [
                'json' => [
                    'amount'    => $charge['amount'],
                    'charge_id' => $charge['id'],
                    'reason'    => 'solicitud_comprador',
                ],
            ]);

            Log::channel('culqi')->error('Culqi charge refunded because the order could not be created', [
                'charge_id' => $charge['id'],
                'amount'    => $charge['amount'],
                'reason'    => $reason,
            ]);

            return true;
        } catch (\Throwable $e) {
            report($e);

            Log::channel('culqi')->critical('Culqi charge taken WITHOUT an order and the refund failed — refund it manually from CulqiPanel', [
                'charge_id' => $charge['id'],
                'amount'    => $charge['amount'],
                'reason'    => $reason,
                'error'     => $e->getMessage(),
            ]);

            return false;
        }
    }
}
