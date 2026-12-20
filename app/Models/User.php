<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'arabic_name',
        'email',
        'password',
        'role',
        'phone',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => 'string',
        ];
    }

    /**
     * التحقق من أن المستخدم هو مشرف
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * التحقق من أن المستخدم هو طالب
     */
    public function isStudent()
    {
        return $this->role === 'student';
    }

    /**
     * العلاقة مع الحضور والغياب
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'student_id');
    }

    /**
     * العلاقة مع نتائج الامتحانات
     */
    public function examResults()
    {
        return $this->hasMany(ExamResult::class, 'student_id');
    }

    /**
     * العلاقة مع مشاركات المسابقات
     */
    public function competitionParticipants()
    {
        return $this->hasMany(CompetitionParticipant::class, 'student_id');
    }

    /**
     * حساب نسبة حضور الطالب
     */
    public function attendancePercentage()
    {
        $total = $this->attendances()->count();
        if ($total == 0) return 0;

        $present = $this->attendances()->where('status', 'present')->count();
        return round(($present / $total) * 100, 2);
    }

    /**
     * حساب متوسط درجات الطالب
     */
    public function averageScore()
    {
        return $this->examResults()->avg('percentage') ?? 0;
    }

    /**
     * جلب الامتحانات التي أداها الطالب
     */
    public function takenExams()
    {
        return $this->belongsToMany(Exam::class, 'exam_results', 'student_id', 'exam_id')
                    ->withPivot('score', 'percentage', 'submitted_at')
                    ->withTimestamps();
    }
}
