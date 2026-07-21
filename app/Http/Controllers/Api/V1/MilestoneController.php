<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\MilestoneRequest;
use App\Http\Resources\MilestoneResource;
use App\Models\Milestone;
use Illuminate\Http\JsonResponse;

class MilestoneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $page = request()->query('page', 1);
        $cacheKey = "api:v1:{$domainSlug}:milestones:page:{$page}:15";

        return $this->rememberWithTags($cacheKey, ["api:v1:{$domainSlug}:milestones"], 300, function () {
            $milestones = Milestone::query()
                ->orderBy('year')
                ->paginate(15);

            return MilestoneResource::collection($milestones)
                ->response()
                ->setStatusCode(200);
        });
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MilestoneRequest $request): JsonResponse
    {
        $milestone = Milestone::create($request->validated());

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:milestones"]);

        return (new MilestoneResource($milestone))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $domainSlug, string $milestone): JsonResponse
    {
        $milestone = Milestone::where('id', $milestone)->firstOrFail();

        return (new MilestoneResource($milestone))
            ->response()
            ->setStatusCode(200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MilestoneRequest $request, Milestone $milestone): JsonResponse
    {
        $milestone->update($request->validated());

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:milestones"]);

        return (new MilestoneResource($milestone))
            ->response()
            ->setStatusCode(200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Milestone $milestone): JsonResponse
    {
        $milestone->delete();

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:milestones"]);

        return response()->json(null, 204);
    }
}
