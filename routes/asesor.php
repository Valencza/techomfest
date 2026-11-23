<?php

use App\Http\Controllers\Admin\ClusterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Asesor\LessonController as AsesorLessonController;
use App\Http\Controllers\Asesor\JenisTestController as AsesorJenisTestController;
use App\Http\Controllers\Asesor\MaterialController as AsesorMaterialController;
use App\Http\Controllers\Asesor\PesertaController as AsesorPesertaController;
use App\Http\Controllers\Asesor\SoalController as AsesorSoalController;
use App\Http\Controllers\Asesor\UjianController as AsesorUjianController;
use App\Http\Controllers\Asesor\UjianPesertaController as AsesorUjianPesertaController;
use App\Http\Controllers\Asesor\UjianSoalController as AsesorUjianSoalController;
use App\Http\Controllers\Asesor\ResultController as AsesorResultController;
use App\Http\Controllers\Asesor\GamificationController as AsesorGamificationController;
use App\Http\Controllers\Asesor\LevelController as AsesorLevelController;
use App\Http\Controllers\Asesor\MissionController as AsesorMissionController;
use App\Http\Controllers\Asesor\TaskController as AsesorTaskController;
use App\Http\Controllers\Asesor\BadgeController as AsesorBadgeController;
use App\Http\Controllers\Asesor\AvatarController as AsesorAvatarController;
use App\Http\Controllers\Asesor\TitleController as AsesorTitleController;
use App\Http\Controllers\Asesor\SetupPointController as AsesorSetupPointController;
use App\Http\Controllers\Asesor\FrameController as AsesorFrameController;
use App\Http\Controllers\Asesor\BattleExamController as AsesorBattleExamController;
use App\Http\Controllers\Asesor\BattleExamSoalController as AsesorBattleExamSoalController;
use App\Http\Controllers\Asesor\BattleExamPesertaController as AsesorBattleExamPesertaController;
use App\Http\Controllers\Asesor\ChatbotConfigurationController as AsesorChatbotConfigurationController;
use App\Http\Controllers\Asesor\KategoriPesertaController as AsesorAdaptiveController;
use App\Http\Controllers\Asesor\EksternalController as AsesorEksternalController;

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

