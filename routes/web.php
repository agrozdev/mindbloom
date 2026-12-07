<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventRegistrationController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PostCommentController;
use App\Http\Controllers\PostQuestionController;
use App\Http\Controllers\PostUnlockController;
use App\Http\Controllers\ReaderSignupController;
use App\Http\Controllers\ReadingTrackController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\UnsubscribeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/terapiya-s-prikazki', [PageController::class, 'fairyTaleTherapy'])->name('fairy-tale-therapy');

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
Route::get('/events/{event}/register', [EventRegistrationController::class, 'checkout'])->name('events.register');
Route::post('/events/{event}/register', [EventRegistrationController::class, 'store'])->name('events.register.store')->middleware('throttle:10,1');

Route::match(['get', 'post'], '/payments/{order:uuid}/thank-you', [PaymentController::class, 'thankYou'])->name('payments.thank-you');
Route::match(['get', 'post'], '/payments/{order:uuid}/cancelled', [PaymentController::class, 'cancelled'])->name('payments.cancelled');
Route::post('/payments/mypos/notify', [PaymentController::class, 'notify'])->name('payments.mypos.notify');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{category}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/blog/{category}/{post}', [BlogController::class, 'show'])->name('blog.show')->scopeBindings();
Route::post('/blog/{category}/{post}/question', [PostQuestionController::class, 'store'])->name('blog.question')->scopeBindings()->middleware('throttle:5,1');
Route::post('/blog/{category}/{post}/comments', [PostCommentController::class, 'store'])->name('blog.comment')->scopeBindings()->middleware('throttle:5,1');
Route::get('/blog/{category}/{post}/unlock', [PostUnlockController::class, 'checkout'])->name('blog.unlock')->scopeBindings();
Route::post('/blog/{category}/{post}/unlock', [PostUnlockController::class, 'store'])->name('blog.unlock.store')->scopeBindings()->middleware('throttle:10,1');

Route::post('/chitateli/registraciya', [ReaderSignupController::class, 'store'])->name('readers.signup')->middleware('throttle:5,60');
Route::post('/chitateli/chetene', [ReadingTrackController::class, 'store'])->name('readers.track')->middleware('throttle:120,1');
Route::get('/otziv/test/{post}', [FeedbackController::class, 'demo'])->name('feedback.demo')->middleware('signed');
Route::get('/otziv/{token}', [FeedbackController::class, 'show'])->name('feedback.show');
Route::post('/otziv/{token}', [FeedbackController::class, 'store'])->name('feedback.store')->middleware('throttle:10,1');
Route::get('/otpisvane/{token}', [UnsubscribeController::class, 'show'])->name('unsubscribe.show');
Route::post('/otpisvane/{token}', [UnsubscribeController::class, 'store'])->name('unsubscribe.store')->middleware('throttle:10,1');

Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:5,1');

Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store')->middleware('throttle:5,1');

Route::get('/politika-za-poveritelnost', [PageController::class, 'privacyPolicy'])->name('legal.privacy');
Route::get('/obshti-usloviya-za-polzvane', [PageController::class, 'termsOfUse'])->name('legal.terms');
Route::get('/politika-za-biskvitkite', [PageController::class, 'cookiePolicy'])->name('legal.cookies');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
