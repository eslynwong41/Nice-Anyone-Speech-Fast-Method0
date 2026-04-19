<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AnnouncementController as ControllersAnnouncementController;
use App\Http\Controllers\AnnouncementController as HttpControllersAnnouncementController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('admin')->group(function () {

    Route::get('/announcements', [AdminController::class, 'announcements']);
    Route::get('/announcements-page', [AdminController::class, 'announcementPage']);
    Route::get('/announcements/create', [AdminController::class, 'createAnnouncement']);
    Route::get('/announcements/{id}/edit', [AdminController::class, 'editAnnouncement']);
    Route::put('/announcements/{id}', [AdminController::class, 'updateAnnouncement']);
    Route::apiResource('users', UserController::class);
    Route::get('/admin/announcement-logs', [AdminController::class, 'announcementLogs']);
    Route::get('/announcement/unread/{id}', [AnnouncementController::class, 'unread']);
    Route::patch('/admin/announcement-logs/read', [AdminController::class, 'markAsReadForUser']);
});


Route::prefix('users')->group(function () {
    Route::patch('/announcement-log/read/{id}', [AnnouncementController::class, 'markAsRead']);
    Route::get('/get-announcement', [UserController::class, 'announcements']);
    Route::get('/announcements', [UserAnnouncementController::class, 'index']);
});
