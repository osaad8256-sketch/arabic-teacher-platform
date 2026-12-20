<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\CompetitionParticipant;
use Illuminate\Http\Request;

class CompetitionController extends Controller
{
    public function index()
    {
        $competitions = Competition::orderBy('created_at', 'desc')->get();
        return view('admin.competitions.index', compact('competitions'));
    }

    public function create()
    {
        return view('admin.competitions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'max_participants' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        Competition::create($request->all());

        return redirect()->route('admin.competitions.index')
            ->with('success', 'تم إنشاء المسابقة بنجاح');
    }

    public function edit(Competition $competition)
    {
        return view('admin.competitions.edit', compact('competition'));
    }

    public function update(Request $request, Competition $competition)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'max_participants' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $competition->update($request->all());

        return redirect()->route('admin.competitions.index')
            ->with('success', 'تم تحديث المسابقة بنجاح');
    }

    public function destroy(Competition $competition)
    {
        $competition->delete();

        return redirect()->route('admin.competitions.index')
            ->with('success', 'تم حذف المسابقة بنجاح');
    }

    public function participants(Competition $competition)
    {
        $participants = $competition->participants()->with('student')->get();
        return view('admin.competitions.participants', compact('competition', 'participants'));
    }

    public function grade(Request $request, Competition $competition)
    {
        $request->validate([
            'participant_id' => 'required|exists:competition_participants,id',
            'score' => 'required|integer|min:0',
            'rank' => 'nullable|integer|min:1',
        ]);

        $participant = CompetitionParticipant::findOrFail($request->participant_id);
        $participant->update([
            'score' => $request->score,
            'rank' => $request->rank,
        ]);

        return back()->with('success', 'تم تحديث نتيجة المشارك بنجاح');
    }
}
