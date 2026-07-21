<?php

namespace App\Models;

use App\Models\Concerns\BelongsToDomain;
use App\Models\Concerns\ClearsDomainCache;
use Database\Factories\KolApplicationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KolApplication extends Model
{
    /** @use HasFactory<KolApplicationFactory> */
    use BelongsToDomain, ClearsDomainCache, HasFactory;

    protected $fillable = [
        'domain_slug',
        'full_name',
        'email',
        'phone_number',
        'country',
        'primary_platform',
        'profile_links',
        'content_description',
        'audience_size',
        'why_interested',
    ];
}
