<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Competition;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $studentId = auth()->id();

        // الامتحانات المتاحة
        $availableExams = Exam::where('is_active', 1)
            ->where('exam_date', '<=', now())
            ->where(function($q) {
                $q->whereNull('end_time')->orWhere('end_time', '>=', now());
            })
            ->get();

        // نتائج الامتحانات
        $examResults = ExamResult::where('student_id', $studentId)
            ->with('exam')
            ->latest()
            ->limit(5)
            ->get();

        // المسابقات النشطة
        $activeCompetitions = Competition::where('is_active', 1)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->get();

        // الإحصائيات
        $totalExamsTaken = ExamResult::where('student_id', $studentId)->count();
        $averageScore = ExamResult::where('student_id', $studentId)->avg('percentage') ?? 0;

        return view('student.dashboard', compact(
            'availableExams',
            'examResults',
            'activeCompetitions',
            'totalExamsTaken',
            'averageScore'
        ));
    }
}
