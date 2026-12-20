<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamResult;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::where('is_active', 1)
            ->where('exam_date', '<=', now())
            ->where(function($q) {
                $q->whereNull('end_time')->orWhere('end_time', '>=', now());
            })
            ->get();

        return view('student.exams.index', compact('exams'));
    }

    public function show(Exam $exam)
    {
        // تحقق إذا الطالب أدى الامتحان من قبل
        $result = ExamResult::where('exam_id', $exam->id)
            ->where('student_id', auth()->id())
            ->first();

        // لو خلص الامتحان قبل كده
        if ($result && $result->submitted_at) {
            return redirect()->route('student.results')
                ->with('error', 'لقد قمت بأداء هذا الامتحان بالفعل');
        }

        $questions = $exam->questions;

        // لو الطالب بدأ الامتحان قبل كده بس ما قدمش
        if ($result && !$result->submitted_at) {
            $timeSpent = now()->diffInSeconds($result->started_at);
            $timeLeft = ($exam->duration_minutes * 60) - $timeSpent;

            // لو خلص الوقت
            if ($timeLeft <= 0) {
                return $this->autoSubmit($exam, $result);
            }

            return view('student.exams.show', compact('exam', 'questions', 'result', 'timeLeft'));
        }

        // أول مرة يبدأ الامتحان
        $result = ExamResult::create([
            'student_id' => auth()->id(),
            'exam_id' => $exam->id,
            'started_at' => now(),
            'answers' => [],
        ]);

        $timeLeft = $exam->duration_minutes * 60;

        return view('student.exams.show', compact('exam', 'questions', 'result', 'timeLeft'));
    }

    public function submit(Request $request, Exam $exam)
    {
        $request->validate([
            'answers' => 'required|array',
            'answers.*' => 'required|in:a,b,c,d',
        ]);

        $result = ExamResult::where('exam_id', $exam->id)
            ->where('student_id', auth()->id())
            ->whereNull('submitted_at')
            ->firstOrFail();

        // تحقق من الوقت
        $timeSpent = now()->diffInSeconds($result->started_at);
        if ($timeSpent > ($exam->duration_minutes * 60)) {
            return $this->autoSubmit($exam, $result);
        }

        $questions = $exam->questions;
        $totalMarks = 0;
        $obtainedMarks = 0;
        $answers = [];

        foreach ($questions as $question) {
            $totalMarks += $question->marks;
            $userAnswer = $request->answers[$question->id] ?? null;
            $answers[$question->id] = [
                'user_answer' => $userAnswer,
                'correct_answer' => $question->correct_answer,
                'is_correct' => $userAnswer === $question->correct_answer,
                'marks' => $question->marks,
            ];

            if ($userAnswer === $question->correct_answer) {
                $obtainedMarks += $question->marks;
            }
        }

        $percentage = ($obtainedMarks / $totalMarks) * 100;

        $result->update([
            'score' => $obtainedMarks,
            'total_marks' => $totalMarks,
            'percentage' => $percentage,
            'answers' => $answers,
            'submitted_at' => now(),
        ]);

        return redirect()->route('student.results')
            ->with('success', 'تم إرسال الامتحان بنجاح! درجتك: ' . $obtainedMarks . '/' . $totalMarks);
    }

    public function results()
    {
        $results = ExamResult::where('student_id', auth()->id())
            ->whereNotNull('submitted_at')
            ->with('exam')
            ->orderBy('submitted_at', 'desc')
            ->get();

        return view('student.results', compact('results'));
    }

    private function autoSubmit(Exam $exam, ExamResult $result)
    {
        // حساب النتيجة بناءً على الإجابات الحالية
        $answers = $result->answers ?? [];
        $questions = $exam->questions;
        $totalMarks = 0;
        $obtainedMarks = 0;

        foreach ($questions as $question) {
            $totalMarks += $question->marks;
            $userAnswer = $answers[$question->id]['user_answer'] ?? null;
            if ($userAnswer === $question->correct_answer) {
                $obtainedMarks += $question->marks;
            }
        }

        $percentage = ($obtainedMarks / $totalMarks) * 100;

        $result->update([
            'score' => $obtainedMarks,
            'total_marks' => $totalMarks,
            'percentage' => $percentage,
            'submitted_at' => now(),
        ]);

        return redirect()->route('student.results')
            ->with('info', 'انتهى وقت الامتحان! تم إرسال إجاباتك تلقائياً. درجتك: ' . $obtainedMarks . '/' . $totalMarks);
    }
}
