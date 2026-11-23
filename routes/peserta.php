<?php

use App\Http\Controllers\Peserta\ClusterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Peserta\UjianController as PesertaUjianController;
use App\Http\Controllers\Peserta\ResultController as PesertaResultController;
use App\Http\Controllers\Peserta\ExpPointController as PesertaExpPointController;
use App\Http\Controllers\Peserta\LeaderboardController as PesertaLeaderboardController;
use App\Http\Controllers\Peserta\BattleExamController as PesertaBattleExamController;
use App\Http\Controllers\Peserta\CameraSetupController as CameraSetupController;
use App\Http\Controllers\Peserta\ReadingController as PesertaReadingController;
use App\Http\Controllers\Peserta\TestController as PesertaTestController;
use App\Http\Controllers\Peserta\ChatAIController;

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

Route::prefix('peserta')->middleware(['auth', 'peserta'])->group(function () {
    Route::controller(ClusterController::class)->prefix('dashboard')->as('peserta.dashboard.')->group(function () {
        Route::get('', 'index')->name('index');
    });

    Route::controller(CameraSetupController::class)->prefix('camera')->as('peserta.camera.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::post('save', 'save')->name('save');
    });

    Route::controller(PesertaReadingController::class)->prefix('reading')->as('peserta.reading.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('{id}/{ujian_id?}/{ujian_peserta_id?}', 'reading')->name('reading');
        Route::post('saveLogExpression', 'saveLogExpression')->name('saveLogExpression');
    });

    Route::controller(PesertaUjianController::class)->prefix('ujian')->as('peserta.ujian.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('ikuti/{idUjian}', 'ikuti')->name('ikuti');
        Route::get('scratch/{idUjian}', 'scratch')->name('scratch');
        Route::get('viatmap/{idUjian}', 'viat_map')->name('viatMap');
        Route::get('battle-exam/{idUjianPeserta}', 'battle_exam')->name('battleExam');
        Route::get('summary/{idUjian}', 'summary')->name('summary');
        Route::get('viewSoal/{idUjianPeserta}', 'viewSoal')->name('viewSoal');
        Route::get('soalscratch/{idUjianPeserta}', 'soalScratch')->name('soalScratch');
        Route::get('soalviatmap/{idUjianPeserta}', 'soalViatmap')->name('soalViatmap');
        Route::get('soal-battle-exam/{idUjianPeserta}', 'soalBattleExam')->name('soalBattleExam');
        Route::get('soalsummary/{idUjianPeserta}', 'soalSummary')->name('soalSummary');
        Route::post('saveLog', 'saveLog')->name('saveLog');
        Route::post('saveLogScratch', 'saveLogScratch')->name('saveLogScratch');
        Route::post('saveLogSummary', 'saveLogSummary')->name('saveLogSummary');
        Route::post('saveLogExpression', 'saveLogExpression')->name('saveLogExpression');
        Route::post('saveSatu', 'saveSatu')->name('saveSatu');
        Route::post('saveViatMap', 'saveViatMap')->name('saveViatMap');
        Route::post('saveSummary', 'saveSummary')->name('saveSummary');
        Route::post('saveResult', 'saveResult')->name('saveResult');
        Route::get('selesai/{idUjianPeserta}', 'selesai')->name('selesai');
        Route::post('getAdaptiveOptions', 'getAdaptiveOptions')->name('getAdaptiveOptions');
        Route::get('analysis/{idUjianPeserta}', 'analysisViatMap')->name('analysisViatMap');
        Route::get('analysis/ajax/{idUjianPeserta}/{noSoal}', 'analysisViatMapAjax')->name('analysisViatMapAjax');
        Route::get('monitoring/{idUjianPeserta}/{noSoal}', 'monitoringViatMap')->name('monitoringViatMap');
    });

    Route::controller(PesertaResultController::class)->prefix('result')->as('peserta.result.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('adaptive', 'resultAdaptiveLearning')->name('resultAdaptiveLearning');
        Route::get('scratch-exam-1', 'resultScratchExam1')->name('resultScratchExam1');
        Route::get('scratch-exam-2', 'resultScratchExam2')->name('resultScratchExam2');
        Route::get('summary', 'resultSummary')->name('resultSummary');
        Route::get('log-expression/{idUjian}/{idUjianPeserta}', 'logExpression')->name('logExpression');
        Route::get('log-expression/{idUjian}/{idUjianPeserta}/data', 'logExpressionData')->name('logExpressionData');
        Route::get('resultTest', 'resultTest')->name('resultTest');
    });

    Route::controller(PesertaExpPointController::class)->prefix('exp-point')->as('peserta.exp-point.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('claimed', 'claimed')->name('claimed');
        Route::put('avatarUpdate/{idProfile}', 'avatarUpdate')->name('avatarUpdate');
    });

    Route::controller(PesertaLeaderboardController::class)->prefix('leaderboard')->as('peserta.leaderboard.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('get-rank/{type}/{materialId}', 'getRank')->name('getRank');
    });

    Route::controller(PesertaBattleExamController::class)->prefix('battle-exam')->as('peserta.battle-exam.')->group(function () {
        Route::get('/', 'index')->name('index');
    });

    Route::controller(PesertaTestController::class)->prefix('test')->as('peserta.test.')->group(function () {
        Route::get('',                                         'index')->name('index');
        Route::get('mulai/{idJenisTest}/{idMaterial}',        'mulai')->name('mulai');
        Route::post('submit/{idSesi}',                        'submit')->name('submit');
        Route::post('save-jawaban', 'saveJawaban')->name('saveJawaban');
    });
});

Route::middleware(['auth'])->group(function () {
    Route::post('/chat-ai', [ChatAIController::class, 'store']);
    Route::post('/chat-proactive', [ChatAIController::class, 'storeProactive']);
    Route::get('/chat-history/{id_ujian}/{id_latihan}/{session}', [ChatAIController::class, 'history']);
});

Route::middleware(['auth'])->group(function () {
    Route::post('/chat-ai', [ChatAIController::class, 'store']);
    Route::post('/chat-proactive', [ChatAIController::class, 'storeProactive']);
    Route::get('/chat-history/{id_ujian}/{id_latihan}/{session}', [ChatAIController::class, 'history']);
});
