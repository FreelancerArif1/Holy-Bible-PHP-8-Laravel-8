<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Backend\NewsController;
use App\Http\Controllers\Backend\BooksController;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\ContactController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\ResourceController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\buttonThemeController;
use App\Http\Controllers\Backend\AnnouncementController;
use App\Http\Controllers\Backend\ListOfVerseController;
use App\Http\Controllers\Backend\BookMarkController;
use App\Http\Controllers\Backend\ClassListController;
use App\Http\Controllers\Backend\TagController;
use App\Http\Controllers\Backend\ReportController;
use App\Http\Controllers\Backend\JsonController;
use App\Http\Controllers\Backend\PrevilegeController;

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

Route::get('/store-cache', function () {
    try {
        // Run artisan config:cache command
        Artisan::call('config:cache');

        // Run artisan route:cache command
        Artisan::call('route:cache');
        Artisan::call('view:cache');

        // Optionally, you can cache other things like views
        // Artisan::call('view:cache');

        // Return success message
        return 'Caches stored successfully.';
    } catch (\Exception $e) {
        // Return error message
        return 'Error storing caches: ' . $e->getMessage();
    }
});


Route::get('/clear-cache', function () {
    try {
        // Run artisan cache:clear command
        Artisan::call('cache:clear');

        // Return success message
        return 'Cache cleared successfully.';
    } catch (\Exception $e) {
        // Return error message
        return 'Error clearing cache: ' . $e->getMessage();
    }
});

