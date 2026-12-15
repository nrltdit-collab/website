<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'amount',
    'purpose',
    'time_in_business',
    'monthly_revenue',
    'credit_score',
    'entity_type',
    'industry',
    'business_name',
    'full_name',
    'email',
    'phone',
    'estimated_range',
    'recommended_program',
    'source_url',
    'ip_address',
])]
class PreQualificationSubmission extends Model
{
}
