<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\RoleRightController;
use App\Http\Controllers\Api\PreferanceController;
use App\Http\Controllers\Api\RegistrationController;
use App\Http\Controllers\Api\VersesController;
use App\Http\Controllers\Api\BookMarkController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\HighlightController;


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

Route::prefix('v1')->group(function () {
    // Public routes

    Route::get('/get-latest-time', [VersesController::class, 'getLatestTime']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/verify-account-by-email', [AuthController::class, 'verifyAccountByEmail']);
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
    Route::post('/signup', [AuthController::class, 'signup']);
    Route::post('/signup-validation', [AuthController::class, 'signupValidation']);
    Route::post('/mail-request', [AuthController::class, 'mailrequest']);
    Route::post('/verify-email', [AuthController::class, 'verifyEmail']);
    Route::post('/change-forget-password', [AuthController::class, 'changeForgetPassword']);
    Route::get('/preferences', [PreferanceController::class, 'preferences']);
    Route::get('/button-theme', [VersesController::class, 'buttonTheme']);
    Route::get('/active-button-theme', [VersesController::class, 'activeButtonTheme']);

    Route::get('/get-announcement', [VersesController::class, 'getAnnouncements']);
    Route::get('/get-class-tag-style', [VersesController::class, 'getClassTagStyle']);
    Route::post('/check-password', [VersesController::class, 'checkPassword']);
    Route::post('/delete-account', [VersesController::class, 'deleteAccount']);



    Route::controller(RoleRightController::class)->group(function () {
        Route::get('/role-right-permissions', 'list');
    });

    // newly added routes
    Route::get('/user/details/{id}', [UserController::class, 'details']);
    Route::get('/user/search', [UserController::class, 'searchFilter']);

    // Protected routes
    Route::middleware(['auth:api', 'throttle:api'])->group(function () {
        // Auth routes
        Route::get('/verify-token', [AuthController::class, 'verifyToken']);
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::post('/change-password', [AuthController::class, 'changePassword']);
        Route::get('/logout', [AuthController::class, 'logout']);
        Route::get('/get-role', [AuthController::class, 'role']);
        Route::post('/update-profile', [AuthController::class, 'updateProfile']);
        Route::get('/role-based-permissions', [AuthController::class, 'RoleBasedPermissions']);
    });

    // Registration
    // Route::post('/register', [RegistrationController::class, 'register']);
    // Route::post('/login', [LoginController::class, 'login']);
    // Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth:sanctum');

    //books
    Route::prefix('books')->group(function () {
        Route::get('/', [VersesController::class, 'getBooks']);
        Route::get('/get-book-offline', [VersesController::class, 'getBookOffline']);

        Route::post('/change-old-new', [VersesController::class, 'changeOldNew']);
        Route::get('/get-verses', [VersesController::class, 'getVerses']);
        Route::get('/get-verse-note-list', [VersesController::class, 'getVerseNoteList']);
        Route::get('/get-verse-note-single', [VersesController::class, 'getVerseNoteSingle']);
        Route::post('/add-verse-note', [VersesController::class, 'addVerseNote']);
        Route::post('/update-verse-note', [VersesController::class, 'updateVerseNote']);
        Route::get('/delete-verse-note', [VersesController::class, 'deleteVerseNote']);
        Route::get('/delete-single-verse-from-note', [VersesController::class, 'deleteSingleVerseFromNote']);
        Route::get('/list-of-verses', [VersesController::class, 'lisOftVerses']);
        Route::get('/list-of-verses-by-slug', [VersesController::class, 'lisOftVersesBySlug']);
        Route::get('/get-verses-by-lang', [VersesController::class, 'getVersesBylang']);
        Route::get('/get-languages', [VersesController::class, 'getLanguage']);
        Route::get('/get-chapter-by-book', [VersesController::class, 'getChapterByBook']);
        Route::get('/get-chapter-by-bookAndlang', [VersesController::class, 'getChapterBybookAndlang']);
    });

    //books
    Route::prefix('book-mark')->group(function () {
        Route::post('/book-mark-store', [BookMarkController::class, 'bookMarkStore']);
        Route::post('/book-mark-multiple', [BookMarkController::class, 'bookMarkMultiple']);

        Route::post('/book-mark-edit', [BookMarkController::class, 'bookMarkEdit']);
        Route::get('/delete-book-mark', [BookMarkController::class, 'deleteBookMark']);
        Route::get('/get-book-mark', [BookMarkController::class, 'getBookMark']);
    });
    Route::prefix('report')->group(function () {
        Route::post('/add-report', [ReportController::class, 'addReport']);
        Route::post('/update-report', [ReportController::class, 'updateReport']);
        Route::get('/delete-report', [ReportController::class, 'deleteReport']);
        Route::get('/list-report', [ReportController::class, 'reportlist']);
    });

    Route::post('/add-highlight', [HighlightController::class, 'addHighlight']);
    Route::post('/add-highlight-sinlge', [HighlightController::class, 'addHighlightSinlge']);
    Route::post('/edit-highlight', [HighlightController::class, 'editHighlight']);
    Route::get('/get-all-highlight', [HighlightController::class, 'getAllHighlight']);
    Route::get('/delete-highlight', [HighlightController::class, 'deleteHiglight']);
});
