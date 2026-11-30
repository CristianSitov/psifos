<?php

namespace App\Projects\Elections\Models;

use Illuminate\Database\Eloquent\Model;

class VotingFinal extends Model
{
    protected $connection = 'elections';

    protected $table = 'voting_finals';

    protected $fillable = [
        'candidate',
        'votes',
    ];
}
