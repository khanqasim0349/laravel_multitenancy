<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnboardingSession extends Model
{
    protected $connection = 'landlord';

    protected $fillable = [
        'full_name',
        'email',
        'password',
        'company_name',
        'subdomain',
        'billing_name',
        'billing_address',
        'billing_country',
        'billing_phone',
        'status_id',
        'resume_token'
    ];

    protected $hidden = ['password'];

    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }
}