Route::get('/privacy-policy', function () {
    return view('privacypolicy');
});
Route::get('/account-delete', function () {
    return view('accountdelete');
});
Route::post('login-post', [LoginController::class, 'authenticate'])->name('login.post');
Route::post('signup', [LoginController::class, 'signup'])->name('registration.post');
Route::get('/', function () {
    return view('backend.auth.login');
})->name('admin');
Route::group(['prefix' => 'admin', 'middleware' => 'auth'], function () {

    Route::group(['prefix' => '/json'], function () {
        Route::get('/', [JsonController::class, 'index'])->name('admin.json');
        Route::get('/get/list', [JsonController::class, 'getList']);
        Route::post('/store', [JsonController::class, 'store'])->name('admin.json.store');
        Route::get('/edit/{id}', [JsonController::class, 'edit'])->name('admin.json.edit');
        Route::any('/update/{id}', [JsonController::class, 'update'])->name('admin.json.update');
        Route::get('/delete/{id}', [JsonController::class, 'delete'])->name('admin.json.delete');
        Route::get('/running/{id}', [JsonController::class, 'running'])->name('admin.json.running');
    });

    Route::resource('previleges', PrevilegeController::class);
    Route::get('previleges/get/list', [PrevilegeController::class, 'getList']);


    Route::get('profile', [LoginController::class, 'adminProfile'])->name('admin.profile');
    Route::post('profile/update', [LoginController::class, 'adminProfileUpdate'])->name('admin.profile.update');
    Route::get('profile/setting', [LoginController::class, 'adminProfileSetting'])->name('admin.profile.setting');
    Route::post('profile/change/password', [LoginController::class, 'adminChangePassword'])->name('admin.change.password');

    // Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.index');
    Route::get('dashboard', [DashboardController::class, 'index'])
        ->name('admin.index')
        ->middleware('auth');


    Route::get('dashboard-information/{testament}', [DashboardController::class, 'information'])->name('admin.information');

    // Route::any('{any}',[FrontendController::class,'catchAll'])->where('any', '.*');


    Route::group(['prefix' => '/user'], function () {
        Route::get('/', [UserController::class, 'index'])->name('admin.user');
        Route::get('/get/list', [UserController::class, 'getList']);
        Route::post('/store', [UserController::class, 'store'])->name('admin.user.store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('admin.user.edit');
        Route::get('/delete-modal/{id}', [UserController::class, 'modalModal'])->name('admin.user.delete.modal');
        Route::any('/update/{id}', [UserController::class, 'update'])->name('admin.user.update');
        Route::get('/delete/{id}', [UserController::class, 'delete'])->name('admin.user.delete');
        Route::post('/change', [UserController::class, 'changePassword'])->name('admin.user.changepassword');
        Route::post('/change-privilege', [UserController::class, 'changePrivilegePassword'])->name('admin.privilege.user.password');
        Route::post('/admin/user/update-status', [UserController::class, 'updateStatus'])->name('user.updateStatus');
    });

    Route::group(['prefix' => '/role'], function () {
        Route::get('/generate/right/{mdule_name}', [RoleController::class, 'generate'])->name('admin.role.right.generate');

        Route::get('/', [RoleController::class, 'index'])->name('admin.role');
        Route::get('/get/role/list', [RoleController::class, 'getRoleList']);
        Route::get('/create', [RoleController::class, 'create'])->name('admin.role.create');
        Route::post('/store', [RoleController::class, 'store'])->name('admin.role.store');
        Route::get('/edit/{id}', [RoleController::class, 'edit'])->name('admin.role.edit');
        Route::any('/update/{id}', [RoleController::class, 'update'])->name('admin.role.update');
        Route::get('/delete/{id}', [RoleController::class, 'delete'])->name('admin.role.delete');

        Route::get('/right', [RoleController::class, 'right'])->name('admin.role.right');
        Route::get('/get/right/list', [RoleController::class, 'getRightList']);
        Route::post('/right/store', [RoleController::class, 'rightStore'])->name('admin.role.right.store');
        Route::get('/right/edit/{id}', [RoleController::class, 'editRight'])->name('admin.role.right.edit');
        Route::any('/right/update/{id}', [RoleController::class, 'roleRightUpdate'])->name('admin.role.right.update');
        Route::get('/right/delete/{id}', [RoleController::class, 'rightDelete'])->name('admin.role.right.delete');
    });

    Route::group(['prefix' => '/news'], function () {
        Route::get('/', [NewsController::class, 'index'])->name('admin.news');
        Route::get('/get/list', [NewsController::class, 'getList']);
        Route::post('/store', [NewsController::class, 'store'])->name('admin.news.store');
        Route::get('/edit/{id}', [NewsController::class, 'edit'])->name('admin.news.edit');
        Route::any('/update/{id}', [NewsController::class, 'update'])->name('admin.news.update');
        Route::get('/delete/{id}', [NewsController::class, 'delete'])->name('admin.news.delete');
    });
    Route::group(['prefix' => '/books'], function () {
        Route::get('/', [BooksController::class, 'index'])->name('admin.books');
        Route::get('/get-chapters-by-book', [BooksController::class, 'getChaptersByBook'])->name('get.chapters.by.book');
        Route::get('/get-verses-by-chapter', [BooksController::class, 'getVerseByChapter'])->name('get.verses.by.chapter');

        Route::get('/get-book-by-language', [BooksController::class, 'getBookBylanguage'])->name('get.book.by.language');
        Route::get('/get-testament-by-language', [BooksController::class, 'getTestamentBylanguage'])->name('get.testament.by.language');
        Route::get('/get-book-by-lang-testament', [BooksController::class, 'getBookBylanguageTestament'])->name('get.book.by.lang.testament');
        Route::get('/get-verse-by-filter', [BooksController::class, 'getVerseByFilter'])->name('get.verse.by.filter');
        Route::post('/note-submit', [BooksController::class, 'noteSubmit'])->name('admin.note.submit');
        Route::get('/edit/verse/{id}', [BooksController::class, 'editVerse'])->name('admin.edit.verse');
        Route::post('/update-verse', [BooksController::class, 'updateVerse'])->name('admin.update.verse');
        Route::post('/upload-audio', [BooksController::class, 'audioSubmit'])->name('admin.audio.submit');
        Route::get('/edit/translate/{id}', [BooksController::class, 'translateVerse'])->name('admin.translate.verse');
        Route::post('/translate-verse', [BooksController::class, 'translateVerseSubmit'])->name('admin.translate.update');

        Route::get('/get-verse-class-by-id/{id}', [BooksController::class, 'verseClasses'])->name('admin.verse.classes');
        Route::get('/remove-verse-class-or-tag', [BooksController::class, 'removeVerseClass'])->name('admin.remove.verse.class');
        Route::get('/get-verse-from-editing', [BooksController::class, 'getVerseFromEditing'])->name('admin.get.verse.from-editing');
    });
    Route::group(['prefix' => '/button-theme'], function () {
        Route::get('/', [buttonThemeController::class, 'index'])->name('admin.button.theme');
        Route::get('/get/list', [buttonThemeController::class, 'getList']);
        Route::post('/store', [buttonThemeController::class, 'store'])->name('admin.button.theme.store');
        Route::get('/edit/{id}', [buttonThemeController::class, 'edit'])->name('admin.button.theme.edit');
        Route::get('/change-default/{id}', [buttonThemeController::class, 'changeDefault'])->name('admin.button.theme.change.default');

        Route::any('/update/{id}', [buttonThemeController::class, 'update'])->name('admin.button.theme.update');
        Route::get('/delete/{id}', [buttonThemeController::class, 'delete'])->name('admin.button.theme.delete');
    });

    Route::group(['prefix' => '/classes'], function () {
        Route::get('/', [ClassListController::class, 'index'])->name('admin.class');
        Route::get('/get/list', [ClassListController::class, 'getList']);
        Route::post('/store', [ClassListController::class, 'store'])->name('admin.class.store');
        Route::get('/edit/{id}', [ClassListController::class, 'edit'])->name('admin.class.edit');
        Route::any('/update/{id}', [ClassListController::class, 'update'])->name('admin.class.update');
        Route::get('/delete/{id}', [ClassListController::class, 'delete'])->name('admin.class.delete');
    });
    Route::group(['prefix' => '/tag'], function () {
        Route::get('/', [TagController::class, 'index'])->name('admin.tag');
        Route::post('/store', [TagController::class, 'store'])->name('admin.tag.store');
        Route::get('/get/list', [TagController::class, 'getList']);
        Route::any('/update/{id}', [TagController::class, 'update'])->name('admin.tag.update');
        Route::get('/edit/{id}', [TagController::class, 'edit'])->name('admin.tag.edit');
        Route::get('/delete/{id}', [TagController::class, 'delete'])->name('admin.tag.delete');
    });


    Route::group(['prefix' => '/list-of-verse'], function () {
        Route::get('/', [ListOfVerseController::class, 'index'])->name('admin.list.of.verse');
        Route::get('/get/list', [ListOfVerseController::class, 'getList']);
        Route::post('/store', [ListOfVerseController::class, 'store'])->name('admin.list.of.verse.store');
        Route::post('/new', [ListOfVerseController::class, 'new'])->name('admin.list.of.verse.new');
        Route::get('/slug/{id}', [ListOfVerseController::class, 'edit'])->name('admin.list.of.verse.slug');
        Route::get('/edit/{id}', [ListOfVerseController::class, 'editVerse'])->name('admin.list.of.verse.edit');
        Route::get('/edit/{id}', [ListOfVerseController::class, 'editVerse'])->name('admin.list.of.verse.edit');
        Route::get('/edit/parent/{id}', [ListOfVerseController::class, 'editVerseparent'])->name('admin.list.of.verse.edit.parent');

        Route::any('/update/{id}', [ListOfVerseController::class, 'update'])->name('admin.list.of.verse.update');
        Route::any('/order/{id}', [ListOfVerseController::class, 'updateorder'])->name('admin.list.of.verse.order');
        Route::any('/order-parent/{id}', [ListOfVerseController::class, 'updateorderparent'])->name('admin.list.of.verse.order.parent');

        Route::get('/delete/{id}', [ListOfVerseController::class, 'delete'])->name('admin.list.of.verse.delete');
        Route::get('full-list-of-verse/delete/{id}', [ListOfVerseController::class, 'fullDelete'])->name('admin.full.list.of.verse.delete');
        Route::get('/get-verse-for-list', [ListOfVerseController::class, 'getVerseForList'])->name('get.verse.for.list');
    });

    Route::group(['prefix' => '/announcement'], function () {
        Route::get('/', [AnnouncementController::class, 'index'])->name('admin.announcement');
        Route::get('/get/list', [AnnouncementController::class, 'getList']);
        Route::post('/store', [AnnouncementController::class, 'store'])->name('admin.announcement.store');
        Route::get('/edit/{id}', [AnnouncementController::class, 'edit'])->name('admin.announcement.edit');
        Route::any('/update/{id}', [AnnouncementController::class, 'update'])->name('admin.announcement.update');
        Route::get('/delete/{id}', [AnnouncementController::class, 'delete'])->name('admin.announcement.delete');
    });
    Route::group(['prefix' => '/book-mark'], function () {
        Route::get('/', [BookMarkController::class, 'index'])->name('admin.book.mark');
        Route::get('/get/list', [BookMarkController::class, 'getList']);
        Route::post('/store', [BookMarkController::class, 'store'])->name('admin.book.mark.store');
        Route::get('/edit/{id}', [BookMarkController::class, 'edit'])->name('admin.book.mark.edit');
        Route::any('/update/{id}', [BookMarkController::class, 'update'])->name('admin.book.mark.update');
        Route::get('/delete/{id}', [BookMarkController::class, 'delete'])->name('admin.book.mark.delete');
    });

    Route::group(['prefix' => '/resource'], function () {
        Route::get('/', [ResourceController::class, 'index'])->name('admin.resource');
        Route::get('/get/list', [ResourceController::class, 'getList']);
        Route::post('/store', [ResourceController::class, 'store'])->name('admin.resource.store');
        Route::get('/edit/{id}', [ResourceController::class, 'edit'])->name('admin.resource.edit');
        Route::any('/update/{id}', [ResourceController::class, 'update'])->name('admin.resource.update');
        Route::get('/delete/{id}', [ResourceController::class, 'delete'])->name('admin.resource.delete');
    });

    Route::group(['prefix' => '/contact'], function () {
        Route::get('/', [ContactController::class, 'index'])->name('admin.contact');
        Route::get('/get/list', [ContactController::class, 'getList']);
        Route::post('/store', [ContactController::class, 'store'])->name('admin.contact.store');
        Route::get('/edit/{id}', [ContactController::class, 'edit'])->name('admin.contact.edit');
        Route::any('/update/{id}', [ContactController::class, 'update'])->name('admin.contact.update');
        Route::get('/delete/{id}', [ContactController::class, 'delete'])->name('admin.contact.delete');
    });

    Route::group(['prefix' => '/setting'], function () {
        Route::get('/general', [SettingController::class, 'general'])->name('admin.setting.general');
        Route::get('/static-content', [SettingController::class, 'staticContent'])->name('admin.setting.static.content');
        Route::get('/journey-unity-content', [SettingController::class, 'journeyUnityContent'])->name('admin.setting.journey.unity.content');
        Route::get('/legal-content', [SettingController::class, 'legalContent'])->name('admin.setting.legal.content');
        Route::post('/update', [SettingController::class, 'update'])->name('admin.setting.update');
        Route::get('/change-language', [SettingController::class, 'changeLanguage'])->name('admin.setting.change.language');
    });

    Route::group(['prefix' => '/report'], function () {
        Route::get('/', [ReportController::class, 'index'])->name('admin.report');
        Route::get('/get/list', [ReportController::class, 'getList']);
        Route::post('/store', [ReportController::class, 'store'])->name('admin.report.store');
        Route::get('/edit/{id}', [ReportController::class, 'edit'])->name('admin.report.edit');
        Route::any('/update/{id}', [ReportController::class, 'update'])->name('admin.report.update');
        Route::get('/delete/{id}', [ReportController::class, 'delete'])->name('admin.report.delete');
    });
});
Route::get('admin/logout', [LoginController::class, 'logout'])->name('admin.logout');
