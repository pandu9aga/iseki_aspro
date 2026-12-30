<?php

use App\Http\Controllers\Auditor\BaseController;
use App\Http\Controllers\Auditor\ProcedureAuditorController;
use App\Http\Controllers\Auditor\ProfileAuditorController;
use App\Http\Controllers\Auditor\ReportAuditorController;
use App\Http\Controllers\Auditor\TemuanAuditorController;
use App\Http\Controllers\Auditor\TrainingAuditorController;
use App\Http\Controllers\Leader\AuditController;
use App\Http\Controllers\Leader\LeaderController;
use App\Http\Controllers\Leader\ProcedureController;
use App\Http\Controllers\Leader\ProfileController;
use App\Http\Controllers\Leader\ReportController;
use App\Http\Controllers\Leader\TeamController;
use App\Http\Controllers\Leader\TemuanLeaderController;
use App\Http\Controllers\Leader\TrainingController;
use App\Http\Controllers\Leader\UserController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\Member\HomeController;
use App\Http\Controllers\Member\ProfileMemberController;
use App\Http\Controllers\Member\ReportMemberController;
use App\Http\Controllers\Member\TrainingMemberController;
use App\Http\Controllers\ItemManagementController;
use App\Http\Middleware\AuditorMiddleware;
use App\Http\Middleware\LeaderMiddleware;
use App\Http\Middleware\MemberMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [MainController::class, 'index'])->name('/');
Route::get('/login', [MainController::class, 'index'])->name('login');
Route::post('/login/auth', [MainController::class, 'login'])->name('login.auth');
Route::post('/login/member', [MainController::class, 'login_member'])->name('login.member');
Route::get('/logout', [MainController::class, 'logout'])->name('logout');
Route::get('/logout_member', [MainController::class, 'logout_member'])->name('logout.member');

// =====================
// Public Procedure Routes
// =====================
use App\Http\Controllers\ProcedurePublicController;
Route::prefix('procedure_public')->group(function () {
    Route::get('/', [ProcedurePublicController::class, 'index'])->name('procedure_public');
    Route::get('/area/{Name_Tractor}', [ProcedurePublicController::class, 'index_area'])->name('procedure_public.area.index');
    Route::get('/area/procedure/{Name_Tractor}/{Name_Area}', [ProcedurePublicController::class, 'index_procedure'])->name('procedure_public.procedure.index');
});

