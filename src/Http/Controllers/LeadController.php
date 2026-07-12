<?php

namespace Whilesmart\Leads\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;
use Whilesmart\Leads\Enums\LeadStatus;
use Whilesmart\Leads\Http\Requests\StoreLeadRequest;
use Whilesmart\Leads\Http\Requests\UpdateLeadRequest;
use Whilesmart\Leads\Http\Resources\LeadResource;
use Whilesmart\Leads\Models\Lead;
use Whilesmart\OwnerAccess\Concerns\AuthorizesOwnerController;

class LeadController extends Controller
{
    use AuthorizesOwnerController;

    public function index(Request $request): JsonResponse
    {
        $query = $this->scopeAccessibleOwners(Lead::query(), $request->user());

        if ($request->filled('owner_type') && $request->filled('owner_id')) {
            $query->where('owner_type', $request->input('owner_type'))
                ->where('owner_id', $request->input('owner_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $leads = $query->orderByDesc('updated_at')
            ->paginate((int) $request->input('per_page', 25));

        return response()->json([
            'success' => true,
            'data' => LeadResource::collection($leads)->response()->getData(true),
        ]);
    }

    public function store(StoreLeadRequest $request): JsonResponse
    {
        $lead = Lead::create($request->validated());

        return response()->json([
            'success' => true,
            'data' => new LeadResource($lead),
        ], 201);
    }

    public function show(Lead $lead, Request $request): JsonResponse
    {
        $this->authorizeAccessTo($lead, $request->user());

        return response()->json([
            'success' => true,
            'data' => new LeadResource($lead),
        ]);
    }

    public function update(UpdateLeadRequest $request, Lead $lead): JsonResponse
    {
        $this->authorizeAccessTo($lead, $request->user());
        $lead->update($request->validated());

        return response()->json([
            'success' => true,
            'data' => new LeadResource($lead->fresh()),
        ]);
    }

    public function destroy(Lead $lead, Request $request): JsonResponse
    {
        $this->authorizeAccessTo($lead, $request->user());
        $lead->delete();

        return response()->json([
            'success' => true,
            'message' => 'Lead deleted.',
        ]);
    }

    public function updateStatus(Lead $lead, Request $request): JsonResponse
    {
        $this->authorizeAccessTo($lead, $request->user());

        $validated = $request->validate([
            'status' => ['required', Rule::in(LeadStatus::values())],
        ]);

        $lead->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'data' => new LeadResource($lead->fresh()),
        ]);
    }
}
