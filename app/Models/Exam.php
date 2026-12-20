<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $table = 'exams';

    protected $fillable = [
        'title',
        'description',
        'subject_id',
        'total_marks',
        'passing_marks',
        'duration_minutes',
        'exam_date',
        'end_time',
        'is_active'
    ];

    protected $casts = [
        'exam_date' => 'datetime',
        'end_time' => 'datetime',
        'is_active' => 'boolean',
        'total_marks' => 'integer',
        'passing_marks' => 'integer',
        'duration_minutes' => 'integer',
    ];

    /**
     * العلاقة مع المادة الدراسية
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * العلاقة مع أسئلة الامتحان
     */
    public function questions()
    {
        return $this->hasMany(ExamQuestion::class);
    }

    /**
     * العلاقة مع نتائج الامتحان
     */
    public function results()
    {
        return $this->hasMany(ExamResult::class);
    }

    /**
     * التحقق من أن الامتحان متاح
     */
    public function isAvailable()
    {
        $now = now();
        return $this->is_active &&
               $now >= $this->exam_date &&
               ($this->end_time ? $now <= $this->end_time : true);
    }

    /**
     * حساب عدد الأسئلة
     */
    public function questionsCount()
    {
        return $this->questions()->count();
    }

    /**
     * حساب مجموع درجات الأسئلة
     */
    public function totalQuestionsMarks()
    {
        return $this->questions()->sum('marks');
    }
}
