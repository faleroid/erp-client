<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenantConfig extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_name',
        'is_locked',
    ];
}
