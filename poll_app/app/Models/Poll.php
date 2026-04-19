<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Symfony\Component\CssSelector\Node\FunctionNode;

class Poll extends Model
{
    //
    protected $fillable = ['title'];
    public Function Options():HasMany
    {
    return $this->hasMany(Options::class);
    }
}
