<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Domain extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'ga4_property_id',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Domain $domain): void {
            $domain->slug = $domain->slug ?? Str::slug($domain->name);
        });
    }
}
