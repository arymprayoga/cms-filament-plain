<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\HowToGuideRequest;
use App\Http\Resources\HowToGuideResource;
use App\Models\HowToGuide;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class HowToGuideController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $page = request()->query('page', 1);
        $cacheKey = "api:v1:{$domainSlug}:how_to_guides:page:{$page}:15";

        return $this->rememberWithTags($cacheKey, ["api:v1:{$domainSlug}:how_to_guides"], 300, function () {
            $howToGuides = HowToGuide::with('user')->paginate(15);

            return HowToGuideResource::collection($howToGuides);
        });
    }

    public function store(HowToGuideRequest $request): JsonResponse
    {
        $howToGuide = HowToGuide::create($request->validated());

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:how_to_guides"]);

        return HowToGuideResource::make($howToGuide)
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $domainSlug, string $howToGuide): HowToGuideResource
    {
        $howToGuide = HowToGuide::where('id', $howToGuide)->firstOrFail();

        return HowToGuideResource::make($howToGuide);
    }

    public function update(HowToGuideRequest $request, HowToGuide $howToGuide): HowToGuideResource
    {
        $howToGuide->update($request->validated());

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:how_to_guides"]);

        return HowToGuideResource::make($howToGuide);
    }

    public function destroy(HowToGuide $howToGuide): JsonResponse
    {
        $howToGuide->delete();

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:how_to_guides"]);

        return response()->json(null, 204);
    }
}
