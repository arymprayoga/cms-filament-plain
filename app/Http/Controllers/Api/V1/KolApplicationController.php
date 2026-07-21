<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\KolApplicationRequest;
use App\Http\Resources\KolApplicationResource as KolApplicationJsonResource;
use App\Mail\NewKolApplicationNotification;
use App\Models\KolApplication;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;

class KolApplicationController extends Controller
{
    public function index(): JsonResponse
    {
        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $page = request()->query('page', 1);
        $cacheKey = "api:v1:{$domainSlug}:kol_applications:page:{$page}:15";

        return $this->rememberWithTags($cacheKey, ["api:v1:{$domainSlug}:kol_applications"], 300, function () {
            $applications = KolApplication::query()
                ->orderByDesc('created_at')
                ->paginate(15);

            return KolApplicationJsonResource::collection($applications)
                ->response()
                ->setStatusCode(200);
        });
    }

    public function store(KolApplicationRequest $request): JsonResponse
    {
        $application = KolApplication::create(array_merge(
            $request->validated(),
            ['domain_slug' => request()->attributes->get('current_domain')?->slug],
        ));

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:kol_applications"]);

        $adminEmail = config('mail.admin_notification_address');
        if ($adminEmail) {
            Mail::to($adminEmail)->queue(new NewKolApplicationNotification($application));
        }

        return (new KolApplicationJsonResource($application))
            ->response()
            ->setStatusCode(201);
    }

    public function show(KolApplication $kolApplication): JsonResponse
    {
        return (new KolApplicationJsonResource($kolApplication))
            ->response()
            ->setStatusCode(200);
    }
}
