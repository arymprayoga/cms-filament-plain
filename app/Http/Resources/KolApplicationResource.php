<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KolApplicationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'domain' => $this->domain_slug,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'country' => $this->country,
            'primary_platform' => $this->primary_platform,
            'profile_links' => $this->profile_links,
            'content_description' => $this->content_description,
            'audience_size' => $this->audience_size,
            'why_interested' => $this->why_interested,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
