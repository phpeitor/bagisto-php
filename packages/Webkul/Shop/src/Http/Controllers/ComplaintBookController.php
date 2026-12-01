<?php

namespace Webkul\Shop\Http\Controllers;

use App\Models\ComplaintBookEntry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Webkul\Shop\Http\Requests\ComplaintBookRequest;
use Webkul\Shop\Mail\ComplaintBookConfirmation;

class ComplaintBookController extends Controller
{
    /**
     * Complaints a single IP can file per hour. Kept generous on purpose: the
     * Libro de Reclamaciones must stay available to real consumers by law, this
     * only stops automated flooding.
     */
    protected const STORE_MAX_PER_HOUR = 5;

    /**
     * DNI lookups a single IP can make per minute / per day. Every lookup spends
     * quota on the paid DNI API and returns a person's name, so it can't be an
     * open, unlimited name-by-DNI service.
     */
    protected const LOOKUP_MAX_PER_MINUTE = 5;

    protected const LOOKUP_MAX_PER_DAY = 20;

    /**
     * Loads the complaint book form for the storefront.
     *
     * @return View
     */
    public function create()
    {
        return view('shop::complaint-book.create');
    }

    /**
     * Stores a new complaint book entry.
     *
     * @return RedirectResponse
     */
    public function store(ComplaintBookRequest $complaintBookRequest)
    {
        $rateKey = 'complaint-book-store:'.$complaintBookRequest->ip();

        if (RateLimiter::tooManyAttempts($rateKey, static::STORE_MAX_PER_HOUR)) {
            session()->flash('error', trans('shop::app.complaint-book.create.too-many-attempts', [
                'minutes' => (int) ceil(RateLimiter::availableIn($rateKey) / 60),
            ]));

            return redirect()->back()->withInput();
        }

        $data = $complaintBookRequest->only([
            'document_type',
            'document_number',
            'last_name',
            'first_name',
            'address',
            'phone',
            'email',
            'good_type',
            'good_description',
            'claimed_amount',
            'type',
            'detail',
            'request',
        ]);

        $entry = ComplaintBookEntry::createWithCorrelative($data);

        RateLimiter::hit($rateKey, 3600);

        try {
            Mail::queue(new ComplaintBookConfirmation($entry));
        } catch (\Exception $e) {
            report($e);
        }

        session()->flash('success', trans('shop::app.complaint-book.create.success', [
            'correlative' => $entry->correlative,
        ]));

        return redirect()->route('shop.complaint_book.create');
    }

    /**
     * Looks up a consumer's full name by their document number, to autofill the form.
     *
     * @return JsonResponse
     */
    public function lookupDocument(Request $request)
    {
        // Only DNI (8 digits) is looked up. The number is appended to the API URL,
        // so anything else could reach other paths/parameters of that API.
        $request->validate([
            'document_number' => 'required|digits:8',
        ]);

        $minuteKey = 'complaint-book-lookup:m:'.$request->ip();

        $dayKey = 'complaint-book-lookup:d:'.$request->ip();

        if (
            RateLimiter::tooManyAttempts($minuteKey, static::LOOKUP_MAX_PER_MINUTE)
            || RateLimiter::tooManyAttempts($dayKey, static::LOOKUP_MAX_PER_DAY)
        ) {
            return response()->json([
                'success' => false,
                'message' => trans('shop::app.complaint-book.create.lookup-too-many'),
            ], 429);
        }

        RateLimiter::hit($minuteKey, 60);

        RateLimiter::hit($dayKey, 86400);

        $apiUrl = config('services.dni.api_url');

        if (! $apiUrl) {
            return response()->json([
                'success' => false,
                'message' => trans('shop::app.complaint-book.create.lookup-unavailable'),
            ]);
        }

        try {
            $response = Http::timeout(6)->get($apiUrl.$request->input('document_number'));
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => trans('shop::app.complaint-book.create.lookup-failed'),
            ]);
        }

        $result = $response->json();

        if (! $response->successful() || empty($result['success']) || empty($result['name'])) {
            return response()->json([
                'success' => false,
                'message' => trans('shop::app.complaint-book.create.lookup-not-found'),
            ]);
        }

        $words = preg_split('/\s+/', trim($result['name']));

        return response()->json([
            'success' => true,
            'last_name' => implode(' ', array_slice($words, 0, 2)),
            'first_name' => implode(' ', array_slice($words, 2)),
        ]);
    }
}
