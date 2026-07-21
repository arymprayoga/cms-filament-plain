<?php

namespace App\Models;

use App\Models\Concerns\BelongsToDomain;
use App\Models\Concerns\ClearsDomainCache;
use Database\Factories\ContactFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    /** @use HasFactory<ContactFactory> */
    use BelongsToDomain, ClearsDomainCache, HasFactory;

    public const INQUIRY_TYPES = ['general', 'support', 'sales', 'partnership'];

    protected $fillable = [
        'domain_slug',
        'name',
        'email',
        'phone_number',
        'inquiry_type',
        'message',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
