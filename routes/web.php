<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminWriteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TitleController;
use App\Http\Controllers\WatchController;
use App\Http\Middleware\EnsureAdmin;
use App\Models\Title;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/404', function () {
    abort(404);
})->name('missing');
Route::get('/catalog', CatalogController::class)->name('catalog');

Route::get('/titles/{title:slug}', [TitleController::class, 'show'])->name('titles.show');
Route::get('/titles/{title:slug}/watch', [WatchController::class, 'show'])
    ->middleware('auth')
    ->name('titles.watch');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/titles/{title:slug}/watch/video', [WatchController::class, 'stream'])->name('titles.stream');
    Route::post('/titles/{title:slug}/watch/progress', [WatchController::class, 'progress'])->name('titles.progress');
    Route::post('/titles/{title:slug}/favorite', [TitleController::class, 'favorite'])->name('titles.favorite');
    Route::post('/titles/{title:slug}/opinion', [TitleController::class, 'opinion'])->name('titles.opinion');
    Route::delete('/titles/{title:slug}/rating', [TitleController::class, 'clearRating'])->name('titles.rating.clear');

    Route::get('/account', [AccountController::class, 'continue'])->name('account.continue');
    Route::delete('/account/continue/{title:slug}', [AccountController::class, 'forgetProgress'])->name('account.continue.destroy');
    Route::get('/account/favorites', [AccountController::class, 'favorites'])->name('account.favorites');
    Route::delete('/account/favorites/{title:slug}', [AccountController::class, 'forgetFavorite'])->name('account.favorites.destroy');
    Route::get('/account/ratings', [AccountController::class, 'ratings'])->name('account.ratings');
    Route::put('/account/ratings/{title:slug}', [AccountController::class, 'updateRating'])->name('account.ratings.update');
    Route::delete('/account/ratings/{title:slug}', [AccountController::class, 'forgetRating'])->name('account.ratings.destroy');
    Route::get('/account/reviews', [AccountController::class, 'reviews'])->name('account.reviews');
    Route::get('/account/reviews/{review}/edit', [AccountController::class, 'editReview'])->name('account.reviews.edit');
    Route::put('/account/reviews/{review}', [AccountController::class, 'updateReview'])->name('account.reviews.update');
    Route::delete('/account/reviews/{review}', [AccountController::class, 'destroyReview'])->name('account.reviews.destroy');
    Route::get('/account/settings', [AccountController::class, 'settings'])->name('account.settings');
    Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password.update');
});

Route::redirect('/films', '/catalog?type='.Title::MOVIE);
Route::redirect('/series', '/catalog?type='.Title::SERIES);

Route::prefix('admin')->name('admin.')->middleware(['auth', EnsureAdmin::class])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/titles', [AdminController::class, 'titles'])->name('titles');
    Route::get('/titles/create', [AdminController::class, 'create'])->name('titles.create');
    Route::get('/titles/{title}/edit', [AdminController::class, 'edit'])->name('titles.edit');
    Route::get('/titles/{title}/seasons', [AdminController::class, 'seasons'])->name('titles.seasons');
    Route::post('/titles', [AdminWriteController::class, 'title'])->name('titles.store');
    Route::put('/titles/{title}', [AdminWriteController::class, 'title'])->name('titles.update');
    Route::patch('/titles/{title}/publication', [AdminWriteController::class, 'publication'])->name('titles.publication');
    Route::delete('/titles/{title}', [AdminWriteController::class, 'destroyTitle'])->name('titles.destroy');
    Route::post('/titles/{title}/seasons', [AdminWriteController::class, 'season'])->name('seasons.store');
    Route::put('/titles/{title}/seasons/{season}', [AdminWriteController::class, 'season'])->name('seasons.update');
    Route::delete('/titles/{title}/seasons/{season}', [AdminWriteController::class, 'destroySeason'])->name('seasons.destroy');
    Route::post('/titles/{title}/seasons/{season}/episodes', [AdminWriteController::class, 'episode'])->name('episodes.store');
    Route::put('/titles/{title}/seasons/{season}/episodes/{episode}', [AdminWriteController::class, 'episode'])->name('episodes.update');
    Route::delete('/titles/{title}/seasons/{season}/episodes/{episode}', [AdminWriteController::class, 'destroyEpisode'])->name('episodes.destroy');
    Route::match(['post', 'put', 'delete'], '/dictionaries/{kind}/{id?}', [AdminWriteController::class, 'dictionary'])->whereIn('kind', ['genre', 'country'])->whereNumber('id')->name('dictionaries.save');
    Route::match(['patch', 'delete'], '/reviews/{review}', [AdminWriteController::class, 'review'])->name('reviews.save');
    Route::patch('/users/{user}', [AdminWriteController::class, 'user'])->name('users.save');
    Route::get('/dictionaries', [AdminController::class, 'dictionaries'])->name('dictionaries');
    Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
});
