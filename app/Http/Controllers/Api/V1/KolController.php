<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\KolRequest;
use App\Http\Resources\KolResource;
use App\Models\Kol;
use Illuminate\Http\JsonResponse;

class KolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $page = request()->query('page', 1);
        $cacheKey = "api:v1:{$domainSlug}:kols:page:{$page}:15";

        return $this->rememberWithTags($cacheKey, ["api:v1:{$domainSlug}:kols"], 300, function () {
            $kols = Kol::query()
                ->active()
                ->ordered()
                ->paginate(15);

            return KolResource::collection($kols)
                ->response()
                ->setStatusCode(200);
        });
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(KolRequest $request): JsonResponse
    {
        $kol = Kol::create($request->validated());

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:kols"]);

        return (new KolResource($kol))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $domainSlug, string $kol): JsonResponse
    {
        $kol = Kol::where('id', $kol)->firstOrFail();

        return (new KolResource($kol))
            ->response()
            ->setStatusCode(200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(KolRequest $request, Kol $kol): JsonResponse
    {
        $kol->update($request->validated());

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:kols"]);

        return (new KolResource($kol))
            ->response()
            ->setStatusCode(200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kol $kol): JsonResponse
    {
        $kol->delete();

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:kols"]);

        return response()->json(null, 204);
    }
}
