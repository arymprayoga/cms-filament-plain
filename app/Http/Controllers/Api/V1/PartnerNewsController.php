<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PartnerNewsResource;
use App\Models\PartnerNews;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PartnerNewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $page = request()->query('page', 1);
        $cacheKey = "api:v1:{$domainSlug}:partner-news:page:{$page}:15";

        return $this->rememberWithTags($cacheKey, ["api:v1:{$domainSlug}:partner-news"], 300, function () {
            $partnerNews = PartnerNews::with('user')->paginate(15);

            return PartnerNewsResource::collection($partnerNews);
        });
    }

    /**
     * Display the specified resource by slug.
     */
    public function show(string $domainSlug, string $partnerNews): PartnerNewsResource
    {
        $partnerNews = PartnerNews::where('slug', $partnerNews)->firstOrFail();

        return PartnerNewsResource::make($partnerNews);
    }
}
