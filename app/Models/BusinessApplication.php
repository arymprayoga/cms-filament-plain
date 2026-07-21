<?php

namespace App\Models;

use App\Models\Concerns\BelongsToDomain;
use App\Models\Concerns\ClearsDomainCache;
use Database\Factories\BusinessApplicationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessApplication extends Model
{
    /** @use HasFactory<BusinessApplicationFactory> */
    use BelongsToDomain, ClearsDomainCache, HasFactory;

    protected $fillable = [
        'domain_slug',
        'company_name',
        'business_type',
        'contact_person',
        'business_email',
        'country',
        'sales_channel',
        'company_website',
        'brands_carried',
    ];
}
