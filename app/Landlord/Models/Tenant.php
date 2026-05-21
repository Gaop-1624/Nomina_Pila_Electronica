<?php

namespace App\Landlord\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Multitenancy\Models\Tenant as SpatieMultitenancyTenant;

class Tenant extends SpatieMultitenancyTenant
{
    use HasUuids;

    protected $fillable = [
        'name',
        'domain',
        'database',
        'company_id',
        'slug',
        'status',
        'plan_id',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function domains(): HasMany
    {
        return $this->hasMany(Domain::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function accountants(): BelongsToMany
    {
        return $this->belongsToMany(Accountant::class, 'accountant_tenant');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }
}
