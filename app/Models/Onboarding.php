<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Onboarding extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'subdomain',
        'admin_name',
        'admin_email',
        'plan',
        'status_id'
    ];

    /**
     * An onboarding belongs to a status.
     */
    public function status()
    {
        return $this->belongsTo(Status::class);
    }
}
