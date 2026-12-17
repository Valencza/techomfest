<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Wellbeing\WellbeingProgram;
use App\Models\Wellbeing\WellbeingProgramParticipant;
use App\Models\Wellbeing\WellbeingProgramEvaluation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProgramController extends Controller
{
    private function membership()
    {
        $membership = Auth::user()->activeWellbeingMembership();
        abort_unless($membership && $membership->role === 'hr', 403);
        return $membership;
    }

    private function computedStatus(string $start, string $end): string
    {
        $today = Carbon::today();
        if (Carbon::parse($end)->lt($today)) return 'completed';
        if (Carbon::parse($start)->gt($today)) return 'upcoming';
        return 'active';
    }

    public function index(Request $request)
    {
        $membership = $this->membership();
        // Sinkronkan status berdasarkan tanggal agar tidak bergantung pada proses manual.
        WellbeingProgram::where('organization_id', $membership->organization_id)->get()->each(function ($program) {
            $status = $this->computedStatus($program->start_date->toDateString(), $program->end_date->toDateString());
            if ($program->status !== $status) $program->update(['status' => $status]);
        });
        $query = WellbeingProgram::where('organization_id', $membership->organization_id)->withCount(['participants', 'evaluations']);
        if ($request->filled('search')) $query->where('title', 'ilike', '%' . trim($request->search) . '%');
        if ($request->filled('status') && in_array($request->status, ['active', 'upcoming', 'completed'], true)) $query->where('status', $request->status);
        $programs = $query->orderByDesc('start_date')->paginate(10)->withQueryString();
        $base = WellbeingProgram::where('organization_id', $membership->organization_id);
        $totalPrograms = (clone $base)->count();
        $activePrograms = (clone $base)->where('status', 'active')->count();
        $upcomingPrograms = (clone $base)->where('status', 'upcoming')->count();
        $completedPrograms = (clone $base)->where('status', 'completed')->count();
        return view('wellbeing.hr.program.programs', compact('programs', 'totalPrograms', 'activePrograms', 'upcomingPrograms', 'completedPrograms'));
    }


    /** Aggregate-only program detail. Individual evaluation responses are never exposed to HR. */
    public function show(WellbeingProgram $program)
    {
        $membership = $this->membership();
        abort_unless((int) $program->organization_id === (int) $membership->organization_id, 404);

        $participants = WellbeingProgramParticipant::with('user')->where('program_id', $program->id)->orderBy('registered_at')->get();
        $participantCount = $participants->count();
        $attendedCount = WellbeingProgramParticipant::where('program_id', $program->id)->where('status', 'attended')->count();
        $attendanceRate = $participantCount > 0 ? round(($attendedCount / $participantCount) * 100, 1) : 0;
        $evaluationCount = WellbeingProgramEvaluation::where('program_id', $program->id)->count();
        $averageRating = WellbeingProgramEvaluation::where('program_id', $program->id)->avg('rating');

        // Terapkan ambang minimal 10 respons sebelum menampilkan statistik evaluasi.
        $showEvaluationStats = $evaluationCount >= 10;
        return view('wellbeing.hr.program.show', compact(
            'program', 'participants', 'participantCount', 'attendedCount', 'attendanceRate', 'evaluationCount', 'averageRating', 'showEvaluationStats'
        ));
    }

    public function updateAttendance(Request $request, WellbeingProgram $program, WellbeingProgramParticipant $participant)
    {
        $membership = $this->membership();
        abort_unless((int) $program->organization_id === (int) $membership->organization_id, 404);
        abort_unless((int) $participant->program_id === (int) $program->id, 404);
        $data = $request->validate([
            'status' => ['required', Rule::in(['registered', 'attended', 'cancelled'])],
        ]);
        $participant->update([
            'status' => $data['status'],
            'attended_at' => $data['status'] === 'attended' ? ($participant->attended_at ?? now()) : null,
        ]);
        return back()->with('success', 'Status kehadiran peserta berhasil diperbarui.');
    }

    public function store(Request $request)
    {
        $membership = $this->membership();
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);
        $data['organization_id'] = $membership->organization_id;
        $data['status'] = $this->computedStatus($data['start_date'], $data['end_date']);
        WellbeingProgram::create($data);
        return redirect()->route('wellbeing.hr.programs')->with('success', 'Program berhasil dibuat.');
    }

    public function update(Request $request, WellbeingProgram $program)
    {
        $membership = $this->membership();
        abort_unless((int) $program->organization_id === (int) $membership->organization_id, 404);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);
        $data['status'] = $this->computedStatus($data['start_date'], $data['end_date']);
        $program->update($data);
        return redirect()->route('wellbeing.hr.programs')->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy(WellbeingProgram $program)
    {
        $membership = $this->membership();
        abort_unless((int) $program->organization_id === (int) $membership->organization_id, 404);
        $program->delete();
        return redirect()->route('wellbeing.hr.programs')->with('success', 'Program berhasil dihapus.');
    }
}
