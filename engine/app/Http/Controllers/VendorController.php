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
     *
     * @OA\Get(
     *     path="/api/vendors",
     *     tags={"Vendors"},
     *     summary="List all vendors",
     *     description="Get paginated list of vendors with optional search filter",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Search vendors by name",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Items per page (default: 15)",
     *         required=false,
     *         @OA\Schema(type="integer", default=15)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful response",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(type="object")),
     *             @OA\Property(property="links", type="object"),
     *             @OA\Property(property="meta", type="object")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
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
     *
     * @OA\Get(
     *     path="/api/vendors/search",
     *     tags={"Vendors"},
     *     summary="Search vendors",
     *     description="Quick search vendors by name for dropdowns/autocomplete",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="q",
     *         in="query",
     *         description="Search query",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="limit",
     *         in="query",
     *         description="Maximum results (default: 10)",
     *         required=false,
     *         @OA\Schema(type="integer", default=10)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful response",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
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
     *
     * @OA\Post(
     *     path="/api/vendors",
     *     tags={"Vendors"},
     *     summary="Create new vendor",
     *     description="Create a new vendor (Admin only)",
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", maxLength=255, example="ACME Corporation"),
     *             @OA\Property(property="contact_email", type="string", format="email", maxLength=255, example="contact@acme.com"),
     *             @OA\Property(property="contact_phone", type="string", maxLength=50, example="+1-555-0123")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Vendor created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Forbidden - Admin only"),
     *     @OA\Response(response=422, description="Validation error")
     * )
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
     *
     * @OA\Get(
     *     path="/api/vendors/{id}",
     *     tags={"Vendors"},
     *     summary="Get vendor by ID",
     *     description="Retrieve a specific vendor's details",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Vendor ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful response",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=404, description="Vendor not found")
     * )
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
     *
     * @OA\Put(
     *     path="/api/vendors/{id}",
     *     tags={"Vendors"},
     *     summary="Update vendor",
     *     description="Update an existing vendor (Admin only)",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Vendor ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", maxLength=255, example="ACME Corporation"),
     *             @OA\Property(property="contact_email", type="string", format="email", maxLength=255, example="contact@acme.com"),
     *             @OA\Property(property="contact_phone", type="string", maxLength=50, example="+1-555-0123")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Vendor updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Forbidden - Admin only"),
     *     @OA\Response(response=404, description="Vendor not found"),
     *     @OA\Response(response=422, description="Validation error")
     * )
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
     *
     * @OA\Delete(
     *     path="/api/vendors/{id}",
     *     tags={"Vendors"},
     *     summary="Delete vendor",
     *     description="Delete a vendor (Admin only)",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Vendor ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=204, description="Vendor deleted successfully"),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Forbidden - Admin only"),
     *     @OA\Response(response=404, description="Vendor not found")
     * )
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
