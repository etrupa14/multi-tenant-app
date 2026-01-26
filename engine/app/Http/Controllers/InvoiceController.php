<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Http\Resources\InvoiceResource;
use App\Services\Contracts\InvoiceServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class InvoiceController extends Controller
{
    public function __construct(
        private InvoiceServiceInterface $invoiceService
    ) {}

    /**
     * Display a listing of invoices with pagination
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->only(['status', 'vendor_name']);
        $perPage = $request->input('per_page', 15);

        $invoices = $this->invoiceService->getPaginatedInvoices($filters, $perPage);

        return InvoiceResource::collection($invoices);
    }

    /**
     * Store a newly created invoice
     */
    public function store(StoreInvoiceRequest $request): JsonResponse
    {
        $invoice = $this->invoiceService->createInvoice($request->validated());

        return (new InvoiceResource($invoice))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified invoice
     */
    public function show(int $id): InvoiceResource|JsonResponse
    {
        $invoice = $this->invoiceService->getInvoice($id);

        if (!$invoice) {
            return response()->json([
                'message' => 'Invoice not found',
            ], 404);
        }

        return new InvoiceResource($invoice);
    }

    /**
     * Update the specified invoice
     */
    public function update(UpdateInvoiceRequest $request, int $id): InvoiceResource|JsonResponse
    {
        $invoice = $this->invoiceService->updateInvoice($id, $request->validated());

        if (!$invoice) {
            return response()->json([
                'message' => 'Invoice not found',
            ], 404);
        }

        return new InvoiceResource($invoice);
    }

    /**
     * Remove the specified invoice
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        $deleted = $this->invoiceService->deleteInvoice($id);

        if (!$deleted) {
            return response()->json([
                'message' => 'Invoice not found',
            ], 404);
        }

        return response()->json(null, 204);
    }
}
