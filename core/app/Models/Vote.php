<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    protected $fillable = [
        'contestant_id',
        'voter_name',
        'voter_email',
        'number_of_votes',
        'amount_paid',
        'payment_reference',
        'payment_status',
    ];

    public function contestant()
    {
        return $this->belongsTo(Contestant::class);
    }
}
