<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class vote extends Model
{
    public function Option():BelongsTo
    {
        return $this->belongsTo(Options::class);
    }
}
