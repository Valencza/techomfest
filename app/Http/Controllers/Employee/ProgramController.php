<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Wellbeing\WellbeingProgram;
use App\Models\Wellbeing\WellbeingProgramParticipant;
use App\Models\Wellbeing\WellbeingProgramEvaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgramController extends Controller
{
    private function membership()
    {
        $membership = Auth::user()->activeWellbeingMembership();
        abort_unless($membership && $membership->role === 'employee', 403);
        return $membership;
    }

    public function index(Request $request)
    {
        $membership = $this->membership();
        $organizationPrograms = WellbeingProgram::where('organization_id', $membership->organization_id)->get();
        foreach ($organizationPrograms as $item) {
            $today = now()->startOfDay();
            $status = $item->end_date->lt($today) ? 'completed' : ($item->start_date->gt($today) ? 'upcoming' : 'active');
            if ($item->status !== $status) $item->update(['status' => $status]);
        }
        $query = WellbeingProgram::where('organization_id', $membership->organization_id)
            ->with(['participants' => function ($q) { $q->where('user_id', Auth::id()); }]);
        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where('title', 'ilike', "%{$term}%");
        }
        if ($request->filled('status') && in_array($request->status, ['active', 'upcoming', 'completed'], true)) {
            $query->where('status', $request->status);
        }
        $programs = $query->orderByDesc('start_date')->paginate(9)->withQueryString();
        return view('wellbeing.employee.programs.index', compact('programs'));
    }

    public function show($id)
    {
        $membership = $this->membership();
        $program = WellbeingProgram::where('organization_id', $membership->organization_id)->findOrFail($id);
        $participation = WellbeingProgramParticipant::where('program_id', $program->id)
            ->where('user_id', Auth::id())->first();
        $evaluation = WellbeingProgramEvaluation::where('program_id', $program->id)
            ->where('user_id', Auth::id())->first();
        return view('wellbeing.employee.programs.show', compact('program', 'participation', 'evaluation'));
    }

    public function register($id)
    {
        $membership = $this->membership();
        $program = WellbeingProgram::where('organization_id', $membership->organization_id)->findOrFail($id);
        abort_unless($program->status === 'upcoming' || $program->status === 'active', 422, 'Pendaftaran program sudah ditutup.');
        WellbeingProgramParticipant::firstOrCreate(
            ['program_id' => $program->id, 'user_id' => Auth::id()],
            ['status' => 'registered', 'registered_at' => now()]
        );
        return back()->with('success', 'Pendaftaran program berhasil.');
    }

    public function cancel($id)
    {
        $membership = $this->membership();
        $program = WellbeingProgram::where('organization_id', $membership->organization_id)->findOrFail($id);
        abort_unless($program->start_date->isFuture(), 422, 'Pendaftaran tidak dapat dibatalkan setelah program dimulai.');
        WellbeingProgramParticipant::where('program_id', $program->id)
            ->where('user_id', Auth::id())->where('status', 'registered')->delete();
        return back()->with('success', 'Pendaftaran dibatalkan.');
    }

    public function evaluate(Request $request, $id)
    {
        $membership = $this->membership();
        $program = WellbeingProgram::where('organization_id', $membership->organization_id)->findOrFail($id);
        $participant = WellbeingProgramParticipant::where('program_id', $program->id)
            ->where('user_id', Auth::id())->firstOrFail();
        abort_unless($participant->status === 'attended', 403, 'Evaluasi hanya tersedia bagi peserta yang hadir.');
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'feedback' => ['nullable', 'string', 'max:2000'],
        ]);
        WellbeingProgramEvaluation::updateOrCreate(
            ['program_id' => $program->id, 'user_id' => Auth::id()],
            ['rating' => $data['rating'], 'feedback' => $data['feedback'] ?? null, 'submitted_at' => now()]
        );
        return back()->with('success', 'Terima kasih. Evaluasi berhasil dikirim.');
    }
}
