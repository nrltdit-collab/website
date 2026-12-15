<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'phone',
    'email',
    'message',
    'source_url',
    'ip_address',
])]
class ContactSubmission extends Model
{
}
