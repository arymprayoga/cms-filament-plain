<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\TutorialRequest;
use App\Http\Resources\TutorialResource;
use App\Models\Tutorial;
use Illuminate\Http\JsonResponse;

class TutorialController extends Controller
{
    public function index(): JsonResponse
    {
        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $page = request()->query('page', 1);
        $cacheKey = "api:v1:{$domainSlug}:tutorials:page:{$page}:15";

        return $this->rememberWithTags($cacheKey, ["api:v1:{$domainSlug}:tutorials"], 300, function () {
            $tutorials = Tutorial::query()
                ->active()
                ->ordered()
                ->paginate(15);

            return TutorialResource::collection($tutorials)
                ->response()
                ->setStatusCode(200);
        });
    }

    public function store(TutorialRequest $request): JsonResponse
    {
        $tutorial = Tutorial::create($request->validated());

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:tutorials"]);

        return (new TutorialResource($tutorial))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $domainSlug, string $tutorial): JsonResponse
    {
        $tutorial = Tutorial::where('id', $tutorial)->firstOrFail();

        return (new TutorialResource($tutorial))
            ->response()
            ->setStatusCode(200);
    }

    public function update(TutorialRequest $request, Tutorial $tutorial): JsonResponse
    {
        $tutorial->update($request->validated());

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:tutorials"]);

        return (new TutorialResource($tutorial))
            ->response()
            ->setStatusCode(200);
    }

    public function destroy(Tutorial $tutorial): JsonResponse
    {
        $tutorial->delete();

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:tutorials"]);

        return response()->json(null, 204);
    }
}