// =====================
// Leader Routes
// =====================
Route::middleware(LeaderMiddleware::class)->group(function () {
    // Dashboard
    Route::get('/dashboard', [LeaderController::class, 'index'])->name('dashboard');

    // User Management
    Route::prefix('user')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('user');
        Route::post('/create', [UserController::class, 'create'])->name('user.create');
        Route::put('/update/{Id_User}', [UserController::class, 'update'])->name('user.update');
        Route::delete('/delete/{Id_User}', [UserController::class, 'destroy'])->name('user.destroy');
    });

    // Profile
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('profile');
        Route::put('/update/{Id_User}', [ProfileController::class, 'update'])->name('profile.update');
    });

    // Team & Member Management
    Route::prefix('team')->group(function () {
        Route::get('/', [TeamController::class, 'index'])->name('team');
        Route::post('/member/create', [TeamController::class, 'member_create'])->name('member.create');
        Route::put('/member/update/{Id_Member}', [TeamController::class, 'member_update'])->name('member.update');
        Route::delete('/member/delete/{Id_Member}', [TeamController::class, 'member_destroy'])->name('member.destroy');
        Route::post('/member/import', [TeamController::class, 'member_import'])->name('member.import');
        Route::get('/data', [TeamController::class, 'team_data'])->name('team_data');
        Route::post('/data/create', [TeamController::class, 'team_data_create'])->name('team_data.create');
        Route::put('/data/update/{Id_Team}', [TeamController::class, 'team_data_update'])->name('team_data.update');
        Route::delete('/data/delete/{Id_Team}', [TeamController::class, 'team_data_destroy'])->name('team_data.destroy');
    });

    // Procedure Management
    Route::prefix('procedure/tractor')->group(function () {
        Route::get('/', [ProcedureController::class, 'index'])->name('procedure');
        Route::post('/create', [ProcedureController::class, 'create_tractor'])->name('procedure.tractor.create');
        Route::put('/update/{Id_Tractor}', [ProcedureController::class, 'update_tractor'])->name('procedure.tractor.update');
        Route::delete('/delete/{Id_Tractor}', [ProcedureController::class, 'destroy_tractor'])->name('procedure.tractor.destroy');

        // Area
        Route::get('/area/{Name_Tractor}', [ProcedureController::class, 'index_area'])->name('procedure.area.index');
        Route::post('/area/create', [ProcedureController::class, 'create_area'])->name('procedure.area.create');
        Route::put('/area/update/{Id_Area}', [ProcedureController::class, 'update_area'])->name('procedure.area.update');
        Route::delete('/area/delete/{Id_Area}', [ProcedureController::class, 'destroy_area'])->name('procedure.area.destroy');

        // Procedure
        Route::get('/area/procedure/{Name_Tractor}/{Name_Area}', [ProcedureController::class, 'index_procedure'])->name('procedure.procedure.index');
        Route::post('/area/procedure/create', [ProcedureController::class, 'create_procedure'])->name('procedure.procedure.create');
        Route::post('/area/procedure/item', [ProcedureController::class, 'insert_item_procedure'])->name('procedure.procedure.item');
        Route::put('/area/procedure/update/{Id_Procedure}', [ProcedureController::class, 'update_procedure'])->name('procedure.procedure.update');
        Route::put('/area/procedure/upload/{Id_Procedure}', [ProcedureController::class, 'upload_procedure'])->name('procedure.procedure.upload');
        Route::delete('/area/procedure/delete/{Id_Procedure}', [ProcedureController::class, 'destroy_procedure'])->name('procedure.procedure.destroy');
    });

    Route::prefix('missing')->group(function () {
        Route::get('/', [ProcedureController::class, 'index_missing'])->name('missing');
        Route::get('/area/{Name_Tractor}', [ProcedureController::class, 'index_area_missing'])->name('missing.area.index');
        Route::get('/area/procedure/{Name_Tractor}/{Name_Area}', [ProcedureController::class, 'index_procedure_missing'])->name('missing.procedure.index');
        Route::post('/assign-to-jobdesc', [ProcedureController::class, 'assign_to_training'])->name('missing.assign.jobdesc');
    });

    // Report Management (Jobdesc)
    Route::prefix('report')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('report');
        Route::get('/list/{year}/{month}', [ReportController::class, 'reporter'])->name('reporter');
        Route::post('/reporter', [ReportController::class, 'create_reporter'])->name('reporter.create');
        Route::get('/list/{Id_Report}', [ReportController::class, 'list_report'])->name('list_report');
        Route::get('/absensi/{Id_Report}', [ReportController::class, 'list_report_absensi'])->name('list_report_absensi');
        Route::get('/list/daily/{Id_Report}/{date}', [ReportController::class, 'list_report_daily'])->name('list_report_daily');
        Route::get('/replacement-list/{Id_Report_Replacement}', [ReportController::class, 'list_report_replacement'])->name('list_report_replacement');
        Route::get('/replacement-show/{Id_List_Report_Replacement}', [ReportController::class, 'replacement_report_detail'])->name('report.replacement_detail');
        Route::post('/replacement-submit/{Id_List_Report_Replacement}', [ReportController::class, 'submit_replacement_report'])->name('report.replacement_submit');
        Route::post('/copy-jobdesc-replacement', [ReportController::class, 'copyJobdescReplacement'])->name('report.copy_replacement');
        Route::get('/list/detail/{Id_Report}/{Name_Tractor}', [ReportController::class, 'list_report_detail'])->name('list_report_detail');
        Route::post('/store', [ReportController::class, 'store'])->name('report.store');
        Route::delete('/list/{Id_List_Report}', [ReportController::class, 'destroy_list_report'])->name('list_report.destroy');
        Route::patch('/list/reset/{Id_List_Report}', [ReportController::class, 'reset_list_report'])->name('list_report.reset');
        Route::patch('/replacement/reset/{Id_List_Report_Replacement}', [ReportController::class, 'reset_replacement_report'])->name('report.replacement.reset');
        Route::get('/show/{Id_List_Report}', [ReportController::class, 'report'])->name('report.detail');
        Route::post('/submit/{Id_List_Report}', [ReportController::class, 'submit_report'])->name('report.detail.submit');
        Route::put('/reporter/{id}', [ReportController::class, 'update'])->name('reporter.update');
        Route::delete('/reporter/{id}', [ReportController::class, 'destroy'])->name('reporter.destroy');
        Route::post('/create-template', [ReportController::class, 'createMonthlyTemplate'])->name('report.create.template');
        Route::post('/sync-master-pdf/{Id_Report}', [ReportController::class, 'syncMasterPdf'])->name('report.sync_master_pdf');
        Route::post('/sync-master-pdf-month/{year}/{month}', [ReportController::class, 'syncMonthMasterPdf'])->name('report.sync_master_pdf_month');
    });

    // Training Management
    Route::prefix('training')->group(function () {
        Route::get('/', [TrainingController::class, 'index'])->name('training');
        Route::get('/list/{year}/{month}', [TrainingController::class, 'reporter'])->name('training.reporter');
        Route::post('/reporter', [TrainingController::class, 'create_reporter'])->name('training.reporter.create');
        Route::get('/list/{Id_Training}', [TrainingController::class, 'list_report'])->name('training.list');
        Route::get('/list/detail/{Id_Training}/{Name_Tractor}', [TrainingController::class, 'list_report_detail'])->name('training.list.detail');
        Route::post('/store', [TrainingController::class, 'store'])->name('training.store');
        Route::delete('/list/{Id_List_Training}', [TrainingController::class, 'destroy_list_report'])->name('training.list.destroy');
        Route::patch('/list/reset/{Id_List_Training}', [TrainingController::class, 'reset_list_report'])->name('training.list.reset');
        Route::get('/show/{Id_List_Training}', [TrainingController::class, 'report'])->name('training.detail');
        Route::post('/submit/{Id_List_Training}', [TrainingController::class, 'submit_report'])->name('training.detail.submit');
        Route::put('/reporter/{id}', [TrainingController::class, 'update'])->name('training.reporter.update');
        Route::delete('/reporter/{id}', [TrainingController::class, 'destroy'])->name('training.reporter.destroy');
        Route::post('/create-template', [TrainingController::class, 'createMonthlyTemplate'])->name('training.create.template');
        Route::post('/sync-master-pdf/{Id_Training}', [TrainingController::class, 'syncMasterPdf'])->name('training.sync_master_pdf');
        Route::post('/sync-master-pdf-month/{year}/{month}', [TrainingController::class, 'syncMonthMasterPdf'])->name('training.sync_master_pdf_month');
    });

    Route::prefix('temuan')->group(function () {
        Route::prefix('list')->group(function () {
            Route::get('/', [TemuanLeaderController::class, 'index'])->name('leader-temuan.list');
            Route::get('/show/{Id_Temuan}', [TemuanLeaderController::class, 'show'])->name('leader-temuan.show');
            Route::post('penanganan/create', [TemuanLeaderController::class, 'createPenanganan'])->name('leader-temuan.penanganan.create');
            Route::post('penanganan/submit', [TemuanLeaderController::class, 'submitPenanganan'])->name('leader-temuan.penanganan.submit');
            Route::delete('penanganan/delete/{Id_Temuan}', [TemuanLeaderController::class, 'deletePenanganan'])->name('leader-temuan.penanganan.delete');
        });
        Route::delete('delete/{Id_Temuan}', [TemuanLeaderController::class, 'deleteTemuan'])->name('leader-temuan.delete');
        Route::post('submit-penanganan', [TemuanLeaderController::class, 'submitPenanganan'])->name('leader-temuan.submit-penanganan');
        Route::put('update-tipe/{Id_Temuan}', [TemuanLeaderController::class, 'updateTipeTemuan'])->name('leader-temuan.update-tipe');
        Route::get('statistics/monthly', [TemuanLeaderController::class, 'getMonthlyStatistics'])->name('leader-temuan.statistics.monthly');
        Route::get('statistics/missing', [TemuanLeaderController::class, 'getMissingStatistics'])->name('leader-temuan.statistics.missing');
        Route::get('missing', [TemuanLeaderController::class, 'missingTemuan'])->name('leader-temuan.missing');
    });

    Route::prefix('audit')->group(function () {
        Route::get('/', [AuditController::class, 'index'])->name('audit.index');
        Route::get('/list/{year}/{month}', [AuditController::class, 'index'])->name('audit.monthly');
        Route::get('/detail/{year}/{month}/{day}/{auditorName}', [AuditController::class, 'detail'])->name('audit.detail');
        Route::get('/export/{year}/{month}', [AuditController::class, 'exportExcel'])->name('audit.export');
    });
});

