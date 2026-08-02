<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;

/**
 * Controller managing Invoice CRUD operations.
 */
class InvoiceController extends Controller
{
    use AuthorizesRequests;

    /**
     * Create a new InvoiceController instance and authorize resource actions.
     */
    public function __construct()
    {
        $this->authorizeResource(Invoice::class, 'invoice');
    }

    /**
     * Display a listing of all invoices.
     *
     * @return \Illuminate\Http\JsonResponse List of invoice records.
     */
    public function index()
    {
        return response()->json(Invoice::all());
    }

    /**
     * Store a newly created invoice in storage.
     *
     * @param Request $request Incoming HTTP request with invoice payload.
     * @return \Illuminate\Http\JsonResponse Created invoice resource.
     */
    public function store(StoreInvoiceRequest $request)
    {
        $validated = $request->validated();

        $invoice = Invoice::create($validated);
        return response()->json($invoice, 201);
    }

    /**
     * Display the specified invoice.
     *
     * @param Invoice $invoice The target invoice model instance.
     * @return \Illuminate\Http\JsonResponse The invoice resource.
     */
    public function show(Invoice $invoice)
    {
        return response()->json($invoice);
    }

    /**
     * Update the specified invoice in storage.
     *
     * @param Request $request Incoming HTTP request with updated fields.
     * @param Invoice $invoice The target invoice model instance to update.
     * @return \Illuminate\Http\JsonResponse The updated invoice resource.
     */
    public function update(UpdateInvoiceRequest $request, Invoice $invoice)
    {
        $validated = $request->validated();

        $invoice->update($validated);
        return response()->json($invoice);
    }

    /**
     * Remove the specified invoice from storage.
     *
     * @param Invoice $invoice The target invoice model instance to delete.
     * @return \Illuminate\Http\JsonResponse Empty response with 204 No Content status.
     */
    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return response()->json(null, 204);
    }
}
