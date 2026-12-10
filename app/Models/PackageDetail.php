<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageDetail extends Model
{
    protected $fillable = [
        'package_id',
        'detail',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }
}
