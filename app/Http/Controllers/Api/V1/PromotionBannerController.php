<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\PromotionBannerRequest;
use App\Http\Resources\PromotionBannerResource;
use App\Models\PromotionBanner;
use Illuminate\Http\JsonResponse;

class PromotionBannerController extends Controller
{
    public function index(): JsonResponse
    {
        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $page = request()->query('page', 1);
        $cacheKey = "api:v1:{$domainSlug}:promotion_banners:page:{$page}:15";

        return $this->rememberWithTags($cacheKey, ["api:v1:{$domainSlug}:promotion_banners"], 300, function () {
            $promotionBanners = PromotionBanner::query()
                ->active()
                ->ordered()
                ->paginate(15);

            return PromotionBannerResource::collection($promotionBanners)
                ->response()
                ->setStatusCode(200);
        });
    }

    public function store(PromotionBannerRequest $request): JsonResponse
    {
        $promotionBanner = PromotionBanner::create($request->validated());

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:promotion_banners"]);

        return (new PromotionBannerResource($promotionBanner))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $domainSlug, string $promotionBanner): JsonResponse
    {
        $promotionBanner = PromotionBanner::where('id', $promotionBanner)->firstOrFail();

        return (new PromotionBannerResource($promotionBanner))
            ->response()
            ->setStatusCode(200);
    }

    public function update(PromotionBannerRequest $request, PromotionBanner $promotionBanner): JsonResponse
    {
        $promotionBanner->update($request->validated());

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:promotion_banners"]);

        return (new PromotionBannerResource($promotionBanner))
            ->response()
            ->setStatusCode(200);
    }

    public function destroy(PromotionBanner $promotionBanner): JsonResponse
    {
        $promotionBanner->delete();

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:promotion_banners"]);

        return response()->json(null, 204);
    }
}
