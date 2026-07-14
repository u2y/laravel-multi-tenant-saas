<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    //
    protected $fillable = [
    'name',
    'company_name',
    'email',
    'schema_name',
    'status',
];
}
