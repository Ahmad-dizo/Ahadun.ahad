<?php

// Faili hii inaweka routes za ukurasa wa mwanzo na lugha.
use App\Data\HomeData;
use Illuminate\Support\Facades\Route;

// Kifungu hiki kinaonyesha ukurasa wa mwanzo na kuhifadhi lugha iliyochaguliwa.
Route::view('/', 'pages.home', HomeData::forHomePage())->name('home');

// Kurasa hizi zinaonyesha maudhui ya muda kwa muundo unaoweza kuunganishwa na admin baadaye.
Route::view('/about', 'pages.about')->name('about');
Route::view('/projects', 'pages.projects', HomeData::forHomePage())->name('projects');
Route::view('/articles', 'pages.articles', HomeData::forHomePage())->name('articles');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/support', 'pages.support')->name('support');

// Kifungu hiki kinakubali Kiswahili au Kiingereza pekee.
Route::get('/lang/{locale}', function (string $locale) {
    if (! in_array($locale, ['sw', 'en'], true)) {
        abort(404);
    }

    session(['locale' => $locale]);

    return redirect()->back();
})->name('lang.switch');