// =====================
// Member Routes
// =====================
Route::middleware(MemberMiddleware::class)->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::prefix('profile_member')->group(function () {
        Route::get('/', [ProfileMemberController::class, 'index'])->name('profile_member');
        Route::put('/update/{Id_Member}', [ProfileMemberController::class, 'update'])->name('profile_member.update');
    });
    Route::prefix('report_member')->group(function () {
        Route::get('/', [ReportMemberController::class, 'index'])->name('report_member');
        Route::get('/list/{Id_Report}', [ReportMemberController::class, 'report_list_member'])->name('report_list_member');
        Route::get('/list/report/{Id_List_Report}', [ReportMemberController::class, 'detail'])->name('report_list_member.detail');
        Route::post('/list/submit/{Id_List_Report}', [ReportMemberController::class, 'submit_report'])->name('report_list_member.submit');
        Route::post('/list/upload-photos/{Id_List_Report}', [ReportMemberController::class, 'uploadPhotos'])->name('report_list_member.upload_photos');
    });
    Route::prefix('replacement_member')->group(function () {
        Route::get('/', [ReportMemberController::class, 'replacement_index'])->name('replacement_member');
        Route::get('/list/{Id_Report_Replacement}', [ReportMemberController::class, 'replacement_list'])->name('replacement_list_member');
        Route::get('/detail/{Id_List_Report_Replacement}', [ReportMemberController::class, 'replacement_detail'])->name('replacement_list_member.detail');
        Route::post('/submit/{Id_List_Report_Replacement}', [ReportMemberController::class, 'submit_replacement_report'])->name('replacement_list_member.submit');
    });
    Route::prefix('training_member')->group(function () {
        Route::get('/', [TrainingMemberController::class, 'index'])->name('training_member');
        Route::get('/list/{Id_Training}', [TrainingMemberController::class, 'report_list_member'])->name('training_list_member');
        Route::get('/list/report/{Id_List_Training}', [TrainingMemberController::class, 'detail'])->name('training_list_member.detail');
        Route::post('/list/submit/{Id_List_Training}', [TrainingMemberController::class, 'submit_report'])->name('training_list_member.submit');
    });
});

