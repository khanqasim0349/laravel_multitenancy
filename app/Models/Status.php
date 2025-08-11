<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    use HasFactory;

    public const PENDING      = 1;
    public const PROVISIONING = 2;
    public const COMPLETED    = 3;
    public const FAILED       = 4;

    protected $fillable = ['name'];

    /**
     * A status can have many onboardings.
     */
    public function onboardings()
    {
        return $this->hasMany(Onboarding::class);
    }
}
