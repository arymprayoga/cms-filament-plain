<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\EmailSettingResource;
use App\Models\EmailSetting;
use Illuminate\Http\JsonResponse;

class EmailSettingController extends Controller
{
    public function index(): JsonResponse
    {
        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $page = request()->query('page', 1);
        $cacheKey = "api:v1:{$domainSlug}:email_settings:page:{$page}:15";

        return $this->rememberWithTags($cacheKey, ["api:v1:{$domainSlug}:email_settings"], 300, function () {
            $emailSettings = EmailSetting::query()
                ->active()
                ->ordered()
                ->paginate(15);

            return EmailSettingResource::collection($emailSettings)
                ->response()
                ->setStatusCode(200);
        });
    }

    public function show(string $domainSlug, string $emailSetting): JsonResponse
    {
        $emailSetting = EmailSetting::where('id', $emailSetting)->firstOrFail();

        return (new EmailSettingResource($emailSetting))
            ->response()
            ->setStatusCode(200);
    }
}
