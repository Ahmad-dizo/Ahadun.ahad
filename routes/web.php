<?php

// Faili hii inaweka routes za ukurasa wa mwanzo na lugha.
use App\Data\HomeData;
use App\Data\PublicHomeContent;
use App\Data\PublicProjectListing;
use App\Http\Controllers\Admin\AdministratorController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ProjectItemController;
use App\Http\Controllers\PublicProjectController;
use App\Http\Middleware\EnsureAdminPasswordIsChanged;
use App\Http\Middleware\TrackSiteVisits;
use Illuminate\Support\Facades\Route;

// Kurasa za umma pekee ndizo zinazorekodi takwimu za wageni.
Route::middleware(TrackSiteVisits::class)->group(function (): void {
    Route::get('/', function () {
        return view('pages.home', [
            ...HomeData::forHomePage(),
            ...PublicHomeContent::forHomePage(),
            'projects' => PublicProjectListing::make(),
        ]);
    })->name('home');

    Route::view('/about', 'pages.about')->name('about');
    Route::get('/projects', [PublicProjectController::class, 'index'])->name('projects');
    Route::get('/projects/{project:slug}', [PublicProjectController::class, 'show'])->name('projects.show');
    Route::get('/articles', [PublicProjectController::class, 'articles'])->name('articles');
    Route::view('/contact', 'pages.contact')->name('contact');
    Route::view('/support', 'pages.support')->name('support');
});

// Kifungu hiki kinakubali Kiswahili au Kiingereza pekee.
Route::get('/lang/{locale}', function (string $locale) {
    if (! in_array($locale, ['sw', 'en'], true)) {
        abort(404);
    }

    session(['locale' => $locale]);

    return redirect()->back();
})->name('lang.switch');

// Njia za admin ziko tofauti na urambazaji wa tovuti ya umma.
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');

    Route::middleware(['auth', 'auth.session', 'can:access-admin', EnsureAdminPasswordIsChanged::class])->group(function (): void {
        Route::get('/', [AuthController::class, 'dashboard'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
        Route::view('/settings', 'admin.settings.index')->name('settings.index');
        Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
        Route::put('/password', [PasswordController::class, 'update'])->middleware('throttle:5,1')->name('password.update');
        Route::resource('projects.items', ProjectItemController::class)->except('show')->scoped();
        Route::resource('projects', ProjectController::class)->except('show');

        Route::middleware('can:access-super-admin')->group(function (): void {
            Route::get('/administrators', [AdministratorController::class, 'index'])->name('administrators.index');
            Route::post('/administrators', [AdministratorController::class, 'store'])->middleware('throttle:5,1')->name('administrators.store');
            Route::post('/administrators/{administrator}/block', [AdministratorController::class, 'block'])->middleware('throttle:5,1')->name('administrators.block');
            Route::post('/administrators/{administrator}/unblock', [AdministratorController::class, 'unblock'])->middleware('throttle:5,1')->name('administrators.unblock');
            Route::delete('/administrators/{administrator}', [AdministratorController::class, 'destroy'])->middleware('throttle:5,1')->name('administrators.destroy');
            Route::post('/administrators/{administrator}/transfer-super-admin', [AdministratorController::class, 'transferSuperAdmin'])
                ->middleware('throttle:5,1')
                ->name('administrators.transfer-super-admin');
        });
    });
});
