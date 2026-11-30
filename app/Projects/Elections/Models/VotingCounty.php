<?php

namespace App\Projects\Elections\Models;

use Illuminate\Database\Eloquent\Model;

class VotingCounty extends Model
{
    protected $connection = 'elections';

    protected $table = 'voting_counties';

    protected $fillable = [
        'id',
        'code',
        'name',
        'nce',
        'updated_at',
    ];
}
