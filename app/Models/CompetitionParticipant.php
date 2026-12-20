<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompetitionParticipant extends Model
{
    protected $fillable = [
        'competition_id', 'student_id', 'score', 'rank'
    ];

    protected $casts = [
        'score' => 'integer',
        'rank' => 'integer',
    ];

    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
