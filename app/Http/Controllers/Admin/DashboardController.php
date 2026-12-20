<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Competition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // إحصائيات عامة
        $totalStudents = User::where('role', 'student')->count();
        $totalExams = Exam::count();
        $totalCompetitions = Competition::count();

        // حضور اليوم
        $todayAttendance = Attendance::whereDate('date', today())
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        // أفضل 5 طلاب
        $topStudents = ExamResult::select('student_id', DB::raw('AVG(percentage) as avg_percentage'))
            ->with('student')
            ->groupBy('student_id')
            ->orderBy('avg_percentage', 'desc')
            ->limit(5)
            ->get();

        // آخر 5 امتحانات
        $recentExams = Exam::with('subject')
            ->latest()
            ->limit(5)
            ->get();

        // بيانات الرسم البياني
        $weeklyScores = ExamResult::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('AVG(percentage) as avg_score')
            )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $chartLabels = [];
        $chartData = [];

        foreach ($weeklyScores as $score) {
            $chartLabels[] = date('d/m', strtotime($score->date));
            $chartData[] = round($score->avg_score, 2);
        }

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalExams',
            'totalCompetitions',
            'todayAttendance',
            'topStudents',
            'recentExams',
            'chartLabels',
            'chartData'
        ));
    }
}
