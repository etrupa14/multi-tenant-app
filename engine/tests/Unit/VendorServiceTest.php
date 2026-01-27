<?php

namespace Tests\Unit;

use App\Models\Vendor;
use App\Repositories\Contracts\VendorRepositoryInterface;
use App\Services\VendorService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Mockery;
use Tests\TestCase;

class VendorServiceTest extends TestCase
{
    private VendorRepositoryInterface $mockRepository;
    private VendorService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->mockRepository = Mockery::mock(VendorRepositoryInterface::class);
        $this->service = new VendorService($this->mockRepository);
    }

    public function test_get_paginated_vendors(): void
    {
        $paginator = new LengthAwarePaginator([], 0, 15);
        $filters = ['search' => 'test'];

        $this->mockRepository
            ->shouldReceive('paginate')
            ->once()
            ->with($filters, 15)
            ->andReturn($paginator);

        $result = $this->service->getPaginatedVendors($filters, 15);

        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
    }

    public function test_get_vendor(): void
    {
        $vendor = Vendor::factory()->make(['id' => 1]);

        $this->mockRepository
            ->shouldReceive('find')
            ->once()
            ->with(1)
            ->andReturn($vendor);

        $result = $this->service->getVendor(1);

        $this->assertEquals($vendor, $result);
    }

    public function test_create_vendor(): void
    {
        $data = ['name' => 'Test Vendor', 'contact_email' => 'test@example.com'];
        $vendor = Vendor::factory()->make($data);

        $this->mockRepository
            ->shouldReceive('create')
            ->once()
            ->with($data)
            ->andReturn($vendor);

        $result = $this->service->createVendor($data);

        $this->assertEquals($vendor, $result);
    }

    public function test_update_vendor(): void
    {
        $data = ['name' => 'Updated Vendor'];
        $vendor = Vendor::factory()->make(['id' => 1]);

        $this->mockRepository
            ->shouldReceive('update')
            ->once()
            ->with(1, $data)
            ->andReturn(true);

        $this->mockRepository
            ->shouldReceive('find')
            ->once()
            ->with(1)
            ->andReturn($vendor);

        $result = $this->service->updateVendor(1, $data);

        $this->assertEquals($vendor, $result);
    }

    public function test_update_vendor_returns_null_when_not_found(): void
    {
        $data = ['name' => 'Updated Vendor'];

        $this->mockRepository
            ->shouldReceive('update')
            ->once()
            ->with(999, $data)
            ->andReturn(false);

        $result = $this->service->updateVendor(999, $data);

        $this->assertNull($result);
    }

    public function test_delete_vendor(): void
    {
        $this->mockRepository
            ->shouldReceive('delete')
            ->once()
            ->with(1)
            ->andReturn(true);

        $result = $this->service->deleteVendor(1);

        $this->assertTrue($result);
    }

    public function test_search_vendors(): void
    {
        $vendors = new Collection([
            Vendor::factory()->make(['name' => 'Test Vendor']),
        ]);

        $this->mockRepository
            ->shouldReceive('search')
            ->once()
            ->with('test', 10)
            ->andReturn($vendors);

        $result = $this->service->searchVendors('test', 10);

        $this->assertEquals($vendors, $result);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
