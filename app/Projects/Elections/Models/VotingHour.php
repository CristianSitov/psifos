<?php

namespace App\Projects\Elections\Models;

use Illuminate\Database\Eloquent\Model;

class VotingHour extends Model
{
    protected $connection = 'elections';

    protected $table = 'voting_hours';

    protected $fillable = [
        'year',
        'name',
        'key',
        'timestamp',
    ];
}