// =====================
// Auditor Routes
// =====================
Route::middleware(AuditorMiddleware::class)->group(function () {
    Route::get('/base', [BaseController::class, 'index'])->name('base');
    Route::prefix('profile_auditor')->group(function () {
        Route::get('/', [ProfileAuditorController::class, 'index'])->name('profile_auditor');
        Route::put('/update/{Id_User}', [ProfileAuditorController::class, 'update'])->name('profile_auditor.update');
    });
    Route::prefix('report_auditor')->group(function () {
        Route::get('/', [ReportAuditorController::class, 'index'])->name('report_auditor');
        // justt add a few sub routing fixed name since this will get bug if only using parameters only
        Route::get('/date/{year}/{month}', [ReportAuditorController::class, 'reporter'])->name('report_auditor.list');
        Route::get('/list/{Id_Report}', [ReportAuditorController::class, 'list_report'])->name('list_report_auditor');
        Route::get('/list/daily/{Id_Report}/{date}', [ReportAuditorController::class, 'list_report_daily'])->name('list_report_daily_auditor');
        Route::get('/replacement-list/{Id_Report_Replacement}', [ReportAuditorController::class, 'list_report_replacement'])->name('list_report_replacement_auditor');
        Route::get('/replacement-show/{Id_List_Report_Replacement}', [ReportAuditorController::class, 'replacement_report_detail'])->name('report_auditor.replacement_detail');
        Route::post('/replacement-submit/{Id_List_Report_Replacement}', [ReportAuditorController::class, 'submit_replacement_report'])->name('report_auditor.replacement_submit');
        Route::get('/list/detail/{Id_Report}/{Name_Tractor}', [ReportAuditorController::class, 'list_report_detail'])->name('list_report_detail_auditor');
        Route::get('/report/{Id_List_Report}', [ReportAuditorController::class, 'report'])->name('report_auditor.detail');
        Route::post('/submit/{Id_List_Report}', [ReportAuditorController::class, 'submit_report'])->name('report_auditor.detail.submit');
        Route::post('/duplicate/{Id_List_Report}', [ReportAuditorController::class, 'duplicate_report'])->name('report_auditor.detail.duplicate');
    });
    Route::prefix('training_auditor')->group(function () {
        Route::get('/', [TrainingAuditorController::class, 'index'])->name('training_auditor');
        Route::get('/date/{year}/{month}', [TrainingAuditorController::class, 'reporter'])->name('training_auditor.list');
        Route::get('/list/{Id_Training}', [TrainingAuditorController::class, 'list_report'])->name('list_training_auditor');
        Route::get('/list/detail/{Id_Training}/{Name_Tractor}', [TrainingAuditorController::class, 'list_report_detail'])->name('list_training_detail_auditor');
        Route::get('/report/{Id_List_Training}', [TrainingAuditorController::class, 'report'])->name('training_auditor.detail');
        Route::post('/submit/{Id_List_Training}', [TrainingAuditorController::class, 'submit_report'])->name('training_auditor.detail.submit');
        Route::post('/duplicate/{Id_List_Training}', [TrainingAuditorController::class, 'duplicate_report'])->name('training_auditor.detail.duplicate');
    });

    Route::prefix('temuan_auditor')->group(function () {
        //        Route::get('show/{Id_List_Report}', [TemuanAuditorController::class, 'temuan_report'])->name('auditor-report.temuan_report');
        //        Route::post('auditor/temuan/create', [TemuanAuditorController::class, 'create_temuan'])->name('auditor-report.temuan_create');
        Route::post('auditor/temuan/submit', [TemuanAuditorController::class, 'submit_temuan'])->name('auditor-report.temuan_submit');
        Route::prefix('list')->group(function () {
            Route::get('/', [TemuanAuditorController::class, 'index'])->name('auditor-report.temuan_index');
            Route::get('/show/{Id_Temuan}', [TemuanAuditorController::class, 'show'])->name('auditor-report.temuan_show');
            Route::patch('validate/{Id_Temuan}', [TemuanAuditorController::class, 'validateTemuan'])->name('auditor-temuan.validate');
            Route::patch('reject/{Id_Temuan}', [TemuanAuditorController::class, 'rejectTemuan'])->name('auditor-temuan.reject');
        });
        Route::get('statistics/monthly', [TemuanAuditorController::class, 'getMonthlyStatistics'])->name('auditor-temuan.statistics.monthly');
        Route::get('statistics/missing', [TemuanAuditorController::class, 'getMissingStatistics'])->name('auditor-temuan.statistics.missing');
        Route::get('missing', [TemuanAuditorController::class, 'missingTemuan'])->name('auditor-temuan.missing');
    });

    Route::prefix('procedure_auditor')->group(function () {
        Route::get('/', [ProcedureAuditorController::class, 'index'])->name('procedure_auditor');
        Route::get('/area/{Name_Tractor}', [ProcedureAuditorController::class, 'index_area'])->name('procedure_auditor.area.index');
        Route::get('/area/procedure/{Name_Tractor}/{Name_Area}', [ProcedureAuditorController::class, 'index_procedure'])->name('procedure_auditor.procedure.index');
    });
});

// ==========================================
// Item Management (QR Codes, Photos, Annotations)
// ==========================================
Route::prefix('item-manage/{type}/{id}')->group(function () {
    // QR Code CRUD
    Route::post('/qr/add', [ItemManagementController::class, 'addQr'])->name('item.qr.add');
    Route::put('/qr/update', [ItemManagementController::class, 'updateQr'])->name('item.qr.update');
    Route::delete('/qr/delete', [ItemManagementController::class, 'deleteQr'])->name('item.qr.delete');

    // Photo Management
    Route::post('/photo/upload', [ItemManagementController::class, 'uploadPhoto'])->name('item.photo.upload');
    Route::delete('/photo/delete', [ItemManagementController::class, 'deletePhoto'])->name('item.photo.delete');

    // Annotations JSON
    Route::get('/annotations', [ItemManagementController::class, 'getAnnotations'])->name('item.annotations.get');
    Route::post('/annotations/save', [ItemManagementController::class, 'saveAnnotations'])->name('item.annotations.save');
});

