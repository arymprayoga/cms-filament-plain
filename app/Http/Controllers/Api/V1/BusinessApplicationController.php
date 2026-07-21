<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\BusinessApplicationRequest;
use App\Http\Resources\BusinessApplicationResource as BusinessApplicationJsonResource;
use App\Mail\NewBusinessApplicationNotification;
use App\Models\BusinessApplication;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;

class BusinessApplicationController extends Controller
{
    public function store(BusinessApplicationRequest $request): JsonResponse
    {
        $application = BusinessApplication::create(array_merge(
            $request->validated(),
            ['domain_slug' => request()->attributes->get('current_domain')?->slug],
        ));

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:business_applications"]);

        $adminEmail = config('mail.admin_notification_address');
        if ($adminEmail) {
            Mail::to($adminEmail)->queue(new NewBusinessApplicationNotification($application));
        }

        return (new BusinessApplicationJsonResource($application))
            ->response()
            ->setStatusCode(201);
    }
}