Route::prefix('asesor')->middleware(['auth', 'asesor'])->group(function () {
    Route::controller(ClusterController::class)->prefix('dashboard')->as('asesor.dashboard.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/refresh', 'refresh')->name('refresh');
        Route::post('/dates', 'storeDate')->name('storeDate');
    });

    Route::controller(AsesorLessonController::class)->prefix('lesson')->as('asesor.lesson.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/add', 'add')->name('add');
        Route::get('/edit/{idLesson}', 'edit')->name('edit');
        Route::post('/insert', 'insert')->name('insert');
        Route::post('/update', 'update')->name('update');
        Route::get('/remove/{idLesson}', 'remove')->name('remove');
    });

    Route::controller(AsesorJenisTestController::class)->prefix('jenisTest')->as('asesor.jenisTest.')->group(function () {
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
            Route::get('/materials',                         'getMaterials')->name('getMaterials');
            Route::post('/add',                              'insertStep1')->name('insertStep1');
            Route::get('/add/soal/{nomorSoal}',              'addSoal')->name('addSoal');
            Route::post('/add/soal/{nomorSoal}',             'insertSoal')->name('insertSoal');
            Route::get('/confirm',                           'confirm')->name('confirm');
            Route::post('/store',                            'store')->name('store');
            Route::get('/edit/{idJenisTest}/{idMaterial}',   'editSoal')->name('editSoal');
            Route::post('/update/{idJenisTest}/{idMaterial}', 'updateSoal')->name('updateSoal');
            Route::delete('/{idJenisTest}/{idMaterial}',     'destroySoal')->name('destroySoal');
            // Route::patch('/{idJenisTest}/{idMaterial}/toggle-active',  'toggleActiveSoal')->name('toggleActive');
            Route::get('/{idJenisTest}/{idMaterial}/peserta',         'peserta')->name('peserta');
            Route::get('/{idJenisTest}/{idMaterial}/peserta/add',     'pesertaAdd')->name('peserta.add');
            Route::post('/{idJenisTest}/{idMaterial}/peserta/save',   'pesertaSave')->name('peserta.save');
        });
    });

    Route::controller(AsesorMaterialController::class)->prefix('material')->as('asesor.material.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/add', 'add')->name('add');
        Route::get('/edit/{idMaterials}', 'edit')->name('edit');
        Route::post('/insert', 'insert')->name('insert');
        Route::post('/update', 'update')->name('update');
        Route::get('/remove/{idMaterials}', 'remove')->name('remove');
    });

    Route::controller(AsesorPesertaController::class)->prefix('peserta')->as('asesor.peserta.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/add', 'add')->name('add');
        Route::get('/edit/{idPeserta}', 'edit')->name('edit');
        Route::post('/insert', 'insert')->name('insert');
        Route::post('/update', 'update')->name('update');
        Route::get('/remove/{idPeserta}', 'remove')->name('remove');
        Route::get('/insertAsesor/{idPeserta}', 'insertAsesor')->name('insertAsesor');
        Route::post('asesor/peserta/upload', 'upload')->name('upload');
    });

    Route::controller(AsesorSoalController::class)->prefix('soal')->as('asesor.soal.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/add', 'add')->name('add');
        Route::get('/edit/{idSoal}', 'edit')->name('edit');
        Route::post('/insert', 'insert')->name('insert');
        Route::post('/update', 'update')->name('update');
        Route::get('/remove/{idSoal}', 'remove')->name('remove');
        Route::post('/analyze', 'renderAnalyze')->name('renderAnalyze');
        Route::post('/get-adaptive-options', 'getAdaptiveOptions')->name('getAdaptiveOptions');
        Route::get('/get-material-by-lesson/{id}',  'getMaterialByLesson')->name('getMaterialByLesson');
        Route::get('/get-bacaan-by-material/{id}', 'getBacaanByMaterial')->name('getBacaanByMaterial');
    });

    Route::controller(AsesorUjianController::class)->prefix('ujian')->as('asesor.ujian.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/add', 'add')->name('add');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/insert', 'insert')->name('insert');
        Route::post('/update', 'update')->name('update');
        Route::get('/remove/{id}', 'remove')->name('remove');
        Route::get('/detil/{id}', 'detil')->name('detil');
        Route::get('/battle-exam/{id}/add-participant', 'battleExamAddParticipant')->name('battle-exam.add-participant');
    });

    Route::controller(AsesorUjianPesertaController::class)->prefix('ujian/peserta')->as('asesor.ujian.peserta.')->group(function () {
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

    Route::controller(AsesorUjianSoalController::class)->prefix('ujian/soal')->as('asesor.ujian.soal.')->group(function () {
        Route::get('{id}', 'index')->name('index');
        Route::get('add/{idUjian}', 'add')->name('add');
        Route::get('analys/{idUjian}/{idUjianSoal}', 'analys')->name('analys');
        Route::get('log/{idUjianSoal}/{idLog}', 'log')->name('log');
        Route::get('remove/{idUjian}/{idUjianSoal}', 'remove')->name('remove');
        Route::post('/save', 'save')->name('save');
        Route::get('analys/ajax/{ujianId}/{ujianSoalId}', 'analysAjax')->name('analysAjax');
    });

    Route::controller(AsesorResultController::class)->prefix('result')->as('asesor.result.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('scratch-exam-1', 'resultScratchExam1')->name('resultScratchExam1');
        Route::get('scratch-exam-2', 'resultScratchExam2')->name('resultScratchExam2');
        Route::get('/log/{type_ujian}/{idUjianPeserta}', 'logScracthExam')->name('log.scratchExam');
        Route::get('adaptive-learning', 'resultAdaptiveLearning')->name('resultAdaptiveLearning');
        Route::get('summary', 'resultSummary')->name('resultSummary');
        Route::get('log-expression', 'logExpression')->name('logExpression');
        Route::get('log-expression/export', 'exportLogExpression')->name('exportLogExpression');
        Route::get('resultTest', 'resultTest')->name('resultTest');
        Route::get('resultTest/{id}', 'detail')->name('resultTest.detail');
        Route::post('result/{id}/reset', 'reset')->name('resultTest.reset');
    });

    Route::controller(AsesorGamificationController::class)->prefix('gamification')->as('asesor.gamification.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('leaderboard', 'leaderboard')->name('leaderboard');
        Route::get('leaderboard/get-rank/{typeChallenge}/{materialId}/{classId}', 'getRank')->name('leaderboard.getRank');

        Route::controller(AsesorLevelController::class)->prefix('level')->as('level.')->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/add', 'add')->name('add');
            Route::get('/edit/{idLevel}', 'edit')->name('edit');
            Route::post('/insert', 'insert')->name('insert');
            Route::post('/update', 'update')->name('update');
            Route::get('/remove/{idLevel}', 'remove')->name('remove');
        });

        Route::controller(AsesorMissionController::class)->prefix('mission')->as('mission.')->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/add', 'add')->name('add');
            Route::get('/edit/{idMission}', 'edit')->name('edit');
            Route::post('/insert', 'insert')->name('insert');
            Route::post('/update', 'update')->name('update');
            Route::get('/remove/{idMission}', 'remove')->name('remove');
        });

        Route::controller(AsesorTaskController::class)->prefix('task')->as('task.')->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/add', 'add')->name('add');
            Route::get('/edit/{idMission}', 'edit')->name('edit');
            Route::post('/insert', 'insert')->name('insert');
            Route::post('/update', 'update')->name('update');
            Route::get('/remove/{idMission}', 'remove')->name('remove');
        });

        Route::controller(AsesorBadgeController::class)->prefix('badge')->as('badge.')->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/add', 'add')->name('add');
            Route::get('/edit/{idMission}', 'edit')->name('edit');
            Route::post('/insert', 'insert')->name('insert');
            Route::post('/update', 'update')->name('update');
            Route::get('/remove/{idMission}', 'remove')->name('remove');
        });

        Route::controller(AsesorAvatarController::class)->prefix('avatar')->as('avatar.')->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/add', 'add')->name('add');
            Route::get('/edit/{idMission}', 'edit')->name('edit');
            Route::post('/insert', 'insert')->name('insert');
            Route::post('/update', 'update')->name('update');
            Route::get('/remove/{idMission}', 'remove')->name('remove');
        });

        Route::controller(AsesorTitleController::class)->prefix('title')->as('title.')->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/add', 'add')->name('add');
            Route::get('/edit/{idTitle}', 'edit')->name('edit');
            Route::post('/insert', 'insert')->name('insert');
            Route::post('/update', 'update')->name('update');
            Route::get('/remove/{idTitle}', 'remove')->name('remove');
        });

        Route::controller(AsesorSetupPointController::class)->prefix('setup-point')->as('setup-point.')->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/add', 'add')->name('add');
            Route::get('/edit/{idSetup}', 'edit')->name('edit');
            Route::post('/insert', 'insert')->name('insert');
            Route::post('/update', 'update')->name('update');
            Route::get('/remove/{idSetup}', 'remove')->name('remove');
        });

        Route::controller(AsesorBattleExamController::class)->prefix('battle-exam')->as('battle-exam.')->group(function () {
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

        Route::controller(AsesorBattleExamSoalController::class)->prefix('battle-exam/soal')->as('battle-exam.soal.')->group(function () {
            Route::get('{id}', 'index')->name('index');
            Route::get('add/{idUjian}', 'add')->name('add');
            Route::get('analys/{idUjian}/{idUjianSoal}', 'analys')->name('analys');
            Route::get('log/{idUjianSoal}/{idLog}', 'log')->name('log');
            Route::get('remove/{idUjian}/{idUjianSoal}', 'remove')->name('remove');
            Route::post('/save', 'save')->name('save');
            Route::get('analys/ajax/{ujianId}/{ujianSoalId}', 'analysAjax')->name('analysAjax');
        });

        Route::controller(AsesorBattleExamPesertaController::class)->prefix('battle-exam/peserta')->as('battle-exam.peserta.')->group(function () {
            Route::get('{id}', 'index')->name('index');
            Route::get('remove/{idUjian}/{idUjianPeserta}', 'remove')->name('remove');
        });

        Route::controller(AsesorFrameController::class)->prefix('frame')->as('frame.')->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('/add', 'add')->name('add');
            Route::get('/edit/{idFrame}', 'edit')->name('edit');
            Route::post('/insert', 'insert')->name('insert');
            Route::post('/update', 'update')->name('update');
            Route::get('/remove/{idFrame}', 'remove')->name('remove');
        });
    });

    Route::controller(AsesorChatbotConfigurationController::class)->prefix('chatconfiguration')->as('asesor.chatconfiguration.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('add', 'create')->name('add');
        Route::post('store', 'store')->name('store');
        Route::get('edit/{id}', 'edit')->name('edit');
        Route::put('update/{id}', 'update')->name('update');
        Route::delete('destroy/{id}', 'destroy')->name('destroy');
    });

    Route::controller(AsesorAdaptiveController::class)->prefix('adaptive')->as('asesor.adaptive.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/edit', 'edit')->name('edit');
        Route::post('/update', 'update')->name('update');
    });

    Route::controller(AsesorEksternalController::class)->prefix('eksternal')->as('asesor.eksternal.')->group(function () {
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
