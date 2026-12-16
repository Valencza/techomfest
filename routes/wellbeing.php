
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\WellbeingAuthController;

use App\Http\Controllers\Employee\DashboardController as EmployeeDashboardController;
use App\Http\Controllers\Employee\CheckinController;
use App\Http\Controllers\Employee\AssessmentController;
use App\Http\Controllers\Employee\FaceAnalysisController;
use App\Http\Controllers\Employee\RecommendationController;
use App\Http\Controllers\Employee\FeedbackController;
use App\Http\Controllers\Employee\HistoryController;

use App\Http\Controllers\HR\DashboardController as HRDashboardController;
use App\Http\Controllers\HR\InsightController;
use App\Http\Controllers\HR\ReportController;
use App\Http\Controllers\HR\ProgramController;

use App\Http\Controllers\OrganizationAdmin\DashboardController as OrganizationDashboardController;
use App\Http\Controllers\OrganizationAdmin\OrganizationController;
use App\Http\Controllers\OrganizationAdmin\DepartmentController;
use App\Http\Controllers\OrganizationAdmin\MemberController;
use App\Http\Controllers\OrganizationAdmin\SettingController;


/*
|--------------------------------------------------------------------------
| Wellbeing Authentication
|--------------------------------------------------------------------------
*/

Route::prefix('wellbeing')->group(function () {
    Route::get('/login', [WellbeingAuthController::class, 'login'])
        ->name('wellbeing.login');

    Route::post('/login', [WellbeingAuthController::class, 'authenticate'])
        ->name('wellbeing.authenticate');

    Route::post('/logout', [WellbeingAuthController::class, 'logout'])
        ->name('wellbeing.logout');
});

/*
|--------------------------------------------------------------------------
| Employee Routes
|--------------------------------------------------------------------------
*/

Route::prefix('employee')
    ->name('employee.')
    ->group(function () {

        Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/checkin', [CheckinController::class, 'index'])
            ->name('checkin');

        Route::post('/checkin', [CheckinController::class, 'store'])
            ->name('checkin.store');

        Route::get('/assessment', [AssessmentController::class, 'index'])
            ->name('assessment');

        Route::post('/assessment', [AssessmentController::class, 'store'])
            ->name('assessment.store');

        Route::post('/checkin/{checkin}/face-analysis', [FaceAnalysisController::class, 'store'])
            ->name('face-analysis.store');


        Route::get('/face-analysis', [FaceAnalysisController::class, 'index'])
            ->name('face-analysis');


        Route::get('/recommendation', [RecommendationController::class, 'index'])
            ->name('recommendation');

        Route::post('/recommendation/{recommendation}/feedback', [FeedbackController::class, 'store'])
            ->name('feedback.store');

        Route::get('/history', [HistoryController::class, 'index'])
            ->name('history');

        Route::get('/history/{id}', [HistoryController::class, 'show'])
            ->name('history.show');
    });


/*
|--------------------------------------------------------------------------
| HR Routes
|--------------------------------------------------------------------------
*/

Route::prefix('hr')
    ->name('hr.')
    ->group(function () {

        Route::get('/dashboard', [HRDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/insights', [InsightController::class, 'index'])
            ->name('insights');

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports');

        Route::get('/programs', [ProgramController::class, 'index'])
            ->name('programs');

        Route::post('/programs', [ProgramController::class, 'store'])
            ->name('programs.store');
    });


/*
|--------------------------------------------------------------------------
| Organization Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('organization-admin')
    ->name('organization.admin.')
    ->group(function () {

        Route::get('/dashboard', [OrganizationDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('/organizations', OrganizationController::class);

        Route::resource('/departments', DepartmentController::class);

        Route::resource('/members', MemberController::class);

        Route::get('/settings', [SettingController::class, 'index'])
            ->name('settings');

        Route::put('/settings', [SettingController::class, 'update'])
            ->name('settings.update');
    });
