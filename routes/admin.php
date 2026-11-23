<?php

use App\Http\Controllers\Admin\ClusterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\MaterialController as AdminMaterialController;
use App\Http\Controllers\Admin\PesertaController as AdminPesertaController;
use App\Http\Controllers\Admin\SoalController as AdminSoalController;
use App\Http\Controllers\Admin\UjianController as AdminUjianController;
use App\Http\Controllers\Admin\UjianPesertaController as AdminUjianPesertaController;
use App\Http\Controllers\Admin\UjianSoalController as AdminUjianSoalController;
use App\Http\Controllers\Admin\LessonController as AdminLessonController;
use App\Http\Controllers\Admin\JenisTestController as AdminJenisTestController;
use App\Http\Controllers\Admin\ResultController as AdminResultController;
use App\Http\Controllers\Admin\GamificationController as AdminGamificationController;
use App\Http\Controllers\Admin\LevelController as AdminLevelController;
use App\Http\Controllers\Admin\MissionController as AdminMissionController;
use App\Http\Controllers\Admin\TaskController as AdminTaskController;
use App\Http\Controllers\Admin\BadgeController as AdminBadgeController;
use App\Http\Controllers\Admin\AvatarController as AdminAvatarController;
use App\Http\Controllers\Admin\TitleController as AdminTitleController;
use App\Http\Controllers\Admin\SetupPointController as AdminSetupPointController;
use App\Http\Controllers\Admin\BattleExamController as AdminBattleExamController;
use App\Http\Controllers\Admin\BattleExamSoalController as AdminBattleExamSoalController;
use App\Http\Controllers\Admin\BattleExamPesertaController as AdminBattleExamPesertaController;
use App\Http\Controllers\Admin\FrameController as AdminFrameController;
use App\Http\Controllers\Admin\ChatbotConfigurationController as AdminChatbotConfigurationController;
use App\Http\Controllers\Admin\MarkerController as AdminMarkerController;
use App\Http\Controllers\Admin\KategoriPesertaController as AdminAdaptiveController;
use App\Http\Controllers\Admin\EksternalController as AdminEksternalController;
use App\Http\Controllers\Admin\CameraConfigController as AdminCameraConfigController;
use App\Http\Controllers\Admin\CameraStorageController as AdminCameraStorageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/google/callback', [AdminCameraStorageController::class, 'callback'])->name('admin.camera.storage.callback');

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::controller(ClusterController::class)->prefix('dashboard')->as('admin.dashboard.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/refresh', 'refresh')->name('refresh');
        Route::post('/dates', 'storeDate')->name('storeDate');
        // Route::get('/dashboardClusterCustom', 'clusterCustom')->name('dashboardClusterCustom');
    });

    Route::controller(ClusterController::class)->prefix('dashboardCustom')->as('admin.dashboardCustom.')->group(function () {
        Route::get('', 'clusterCustom')->name('clusterCustom');
        // Route::get('/refresh', 'refresh')->name('refresh');
        // Route::post('/dates', 'storeDate')->name('storeDate');
    });

    Route::controller(AdminUserController::class)->prefix('user')->as('admin.user.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/add', 'add')->name('add');
        Route::get('/edit/{idUser}', 'edit')->name('edit');
        Route::post('/insert', 'insert')->name('insert');
        Route::post('/update', 'update')->name('update');
        Route::get('/remove/{idUser}', 'remove')->name('remove');
    });

    Route::controller(AdminCameraConfigController::class)->prefix('camera/settings')->as('admin.camera.settings.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/edit', 'edit')->name('edit');
        Route::post('/update', 'update')->name('update');
    });

    Route::controller(AdminCameraStorageController::class)->prefix('camera/storage')->as('admin.camera.storage.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/connect', 'connect')->name('connect'); 
        Route::post('/update', 'update')->name('update');  
    });

    Route::controller(AdminMaterialController::class)->prefix('material')->as('admin.material.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/add', 'add')->name('add');
        Route::get('/edit/{idMaterials}', 'edit')->name('edit');
        Route::post('/insert', 'insert')->name('insert');
        Route::post('/update', 'update')->name('update');
        Route::patch('/{idMaterials}/active', 'toggleActive')->name('toggleActive');
        Route::delete('/{idMaterials}', 'destroy')->name('destroy');
        Route::delete('/{idMaterials}/force', 'forceDestroy')->name('forceDestroy');
    });

    Route::controller(AdminPesertaController::class)->prefix('peserta')->as('admin.peserta.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/add', 'add')->name('add');
        Route::get('/edit/{idPeserta}', 'edit')->name('edit');
        Route::post('/insert', 'insert')->name('insert');
        Route::post('/update', 'update')->name('update');
        Route::get('/remove/{idPeserta}', 'remove')->name('remove');
        Route::get('/insertAdmin/{idPeserta}', 'insertAdmin')->name('insertAdmin');
        Route::post('admin/peserta/upload', 'upload')->name('upload');
    });

    Route::controller(AdminSoalController::class)->prefix('soal')->as('admin.soal.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/add', 'add')->name('add');
        Route::get('/edit/{idSoal}', 'edit')->name('edit');
        Route::post('/insert', 'insert')->name('insert');
        Route::post('/update', 'update')->name('update');
        Route::patch('/{idSoal}/active', 'toggleActive')->name('toggleActive');
        Route::delete('/{idSoal}', 'destroy')->name('destroy');
        Route::delete('/{idSoal}/force', 'forceDestroy')->name('forceDestroy');
        Route::post('/analyze', 'renderAnalyze')->name('renderAnalyze');
        Route::post('/get-adaptive-options', 'getAdaptiveOptions')->name('getAdaptiveOptions');
        Route::get('/get-material-by-lesson/{id}',  'getMaterialByLesson')->name('getMaterialByLesson');
        Route::get('/get-bacaan-by-material/{id}', 'getBacaanByMaterial')->name('getBacaanByMaterial');
    });

    Route::controller(AdminUjianController::class)->prefix('ujian')->as('admin.ujian.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/add', 'add')->name('add');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/insert', 'insert')->name('insert');
        Route::post('/update', 'update')->name('update');
        Route::get('/remove/{id}', 'remove')->name('remove');

        Route::get('/detil/{id}', 'detil')->name('detil');
        Route::get('/battle-exam/{id}/add-participant', 'battleExamAddParticipant')->name('battle-exam.add-participant');
    });

    Route::controller(AdminLessonController::class)->prefix('lesson')->as('admin.lesson.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/add', 'add')->name('add');
        Route::get('/edit/{idLesson}', 'edit')->name('edit');
        Route::post('/insert', 'insert')->name('insert');
        Route::post('/update', 'update')->name('update');
        Route::patch('/{idLesson}/active', 'toggleActive')->name('toggleActive');
        Route::delete('/{idLesson}', 'destroy')->name('destroy');
        Route::delete('/{idLesson}/force', 'forceDestroy')->name('forceDestroy');
    });

    Route::controller(AdminJenisTestController::class)->prefix('jenisTest')->as('admin.jenisTest.')->group(function () {
        // ── JenisTest ──────────────────────────────────────────────
        Route::get('',                          'index')->name('index');
        Route::get('/add',                      'add')->name('add');
        Route::post('/insert',                  'insert')->name('insert');
        Route::get('/edit/{idJenisTest}',       'edit')->name('edit');
        Route::post('/update',                  'update')->name('update');
        Route::patch('/{idJenisTest}/active',   'toggleActive')->name('toggleActive');
        Route::delete('/{idJenisTest}/force',   'forceDestroy')->name('forceDestroy');
        Route::delete('/{idJenisTest}',         'destroy')->name('destroy');
        // ── Soal Test ───────────────────────────────────────────────────
        Route::prefix('soalTest')->as('soalTest.')->group(function () {
            Route::get('',                                   'soalTest')->name('index');
            Route::get('/add',                               'addStep1')->name('addStep1');
            Route::get('/ujians',                         'getUjians')->name('getUjians');
            Route::post('/add',                              'insertStep1')->name('insertStep1');
            Route::get('/add/soal/{nomorSoal}',              'addSoal')->name('addSoal');
            Route::post('/add/soal/{nomorSoal}',             'insertSoal')->name('insertSoal');
            Route::get('/confirm',                           'confirm')->name('confirm');
            Route::post('/store',                            'store')->name('store');
            Route::get('/edit/{idJenisTest}/{idUjian}',   'editSoal')->name('editSoal');
            Route::post('/update/{idJenisTest}/{idUjian}', 'updateSoal')->name('updateSoal');
            Route::delete('/{idJenisTest}/{idUjian}',     'destroySoal')->name('destroySoal');
            // Route::patch('/{idJenisTest}/{idUjian}/toggle-active',  'toggleActiveSoal')->name('toggleActive');
            Route::get('/{idJenisTest}/{idMaterial}/peserta',         'peserta')->name('peserta');
            Route::get('/{idJenisTest}/{idMaterial}/peserta/add',     'pesertaAdd')->name('peserta.add');
            Route::post('/{idJenisTest}/{idMaterial}/peserta/save',   'pesertaSave')->name('peserta.save');
        });
    });


    Route::controller(AdminUjianPesertaController::class)->prefix('ujian/peserta')->as('admin.ujian.peserta.')->group(function () {
        Route::get('{id}', 'index')->name('index');
        Route::get('add/{idUjian}', 'add')->name('add');
        Route::get('remove/{idUjian}/{idUjianPeserta}', 'remove')->name('remove');
        Route::post('/save', 'save')->name('save');
        Route::get('nilai/{idUjian}/{idUjianPeserta}', 'nilai')->name('nilai');
        Route::get('nilai-scratch/{idUjian}/{idUjianPeserta}', 'nilaiScratch2')->name('nilai.scratch2');
        Route::get('nilai-summary/{idUjian}/{idUjianPeserta}', 'nilaiSummary')->name('nilai.summary');
        Route::post('saveNilai', 'saveNilai')->name('saveNilai');
        Route::post('saveNilaiSummary', 'saveNilaiSummary')->name('saveNilaiSummary');
        Route::get('log-chat/{idUjian}/{idUjianPeserta}/{sesi?}', 'logchat')->where('sesi', '[0-9]+')->name('logChat');
        Route::get('log-expression/{idUjian}/{idUjianPeserta}', 'logExpression')->name('logExpression');
        Route::get('log-expression/{idUjian}/{idUjianPeserta}/data', 'logExpressionData')->name('logExpressionData');
    });

    Route::controller(AdminUjianSoalController::class)->prefix('ujian/soal')->as('admin.ujian.soal.')->group(function () {
        Route::get('{id}', 'index')->name('index');
        Route::get('add/{idUjian}', 'add')->name('add');
        Route::get('analys/{idUjian}/{idUjianSoal}', 'analys')->name('analys');
        Route::get('log/{idUjianSoal}/{idLog}', 'log')->name('log');
        Route::get('remove/{idUjian}/{idUjianSoal}', 'remove')->name('remove');
        Route::post('/save', 'save')->name('save');
        Route::get('analys/ajax/{ujianId}/{ujianSoalId}', 'analysAjax')->name('analysAjax');
    });

    Route::controller(AdminResultController::class)->prefix('result')->as('admin.result.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('scratch-exam-1', 'resultScratchExam1')->name('resultScratchExam1');
        Route::get('scratch-exam-2', 'resultScratchExam2')->name('resultScratchExam2');
        Route::get('/log/{type_ujian}/{idUjianPeserta}', 'logScracthExam')->name('log.scratchExam');
        Route::get('adaptive-learning', action: 'resultAdaptiveLearning')->name('resultAdaptiveLearning');
        Route::get('summary', 'resultSummary')->name('resultSummary');
        Route::get('log-expression', 'logExpression')->name('logExpression');
        Route::get('log-expression/export', 'exportLogExpression')->name('exportLogExpression');
        Route::get('resultTest', 'resultTest')->name('resultTest');
        Route::get('resultTest/{id}', 'detail')->name('resultTest.detail');
        Route::post('result/{id}/reset', 'reset')->name('resultTest.reset');
        
    });

    Route::controller(AdminGamificationController::class)->prefix('gamification')->as('admin.gamification.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('leaderboard', 'leaderboard')->name('leaderboard');
        Route::get('leaderboard/get-rank/{typeChallenge}/{materialId}/{classId}', 'getRank')->name('leaderboard.getRank');

        Route::controller(AdminLevelController::class)->prefix('level')->as('level.')->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/add', 'add')->name('add');
            Route::get('/edit/{idLevel}', 'edit')->name('edit');
            Route::post('/insert', 'insert')->name('insert');
            Route::post('/update', 'update')->name('update');
            Route::get('/remove/{idLevel}', 'remove')->name('remove');
        });

        Route::controller(AdminMissionController::class)->prefix('mission')->as('mission.')->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/add', 'add')->name('add');
            Route::get('/edit/{idMission}', 'edit')->name('edit');
            Route::post('/insert', 'insert')->name('insert');
            Route::post('/update', 'update')->name('update');
            Route::get('/remove/{idMission}', 'remove')->name('remove');
        });

        Route::controller(AdminTaskController::class)->prefix('task')->as('task.')->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/add', 'add')->name('add');
            Route::get('/edit/{idMission}', 'edit')->name('edit');
            Route::post('/insert', 'insert')->name('insert');
            Route::post('/update', 'update')->name('update');
            Route::get('/remove/{idMission}', 'remove')->name('remove');
        });

        Route::controller(AdminBadgeController::class)->prefix('badge')->as('badge.')->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/add', 'add')->name('add');
            Route::get('/edit/{idMission}', 'edit')->name('edit');
            Route::post('/insert', 'insert')->name('insert');
            Route::post('/update', 'update')->name('update');
            Route::get('/remove/{idMission}', 'remove')->name('remove');
        });

        Route::controller(AdminAvatarController::class)->prefix('avatar')->as('avatar.')->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/add', 'add')->name('add');
            Route::get('/edit/{idMission}', 'edit')->name('edit');
            Route::post('/insert', 'insert')->name('insert');
            Route::post('/update', 'update')->name('update');
            Route::get('/remove/{idMission}', 'remove')->name('remove');
        });

        Route::controller(AdminTitleController::class)->prefix('title')->as('title.')->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/add', 'add')->name('add');
            Route::get('/edit/{idTitle}', 'edit')->name('edit');
            Route::post('/insert', 'insert')->name('insert');
            Route::post('/update', 'update')->name('update');
            Route::get('/remove/{idTitle}', 'remove')->name('remove');
        });

        Route::controller(AdminSetupPointController::class)->prefix('setup-point')->as('setup-point.')->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/add', 'add')->name('add');
            Route::get('/edit/{idSetup}', 'edit')->name('edit');
            Route::post('/insert', 'insert')->name('insert');
            Route::post('/update', 'update')->name('update');
            Route::get('/remove/{idSetup}', 'remove')->name('remove');
        });

        Route::controller(AdminBattleExamController::class)->prefix('battle-exam')->as('battle-exam.')->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/add', 'add')->name('add');
            Route::get('/edit/{id}', 'edit')->name('edit');
            Route::post('/insert', 'insert')->name('insert');
            Route::post('/update', 'update')->name('update');
            Route::get('/remove/{id}', 'remove')->name('remove');

            Route::get('/detil/{id}', 'detil')->name('detil');

            Route::get('/materials/{id}', 'materials')->name('materials');
            Route::get('/materials/add/{idUjian}', 'addMaterials')->name('materials.add');
        });

        Route::controller(AdminBattleExamSoalController::class)->prefix('battle-exam/soal')->as('battle-exam.soal.')->group(function () {
            Route::get('{id}', 'index')->name('index');
            Route::get('add/{idUjian}', 'add')->name('add');
            Route::get('analys/{idUjian}/{idUjianSoal}', 'analys')->name('analys');
            Route::get('log/{idUjianSoal}/{idLog}', 'log')->name('log');
            Route::get('remove/{idUjian}/{idUjianSoal}', 'remove')->name('remove');
            Route::post('/save', 'save')->name('save');
            Route::get('analys/ajax/{ujianId}/{ujianSoalId}', 'analysAjax')->name('analysAjax');
        });

        Route::controller(AdminBattleExamPesertaController::class)->prefix('battle-exam/peserta')->as('battle-exam.peserta.')->group(function () {
            Route::get('{id}', 'index')->name('index');
            Route::get('remove/{idUjian}/{idUjianPeserta}', 'remove')->name('remove');
        });

        Route::controller(AdminFrameController::class)->prefix('frame')->as('frame.')->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/add', 'add')->name('add');
            Route::get('/edit/{idFrame}', 'edit')->name('edit');
            Route::post('/insert', 'insert')->name('insert');
            Route::post('/update', 'update')->name('update');
            Route::get('/remove/{idFrame}', 'remove')->name('remove');
        });
    });

    Route::controller(AdminChatbotConfigurationController::class)->prefix('chatconfiguration')->as('admin.chatconfiguration.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('add', 'create')->name('add');
        Route::post('store', 'store')->name('store');
        Route::get('edit/{id}', 'edit')->name('edit');
        Route::put('update/{id}', 'update')->name('update');
        Route::delete('destroy/{id}', 'destroy')->name('destroy');
    });
    Route::controller(AdminMarkerController::class)->prefix('marker')->as('admin.marker.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('', 'store')->name('store');
        Route::get('{marker}/edit', 'edit')->name('edit');
        Route::put('{marker}', 'update')->name('update');
        Route::delete('{marker}', 'destroy')->name('destroy');
    });


    Route::controller(AdminAdaptiveController::class)->prefix('adaptive')->as('admin.adaptive.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/edit', 'edit')->name('edit');
        Route::post('/update', 'update')->name('update');
    });

    Route::controller(AdminEksternalController::class)->prefix('eksternal')->as('admin.eksternal.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/importinittest', 'import')->name('import');
        Route::post('/import', 'importProcess')->name('import.process');
        Route::get('/downloadtemplate', 'downloadTemplate')->name('downloadTemplate');
        Route::get('pretest', 'pretest')->name('pretest');
        Route::get('/pretest/importpretest', 'importPretest')->name('importPretest');
        Route::post('/pretest/importpretest', 'importPretestProcess')->name('importPretest.process');
        Route::get('/pretest/downloadtemplatepretest', 'downloadTemplatePretest')->name('downloadTemplatePretest');
        Route::get('posttest', 'posttest')->name('posttest');
        Route::get('/posttest/importposttest', 'importPosttest')->name('importPosttest');
        Route::post('/posttest/importposttest', 'importPosttestProcess')->name('importPosttest.process');
        Route::get('/posttest/downloadtemplateposttest', 'downloadTemplatePosttest')->name('downloadTemplatePosttest');
        Route::get('marsi', 'marsi')->name('marsi');
        Route::get('/marsi/importmarsi', 'importMarsi')->name('importMarsi');
        Route::post('/marsi/importmarsi', 'importMarsiProcess')->name('importMarsi.process');
        Route::get('/marsi/downloadtemplatemarsi', 'downloadTemplateMarsi')->name('downloadTemplateMarsi');
    });
});
