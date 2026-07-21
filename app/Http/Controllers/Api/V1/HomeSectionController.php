<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\HomeSectionRequest;
use App\Http\Resources\HomeSectionResource;
use App\Models\HomeSection;
use Illuminate\Http\JsonResponse;

class HomeSectionController extends Controller
{
    public function index(): JsonResponse
    {
        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $page = request()->query('page', 1);
        $cacheKey = "api:v1:{$domainSlug}:home_sections:page:{$page}:15";

        return $this->rememberWithTags($cacheKey, ["api:v1:{$domainSlug}:home_sections"], 300, function () {
            $homeSections = HomeSection::query()
                ->active()
                ->ordered()
                ->paginate(15);

            return HomeSectionResource::collection($homeSections)
                ->response()
                ->setStatusCode(200);
        });
    }

    public function store(HomeSectionRequest $request): JsonResponse
    {
        $homeSection = HomeSection::create($request->validated());

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:home_sections"]);

        return (new HomeSectionResource($homeSection))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $domainSlug, string $homeSection): JsonResponse
    {
        $homeSection = HomeSection::where('id', $homeSection)->firstOrFail();

        return (new HomeSectionResource($homeSection))
            ->response()
            ->setStatusCode(200);
    }

    public function update(HomeSectionRequest $request, HomeSection $homeSection): JsonResponse
    {
        $homeSection->update($request->validated());

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:home_sections"]);

        return (new HomeSectionResource($homeSection))
            ->response()
            ->setStatusCode(200);
    }

    public function destroy(HomeSection $homeSection): JsonResponse
    {
        $homeSection->delete();

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:home_sections"]);

        return response()->json(null, 204);
    }
}
