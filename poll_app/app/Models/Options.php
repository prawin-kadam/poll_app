<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Psy\CodeCleaner\FunctionContextPass;
use Symfony\Component\CssSelector\Node\FunctionNode;

class Options extends Model
{
    protected $fillable = ['name'];
    public Function Poll():BelongsTo
    {
        return $this->belongsTo(Poll::class);
    }

    public function vote():HasMany
    {
        return $this->hasMany(vote::class);
    }
}
