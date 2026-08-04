<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Estimate;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\StoreEstimateRequest;
use App\Http\Requests\UpdateEstimateRequest;

/**
 * Controller managing Estimate CRUD operations.
 */
class EstimateController extends Controller
{
    use AuthorizesRequests;

    /**
     * Create a new EstimateController instance and authorize resource actions.
     */
    public function __construct()
    {
        $this->authorizeResource(Estimate::class, 'estimate');
    }

    /**
     * Display a listing of all estimates.
     *
     * @return \Illuminate\Http\JsonResponse List of estimate records.
     */
    public function index()
    {
        return response()->json(Estimate::all());
    }

    /**
     * Store a newly created estimate in storage.
     *
     * @param Request $request Incoming HTTP request with estimate payload.
     * @return \Illuminate\Http\JsonResponse Created estimate resource.
     */
    public function store(StoreEstimateRequest $request)
    {
        $validated = $request->validated();

        $estimate = Estimate::create($validated);
        return response()->json($estimate, 201);
    }

    /**
     * Display the specified estimate.
     *
     * @param Estimate $estimate The target estimate model instance.
     * @return \Illuminate\Http\JsonResponse The estimate resource.
     */
    public function show(Estimate $estimate)
    {
        return response()->json($estimate);
    }

    /**
     * Update the specified estimate in storage.
     *
     * @param Request $request Incoming HTTP request with updated fields.
     * @param Estimate $estimate The target estimate model instance to update.
     * @return \Illuminate\Http\JsonResponse The updated estimate resource.
     */
    public function update(UpdateEstimateRequest $request, Estimate $estimate)
    {
        $validated = $request->validated();

        $estimate->update($validated);
        return response()->json($estimate);
    }

    /**
     * Remove the specified estimate from storage.
     *
     * @param Estimate $estimate The target estimate model instance to delete.
     * @return \Illuminate\Http\JsonResponse Empty response with 204 No Content status.
     */
    public function destroy(Estimate $estimate)
    {
        $estimate->delete();
        return response()->json(null, 204);
    }
}
