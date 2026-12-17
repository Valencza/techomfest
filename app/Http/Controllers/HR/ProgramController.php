<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Wellbeing\WellbeingProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProgramController extends Controller
{
    public function index()
    {
        $membership = Auth::user()->activeWellbeingMembership();
        $organizationId = $membership->organization_id;

        $programs = WellbeingProgram::where('organization_id', $organizationId)
            ->orderByDesc('start_date')
            ->get();

        $totalPrograms = $programs->count();

        $activePrograms = $programs->where('status', 'active')->count();

        $upcomingPrograms = $programs->where('status', 'upcoming')->count();

        $completedPrograms = $programs->where('status', 'completed')->count();

        return view('wellbeing.hr.program.programs', compact(
            'programs',
            'totalPrograms',
            'activePrograms',
            'upcomingPrograms',
            'completedPrograms'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $membership = Auth::user()->activeWellbeingMembership();

        abort_unless($membership && $membership->role === 'hr', 403);

        $today = Carbon::today();
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);

        if ($endDate->lt($today)) {
            $status = 'completed';
        } elseif ($startDate->gt($today)) {
            $status = 'upcoming';
        } else {
            $status = 'active';
        }

        WellbeingProgram::create([
            'organization_id' => $membership->organization_id,
            'title' => $request->title,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $status,
        ]);

        return redirect()
            ->route('wellbeing.hr.programs')
            ->with('success', 'Wellbeing program created successfully.');
    }
}
