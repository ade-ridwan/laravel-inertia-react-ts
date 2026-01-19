<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Example API Controller
 *
 * This is an example controller demonstrating how to use the ApiController.
 * You can delete this file once you've created your own controllers.
 */
class ExampleController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $data = [
            ['id' => 1, 'name' => 'Item 1'],
            ['id' => 2, 'name' => 'Item 2'],
        ];

        return $this->success($data, 'Items retrieved successfully');
    }

    /**
     * Store a newly created resource.
     */
    public function store(Request $request): JsonResponse
    {
        // Validate request...
        // $validated = $request->validate([...]);

        // Create resource...
        $data = ['id' => 1, 'name' => $request->input('name')];

        return $this->created($data, 'Item created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        // Find resource...
        $data = ['id' => $id, 'name' => 'Item ' . $id];

        return $this->success($data);
    }

    /**
     * Update the specified resource.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        // Validate and update resource...
        $data = ['id' => $id, 'name' => $request->input('name')];

        return $this->success($data, 'Item updated successfully');
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(string $id): JsonResponse
    {
        // Delete resource...

        return $this->success(null, 'Item deleted successfully');
    }
}
