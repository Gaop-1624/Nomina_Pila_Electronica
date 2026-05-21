<?php

namespace App\Landlord\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;

class Accountant extends Model
{
    use UsesLandlordConnection;

    protected $fillable = [
        'name',
        'email',
        'phone',
    ];

    public function tenants(): BelongsToMany
    {
        return $this->belongsToMany(Tenant::class, 'accountant_tenant');
    }
}
