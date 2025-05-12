<?php

use App\Http\Controllers\AdminIndexController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseUserController;
use App\Http\Controllers\LectureController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {

    Route::middleware(['auth:web', 'LogUserActivity'])->group(function () {

        Route::get('/', [AdminIndexController::class, 'index'])
            ->name('Cms.index');


        Route::resource('Users', UserController::class)->names([
            'index' => 'Users.index',
            'create' => 'Users.create',
            'store' => 'Users.store',
            'show' => 'Users.show',
            'edit' => 'Users.edit',
            'update' => 'Users.update',
            'destroy' => 'Users.destroy',
        ]);


        Route::get('/attendance/scan/{token}', [AttendanceController::class, 'scan'])->name('attendances.scan');

        Route::resource('courses', CourseController::class);
        Route::resource('lectures', LectureController::class);
        Route::resource('attendances', AttendanceController::class);
        Route::resource('course-users', CourseUserController::class);

        Route::get('/attend', [AttendanceController::class, 'scanPage'])->name('attend.scan');
        Route::post('/attend', [AttendanceController::class, 'storeFromScan'])->name('attend.submit');


        // Route::resource('roles', RoleController::class)->names([
        //     'index' => 'roles.index',
        //     'create' => 'roles.create',
        //     'store' => 'roles.store',
        //     'show' => 'roles.show',
        //     'edit' => 'roles.edit',
        //     'update' => 'roles.update',
        //     'destroy' => 'roles.destroy',
        // ]);




        // Route::resource('ActivityLog', ActivityLogController::class)->names([
        //     'index' => 'ActivityLog.index',
        //     'create' => 'ActivityLog.create',
        //     'store' => 'ActivityLog.store',
        //     'show' => 'ActivityLog.show',
        //     'edit' => 'ActivityLog.edit',
        //     'update' => 'ActivityLog.update',
        //     'destroy' => 'ActivityLog.destroy',
        // ]);

        //  Route::post('/attendance/presence', [AttendanceController::class, 'markPresence'])->name('attendance.presence');
        //     Route::post('/attendance/absence', [AttendanceController::class, 'markAbsence'])->name('attendance.absence');
        //     Route::get('/attendances', [AttendanceController::class, 'showAttendances'])
        //         ->name('attendances.index')->middleware('permission:attendances-index');


        // Route::get('lang/{lang}', [LangsController::class, 'switchLang'])->name('adminchangelang');
        // Route::resource('langs/{lang}/localizations', LoclizatienController::class);





    });

    Route::post('logout', [LoginController::class, 'logout'])->name('admin.logout');

    Route::group(['middleware' => ['guest:web']], function () {
        Route::get('login', [LoginController::class, 'showlogin'])->name('login');
        Route::post('login', [LoginController::class, 'login'])->name('admin.login');
    });
});
