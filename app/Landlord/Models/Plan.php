<?php

namespace App\Landlord\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;

class Plan extends Model
{
    use UsesLandlordConnection;

    protected $table = 'planes';

    protected $fillable = [
        'name',
        'price',
        'max_employees',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'max_employees' => 'integer',
    ];

    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}
