<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contestant extends Model
{
    protected $fillable = [
        'name',
        'supretendency_code',
        'country',
        'picture',
        'votes_count',
    ];

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

}
