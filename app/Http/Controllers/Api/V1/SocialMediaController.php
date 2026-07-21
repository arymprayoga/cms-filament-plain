<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\SocialMediaResource;
use App\Models\SocialMedia;
use Illuminate\Http\JsonResponse;

class SocialMediaController extends Controller
{
    public function index(): JsonResponse
    {
        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $cacheKey = "api:v1:{$domainSlug}:social_media:page:1:1";

        return $this->rememberWithTags($cacheKey, ["api:v1:{$domainSlug}:social_media"], 3600, function () use ($domainSlug) {
            $socialMedia = SocialMedia::where('domain_slug', $domainSlug)->get();

            return SocialMediaResource::collection($socialMedia)
                ->response()
                ->setStatusCode(200);
        });
    }
}
