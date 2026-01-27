<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVendorRequest;
use App\Http\Requests\UpdateVendorRequest;
use App\Http\Resources\VendorResource;
use App\Services\Contracts\VendorServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function __construct(
        private VendorServiceInterface $vendorService
    ) {}

    /**
     * Display a listing of vendors with pagination
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['search']);
        $perPage = $request->input('per_page', 15);

        $vendors = $this->vendorService->getPaginatedVendors($filters, $perPage);

        return VendorResource::collection($vendors)->response();
    }

    /**
     * Search vendors by name (for dropdowns)
     */
    public function search(Request $request): JsonResponse
    {
        $search = $request->input('q', '');
        $limit = $request->input('limit', 10);

        $vendors = $this->vendorService->searchVendors($search, $limit);

        return VendorResource::collection($vendors)->response();
    }

    /**
     * Store a newly created vendor
     */
    public function store(StoreVendorRequest $request): JsonResponse
    {
        $vendor = $this->vendorService->createVendor($request->validated());

        return (new VendorResource($vendor))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified vendor
     */
    public function show(int $id): VendorResource|JsonResponse
    {
        $vendor = $this->vendorService->getVendor($id);

        if (!$vendor) {
            return response()->json([
                'message' => 'Vendor not found',
            ], 404);
        }

        return new VendorResource($vendor);
    }

    /**
     * Update the specified vendor
     */
    public function update(UpdateVendorRequest $request, int $id): VendorResource|JsonResponse
    {
        $vendor = $this->vendorService->updateVendor($id, $request->validated());

        if (!$vendor) {
            return response()->json([
                'message' => 'Vendor not found',
            ], 404);
        }

        return new VendorResource($vendor);
    }

    /**
     * Remove the specified vendor
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        $deleted = $this->vendorService->deleteVendor($id);

        if (!$deleted) {
            return response()->json([
                'message' => 'Vendor not found',
            ], 404);
        }

        return response()->json(null, 204);
    }
}
