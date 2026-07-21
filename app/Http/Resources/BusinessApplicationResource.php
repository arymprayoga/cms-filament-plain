<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BusinessApplicationResource extends JsonResource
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
            'company_name' => $this->company_name,
            'business_type' => $this->business_type,
            'contact_person' => $this->contact_person,
            'business_email' => $this->business_email,
            'country' => $this->country,
            'sales_channel' => $this->sales_channel,
            'company_website' => $this->company_website,
            'brands_carried' => $this->brands_carried,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
