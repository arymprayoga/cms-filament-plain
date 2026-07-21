<?php

namespace App\Models;

use App\Models\Concerns\BelongsToDomain;
use App\Models\Concerns\ClearsDomainCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialMedia extends Model
{
    use BelongsToDomain, ClearsDomainCache, HasFactory;

    protected static array $cacheTags = ['social_media'];

    protected $fillable = [
        'domain_slug',
        'tiktok_url',
        'facebook_url',
        'linkedin_url',
        'instagram_url',
        'whatsapp_url',
        'wechat_url',
        'email',
        'phone',
    ];
}
