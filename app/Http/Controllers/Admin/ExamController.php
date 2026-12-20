<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Subject;
use App\Models\ExamQuestion;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with('subject')->orderBy('created_at', 'desc')->get();
        return view('admin.exams.index', compact('exams'));
    }

    public function create()
    {
        $subjects = Subject::all();
        return view('admin.exams.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'subject_id' => 'required|exists:subjects,id',
            'total_marks' => 'required|integer|min:1',
            'passing_marks' => 'required|integer|min:1',
            'duration_minutes' => 'required|integer|min:1',
            'exam_date' => 'required|date',
            'end_time' => 'nullable|date|after:exam_date',
            'is_active' => 'boolean',
        ]);

        Exam::create($request->all());

        return redirect()->route('admin.exams.index')
            ->with('success', 'تم إنشاء الامتحان بنجاح');
    }

    public function edit(Exam $exam)
    {
        $subjects = Subject::all();
        return view('admin.exams.edit', compact('exam', 'subjects'));
    }

    public function update(Request $request, Exam $exam)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'subject_id' => 'required|exists:subjects,id',
            'total_marks' => 'required|integer|min:1',
            'passing_marks' => 'required|integer|min:1',
            'duration_minutes' => 'required|integer|min:1',
            'exam_date' => 'required|date',
            'end_time' => 'nullable|date|after:exam_date',
            'is_active' => 'boolean',
        ]);

        $exam->update($request->all());

        return redirect()->route('admin.exams.index')
            ->with('success', 'تم تحديث الامتحان بنجاح');
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();
        return redirect()->route('admin.exams.index')
            ->with('success', 'تم حذف الامتحان بنجاح');
    }

    public function questions(Exam $exam)
    {
        $questions = $exam->questions;
        return view('admin.exams.questions', compact('exam', 'questions'));
    }

    public function storeQuestion(Request $request, Exam $exam)
    {
        $request->validate([
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_answer' => 'required|in:a,b,c,d',
            'marks' => 'required|integer|min:1',
        ]);

        $exam->questions()->create($request->all());

        return back()->with('success', 'تم إضافة السؤال بنجاح');
    }

    public function deleteQuestion($questionId)
    {
        $question = ExamQuestion::findOrFail($questionId);
        $question->delete();

        return back()->with('success', 'تم حذف السؤال بنجاح');
    }
}
