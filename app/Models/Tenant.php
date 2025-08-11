<?php

namespace App\Models;

use Spatie\Multitenancy\Models\Tenant as BaseTenant;
use Spatie\Multitenancy\Contracts\IsTenant;

class Tenant extends BaseTenant implements IsTenant
{
    protected $connection = 'landlord';
    protected $fillable = ['id', 'domain', 'database', 'data'];
    protected $casts = ['data' => 'array'];
    public function getDatabaseName(): string
    {
        return $this->data['database'] ?? '';
    }
}
