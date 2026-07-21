<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\HeroSlideRequest;
use App\Http\Resources\HeroSlideResource;
use App\Models\HeroSlide;
use Illuminate\Http\JsonResponse;

class HeroSlideController extends Controller
{
    /**
     * Display a listing of active hero slides.
     */
    public function index(): JsonResponse
    {
        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $page = request()->query('page', 1);
        $cacheKey = "api:v1:{$domainSlug}:hero_slides:page:{$page}:15";

        return $this->rememberWithTags($cacheKey, ["api:v1:{$domainSlug}:hero_slides"], 300, function () {
            $heroSlides = HeroSlide::query()
                ->active()
                ->ordered()
                ->paginate(15);

            return HeroSlideResource::collection($heroSlides)
                ->response()
                ->setStatusCode(200);
        });
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HeroSlideRequest $request): JsonResponse
    {
        $heroSlide = HeroSlide::create($request->validated());

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:hero_slides"]);

        return (new HeroSlideResource($heroSlide))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $domainSlug, string $heroSlide): JsonResponse
    {
        $heroSlide = HeroSlide::where('id', $heroSlide)->firstOrFail();

        return (new HeroSlideResource($heroSlide))
            ->response()
            ->setStatusCode(200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HeroSlideRequest $request, HeroSlide $heroSlide): JsonResponse
    {
        $heroSlide->update($request->validated());

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:hero_slides"]);

        return (new HeroSlideResource($heroSlide))
            ->response()
            ->setStatusCode(200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HeroSlide $heroSlide): JsonResponse
    {
        $heroSlide->delete();

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:hero_slides"]);

        return response()->json(null, 204);
    }
}
