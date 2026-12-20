<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamResult extends Model
{
    protected $fillable = [
        'student_id', 'exam_id', 'score', 'total_marks', 'percentage',
        'answers', 'results', 'submitted_at'
    ];

    protected $casts = [
        'answers' => 'array',
        'results' => 'array',
        'submitted_at' => 'datetime',
        'percentage' => 'float',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}
