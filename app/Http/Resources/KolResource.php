<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KolResource extends JsonResource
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
            'judul' => $this->judul,
            'slug' => $this->slug,
            'video' => $this->video,
            'caption' => $this->caption,
            'thumbnail_url' => $this->thumbnail_url,
            'video_file_url' => $this->video_file_url,
            'featured' => $this->featured,
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
