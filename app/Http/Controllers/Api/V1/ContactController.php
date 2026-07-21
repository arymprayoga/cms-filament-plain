<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Http\Resources\ContactResource as ContactJsonResource;
use App\Mail\NewContactNotification;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index(): JsonResponse
    {
        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $page = request()->query('page', 1);
        $cacheKey = "api:v1:{$domainSlug}:contacts:page:{$page}:15";

        return $this->rememberWithTags($cacheKey, ["api:v1:{$domainSlug}:contacts"], 300, function () {
            $contacts = Contact::query()
                ->orderByDesc('created_at')
                ->paginate(15);

            return ContactJsonResource::collection($contacts)
                ->response()
                ->setStatusCode(200);
        });
    }

    public function store(ContactRequest $request): JsonResponse
    {
        $contact = Contact::create(array_merge(
            $request->validated(),
            ['domain_slug' => request()->attributes->get('current_domain')?->slug],
        ));

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $this->forgetTags(["api:v1:{$domainSlug}:contacts"]);

        $adminEmail = config('mail.admin_notification_address');
        if ($adminEmail) {
            Mail::to($adminEmail)->queue(new NewContactNotification($contact));
        }

        return (new ContactJsonResource($contact))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Contact $contact): JsonResponse
    {
        return (new ContactJsonResource($contact))
            ->response()
            ->setStatusCode(200);
    }
}
