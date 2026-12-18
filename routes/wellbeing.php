<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Wellbeing\Auth\LoginController;
use App\Http\Controllers\Employee\DashboardController as EmployeeDashboardController;
use App\Http\Controllers\Employee\CheckinController;
use App\Http\Controllers\Employee\AssessmentController;
use App\Http\Controllers\Employee\FaceAnalysisController;
use App\Http\Controllers\Employee\RecommendationController;
use App\Http\Controllers\Employee\FeedbackController;
use App\Http\Controllers\Employee\HistoryController;
use App\Http\Controllers\Employee\ProgramController as EmployeeProgramController;
use App\Http\Controllers\HR\DashboardController as HRDashboardController;
use App\Http\Controllers\HR\InsightController;
use App\Http\Controllers\HR\ReportController;
use App\Http\Controllers\HR\ProgramController;
use App\Http\Controllers\OrganizationAdmin\OrganizationController;
use App\Http\Controllers\OrganizationAdmin\DepartmentController;
use App\Http\Controllers\OrganizationAdmin\MemberController;
use App\Http\Controllers\OrganizationAdmin\SettingController;
use App\Http\Controllers\OrganizationAdmin\InvitationController;
use App\Http\Controllers\OrganizationAdmin\DashboardController as OrganizationAdminDashboardController;

// Redirect halaman utama
Route::get('/', function () {
    return redirect()->route('wellbeing.login');
});

Route::prefix('wellbeing')->name('wellbeing.')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

Route::get('/wellbeing/invitations/{token}', [InvitationController::class, 'acceptForm'])->name('wellbeing.invitation.accept');
Route::post('/wellbeing/invitations/{token}', [InvitationController::class, 'accept'])->name('wellbeing.invitation.accept.submit');

Route::prefix('employee')->name('wellbeing.employee.')->middleware(['wellbeing.member:employee'])->group(function () {
    Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])->name('dashboard');
    Route::get('/checkin', [CheckinController::class, 'index'])->name('checkin');
    Route::post('/checkin', [CheckinController::class, 'store'])->name('checkin.store');
    Route::get('/assessment', [AssessmentController::class, 'index'])->name('assessment');
    Route::post('/assessment', [AssessmentController::class, 'store'])->name('assessment.store');
    Route::get('/face-analysis', [FaceAnalysisController::class, 'index'])->name('face-analysis');
    Route::post('/checkin/{checkin}/face-analysis', [FaceAnalysisController::class, 'store'])->name('face-analysis.store');
    Route::get('/recommendation', [RecommendationController::class, 'index'])->name('recommendation');
    Route::post('/recommendation/{recommendation}/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
    Route::get('/programs', [EmployeeProgramController::class, 'index'])->name('programs');
    Route::get('/programs/{id}', [EmployeeProgramController::class, 'show'])->name('programs.show');
    Route::post('/programs/{id}/register', [EmployeeProgramController::class, 'register'])->name('programs.register');
    Route::delete('/programs/{id}/cancel', [EmployeeProgramController::class, 'cancel'])->name('programs.cancel');
    Route::post('/programs/{id}/evaluation', [EmployeeProgramController::class, 'evaluate'])->name('programs.evaluate');
    Route::get('/history', [HistoryController::class, 'index'])->name('history');
    Route::get('/history/{id}', [HistoryController::class, 'show'])->name('history.show');
});

Route::prefix('hr')->name('wellbeing.hr.')->middleware(['wellbeing.member:hr'])->group(function () {
    Route::get('/dashboard', [HRDashboardController::class, 'index'])->name('dashboard');
    Route::get('/insights', [InsightController::class, 'index'])->name('insights');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    Route::get('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
    Route::get('/reports/{report}/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/reports/{report}/detail', [ReportController::class, 'show'])->name('reports.show');
    Route::get('/programs', [ProgramController::class, 'index'])->name('programs');
    Route::patch('/programs/{program}/participants/{participant}', [ProgramController::class, 'updateAttendance'])->name('programs.attendance');
    Route::get('/programs/{program}', [ProgramController::class, 'show'])->name('programs.show');
    Route::post('/programs', [ProgramController::class, 'store'])->name('programs.store');
    Route::put('/programs/{program}', [ProgramController::class, 'update'])->name('programs.update');
    Route::delete('/programs/{program}', [ProgramController::class, 'destroy'])->name('programs.destroy');
});

Route::prefix('organization-admin')->name('wellbeing.admin.')->middleware(['wellbeing.member:admin'])->group(function () {
    Route::get('/dashboard', [OrganizationAdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('/organizations', OrganizationController::class)->except(['show']);
    Route::resource('/departments', DepartmentController::class)->except(['show']);
    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::post('/members', [MemberController::class, 'store'])->name('members.store');
    Route::post('/invitations', [InvitationController::class, 'store'])->name('invitations.store');
    Route::post('/invitations/{id}/resend', [InvitationController::class, 'resend'])->name('invitations.resend');
    Route::delete('/invitations/{id}', [InvitationController::class, 'cancel'])->name('invitations.cancel');
    Route::put('/members/{member}', [MemberController::class, 'update'])->name('members.update');
    Route::delete('/members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');
    Route::get('/settings', [SettingController::class, 'index'])->name('settings');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
});
